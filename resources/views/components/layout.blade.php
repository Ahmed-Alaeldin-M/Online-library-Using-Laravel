<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <title>Greenland</title>
</head>

<body>
    <header>
        <!-- Include this script tag or install `@tailwindplus/elements` via npm: -->
        <!-- <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script> -->
        <!-- <nav class="relative bg-gray-800 after:pointer-events-none after:absolute after:inset-x-0 after:bottom-0 after:h-px after:bg-white/10">
            <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
                <div class="relative flex h-16 items-center justify-between">
                    <div class="absolute inset-y-0 left-0 flex items-center sm:hidden">
                        
                        <button type="button" command="--toggle" commandfor="mobile-menu" class="relative inline-flex items-center justify-center rounded-md p-2 text-gray-400 hover:bg-white/5 hover:text-white focus:outline-2 focus:-outline-offset-1 focus:outline-indigo-500">
                            <span class="absolute -inset-0.5"></span>
                            <span class="sr-only">Open main menu</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 in-aria-expanded:hidden">
                                <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 not-in-aria-expanded:hidden">
                                <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                    </div>
                    <div class="flex flex-1 items-center justify-center sm:items-stretch sm:justify-start">
                        <div class="flex shrink-0 items-center">
                            <img src="{{ asset('images/logo.png') }}" alt="Your Company" class="h-8 w-auto" />
                        </div>
                        <div class="hidden sm:ml-6 sm:block">
                            <div class="flex space-x-4">
                                
                                <x-nav-link href="/Books" active="{{ request()->is('Books ') }}">Home</x-nav-link>
                                @auth
                                <x-nav-link href="/MyBooks" active="{{request()->is('Books.MyBooks')}}">My Books</x-nav-link>
                                @endauth
                                <x-nav-link href="/About" active="{{request()->is('/')}}">About</x-nav-link>
                                <x-nav-link type="button">Contact</x-nav-link>
                            </div>
                        </div>
                    </div>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-2 sm:static sm:inset-auto sm:ml-6 sm:pr-0">
                        @guest
                        <x-nav-link href="/register" active="{{ request()->is('register') }}">Register</x-nav-link>

                        <x-nav-link href="/login" active="{{ request()->is('login') }}">Log In</x-nav-link>
                        @endguest

                        @auth
                        <form method="post" action="/logout">
                            @csrf
                            <x-button class="text-red-400" type="button" active="{{ request()->is('logout') }}">
                                Log Out
                            </x-button>
                        </form>

                        @endauth


                    </div>
                </div>
            </div>

            <el-disclosure id="mobile-menu" hidden class="block sm:hidden">
                <div class="space-y-1 px-2 pt-2 pb-3">
                   
                    <a href="#" aria-current="page" class="block rounded-md bg-gray-950/50 px-3 py-2 text-base font-medium text-white">Home</a>
                    <a href="#" class="block rounded-md px-3 py-2 text-base font-medium text-gray-300 hover:bg-white/5 hover:text-white">My Books</a>
                    <a href="#" class="block rounded-md px-3 py-2 text-base font-medium text-gray-300 hover:bg-white/5 hover:text-white">About</a>
                </div>
            </el-disclosure>
        </nav> -->
        <nav class="bg-green-700 text-white shadow-md">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-16">
      
      <!-- Logo -->
      <div class="flex items-center space-x-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 20l-4-2-4 2V4a2 2 0 012-2h8a2 2 0 012 2v16z" />
        </svg>
        <span class="font-serif text-xl font-bold">GreenLand <span class="font-light">Library</span></span>
      </div>

      <!-- Links -->
      <div class="hidden md:flex space-x-8">
        <a href="/Books" class="hover:text-green-300">Home</a>
        <a href="/MyBooks" class="hover:text-green-300">My Books</a>
        @guest
        <a href="/login" class="hover:text-green-300">Login</a>
        <a href="/register" class="hover:text-green-300">Register</a>
        @endguest
        @auth
        <form action="/logout" class="" method="POST">
            @csrf
            <button type="submit" class="hover:text-green-300">LogOut</a>
        </form>
            
        @endauth
      </div>

      <!-- Mobile Menu Button -->
      <div class="md:hidden">
        <button class="focus:outline-none focus:ring-2 focus:ring-green-400">
          <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
      </div>
    </div>
  </div>
</nav>


    </header>
    {{ $slot }}
</body>

</html>