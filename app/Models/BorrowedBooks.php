<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BorrowedBooks extends Model
{
    /** @use HasFactory<\Database\Factories\BorrowedBooksFactory> */
    use HasFactory;
    protected $fillable = [
        "book_id",
        "user_id",
        'name'
    ];
    public function user(){
        return $this->belongsTo(User::class);
    }
}
