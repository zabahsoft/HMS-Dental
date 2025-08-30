<x-slot name="header">
    <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
        {{ __('User Management') }}
    </h2>
</x-slot>

<div class="p-6">
    <!-- Tab Navigation -->
    <div class="flex mb-6 border-b border-gray-200 dark:border-gray-700">
        <button wire:click="selectTab('users')"
            class="@if($activeTab === 'users') border-b-2 border-blue-500 text-blue-600 @endif px-4 py-2 text-sm font-medium focus:outline-none">
            Users
        </button>
        <button wire:click="selectTab('roles')"
            class="@if($activeTab === 'roles') border-b-2 border-blue-500 text-blue-600 @endif px-4 py-2 text-sm font-medium focus:outline-none">
            Roles
        </button>



    </div>

    <!-- Users Tab -->
    @if($activeTab === 'users')
    <!-- Top Bar: Search + Add User -->
    <div class="flex items-center justify-between mb-4">
        <div class="relative flex shadow-sm w-72">
            <input type="text" wire:model.debounce.300ms="search" autocomplete="search" placeholder="Search name, email, etc"
                class="relative w-full px-4 py-2 bg-white border border-none rounded-lg outline-none top-1 focus:outline-none focus:ring-2 focus:ring-blue-500" />
            <span class="absolute right-2 top-3">
                <svg class="w-6 h-6 text-gray-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                </svg>
            </span>
        </div>
        <a href="{{ route('users.create') }}"
            class="px-4 py-2 text-sm font-semibold text-white transition bg-blue-600 rounded-lg shadow hover:bg-blue-700">
            + Add User
        </a>
    </div>

    <!-- Users Table -->
    <div class="overflow-auto bg-white border rounded-lg shadow-sm dark:bg-gray-800">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="text-gray-600 bg-gray-50 dark:bg-gray-700 dark:text-gray-300">
                <tr>
                    <th class="px-4 py-3 text-sm font-medium text-left">Profile</th>
                    <th class="px-4 py-3 text-sm font-medium text-left">Name</th>
                    <th class="px-4 py-3 text-sm font-medium text-left">Email</th>
                    <th class="px-4 py-3 text-sm font-medium text-left">Phone</th>
                    <th class="px-4 py-3 text-sm font-medium text-left">Roles</th>
                    <th class="px-4 py-3 text-sm font-medium text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse ($users as $user)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                    <td class="px-4 py-2">
                        <img src="{{ $user->profile_image ? asset('storage/' . $user->profile_image) : 'https://via.placeholder.com/40' }}"
                            class="object-cover w-10 h-10 rounded-full">
                    </td>
                    <td class="px-4 py-3 text-gray-700 dark:text-gray-300">
                        {{ $user->name }} {{ $user->last_name }}
                    </td>
                    <td class="px-4 py-3 text-gray-700 dark:text-gray-300">
                        {{ $user->email }}
                    </td>
                    <td class="px-4 py-3 text-gray-700 dark:text-gray-300">
                        {{ $user->phone }}
                    </td>
                    <td class="px-4 py-3 text-gray-700 dark:text-gray-300">

                        @foreach($user->roles as $role)
                        <span class="px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-800 rounded-full">{{ $role->name }}</span>
                        @endforeach

                    </td>
                    <td class="flex gap-2 px-4 py-3">
                        <a href="{{ route('users.edit', $user->id) }}"
                            class="text-blue-600">
                            <svg class="w-6 h-6 text-blue-700" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" d="M11.32 6.176H5c-1.105 0-2 .949-2 2.118v10.588C3 20.052 3.895 21 5 21h11c1.105 0 2-.948 2-2.118v-7.75l-3.914 4.144A2.46 2.46 0 0 1 12.81 16l-2.681.568c-1.75.37-3.292-1.263-2.942-3.115l.536-2.839c.097-.512.335-.983.684-1.352l2.914-3.086Z" clip-rule="evenodd" />
                                <path fill-rule="evenodd" d="M19.846 4.318a2.148 2.148 0 0 0-.437-.692 2.014 2.014 0 0 0-.654-.463 1.92 1.92 0 0 0-1.544 0 2.014 2.014 0 0 0-.654.463l-.546.578 2.852 3.02.546-.579a2.14 2.14 0 0 0 .437-.692 2.244 2.244 0 0 0 0-1.635ZM17.45 8.721 14.597 5.7 9.82 10.76a.54.54 0 0 0-.137.27l-.536 2.84c-.07.37.239.696.588.622l2.682-.567a.492.492 0 0 0 .255-.145l4.778-5.06Z" clip-rule="evenodd" />
                            </svg>
                        </a>
                        <button wire:click="editUserRoles({{ $user->id }})" class="text-purple-600">
                            <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" d="M9 4.461c-2.34.46-4 2.006-4 4.027v3.52c0 3.012 2.5 5.514 5.5 5.514.975 0 1.847-.25 2.5-.684v1.43c0 .414.336.75.75.75.384 0 .693-.282.742-.648C15.82 17.598 18 15.477 18 13.008v-3.52c0-2.02-1.66-3.567-4-4.027V5a1 1 0 1 0-2 0v-.539ZM11 8a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v5a1 1 0 0 1-1 1h-3a1 1 0 0 1-1-1V8Z" clip-rule="evenodd" />
                                <path d="M5 8.488c0 1.66.83 3.122 2.09 4.001a4.993 4.993 0 0 0 3.91-4.001v-3.52c0-.48-.36-.886-.834-.961A27.395 27.395 0 0 0 5 4.96v3.528Z" />
                            </svg>
                        </button>
                        <button wire:click="confirmDelete({{ $user->id }})"
                            class="text-red-600">
                            <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" d="M8.586 2.586A2 2 0 0 1 10 2h4a2 2 0 0 1 2 2v2h3a1 1 0 1 1 0 2v12a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V8a1 1 0 0 1 0-2h3V4a2 2 0 0 1 .586-1.414ZM10 6h4V4h-4v2Zm1 4a1 1 0 1 0-2 0v8a1 1 0 1 0 2 0v-8Zm4 0a1 1 0 1 0-2 0v8a1 1 0 1 0 2 0v-8Z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-4 text-center text-gray-500">No users found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $users->links() }}
    </div>
    @endif


    <!-- Roles Tab -->
    @if($activeTab === 'roles')
    <div x-data="{ openPermissions: @entangle('openPermissions'), selectedRoleId: @entangle('selectedRoleId') }" class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
        <h3 class="mb-4 text-lg font-semibold">Manage Roles</h3>
        <!-- Add Role Button (shows form) -->
        <div class="flex justify-end mb-4">
            <button wire:click="$set('showRoleForm', true)"
                class="px-4 py-2 text-sm font-semibold text-white bg-blue-600 rounded-lg shadow hover:bg-blue-700">
                + Add Role
            </button>
        </div>
        <!-- Role Form (Create/Edit) -->
        @if($showRoleForm)
        <div class="mb-6 p-4 border rounded-lg bg-gray-50">
            <h4 class="mb-3 text-lg font-medium">{{ $formTitle }}</h4>

            <form wire:submit.prevent="saveRole" class="space-y-4">
                <div>
                    <label for="roleName" class="block text-sm font-medium text-gray-700">Role Name</label>
                    <input type="text" wire:model="role.name" id="roleName"
                        class="w-full px-4 py-2 mt-1 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('role.name') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" @click="showRoleForm = false; $wire.resetForm()"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">
                        Save Role
                    </button>
                </div>
            </form>
        </div>

        @endif

        
        <!-- Roles List -->
        <div class="overflow-auto border rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-sm font-medium text-left text-gray-600">ID</th>
                        <th class="px-4 py-3 text-sm font-medium text-left text-gray-600">Role Name</th>
                        <th class="px-4 py-3 text-sm font-medium text-left text-gray-600">Permissions</th>
                        <th class="px-4 py-3 text-sm font-medium text-left text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($roles as $role)
                    <tr>
                        <td class="px-4 py-3">{{ $role->id }}</td>
                        <td class="px-4 py-3 font-medium">
                            @if($editingRoleId == $role->id)
                            <input type="text" wire:model="editingRoleName"
                                class="px-2 py-1 border rounded focus:ring-2 focus:ring-blue-500">
                            @else
                            {{ $role->name }}
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @foreach($role->permissions as $permission)
                            <span class="inline-block px-2 py-1 mb-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">
                                {{ $permission->name }}
                            </span>
                            @endforeach
                        </td>
                        <td>
                            <div class="flex gap-2 items-center">
                                <button
                                  wire:click="showRoleForm({{ $role->id }})"
                                    class="text-blue-600"
                                    title="Edit">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </button>

                                <button
                                    wire:click="confirmRoleDelete({{ $role->id }})"
                                    class="text-red-600"
                                    title="Delete Role">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                                <button
                                     @click="selectedRoleId = {{ $role->id }}; openPermissions = !openPermissions; $wire.selectRole({{ $role->id }})"
                                    class="text-indigo-600"
                                    title="Assign Permissions">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M11 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0m-9 8c0 1 1 1 1 1h5v-1a2 2 0 0 1 .01-.2 4.49 4.49 0 0 1 1.534-3.693Q8.844 9.002 8 9c-5 0-6 3-6 4m7 0a1 1 0 0 1 1-1v-1a2 2 0 1 1 4 0v1a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1zm3-3a1 1 0 0 0-1 1v1h2v-1a1 1 0 0 0-1-1" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Permissions row - shown only if this role is selected -->
                     @if($selectedRoleId == $role->id)
          <tr x-show="openPermissions" x-transition>
                        <td colspan="4" class="px-4 py-4 bg-gray-50 ">
                            <div class="flex items-center  gap-3">
                                <div class=" text-sm font-semibold">Assign Permissions: </div>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($permissions as $permission)
                                    <button
                                        wire:click="togglePermission({{ $permission->id }})"
                                        type="button"
                                        class="px-3 py-1 text-sm font-semibold rounded-full 
                                @if(in_array($permission->id, $rolePermissions))
                                    bg-indigo-100 text-indigo-800 border border-indigo-200
                                @else
                                    bg-gray-100 text-gray-800 border border-gray-200
                                @endif
                                hover:bg-indigo-200 hover:text-indigo-900 transition-colors">
                                        {{ $permission->name }}
                                    </button>
                                    @endforeach
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endif
                    @empty
                    <tr>
                        <td colspan="4" class="py-4 text-center text-gray-500">No Roles found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif




    <!-- Role Assignment Modal -->
    @if($showRoleModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto bg-black bg-opacity-50">
        <div class="relative w-full max-w-md p-6 mx-auto bg-white rounded-lg shadow-xl">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Assign Roles to User</h3>

            @if($selectedUser)
            <div class="mb-4">
                <p class="text-sm text-gray-600">User: <span class="font-semibold">{{ $selectedUser->name }}</span></p>
            </div>

            <form wire:submit.prevent="updateUserRoles" class="space-y-4">
                <div class="max-h-64 overflow-y-auto border rounded-lg p-4">
                    @foreach($roles as $role)
                    <div class="flex items-center mb-2">
                        <input type="checkbox" wire:model="userRoles"
                            value="{{ $role->id }}" id="role-{{ $role->id }}"
                            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <label for="role-{{ $role->id }}" class="ml-2 text-sm text-gray-700">
                            {{ $role->name }}
                        </label>
                    </div>
                    @endforeach
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <button type="button" wire:click="closeRoleModal"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">
                        Save Changes
                    </button>
                </div>
            </form>
            @endif
        </div>
    </div>
    @endif

    @if($confirmingDelete)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
        <div class="w-full max-w-md p-6 bg-white rounded-lg shadow-lg">
            <h2 class="mb-4 text-lg font-bold">
                Delete Drug
            </h2>
            <p>
                Are you sure you want to delete this drug? This action cannot be undone.
            </p>
            <div class="flex justify-end mt-4 space-x-2">
                <button
                    class="px-4 py-2 text-gray-700 bg-gray-300 rounded hover:bg-gray-400"
                    wire:click="$set('confirmingDelete', false)">
                    Cancel
                </button>
                <button
                    class="px-4 py-2 text-white bg-red-500 rounded hover:bg-red-600"
                    wire:click="deleteRole({{ $role->id }})">
                    Delete
                </button>
            </div>
        </div>
    </div>
    @endif
</div>