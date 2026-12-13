<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ Auth::user()->isAdmin() ? 'All Inventory Items' : 'My Inventory Items' }}
                </h2>
                <p class="text-sm text-gray-500">{{ $items->total() }} {{ \Illuminate\Support\Str::plural('record', $items->total()) }} found</p>
            </div>
            <a href="{{ route('items.create') }}"
               class="inline-flex items-center px-4 py-2 border border-transparent font-semibold text-xs uppercase tracking-widest">
                + Add Item
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

            @if (session('status'))
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ session('status') }}</div>
            @endif

            {{-- Search / filter bar (attack surface #1) --}}
            <form method="GET" action="{{ route('items.index') }}" class="flex flex-wrap gap-2">
                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="100"
                       placeholder="Search name, category or location"
                       class="flex-1 min-w-[200px] border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm">

                <select name="status" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm">
                    <option value="">All statuses</option>
                    @foreach (\App\Models\Item::STATUSES as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>
                            {{ ucwords(str_replace('_', ' ', $status)) }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="px-5 py-2 bg-indigo-600 rounded-full">Search</button>
                <a href="{{ route('items.index') }}" class="px-5 py-2 bg-gray-200 text-gray-800 rounded-full hover:bg-gray-300">Reset</a>
            </form>

            @error('q')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            @error('status')<p class="text-sm text-red-600">{{ $message }}</p>@enderror

            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm text-left text-gray-700">
                    <thead class="bg-gray-50 text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Category</th>
                            <th class="px-4 py-3">Qty</th>
                            <th class="px-4 py-3">Location</th>
                            <th class="px-4 py-3">Status</th>
                            @if (Auth::user()->isAdmin())
                                <th class="px-4 py-3">Owner</th>
                            @endif
                            <th class="px-4 py-3">File</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $item)
                            <tr class="border-t border-gray-200">
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $item->name }}</td>
                                <td class="px-4 py-3">{{ $item->category }}</td>
                                <td class="px-4 py-3">{{ $item->quantity }}</td>
                                <td class="px-4 py-3">{{ $item->location ?: '—' }}</td>
                                <td class="px-4 py-3">
                                    <span class="badge badge-{{ $item->status }}">{{ ucwords(str_replace('_', ' ', $item->status)) }}</span>
                                </td>
                                @if (Auth::user()->isAdmin())
                                    <td class="px-4 py-3">{{ $item->user->name ?? '—' }}</td>
                                @endif
                                <td class="px-4 py-3">
                                    @if ($item->attachment_path)
                                        <a class="text-indigo-600 hover:underline" href="{{ route('items.attachment', $item) }}">Download</a>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a class="text-indigo-600 hover:underline" href="{{ route('items.show', $item) }}">View</a>
                                    <a class="ml-3 text-yellow-600 hover:underline" href="{{ route('items.edit', $item) }}">Edit</a>
                                    <form method="POST" action="{{ route('items.destroy', $item) }}" class="inline"
                                          onsubmit="return confirm('Delete this item?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ml-3 text-red-600 hover:underline">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-10 text-center text-gray-500">No items found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $items->links() }}</div>
        </div>
    </div>
</x-app-layout>
