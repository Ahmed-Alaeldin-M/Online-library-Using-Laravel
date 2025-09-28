<x-layout>
    <div class="max-w-7xl mx-auto px-6 py-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 
                        bg-green-100 dark:bg-gray-700 px-6 py-4 rounded-lg shadow-md">
                
                <!-- Title -->
                <h1 class="text-3xl font-bold text-green-800 dark:text-green-300">
                    📚 My Books
                </h1>
            </div>
        </div>
    <ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 p-3">
        @foreach ($Books as $book )
        <x-book-card :book=$book></x-book-card>
        @endforeach
    </ul>
    
</x-layout>