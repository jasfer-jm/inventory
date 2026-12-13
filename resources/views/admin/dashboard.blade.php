<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Admin Dashboard</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="p-6 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                    <div class="text-sm text-gray-500">Registered users</div>
                    <div class="text-3xl font-bold text-gray-800 dark:text-gray-200">{{ $userCount }}</div>
                </div>
                <div class="p-6 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                    <div class="text-sm text-gray-500">Inventory items</div>
                    <div class="text-3xl font-bold text-gray-800 dark:text-gray-200">{{ $itemCount }}</div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg overflow-x-auto">
                <h3 class="px-4 pt-4 font-semibold text-gray-800 dark:text-gray-200">Users</h3>
                <table class="min-w-full text-sm text-left text-gray-700 dark:text-gray-300 mt-2">
                    <thead class="bg-gray-50 dark:bg-gray-700 text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Role</th>
                            <th class="px-4 py-3">Items</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr class="border-t border-gray-200 dark:border-gray-700">
                                <td class="px-4 py-2">{{ $user->id }}</td>
                                <td class="px-4 py-2">{{ $user->name }}</td>
                                <td class="px-4 py-2">{{ $user->email }}</td>
                                <td class="px-4 py-2">{{ $user->role }}</td>
                                <td class="px-4 py-2">{{ $user->items_count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-4">
                <h3 class="font-semibold text-gray-800 dark:text-gray-200">Security log (today, latest 50)</h3>
                <p class="text-xs text-gray-500 mb-2">Source: storage/logs/security-{{ now()->format('Y-m-d') }}.log</p>
                <pre class="text-xs bg-gray-900 text-green-300 p-3 rounded-md overflow-x-auto max-h-96">@forelse ($logLines as $line){{ $line }}
@empty No suspicious activity logged today.
@endforelse</pre>
            </div>
        </div>
    </div>
</x-app-layout>
