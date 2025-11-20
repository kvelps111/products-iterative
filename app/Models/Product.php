<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

class Product extends Model
{
    use HasFactory;

    public function tags()
{
    return $this->belongsToMany(Tag::class);
}

    protected $fillable = [
        'name',
        'quantity',
        'description',
        'expiration_date',
        'status',
    ];

    protected $casts = [
        'expiration_date' => 'date',
    ];

    /**
     * Increase product quantity
     */
    public function increaseQuantity(int $amount): void
    {
        if ($amount < 1) {
            throw new InvalidArgumentException("Increase amount must be positive.");
        }

        $this->quantity += $amount;
        $this->save();
    }

    /**
     * Decrease product quantity
     */
    public function decreaseQuantity(int $amount): void
    {
        if ($amount < 1) {
            throw new InvalidArgumentException("Decrease amount must be positive.");
        }

        if ($amount > $this->quantity) {
            throw new InvalidArgumentException("Cannot decrease more than available quantity.");
        }

        $this->quantity -= $amount;
        $this->save();
    }

    /**
     * Set product quantity directly
     */
    
}
