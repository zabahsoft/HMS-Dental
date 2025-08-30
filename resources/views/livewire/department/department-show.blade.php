<div class="p-4">
    <div class="flex justify-between p-4 mb-6 bg-white rounded-lg shadow item">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ $selectedDepartment->name }}</h2>
            <p class="mt-1 text-gray-600">{{ $selectedDepartment->description }}</p>
        </div>
        <div>
            <button onclick="window.history.back()" class="flex items-center px-4 py-2 space-x-1 text-white bg-gray-600 rounded-lg print:hidden hover:bg-blue-700">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="mx-1 font-bold" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8" />
                </svg>
                <span>{{ __('department.back') }}</span>
            </button>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <div class="w-full bg-white border-b border-gray-300 rounded-t-lg">
        <nav class="flex w-full -mb-px">
            <button
                wire:click="$set('activeTab', 'services')"
                @if(!$selectedDepartment) disabled @endif
                class="@if($activeTab === 'services') border-blue-500 text-blue-600 bg-white @else border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 @endif py-4 px-6 text-center border-b-2 font-medium text-sm @if(!$selectedDepartment) opacity-50 cursor-not-allowed @endif">
                {{ __('department.tabs.services') }}
            </button>
            <button
                wire:click="$set('activeTab', 'expenses')"
                @if(!$selectedDepartment) disabled @endif
                class="@if($activeTab === 'expenses') border-blue-500 text-blue-600 bg-white @else border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 @endif py-4 px-6 text-center border-b-2 font-medium text-sm @if(!$selectedDepartment) opacity-50 cursor-not-allowed @endif">
                {{ __('department.tabs.expenses') }}
            </button>
            <button
                wire:click="$set('activeTab', 'inventory')"
                @if(!$selectedDepartment) disabled @endif
                class="@if($activeTab === 'inventory') border-blue-500 text-blue-600 bg-white @else border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 @endif py-4 px-6 text-center border-b-2 font-medium text-sm @if(!$selectedDepartment) opacity-50 cursor-not-allowed @endif">
                {{ __('department.tabs.inventory') }}
            </button>
        </nav>
    </div>

    <!-- Tab Content -->
    <div class="px-6 py-2 pb-4 bg-white rounded-b-lg shadow">
        @if($activeTab === 'services')
        <!-- Services Tab Content -->
         <div class="mb-6 flex flex-wrap gap-4 justify-between items-center border-b py-3">
            <div>
                <h2 class="text-2xl font-bold text-gray-800"> Services</h2>

            </div>
            <button wire:click="newService" class="inline-flex items-center gap-2 px-4 py-2 bg-cyan-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-cyan-800 focus:outline-none focus:border-cyan-800 focus:ring ring-cyan-300 disabled:opacity-25 transition ease-in-out duration-150">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                New Service
            </button> 
        </div>

        <!-- Services Table -->
        <div class="overflow-x-auto border border-gray-200 rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">{{ __('department.services_tab.table.service') }}</th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">{{ __('department.services_tab.table.price') }}</th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">{{ __('department.services_tab.table.description') }}</th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-right text-gray-500 uppercase">{{ __('department.services_tab.table.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="text-sm bg-white divide-y divide-gray-200">
                    @forelse ($services as $service)
                    <tr wire:key="service-{{ $service->id }}" class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">{{ $service->name }}</td>
                        <td class="px-6 py-4 font-mono text-base text-gray-700 whitespace-nowrap">{{ $service->price }} AFN </td>
                        <td class="max-w-sm px-6 py-4 text-gray-600 truncate">{{ $service->description }}</td>
                        <td class="px-6 py-4 text-sm font-medium text-right whitespace-nowrap">
                            <button wire:click="editService({{ $service->id }})" class="mr-4 text-blue-600 hover:text-blue-900">Edit</button>
                            <button wire:click="$set('showDeleteModalService', true)" class="text-red-600 hover:text-red-900">Delete</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                            <h3 class="mt-2 text-lg font-medium text-gray-900">{{ __('department.services_tab.table.no_data.title') }}</h3>
                            <p class="mt-1 text-sm">{{ __('department.services_tab.table.no_data.message') }}</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($showDeleteModalService)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-800 bg-opacity-50">
            <div class="w-full max-w-md p-6 bg-white rounded-lg">
                <h2 class="mb-2 text-lg font-semibold text-gray-900">{{ __('department.services_tab.delete_modal.title') }}</h2>
                <p class="mb-4 text-sm text-gray-700">{{ __('department.services_tab.delete_modal.message') }}</p>
                <div class="flex justify-end space-x-2">
                    <button wire:click="$set('showDeleteModal', false)" class="px-4 py-2 text-sm bg-gray-100 rounded hover:bg-gray-200">{{ __('department.services_tab.delete_modal.cancel') }}</button>
                    <button wire:click="deleteService({{$service->id}})" class="px-4 py-2 text-sm text-white bg-red-600 rounded hover:bg-red-700">{{ __('department.services_tab.delete_modal.delete') }}</button>
                </div>
            </div>
        </div>
        @endif

        @elseif($activeTab === 'expenses')
        @livewire('expenses.expenses-index', ['departmentId' => $selectedDepartment->id])

        @elseif($activeTab === 'inventory')
        <!-- Inventory Tab Content -->
        <div class="flex flex-wrap items-center justify-between gap-4 py-2 mb-6 border-b">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">{{ __('department.inventory_tab.heading') }}</h2>
            </div>
            <button wire:click="newInventory" class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold tracking-widest text-white uppercase transition duration-150 ease-in-out border border-transparent rounded-md bg-cyan-600 hover:bg-cyan-700 active:bg-cyan-800 focus:outline-none focus:border-cyan-800 focus:ring ring-cyan-300 disabled:opacity-25">
                {{ __('department.inventory_tab.new') }}
            </button>
        </div>

        <!-- Inventory Table -->
        <div class="overflow-x-auto border border-gray-200 rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">{{ __('department.inventory_tab.table.item') }}</th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">{{ __('department.inventory_tab.table.quantity') }}</th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">{{ __('department.inventory_tab.table.type') }}</th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">{{ __('department.inventory_tab.table.description') }}</th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-right text-gray-500 uppercase">{{ __('department.inventory_tab.table.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($inventories as $inventory)
                    <tr wire:key="inventory-{{ $inventory->id }}" class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">{{ $inventory->name }}</td>
                        <td class="px-6 py-4 text-gray-700 whitespace-nowrap">{{ $inventory->quantity }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                @if($inventory->department === 'medical') bg-green-100 text-green-800
                                @else bg-blue-100 text-blue-800 @endif">
                                {{ Str::headline($inventory->department ) }}
                            </span>
                        </td>
                        <td class="max-w-sm px-6 py-4 text-gray-600 truncate">{{ $inventory->description }}</td>
                        <td class="px-6 py-4 text-sm font-medium text-right whitespace-nowrap">
                            <button wire:click="editInventory({{ $inventory->id }})" class="mr-4 text-blue-600 hover:text-blue-900">Edit</button>
                            <button wire:click="$set('showDeleteModalInventory', true)" class="text-red-600 hover:text-red-900">Delete</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            <h3 class="mt-2 text-lg font-medium text-gray-900">{{ __('department.inventory_tab.table.no_data.title') }}</h3>
                            <p class="mt-1 text-sm">{{ __('department.inventory_tab.table.no_data.message') }}</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
         @if($showDeleteModalInventory)
        <div class="fixed inset-0 flex items-center justify-center bg-gray-800 bg-opacity-50 z-50">
            <div class="bg-white rounded-lg p-6 w-full max-w-md">
                <h2 class="text-lg font-semibold text-gray-900 mb-2">Delete Inventory</h2>
                <p class="text-sm text-gray-700 mb-4">Are you sure you want to delete this Inventory? This action cannot be undone.</p>
                <div class="flex justify-end space-x-2">
                    <button wire:click="$set('showDeleteModalInventory', false)" class="px-4 py-2 bg-gray-100 rounded hover:bg-gray-200 text-sm">Cancel</button>
                    <button wire:click="deleteInventory({{$inventory->id}})" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 text-sm">Delete</button>
                </div>
            </div>
        </div>
        @endif
        @if($inventories->hasPages())
        <div class="mt-4">{{ $inventories->links() }}</div>
        @endif
        @endif
     
    </div>
      @if($showFormModal)
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4" x-on:keydown.escape.window="$wire.set('showFormModal', false)">
        <div class="bg-white rounded-lg shadow-xl overflow-hidden w-full max-w-md" @click.away="$wire.set('showFormModal', false)">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">
                    @if($formType === 'inventory')
                    {{ $editingId ? 'Edit Inventory Item' : 'Create Inventory Item' }}

                    @else
                    {{ $editingId ? 'Edit Service' : 'Create Service' }}
                    @endif
                </h3>
            </div>
            <form wire:submit.prevent="save" class="p-6 space-y-4">
                @if($formType === 'inventory')
                <div>
                    <label for="inventory-name" class="block text-sm font-medium text-gray-700">Name *</label>
                    <input type="text" id="inventory-name" wire:model="inventoryForm.name"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    @error('inventoryForm.name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="inventory-quantity" class="block text-sm font-medium text-gray-700">Quantity *</label>
                        <input type="number" id="inventory-quantity" wire:model="inventoryForm.quantity"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        @error('inventoryForm.quantity') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="inventory-type" class="block text-sm font-medium text-gray-700">Type *</label>
                        <select id="inventory-type" wire:model="inventoryForm.department"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="medical">Medical</option>
                            <option value="office">Office</option>
                        </select>
                        @error('inventoryForm.department') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div>
                    <label for="inventory-description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea id="inventory-description" wire:model="inventoryForm.description" rows="3"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                    @error('inventoryForm.description') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                @else
                <input type="hidden" wire:model="serviceForm.department_id">
                <div>
                    <label for="service-name" class="block text-sm font-medium text-gray-700">Name *</label>
                    <input type="text" id="service-name" wire:model="serviceForm.name"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    @error('serviceForm.name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="service-price" class="block text-sm font-medium text-gray-700">Price *</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 top-0 bottom-0 flex items-center pointer-events-none bg-gray-300 rounded-l-md"><span class="text-gray-700  sm:text-sm px-1">AFN</span></div>
                        <input type="number" step="0.01" id="service-price" wire:model="serviceForm.price"
                            class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 pr-12 sm:text-sm border-gray-300 rounded-md">
                    </div>
                    @error('serviceForm.price') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="service-description" class="block text-sm font-medium text-gray-700">Description *</label>
                    <textarea id="service-description" wire:model="serviceForm.description" rows="3"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                    @error('serviceForm.description') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                @endif
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" @click="$wire.set('showFormModal', false)"
                        class="px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                        Cancel
                    </button>
                    <button type="submit" wire:loading.attr="disabled"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-800 focus:outline-none focus:border-blue-800 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                        <svg wire:loading wire:target="save" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
