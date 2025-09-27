<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    /** @use HasFactory<\Database\Factories\BookFactory> */
    use HasFactory;
    protected $fillable = [
        "title",
        "author",
        "publication_year",
        "price",
        "ImgPath"
    ];
    public function borrowers()
{
    return $this->belongsToMany(User::class, 'borrowed_books', 'book_id', 'user_id');
}

}
