<?php

namespace App\Models;

use App\Enums\PurchaseOrderStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class PurchaseOrder extends Model
{
    /** @use HasFactory<\Database\Factories\PurchaseOrderFactory> */
    use HasFactory, LogsActivity;

    protected $fillable = [
        'supplier_id',
        'invoice_number',
        'status',
        'ordered_at',
        'received_at',
        'notes',
        'total_amount',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'status' => PurchaseOrderStatus::class,
            'total_amount' => 'decimal:2',
            'ordered_at' => 'datetime',
            'received_at' => 'datetime',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'total_amount', 'received_at'])
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn (string $eventName) => "Purchase order {$eventName}");
    }

    public function scopeReceived(Builder $query): Builder
    {
        return $query->where('status', PurchaseOrderStatus::Received);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->whereIn('status', [PurchaseOrderStatus::Draft, PurchaseOrderStatus::Ordered]);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }
}
