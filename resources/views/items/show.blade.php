<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Item Details</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ session('status') }}</div>
            @endif

            <div class="p-6 bg-white dark:bg-gray-800 shadow sm:rounded-lg text-gray-800 dark:text-gray-200">
                <h3 class="text-2xl font-bold mb-4">{{ $item->name }}</h3>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-gray-500">Category</dt><dd>{{ $item->category }}</dd></div>
                    <div><dt class="text-gray-500">Quantity</dt><dd>{{ $item->quantity }}</dd></div>
                    <div><dt class="text-gray-500">Location</dt><dd>{{ $item->location ?: '—' }}</dd></div>
                    <div><dt class="text-gray-500">Status</dt><dd>{{ ucwords(str_replace('_', ' ', $item->status)) }}</dd></div>
                    <div><dt class="text-gray-500">Owner</dt><dd>{{ $item->user->name ?? '—' }}</dd></div>
                    <div><dt class="text-gray-500">Last updated</dt><dd>{{ $item->updated_at->format('M d, Y h:i A') }}</dd></div>
                </dl>

                <div class="mt-4">
                    <div class="text-gray-500 text-sm">Description</div>
                    <p class="whitespace-pre-line">{{ $item->description ?: '—' }}</p>
                </div>

                @if ($item->attachment_path)
                    <div class="mt-4">
                        <div class="text-gray-500 text-sm">Attachment</div>
                        <a class="text-indigo-600 hover:underline" href="{{ route('items.attachment', $item) }}">
                            Download {{ $item->attachment_name }}
                        </a>
                    </div>
                @endif

                <div class="mt-6 flex items-center gap-4">
                    <a href="{{ route('items.edit', $item) }}" class="px-4 py-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-400">Edit</a>
                    <form method="POST" action="{{ route('items.destroy', $item) }}" onsubmit="return confirm('Delete this item?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-500">Delete</button>
                    </form>
                    <a href="{{ route('items.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:underline">Back to list</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
