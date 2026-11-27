<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'title', 'slug', 'isbn', 'author', 'publisher', 
        'year', 'format', 'file_size', 'cover_image', 'file_path', 'description', 'content'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
