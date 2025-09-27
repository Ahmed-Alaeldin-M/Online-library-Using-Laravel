<?php

namespace App\Providers;
use App\Models\Book;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
       Gate::define('isAdmin',function($user){
        return $user->isAdmin;
       });
       Gate::define('hasthisbook',function($user,Book $book){
        
            return !$user->borrowedBooks()->where('book_id', $book->id)->exists();
       });
    }
}
