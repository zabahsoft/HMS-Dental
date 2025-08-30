<?php

namespace App\Livewire\Store;

use Livewire\Component;

class DrugStore extends Component
{
    
    public $activeTab = 'drugs';
     protected $queryString = ['activeTab'];
   public function changeTab($tab)
    {
        $this->activeTab = $tab;
        
    }

    public function render()
    {
        return view('livewire.store.drug-store')->layout('layouts.app');
    }
}
