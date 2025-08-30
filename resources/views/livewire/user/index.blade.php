<x-slot name="header">
    <h2 class="text-xl py-2 font-semibold leading-tight text-gray-800">
        {{ __('User Management') }}
    </h2>
</x-slot>

<div>
<div class="m-4 p-6 rounded-lg bg-white shadow-md">
<h3 class="text-2xl font-bold text-teal-500">User Role Managment</h3>
</div>

<div class="p-5 m-4 bg-white rounded-lg shadow-lg">
   
    <!-- Tab Navigation -->
    <div class="flex mb-6 border-b border-gray-200">
        <button wire:click="selectTab('users')"
            class="@if($activeTab === 'users') border-b-2 border-blue-500 text-blue-600 @endif px-4 py-2  font-medium focus:outline-none">
            Users Table
        </button>
        <button wire:click="selectTab('roles')"
            class="@if($activeTab === 'roles') border-b-2 border-blue-500 text-blue-600 @endif px-4 py-2  font-medium focus:outline-none">
            Roles 
        </button>
    </div>
    <!-- Users Tab -->
    @if($activeTab === 'users')

    <div class="flex mx-2 items-center justify-between mb-4">
        <div class="relative flex shadow-sm w-72">
            <input type="text" wire:model.live="search" autocomplete="search" placeholder="Search name, email, etc"
                class="relative w-full px-4 py-2 bg-gray-200 border border-none rounded-lg outline-none top-1 focus:outline-none focus:ring-2 focus:ring-blue-500" />
            <span class="absolute rtl:left-2 ltr:right-2 top-3">
                <svg class="w-6 h-6 text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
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
    <div class="overflow-auto mx-2 bg-white border rounded-lg shadow-sm ">
        <table class="min-w-full divide-y divide-gray-200 ">
            <thead class="text-gray-600 bg-gray-50 ">
                <tr>
                    <th class="px-4 py-3 text-sm font-medium text-left rtl:text-right ">{{__('layout.profile')}}</th>
                    <th class="px-4 py-3 text-sm font-medium   text-left rtl:text-right ">{{__('documents.full_name')}}</th>
                    <th class="px-4 py-3 text-sm font-medium   text-left rtl:text-right ">{{__('documents.email')}}</th>
                    <th class="px-4 py-3 text-sm font-medium  text-left rtl:text-right  ">{{__('documents.phone_number')}}</th>
                    <th class="px-4 py-3 text-sm font-medium  text-left rtl:text-right  ">{{__('documents.status')}}</th>
                    <th class="px-4 py-3 text-sm font-medium ">{{__('documents.roles')}}</th>
                    <th class="px-4 py-3 text-sm font-medium ">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($users as $user)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2">
                        <img src="{{ $user->profile_image ? asset('storage/' . $user->profile_image) : 'https://via.placeholder.com/40' }}"
                            class="object-cover w-10 h-10 rounded-full">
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
                    <td dir='ltr' class="px-4 py-3 text-gray-700">
                        <button 
                            wire:click="toggleStatus({{ $user->id }})" 
                            type="button"
                            class="relative inline-flex items-center h-6 rounded-full w-12 transition-colors focus:outline-none
                                {{ $user->status === 'active' ? 'bg-green-500' : 'bg-gray-300' }}">
                            <span 
                                class="inline-block w-6 h-6 transform bg-white rounded-full shadow transition-transform duration-200
                                    {{ $user->status === 'active' ? 'translate-x-6' : 'translate-x-0' }}">
                            </span>
                            <span class="absolute left-1  text-xs font-semibold text-gray-100 select-none" style="top: 50%; transform: translateY(-50%);">
                                {{ $user->status === 'active' ? 'On' : '' }}
                            </span>
                            <span class="absolute right-1 text-xs font-semibold text-gray-700 select-none" style="top: 50%; transform: translateY(-50%);">
                                {{ $user->status === 'inactive' ? 'Off' : '' }}
                            </span>
                        </button>
                    </td>

                    <td class="px-4 py-3 text-gray-700">

                        @foreach($user->roles as $role)
                        <span class="px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-800 rounded-full">{{ $role->name }}</span>
                        @endforeach

                    </td>
                    <td class="flex gap-2 items-center px-4 py-3">
                       @if ($user->file)
                    <a title="Print pdf" href="{{ asset('storage/' . $user->file) }}" class="mt-2   
                    text-blue-600 hover:underline" target="_blank">
                    <svg class="w-6 h-6 text-gray-800" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
  <path fill-rule="evenodd" d="M8 3a2 2 0 0 0-2 2v3h12V5a2 2 0 0 0-2-2H8Zm-3 7a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h1v-4a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v4h1a2 2 0 0 0 2-2v-5a2 2 0 0 0-2-2H5Zm4 11a1 1 0 0 1-1-1v-4h8v4a1 1 0 0 1-1 1H9Z" clip-rule="evenodd"/>
