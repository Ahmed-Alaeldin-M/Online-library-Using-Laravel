<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class loginController extends Controller
{
    public function create(){
        return view('Auth.loginPage');
    }
    public function store(Request $request ){
        $validated = $request->validate([
    'email' => ['required', 'email'],
    'password' => ['required'],
]);
    if(! Auth::attempt($validated)){
        throw ValidationException::withMessages([
            "email"=>"Wrong Email"
        ]);
    }
    $request->session()->regenerate();
    return redirect('/Books');
    }
}
