<x-layout>
    <h1 class="text-3xl font-bold background-blue-200 p-4 rounded-lg">
        All Books
    </h1>
    <ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 p-3">
        @can('isAdmin')
        <li class="ml-5 text-3x">
            <a href="Books/create" class="text-blue-600 hover:underline">
                <div class="max-w-sm bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700 w-2/3 mx-auto hover:brightness-90">
                    <a href="Books/create">
                        <svg xmlns="http://www.w3.org/2000/svg" class="bg-gray" viewBox="0 0 640 640"><!--!Font Awesome Free v7.0.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M352 128C352 110.3 337.7 96 320 96C302.3 96 288 110.3 288 128L288 288L128 288C110.3 288 96 302.3 96 320C96 337.7 110.3 352 128 352L288 352L288 512C288 529.7 302.3 544 320 544C337.7 544 352 529.7 352 512L352 352L512 352C529.7 352 544 337.7 544 320C544 302.3 529.7 288 512 288L352 288L352 128z"/></svg>
                    </a>
                    <div class="p-5">
                        <a href="Books/create">
                            <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Add New Book?</h5>
                        </a>
                        
                    </div>
                </div>
            </a>
        </li>
        @endcan
        
        @foreach ($Books as $book )
        <x-book-card :book=$book></x-book-card>
        @endforeach
    </ul>
    <div>
        {{ $Books->links() }}
    </div>
</x-layout>