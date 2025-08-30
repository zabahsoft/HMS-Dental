<?php

namespace App\Livewire\Patient\Documents;

use App\Models\Document ;
use Livewire\Component;

class Show extends Component
{
     public Document $document;
    public $activeTab = 'details';

    public function mount(Document $document)
    {
        $this->document = $document->load([
            'patient',
            'user',
            'departmentServices',
            'payments',
            'appointments'
        ]);
    }

    public function changeTab($tab)
    {
        $this->activeTab = $tab;
    }
    public function render()
    {
        return view('livewire.patient.documents.show')->layout('layouts.app');
    }
}
