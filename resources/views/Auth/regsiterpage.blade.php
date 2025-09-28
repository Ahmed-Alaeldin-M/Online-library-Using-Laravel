<x-layout>
  <h1 class="text-3xl font-bold bg-green-200 text-green-900 p-4 rounded-lg shadow-sm flex items-center gap-2">
    <!-- Book/plus icon -->
    <svg class="w-7 h-7 text-green-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
    </svg>
    Register
  </h1>

  <div class="flex justify-center items-center w-full h-screen bg-gradient-to-br from-green-50 to-green-100 dark:from-gray-900 dark:to-gray-800">
    <div class="flex flex-col w-full max-w-3xl rounded-xl bg-white text-gray-800 shadow-lg 
                dark:bg-gray-900 dark:text-white md:flex-row mx-auto p-6 border border-green-100">
      <form class="w-full space-y-6" method="POST" action="/register" enctype="multipart/form-data">
        @csrf

        <!-- Name -->
        <x-form-inputfilde>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-green-600 pointer-events-none">
              <!-- User Icon -->
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A9 9 0 1118.88 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
              </svg>
            </span>
            <x-form-input type="text" name="name" id="name" class="pl-10"/>
            <x-form-label for="name">Name</x-form-label>
          </div>
        </x-form-inputfilde>
        <x-form-error filde="name"></x-form-error>

        <!-- Email -->
        <x-form-inputfilde>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-green-600 pointer-events-none">
              <!-- Email Icon -->
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="2" y="4" width="20" height="16" rx="2" ry="2"/>
                <path d="M22 6L12 13 2 6"/>
              </svg>
            </span>
            <x-form-input type="email" name="email" id="email" class="pl-10"/>
            <x-form-label for="email">Email</x-form-label>
          </div>
        </x-form-inputfilde>
        <x-form-error filde="email"></x-form-error>

        <!-- Password -->
        <x-form-inputfilde>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-green-600 pointer-events-none">
              <!-- Lock Icon -->
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="11" width="18" height="10" rx="2" ry="2"/>
                <path d="M7 11V7a5 5 0 0110 0v4"/>
              </svg>
            </span>
            <x-form-input type="password" name="password" id="password" class="pl-10"/>
            <x-form-label for="password">Password</x-form-label>
          </div>
        </x-form-inputfilde>
        <x-form-error filde="password"></x-form-error>

        <!-- Confirm Password -->
        <x-form-inputfilde>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-green-600 pointer-events-none">
              <!-- Lock Icon -->
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="11" width="18" height="10" rx="2" ry="2"/>
                <path d="M7 11V7a5 5 0 0110 0v4"/>
              </svg>
            </span>
            <x-form-input type="password" name="password_confirmation" id="password_confirmation" class="pl-10"/>
            <x-form-label for="password_confirmation">Confirm Password</x-form-label>
          </div>
        </x-form-inputfilde>
        <x-form-error filde="password_confirmation"></x-form-error>

        <!-- Submit -->
        <x-button type="button" class="w-full justify-center">
          <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/>
          </svg>
          Register
        </x-button>

        <!-- helpers -->
        <div class="flex justify-between text-sm text-green-700">
          <a href="/login" class="hover:underline">Already have an account?</a>
        </div>
      </form>
    </div>
  </div>
</x-layout>
