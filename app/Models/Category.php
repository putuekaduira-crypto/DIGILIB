<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name', 'code', 'slug', 'kelompok',
        'ddc_code', 'ddc_label', 'description', 'icon', 'status',
    ];

    public function books()
    {
        return $this->hasMany(Book::class);
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }
}
