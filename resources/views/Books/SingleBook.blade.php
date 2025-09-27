<x-layout>


    <div class="flex justify-center items-center w-full h-screen bg-gray-100">
        <div class="w-3/4 h-3/4 flex">
            <div
                class="flex flex-col rounded-lg bg-white text-surface shadow-lg dark:bg-surface-dark dark:text-white md:flex-row">
                <img
                    class="h-96 w-full rounded-t-lg object-cover md:h-auto md:w-90 md:!rounded-none md:!rounded-s-lg"
                    src="{{ asset($Book->ImgPath) }}"
                    alt="" />
                <div class="flex flex-col justify-start p-6">
                    <h5 class="mb-2 text-xl font-medium">{{ $Book->title }}</h5>
                    <p class="mb-4 text-base">
                    <div class="px-6 py-6 space-y-4 text-gray-800 text-sm">
                        <h2 class="text-xl font-semibold">
                            Some secrets refuse to stay buried.
                        </h2>
                        <p>
                            When <span class="font-medium">[Protagonist’s Name]</span>, a
                            <span class="italic">[profession or role]</span>, stumbles across
                            <span class="font-medium">[mysterious event/clue]</span>, their life shatters overnight.
                            What begins as a chance discovery quickly spirals into a deadly game of lies, betrayal,
                            and impossible choices.
                        </p>
                        <p>
                            Every answer unlocks a darker truth. Every ally hides a dangerous secret.
                            And someone out there will stop at nothing to keep the past hidden—
                            even if it means silencing <span class="font-medium">[Protagonist’s Name]</span> forever.
                        </p>
                        <p>
                            Perfect for fans of <span class="italic">[similar authors/books]</span>,
                            <span class="font-semibold">[Book Title]</span> is a pulse-pounding story of survival,
                            obsession, and the price of uncovering the truth.
                        </p>
                        <p class="font-medium">
                            Dare to turn the first page—once you do, there’s no going back.
                        </p>
                    </div>

                    </p>
                    <p class="text-xs text-surface/75 dark:text-neutral-300">
                        ${{ $Book->price }}
                    </p>
                    @can('hasthisbook',[$Book])
                    <form method="post" action="/MyBooks">
                        @csrf
                        <input type="hidden" name="book_id" value="{{ $Book->id }}">
                        <x-form-error filde="book_id"></x-form-error>
                        <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">
                        <x-form-error filde="user_id"></x-form-error>
                        <input type="hidden" name="name" value="{{ $Book->title }}">
                        <x-form-error filde="name"></x-form-error>
                        <x-button type="button">Borrow This Book</x-button>
                    </form>
                    @endcan
                    
                </div>
            </div>
        </div>
        @can('isAdmin')
            <div class="flex flex-col items-center">
            <x-button href="/Books/{{ $Book->id }}/edit" type="a" class="ml-3">Update</x-button>
            <form name="delete-Form" action="/Books/{{ $Book->id }}" method="POST">
                @csrf
                @method('DELETE')
                <x-button class="bg-red-500 hover:bg-red-700 focus:ring-red-800">Delete</x-button>
            </form>
        </div>
        @endcan
        

    </div>
</x-layout>