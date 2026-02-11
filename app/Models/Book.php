<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{ // app/Models/Book.php
    protected $fillable = [
        'title',
        'author',
        'category',
        'description',
        'available_copies',
        'isbn',
        'total_copies'
    ];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }
}
