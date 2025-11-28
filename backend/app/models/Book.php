<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'author', 'isbn', 'category', 'total_copies', 'available_copies'];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
