<?php

namespace Database\Seeders;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\PurchaseOrderStatus;
use App\Enums\SaleStatus;
use App\Models\Category;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Sale;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'System Admin', 'password' => Hash::make('password'), 'email_verified_at' => now()]
        );
        $admin->assignRole('super-admin');

        $cashierUser = User::firstOrCreate(
            ['email' => 'cashier@example.com'],
            ['name' => 'Jane Cashier', 'password' => Hash::make('password'), 'email_verified_at' => now()]
        );
        $cashierUser->assignRole('cashier');

        $managerUser = User::firstOrCreate(
            ['email' => 'manager@example.com'],
            ['name' => 'Bob Manager', 'password' => Hash::make('password'), 'email_verified_at' => now()]
        );
        $managerUser->assignRole('manager');

        $categoryNames = [
            'Electronics' => 'Electronic devices and accessories',
            'Clothing' => 'Apparel and fashion items',
            'Food & Beverage' => 'Food products and drinks',
            'Office Supplies' => 'Stationery and office equipment',
            'Health & Beauty' => 'Health care and beauty products',
        ];

        $categories = [];
        foreach ($categoryNames as $name => $description) {
            $categories[] = Category::firstOrCreate(['name' => $name], ['description' => $description, 'is_active' => true]);
        }

        $supplierData = [
            ['name' => 'TechSupply Corp', 'contact_name' => 'Alice Johnson', 'email' => 'alice@techsupply.com', 'phone' => '+1-555-0101', 'is_active' => true],
            ['name' => 'Global Goods Ltd', 'contact_name' => 'Mark Williams', 'email' => 'mark@globalgoods.com', 'phone' => '+1-555-0202', 'is_active' => true],
            ['name' => 'Fresh Imports Co', 'contact_name' => 'Sarah Chen', 'email' => 'sarah@freshimports.com', 'phone' => '+1-555-0303', 'is_active' => true],
        ];

        $suppliers = [];
        foreach ($supplierData as $data) {
            $suppliers[] = Supplier::firstOrCreate(['email' => $data['email']], $data);
        }

        $productData = [
            ['name' => 'Wireless Headphones', 'sku' => 'ELE-H001', 'cat' => 0, 'cost' => 35.00, 'price' => 79.99, 'stock' => 50],
            ['name' => 'USB-C Hub 7-in-1', 'sku' => 'ELE-H002', 'cat' => 0, 'cost' => 18.00, 'price' => 45.00, 'stock' => 30],
            ['name' => 'Mechanical Keyboard', 'sku' => 'ELE-K001', 'cat' => 0, 'cost' => 55.00, 'price' => 129.99, 'stock' => 3],
            ['name' => 'LED Desk Lamp', 'sku' => 'ELE-L001', 'cat' => 0, 'cost' => 12.00, 'price' => 29.99, 'stock' => 25],
            ['name' => "Men's T-Shirt", 'sku' => 'CLO-T001', 'cat' => 1, 'cost' => 8.00, 'price' => 19.99, 'stock' => 100],
            ['name' => "Women's Sneakers", 'sku' => 'CLO-S001', 'cat' => 1, 'cost' => 22.00, 'price' => 59.99, 'stock' => 40],
            ['name' => 'Denim Jeans', 'sku' => 'CLO-J001', 'cat' => 1, 'cost' => 18.00, 'price' => 49.99, 'stock' => 2],
            ['name' => 'Leather Wallet', 'sku' => 'CLO-W001', 'cat' => 1, 'cost' => 10.00, 'price' => 29.99, 'stock' => 60],
            ['name' => 'Organic Coffee Beans 500g', 'sku' => 'FOB-C001', 'cat' => 2, 'cost' => 7.00, 'price' => 15.99, 'stock' => 80],
            ['name' => 'Green Tea Box 100pcs', 'sku' => 'FOB-T001', 'cat' => 2, 'cost' => 4.00, 'price' => 9.99, 'stock' => 120],
            ['name' => 'Protein Bar 12-Pack', 'sku' => 'FOB-P001', 'cat' => 2, 'cost' => 15.00, 'price' => 29.99, 'stock' => 45],
            ['name' => 'Sparkling Water 24-Pack', 'sku' => 'FOB-W001', 'cat' => 2, 'cost' => 8.00, 'price' => 18.99, 'stock' => 0],
            ['name' => 'A4 Paper Ream 500 sheets', 'sku' => 'OFF-P001', 'cat' => 3, 'cost' => 4.00, 'price' => 9.99, 'stock' => 200],
            ['name' => 'Ballpoint Pen 10-Pack', 'sku' => 'OFF-B001', 'cat' => 3, 'cost' => 2.00, 'price' => 5.99, 'stock' => 150],
            ['name' => 'Stapler Heavy Duty', 'sku' => 'OFF-S001', 'cat' => 3, 'cost' => 8.00, 'price' => 19.99, 'stock' => 20],
            ['name' => 'Notebook Hardcover', 'sku' => 'OFF-N001', 'cat' => 3, 'cost' => 3.50, 'price' => 8.99, 'stock' => 75],
            ['name' => 'Face Moisturizer SPF50', 'sku' => 'HLT-M001', 'cat' => 4, 'cost' => 12.00, 'price' => 28.99, 'stock' => 35],
            ['name' => 'Vitamin C Tablets 60pcs', 'sku' => 'HLT-V001', 'cat' => 4, 'cost' => 8.00, 'price' => 19.99, 'stock' => 60],
            ['name' => 'Hand Sanitizer 500ml', 'sku' => 'HLT-S001', 'cat' => 4, 'cost' => 3.00, 'price' => 7.99, 'stock' => 4],
            ['name' => 'Electric Toothbrush', 'sku' => 'HLT-T001', 'cat' => 4, 'cost' => 18.00, 'price' => 49.99, 'stock' => 15],
        ];

        $products = [];
        foreach ($productData as $data) {
            $products[] = Product::firstOrCreate(
                ['sku' => $data['sku']],
                [
                    'category_id' => $categories[$data['cat']]->id,
                    'supplier_id' => $suppliers[array_rand($suppliers)]->id,
                    'name' => $data['name'],
                    'cost_price' => $data['cost'],
                    'selling_price' => $data['price'],
                    'stock_quantity' => $data['stock'],
                    'minimum_stock' => 5,
                    'unit' => 'pcs',
                    'is_active' => true,
                ]
            );
        }

        // Draft purchase order
        PurchaseOrder::firstOrCreate(
            ['invoice_number' => 'PO-20260301-0001'],
            [
                'supplier_id' => $suppliers[0]->id,
                'status' => PurchaseOrderStatus::Received,
                'ordered_at' => now()->subDays(10),
                'received_at' => now()->subDays(5),
                'total_amount' => 350.00,
                'user_id' => $admin->id,
            ]
        );

        PurchaseOrder::firstOrCreate(
            ['invoice_number' => 'PO-20260301-0002'],
            [
                'supplier_id' => $suppliers[1]->id,
                'status' => PurchaseOrderStatus::Draft,
                'total_amount' => 0,
                'user_id' => $admin->id,
            ]
        );

        PurchaseOrder::firstOrCreate(
            ['invoice_number' => 'PO-20260301-0003'],
            [
                'supplier_id' => $suppliers[2]->id,
                'status' => PurchaseOrderStatus::Ordered,
                'ordered_at' => now()->subDays(2),
                'total_amount' => 180.00,
                'user_id' => $managerUser->id,
            ]
        );

        $paymentMethods = PaymentMethod::cases();

        for ($i = 1; $i <= 10; $i++) {
            $invoiceNumber = 'INV-20260301-'.str_pad($i, 4, '0', STR_PAD_LEFT);

            if (Sale::where('invoice_number', $invoiceNumber)->exists()) {
                continue;
            }

            $saleProductIndexes = (array) array_rand($products, rand(1, 3));
            $total = 0;
            $items = [];

            foreach ($saleProductIndexes as $idx) {
                $qty = rand(1, 3);
                $price = (float) $products[$idx]->selling_price;
                $lineTotal = $qty * $price;
                $total += $lineTotal;
                $items[] = [
                    'product_id' => $products[$idx]->id,
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'discount_amount' => 0,
                    'total_price' => $lineTotal,
                ];
            }

            $sale = Sale::create([
                'invoice_number' => $invoiceNumber,
                'status' => SaleStatus::Completed,
                'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                'payment_status' => PaymentStatus::Paid,
                'amount_tendered' => $total,
                'discount_amount' => 0,
                'total_amount' => $total,
                'user_id' => $cashierUser->id,
                'sold_at' => now()->subDays(rand(0, 30)),
            ]);

            foreach ($items as $item) {
                $sale->items()->create($item);
            }
        }
    }
}
