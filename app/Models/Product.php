<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Favorite;
use App\Models\User;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'price',
        'quantity',
        'color',
        'imageSrc'
    ];

    public function favorite(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function favoritedBy()
    {
         return $this->belongsToMany(User::class, 'favorite_product');
    }

    public function isFavoritedByUser($userId = null)
    {
        $userId = $userId ?: auth()->id();
        return $this->favoritedBy()->where('user_id', $userId)->exists();
    }
}
