<?php

namespace App\Services;

use App\Enums\InventoryMovementType;
use App\Enums\PurchaseOrderStatus;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class InventoryService
{
    /**
     * Adjust the stock of a product and record the inventory movement.
     * The caller is responsible for wrapping multiple adjustments in a DB::transaction.
     */
    public function adjustStock(
        Product $product,
        int $quantityChange,
        InventoryMovementType $type,
        ?Model $reference = null,
        ?string $notes = null,
        ?User $user = null,
    ): InventoryMovement {
        $quantityBefore = $product->stock_quantity;
        $quantityAfter = $quantityBefore + $quantityChange;

        if ($quantityAfter < 0) {
            throw new RuntimeException(
                "Insufficient stock for product [{$product->name}]. Available: {$quantityBefore}, requested deduction: ".abs($quantityChange)
            );
        }

        $product->stock_quantity = $quantityAfter;
        $product->saveQuietly();

        return InventoryMovement::create([
            'product_id' => $product->id,
            'type' => $type,
            'reference_type' => $reference ? get_class($reference) : null,
            'reference_id' => $reference?->getKey(),
            'quantity_change' => $quantityChange,
            'quantity_before' => $quantityBefore,
            'quantity_after' => $quantityAfter,
            'notes' => $notes,
            'user_id' => $user?->id,
        ]);
    }

    /**
     * Receive stock from a purchase order, updating stock for each line item.
     */
    public function receiveStockFromPurchaseOrder(PurchaseOrder $purchaseOrder, ?User $user = null): void
    {
        if ($purchaseOrder->status !== PurchaseOrderStatus::Ordered) {
            throw new RuntimeException('Only purchase orders with status "ordered" can be received.');
        }

        DB::transaction(function () use ($purchaseOrder, $user): void {
            $purchaseOrder->load('items.product');

            foreach ($purchaseOrder->items as $item) {
                $this->adjustStock(
                    product: $item->product,
                    quantityChange: $item->quantity,
                    type: InventoryMovementType::Purchase,
                    reference: $purchaseOrder,
                    notes: "Received from PO #{$purchaseOrder->invoice_number}",
                    user: $user,
                );
            }

            $purchaseOrder->update([
                'status' => PurchaseOrderStatus::Received,
                'received_at' => now(),
            ]);
        });
    }
}
