<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class registerController extends Controller
{
    public function create(){
        return view('auth.regsiterpage');
    }
    public function store(Request $request){
        $validated = $request->validate([
    'name' => ['required', 'string', 'max:255'],
    'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
    'password' => ['required', 'string', 'min:8', 'confirmed'],
]);
    $validated["isAdmin"]= false;
    $user = User::create($validated);
    Auth::login($user);
    return redirect('/Books');
    }
    public function destroy(){
        Auth::logout();
        return redirect('/Books');
    }
}
