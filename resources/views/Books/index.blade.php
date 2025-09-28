<x-layout>
    <!-- Page Background -->
    <div class="min-h-screen bg-gradient-to-br from-green-50 via-white to-green-100 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">

        <!-- Page Header with Search -->
        <div class="max-w-7xl mx-auto px-6 py-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 
                        bg-green-100 dark:bg-gray-700 px-6 py-4 rounded-lg shadow-md">
                
                <!-- Title -->
                <h1 class="text-3xl font-bold text-green-800 dark:text-green-300">
                    📚 All Books
                </h1>

                <!-- Search Bar -->
                <form method="GET" action="/search" class="w-full md:w-1/3">
                    <div class="relative">
                        <input 
                            type="text" 
                            name="search" 
                            placeholder="Search books..." 
                            value="{{ request('search') }}"
                            class="w-full rounded-lg border border-gray-300 bg-white dark:bg-gray-800 dark:text-white px-4 py-2 pr-10 shadow-sm focus:border-green-500 focus:ring-green-500"
                        />
                        <button type="submit" class="absolute right-2 top-2 text-green-600 hover:text-green-800">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z" />
                            </svg>
                        </button>
                    </div>
                </form>

            </div>
        </div>

        <!-- Books Grid -->
        <div class="max-w-7xl mx-auto px-6 pb-10">
            <ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <!-- Add New Book (Admin Only) -->
                @can('isAdmin')
                <li>
                    <a href="Books/create" class="block">
                        <div class="max-w-sm bg-white border border-gray-200 rounded-lg shadow-md dark:bg-gray-800 dark:border-gray-700 hover:brightness-95 transition duration-200">
                            <div class="flex flex-col items-center justify-center h-48">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-green-600" fill="currentColor" viewBox="0 0 640 640">
                                    <path d="M352 128C352 110.3 337.7 96 320 96C302.3 96 288 110.3 288 128L288 288L128 288C110.3 288 96 302.3 96 320C96 337.7 110.3 352 128 352L288 352L288 512C288 529.7 302.3 544 320 544C337.7 544 352 529.7 352 512L352 352L512 352C529.7 352 544 337.7 544 320C544 302.3 529.7 288 512 288L352 288L352 128z"/>
                                </svg>
                                <h5 class="mt-4 text-xl font-semibold text-gray-900 dark:text-white">Add New Book</h5>
                            </div>
                        </div>
                    </a>
                </li>
                @endcan

                <!-- All Books -->
                @foreach ($Books as $book)
                    <x-book-card :book="$book" />
                @endforeach
            </ul>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $Books->links() }}
            </div>
        </div>
    </div>
</x-layout>
