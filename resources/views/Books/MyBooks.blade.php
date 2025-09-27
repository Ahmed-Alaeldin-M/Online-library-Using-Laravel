<x-layout>
    <h1 class="text-3xl font-bold background-blue-200 p-4 rounded-lg">
        My Books
    </h1>
    <ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 p-3">
        @foreach ($Books as $book )
        <x-book-card :book=$book></x-book-card>
        @endforeach
    </ul>
    
</x-layout>