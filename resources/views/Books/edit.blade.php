<x-layout>
  <h1 class="text-3xl font-bold bg-green-200 text-green-900 p-4 rounded-lg shadow-sm flex items-center gap-2">
    <!-- Edit Icon -->
    <svg class="w-7 h-7 text-green-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
      <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 11l6-6 3.536 3.536L12.536 14.5H9v-3.5z" />
      <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V7a2 2 0 012-2h7" />
    </svg>
    Edit Book
  </h1>

  <div class="flex justify-center items-center w-full min-h-screen bg-gradient-to-br from-green-50 to-green-100 dark:from-gray-900 dark:to-gray-800 py-12">
    <div class="flex flex-col w-full max-w-3xl rounded-xl bg-white text-gray-800 shadow-lg dark:bg-gray-900 dark:text-white mx-auto p-6 border border-green-100">
      <form class="w-full space-y-6" method="POST" action="/Books/{{ $book->id }}" enctype="multipart/form-data">
        @method('PATCH')
        @csrf

        <!-- Title -->
        <div class="relative z-0 w-full mb-5 group">
          <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-green-600 pointer-events-none">
            <!-- Book icon -->
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v13M3 6.75A2.25 2.25 0 015.25 4.5h13.5A2.25 2.25 0 0121 6.75v10.5A2.25 2.25 0 0118.75 19.5H5.25A2.25 2.25 0 013 17.25V6.75z" />
            </svg>
          </span>
          <x-form-input type="text" name="title" id="title" value="{{ $book->title }}" class="pl-10" required />
          <x-form-label for="title">Book Title</x-form-label>
        </div>
        <x-form-error filde="title" />

        <!-- Author -->
        <div class="relative z-0 w-full mb-5 group">
          <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-green-600 pointer-events-none">
            <!-- User icon -->
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 20.25a7.5 7.5 0 0115 0" />
            </svg>
          </span>
          <x-form-input type="text" name="author" id="author" value="{{ $book->author }}" class="pl-10" required />
          <x-form-label for="author">Author Name</x-form-label>
        </div>
        <x-form-error filde="author" />

        <!-- Publication Date -->
        <div class="relative z-0 w-full mb-5 group">
    <!-- Make the icon clickable -->
    <button type="button"
        onclick="document.getElementById('publication_year').showPicker()"
        class="absolute inset-y-0 left-0 flex items-center pl-3 text-green-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
            viewBox="0 0 24 24" aria-hidden="true">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"
                stroke-linecap="round" stroke-linejoin="round"></rect>
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M16 2v4M8 2v4M3 10h18" />
        </svg>
    </button>

    <x-form-input type="date" name="publication_year" id="publication_year"
        class="pl-10" value="{{ $book->publication_year }}" required />

    <x-form-label for="publication_year"></x-form-label>
</div>

<style>
/* Hide default date icon */
input[type="date"]::-webkit-calendar-picker-indicator {
    display: none;
    -webkit-appearance: none;
}

input[type="date"] {
    -moz-appearance: textfield;
    cursor: pointer;
}
</style>
        <x-form-error filde="publication_year" />

        <!-- Price -->
        <div class="relative z-0 w-full mb-5 group">
          <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-green-600 pointer-events-none">
            <!-- Tag / price icon -->
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2.59 12.59a2 2 0 010-2.83L9.76 2.76a2 2 0 012.83 0l7.17 7.17a2 2 0 010 2.83z" />
              <circle cx="8.5" cy="8.5" r="1.25" />
            </svg>
          </span>
          <x-form-input type="number" name="price" id="price" value="{{ $book->price }}" class="pl-10" step="0.01" required />
          <x-form-label for="price">Book Price</x-form-label>
        </div>
        <x-form-error filde="price" />

        <!-- Image Upload -->
        <div class="relative z-0 w-full mb-5 group">
          <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-green-600 pointer-events-none">
            <!-- Image icon -->
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4-4 4 4 4-4 4 4M4 6h16v12H4z" />
            </svg>
          </span>
          <input type="file" name="ImgPath" id="ImgPath" class="block w-full pl-10 text-xl text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 
                dark:text-gray-400 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 focus:outline-none" />
          
        </div>
        <x-form-error filde="ImgPath" />

        <!-- Submit -->
        <x-button type="button" class="w-full justify-center">
          <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7" />
          </svg>
          Update Book
        </x-button>
      </form>
    </div>
  </div>
</x-layout>
