<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'book_id', 
        'borrowed_at', 
        'due_at', 
        'returned_at', 
        'status'
    ];

    // Relasi ke User (Siapa yang meminjam)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Book (Buku apa yang dipinjam)
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
