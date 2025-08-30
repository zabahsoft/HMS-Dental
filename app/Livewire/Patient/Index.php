<?php
namespace App\Livewire\Patient;

use App\Models\Patient;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $idSearch='';
    public $filters = [
        'sex' => '',
        'material_status' => '',
        'age_range' => ''
    ];

    protected $queryString = [
        'search' => ['except' => ''],
        'idSearch' => ['except' =>''],
        'filters' => ['except' => ['sex' => '', 'material_status' => '', 'age_range' => '']]
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilters($value, $key)
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset('filters');
        $this->resetPage();
    }

    public function render()
    {
        $patients = Patient::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('first_name', 'like', '%'.$this->search.'%')
                      ->orWhere('last_name', 'like', '%'.$this->search.'%')
                      ->orWhere('phone_number', 'like', '%'.$this->search.'%')
                      ->orWhere('nid', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->idSearch, function ($query) {
                $query->where('id', $this->idSearch);
            })
            ->when($this->filters['sex'], function ($query) {
                $query->where('sex', $this->filters['sex']);
            })
            ->when($this->filters['material_status'], function ($query) {
                $query->where('material_status', $this->filters['material_status']);
            })
            ->when($this->filters['age_range'], function ($query) {
                if (strpos($this->filters['age_range'], '-') !== false) {
                    $range = explode('-', $this->filters['age_range']);
                    if (count($range) === 2 && is_numeric(trim($range[0])) && is_numeric(trim($range[1]))) {
                        $query->whereBetween('age', [trim($range[0]), trim($range[1])]);
                    }
                }
            })
            ->with('medicalInfo')
            ->latest()
            ->paginate(3);

        return view('livewire.patient.index', [
            'patients' => $patients,
            'materialStatuses' => ['married', 'single', 'divorced', 'widowed'],
            'sexOptions' => ['male', 'female'],
            'ageRanges' => ['0-18', '19-35', '36-50', '51-100']
        ])->layout('layouts.app');
    }
}