</svg>
</a>
                @endif  
                        <button title="Assign Role" wire:click="editUserRoles({{ $user->id }})" class="text-green-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-6 h-6" viewBox="0 0 16 16">
  <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.708l.547.548 1.17-1.951a.5.5 0 1 1 .858.514M11 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0M8 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4"/>
  <path d="M8.256 14a4.5 4.5 0 0 1-.229-1.004H3c.001-.246.154-.986.832-1.664C4.484 10.68 5.711 10 8 10q.39 0 .74.025c.226-.341.496-.65.804-.918Q8.844 9.002 8 9c-5 0-6 3-6 4s1 1 1 1z"/>
</svg>
                        </button>
                       
                          <a href="{{ route('users.edit', $user->id) }}"
                            class="text-blue-600">
                             <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                        </a>
                        <button wire:click="confirmDelete({{ $user->id }})"
                            class="text-red-600">
                           <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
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
    <div class="p-6 mx-2 bg-gray-50 rounded-lg border ">
         <div class="flex justify-between items-center mb-3">
            <h3 class="mb-4 text-lg font-semibold">Manage Roles</h3>
            <button wire:click="showForm()" 
                    class="px-4 py-2 text-sm flex items-center gap-2 font-semibold text-white bg-blue-600 rounded-lg shadow hover:bg-blue-700">
                <span><svg xmlns="http://www.w3.org/2000/svg"  fill="currentColor" class="w-6 h-6" viewBox="0 0 16 16">
  <path d="M11 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0M8 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4m.256 7a4.5 4.5 0 0 1-.229-1.004H3c.001-.246.154-.986.832-1.664C4.484 10.68 5.711 10 8 10q.39 0 .74.025c.226-.341.496-.65.804-.918Q8.844 9.002 8 9c-5 0-6 3-6 4s1 1 1 1zm3.63-4.54c.18-.613 1.048-.613 1.229 0l.043.148a.64.64 0 0 0 .921.382l.136-.074c.561-.306 1.175.308.87.869l-.075.136a.64.64 0 0 0 .382.92l.149.045c.612.18.612 1.048 0 1.229l-.15.043a.64.64 0 0 0-.38.921l.074.136c.305.561-.309 1.175-.87.87l-.136-.075a.64.64 0 0 0-.92.382l-.045.149c-.18.612-1.048.612-1.229 0l-.043-.15a.64.64 0 0 0-.921-.38l-.136.074c-.561.305-1.175-.309-.87-.87l.075-.136a.64.64 0 0 0-.382-.92l-.148-.045c-.613-.18-.613-1.048 0-1.229l.148-.043a.64.64 0 0 0 .382-.921l-.074-.136c-.306-.561.308-1.175.869-.87l.136.075a.64.64 0 0 0 .92-.382zM14 12.5a1.5 1.5 0 1 0-3 0 1.5 1.5 0 0 0 3 0"/>
</svg></span>Create Role
            </button>
        </div>
        <!-- Create Role Form -->
        @if($showRoleForm)
        <div class="p-4 mb-6 bg-gray-50 rounded-lg">
            <h4 class="mb-3 text-lg font-medium">{{ $formTitle }}</h4>
            <form wire:submit.prevent="saveRole">
                <div class="mb-4">
                    <label class="block mb-1 text-sm font-medium">Role Name</label>
                    <input type="text" wire:model="role.name" 
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('role.name') <span class="mt-1 text-sm text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex gap-2">
                    <button type="submit" 
                            class="px-4 py-2 text-white bg-blue-600 rounded-md hover:bg-blue-700">
                        {{ $role['id'] ? 'Update' : 'Create' }}
                    </button>
                    <button type="button" wire:click="hideRoleForm"
                            class="px-4 py-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">
                        Cancel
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
                            {{ $role->name }}
                        </td>
                       <td class="px-4 py-3">
                            @foreach($role->permissions as $permission)
                            <span class="inline-block px-2 py-1 mb-1 text-sm font-semibold text-green-800 bg-green-100 rounded-full">
                                {{ $permission->name }}
                            </span>
                            @endforeach
                        </td>
                        <td>
                            <div class="flex gap-2 items-center">
                                 <button wire:click="toggleRolePermissions({{ $role->id }})"
                                    class="text-indigo-600"
                                    title="{{ $openedRoleId === $role->id ? 'Hide Permissions' : 'Show Permissions' }}">
                                   <svg xmlns="http://www.w3.org/2000/svg"  fill="currentColor" class="w-6 h-6" viewBox="0 0 16 16">
  <path d="M11 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0M8 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4m0 5.996V14H3s-1 0-1-1 1-4 6-4q.845.002 1.544.107a4.5 4.5 0 0 0-.803.918A11 11 0 0 0 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664zM9 13a1 1 0 0 1 1-1v-1a2 2 0 1 1 4 0v1a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1zm3-3a1 1 0 0 0-1 1v1h2v-1a1 1 0 0 0-1-1"/>
</svg>
                                </button>
                                <button wire:click="showForm({{ $role->id }})"
                                    class="text-blue-600"
                                    title="Edit">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </button>
                                <button wire:click="confirmRoleDelete({{ $role->id }})"
                                    class="text-red-600"
                                    title="Delete Role">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                               
                            </div>
                        </td>
                    </tr>

                    <!-- Permissions row - shown only if this role is selected -->
                      @if($openedRoleId === $role->id)
                    <tr>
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


</div>