<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    use HasFactory;

    protected $fillable = [
        'category',
        'title',
        'description',
        'offered_skill',
        'wanted_skill',
        'status',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user that created this listing.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get messages for this listing.
     */
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Scope to search listings by skill or category.
     */
    public function scopeSearch($query, $search)
    {
        if (empty($search)) {
            return $query;
        }

        return $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('offered_skill', 'like', "%{$search}%")
              ->orWhere('wanted_skill', 'like', "%{$search}%")
              ->orWhere('category', 'like', "%{$search}%");
        });
    }

    /**
     * Scope to filter by category.
     */
    public function scopeByCategory($query, $category)
    {
        if (empty($category)) {
            return $query;
        }

        return $query->where('category', $category);
    }

    /**
     * Scope to filter active listings.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
