<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Edit Item</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('items.update', $item) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('items._form', ['item' => $item])

                    <div class="mt-6 flex items-center gap-4">
                        <x-primary-button>Update</x-primary-button>
                        <a href="{{ route('items.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:underline">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
