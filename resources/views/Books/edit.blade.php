<x-layout>
  <h1 class="text-3xl font-bold background-blue-200 p-4 rounded-lg">
    Edit a Book
  </h1>
  <div class="flex justify-center items-center w-full h-screen bg-gray-100">


    <div class="flex flex-col w-full max-w-3xl rounded-lg bg-white text-surface shadow-lg dark:bg-surface-dark dark:text-white md:flex-row mx-auto p-6">
      <form class="w-full" method="POST" action="/Books/{{ $book->id }}" enctype="multipart/form-data">
        @method('PATCH')
        @csrf
        <x-form-inputfilde>
          <x-form-input type="title" name="title" id="title" required value="{{ $book->title}}"></x-form-input>
          <x-form-label for="title">Book Title</x-form-label>
        </x-form-inputfilde>
        <x-form-error filde="title"></x-form-error>

        <x-form-inputfilde>
          <x-form-input type="author" name="author" id="author" required value="{{ $book->author}}"></x-form-input>
          <x-form-label for="author">Author Name</x-form-label>
        </x-form-inputfilde>
        <x-form-error filde="author"></x-form-error>
        <x-form-inputfilde>
          <x-form-input type="date" name="publication_year" id="publication_year" required value="{{ $book->publication_year}}"></x-form-input>
          <x-form-label for="publication_year">publication Date</x-form-label>
        </x-form-inputfilde>
        <x-form-error filde="publication_year"></x-form-error>
        <x-form-inputfilde>
          <x-form-input type="number" name="price" id="price" value="{{ $book->price}}" required></x-form-input>
          <x-form-label for="price">Book price</x-form-label>
        </x-form-inputfilde>
        <x-form-error filde="price"></x-form-error>
        <x-form-inputfilde>
          <x-form-input type="file" name="ImgPath" id="ImgPath"></x-form-input>
          <x-form-label for="ImgPath">Upload The Book Cover</x-form-label>
        </x-form-inputfilde>
        <x-form-error filde="ImgPath"></x-form-error>
        <!-- <button type="submit" class="text-white mt-3 bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Submit</button> -->
        <x-button type="button">Sumbit</x-button>
      </form>

    </div>

  </div>





</x-layout>