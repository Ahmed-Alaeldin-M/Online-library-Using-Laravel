<x-layout>
  <h1 class="text-3xl font-bold background-blue-200 p-4 rounded-lg">
    Resgister
  </h1>
  <div class="flex justify-center items-center w-full h-screen bg-gray-100">

    <!-- flex flex-col rounded-lg bg-gray-100 text-surface shadow-lg dark:bg-surface-dark dark:text-white md:flex-row -->
    <div class="flex flex-col w-full max-w-3xl rounded-lg bg-white text-surface shadow-lg dark:bg-surface-dark dark:text-white md:flex-row mx-auto p-6">
      <form class="w-full" method="POST" action="/register" enctype="multipart/form-data">
        @csrf
        <x-form-inputfilde>
          <x-form-input type="name" name="name" id="name"></x-form-input>
          <x-form-label for="name">Name</x-form-label>
        </x-form-inputfilde>
        <x-form-error filde="name"></x-form-error>
        <x-form-inputfilde>
          <x-form-input type="email" name="email" id="email" value=""></x-form-input>
          <x-form-label for="email">Email</x-form-label>
        </x-form-inputfilde>
        <x-form-error filde="email"></x-form-error>

        <x-form-inputfilde>
          <x-form-input type="password" name="password" id="password" value=""></x-form-input>
          <x-form-label for="password">password</x-form-label>
        </x-form-inputfilde>
        <x-form-error filde="password"></x-form-error>
        <x-form-inputfilde>
          <x-form-input type="password" name="password_confirmation" id="password_confirmation" value=""></x-form-input>
          <x-form-label for="password_confirmation">Confirm Password</x-form-label>
        </x-form-inputfilde>
        <x-form-error filde="password_confirmation"></x-form-error>
        <x-button type="button">Sumbit</x-button>
      </form>

    </div>

  </div>

</x-layout>