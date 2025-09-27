<?php

namespace App\Http\Controllers;

use App\Models\BorrowedBooks;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowedBooksController extends Controller
{
    public function index(){
    $user = Auth::user();
    $Books = $user->borrowedBooks;
    return view('Books.MyBooks',
['Books'=>$Books]
);
    }
    public function store(Request $request){
       
        $vaildated = $request->validate([
            'book_id'=>['required'],
            "user_id"=>["required"],
            'name'=>['required']
        ]);
        BorrowedBooks::create($vaildated);
        return redirect('/MyBooks');
    }
}
