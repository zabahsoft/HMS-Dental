<div>
    <!-- Tabs Navigation -->
    <div class="mb-6 border-b border-gray-200">
        <nav class="flex space-x-2 overflow-x-auto">
            @foreach([
            'drugs' => 'Drugs Listings',
            'sales' => 'Drug Sales',
            'inventory' => 'Inventory Management',
                
            ] as $tab => $label)
            <button
                wire:click="changeTab('{{ $tab }}')"
                wire:loading.attr="disabled"
                @class([ 'whitespace-nowrap py-4 px-4 border-b-2 font-medium text-sm' , 'border-blue-500 text-blue-600'=> $activeTab === $tab,
                'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' => $activeTab !== $tab
                ])
                >
                {{ $label }}
                <span wire:loading wire:target="changeTab('{{ $tab }}')">
                    <x-icon name="loader" class="inline w-4 h-4 ml-1 animate-spin" />
                </span>
            </button>
            @endforeach
        </nav>
    </div>


    <div>
        @if ($activeTab === 'drugs')
            @livewire('store.drugs.drugs-index')
        @elseif ($activeTab === 'sales')
            @livewire('store.sales.index')
        @elseif ($activeTab === 'inventory')
            @livewire('store.transactions.index')
        @endif
    </div>


</div>
