<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'is_published',
        'user_id',
        'category_id',
    ];

    // Relationship: An article belongs to an Author (User)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship: An article belongs to a Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
