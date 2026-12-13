@php $item = $item ?? null; @endphp

<div class="space-y-4">
    <div>
        <x-input-label for="name" value="Item name" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" maxlength="100"
                      :value="old('name', $item->name ?? '')" required />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <x-input-label for="category" value="Category" />
            <x-text-input id="category" name="category" type="text" class="mt-1 block w-full" maxlength="50"
                          :value="old('category', $item->category ?? '')" required />
            <x-input-error :messages="$errors->get('category')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="quantity" value="Quantity" />
            <x-text-input id="quantity" name="quantity" type="number" min="0" max="100000" class="mt-1 block w-full"
                          :value="old('quantity', $item->quantity ?? 1)" required />
            <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <x-input-label for="location" value="Location" />
            <x-text-input id="location" name="location" type="text" class="mt-1 block w-full" maxlength="100"
                          :value="old('location', $item->location ?? '')" />
            <x-input-error :messages="$errors->get('location')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="status" value="Status" />
            <select id="status" name="status" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                @foreach (\App\Models\Item::STATUSES as $status)
                    <option value="{{ $status }}" @selected(old('status', $item->status ?? 'available') === $status)>
                        {{ ucwords(str_replace('_', ' ', $status)) }}
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('status')" class="mt-2" />
        </div>
    </div>

    <div>
        <x-input-label for="description" value="Description" />
        <textarea id="description" name="description" rows="4" maxlength="1000"
                  class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">{{ old('description', $item->description ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    {{-- File upload (attack surface #2) --}}
    <div>
        <x-input-label for="attachment" value="Attachment (JPG, PNG or PDF, max 2 MB)" />
        <input id="attachment" name="attachment" type="file" accept=".jpg,.jpeg,.png,.pdf"
               class="mt-1 block w-full text-sm text-gray-700 dark:text-gray-300">
        <x-input-error :messages="$errors->get('attachment')" class="mt-2" />

        @if ($item && $item->attachment_path)
            <label class="mt-2 inline-flex items-center text-sm text-gray-600 dark:text-gray-400">
                <input type="checkbox" name="remove_attachment" value="1" class="rounded border-gray-300 mr-2">
                Remove current file ({{ $item->attachment_name }})
            </label>
        @endif
    </div>
</div>
