<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inventory extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'sku',
        'description',
        'price',
        'quantity',
        'category',
        'status',
        'cost',
        'expiry_date',  // Removed 'supplier' from here
        'location',
        'reorder_level',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'price' => 'decimal:2',
        'cost' => 'decimal:2',
        'expiry_date' => 'date',
        'quantity' => 'integer',
        'reorder_level' => 'integer',
    ];

    /**
     * Determine the status based on quantity.
     */
    public function updateStatus(): void
    {
        if ($this->quantity <= 0) {
            $this->status = 'out_of_stock';
        } elseif ($this->quantity <= $this->reorder_level) {
            $this->status = 'low_stock';
        } else {
            $this->status = 'in_stock';
        }
        
        $this->save();
    }

    /**
     * Get status badge class.
     */
    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'in_stock' => 'badge-in-stock',
            'low_stock' => 'badge-low-stock',
            'out_of_stock' => 'badge-out-of-stock',
            default => 'badge-secondary',
        };
    }

    /**
     * Get formatted price.
     */
    public function getFormattedPriceAttribute(): string
    {
        return '₱' . number_format($this->price, 2);
    }

    /**
     * Get total value.
     */
    public function getTotalValueAttribute(): string
    {
        $value = $this->price * $this->quantity;
        return '₱' . number_format($value, 2);
    }

    /**
     * Check if item needs reorder.
     */
    public function getNeedsReorderAttribute(): bool
    {
        return $this->quantity <= $this->reorder_level && $this->quantity > 0;
    }
}