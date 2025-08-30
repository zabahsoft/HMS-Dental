
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Users') }}
    </h2>
</x-slot>

<div class="p-6">
    <!-- Top Bar: Search + Add User -->
    <div class="flex items-center justify-between mb-4">
        <input type="text" wire:model.debounce.300ms="search" placeholder="Search name, email, etc"
            class="px-4 py-2 w-64 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />

        <a href="{{ route('users.create') }}"
           class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg shadow hover:bg-blue-700 transition">
            + Add User
        </a>
    </div>

    <!-- Users Table -->
    <div class="overflow-auto rounded-lg shadow-sm border bg-white">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-medium">Profile</th>
                    <th class="px-4 py-3 text-left text-sm font-medium">Name</th>
                    <th class="px-4 py-3 text-left text-sm font-medium">Email</th>
                    <th class="px-4 py-3 text-left text-sm font-medium">Phone</th>
                    <th class="px-4 py-3 text-left text-sm font-medium">Address</th>
                    <th class="px-4 py-3 text-left text-sm font-medium">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($users as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <img src="{{ asset('storage/' . $user->profile_image) ?? 'https://via.placeholder.com/40' }}"
                                 class="w-10 h-10 rounded-full object-cover">
                        </td>
                        <td class="px-4 py-3 text-gray-700">
                            {{ $user->name }} {{ $user->last_name }}
                        </td>
                        <td class="px-4 py-3 text-gray-700">
                            {{ $user->email }}
                        </td>
                        <td class="px-4 py-3 text-gray-700">
                            {{ $user->phone }}
                        </td>
                        <td class="px-4 py-3 text-gray-700">
                            {{ $user->address }}
                        </td>
                        <td class="px-4 py-3 flex gap-2">
                            <a href="{{ route('users.edit', $user->id) }}"
                               class="text-blue-600 hover:underline">Edit</a>
                            <button wire:click="confirmDelete({{ $user->id }})"
                                    class="text-red-600 hover:underline">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-gray-500 py-4">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>
