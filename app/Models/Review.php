<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'product_id', 'rating', 'comment'];

    // A review belongs to a user (reviewer)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // A review belongs to a product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}