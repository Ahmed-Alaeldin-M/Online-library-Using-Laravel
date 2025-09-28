@props(['book'])        
<li class="ml-5 text-3x">
    <a href="/Books/{{ $book['id'] }}">
        <div class="max-w-sm bg-green-50 border border-green-200 rounded-lg shadow-md dark:bg-green-900 dark:border-green-700 w-2/3 mx-auto hover:brightness-95 transition">
            <a href="/Books/{{ $book['id'] }}">
                <img class="rounded-t-lg w-full h-64 object-cover" src="{{ asset($book->ImgPath) }}" alt="Book cover" />
            </a>
            <div class="p-5">
                <a href="/Books/{{ $book['id'] }}">
                    <h5 class="mb-2 text-xl font-bold tracking-tight text-green-900 dark:text-green-100">
                        {{ $book["title"] }} <span class="font-medium">: {{ $book["author"] }}</span>
                    </h5>
                </a>
                <a href="/Books/{{ $book['id'] }}" 
                   class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 focus:ring-4 focus:outline-none focus:ring-green-300 dark:bg-green-700 dark:hover:bg-green-800 dark:focus:ring-green-900">
                    Read more
                    <svg class="rtl:rotate-180 w-3.5 h-3.5 ms-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9" />
                    </svg>
                </a>
            </div>
        </div>
    </a>
</li>
