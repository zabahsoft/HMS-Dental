<?php

namespace App\Livewire\Store\Drugs;

use App\Models\Drug;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Carbon;
use App\Exports\DrugsExport;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

use Maatwebsite\Excel\Excel as ExcelFormat;
class DrugsIndex extends Component
{
    use WithPagination;
    use WithFileUploads;
    
    public $showForm = false;
    public $drugId = null;
    public $confirmingDelete = false;
    public $deleteMode = 'single';
    
    // Form fields
    public $name = '';
    public $cost_price = '';
    public $manufacturer = '';
    public $expiration_date = '';
    public $dosage = '';
    public $side_effects = '';
    public $description = '';
    public $media;
    public $existingMedia = null;
    
    // Table features
    public $search = '';
    public $sortField = 'name';
    public $sortDirection = 'asc';
    public $perPage = 10;
    public $selectedDrugs = [];
    public $selectAll = false;
    public $showFilters = false;
    public $filters = [
        'price_min' => null,
        'price_max' => null,
        'expiration_start' => null,
        'expiration_end' => null,
        'manufacturer' => null,
    ];
    
    protected $rules = [
        'name' => 'required|string|max:255',
        'cost_price' => 'required|numeric|min:0',
        'manufacturer' => 'nullable|string|max:255',
        'expiration_date' => 'nullable|date',
        'description' => 'nullable|string',
        'dosage' => 'nullable|string',
        'side_effects' => 'nullable|string',
        'media' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ];
    
    public function render()
    {
        $drugs = Drug::query()
        ->when($this->search, function ($query) {
            $query->where(function($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                  ->orWhere('manufacturer', 'like', '%'.$this->search.'%')
                  ->orWhere('dosage', 'like', '%'.$this->search.'%');
            });
        })
        ->when($this->filters['price_min'] !== null, function ($query) {
            $query->where('cost_price', '>=', $this->filters['price_min']);
        })
        ->when($this->filters['price_max'] !== null, function ($query) {
            $query->where('cost_price', '<=', $this->filters['price_max']);
        })
        ->when($this->filters['expiration_start'], function ($query) {
            $query->where('expiration_date', '>=', $this->filters['expiration_start']);
        })
        ->when($this->filters['expiration_end'], function ($query) {
            $query->where('expiration_date', '<=', $this->filters['expiration_end']);
        })
        ->when($this->filters['manufacturer'], function ($query) {
            $query->where('manufacturer', $this->filters['manufacturer']);
        })
        ->orderBy($this->sortField, $this->sortDirection)
        ->paginate($this->perPage);

    $manufacturers = Drug::select('manufacturer')
        ->distinct()
        ->orderBy('manufacturer')
        ->pluck('manufacturer')
        ->filter();

    return view('livewire.store.drugs.drugs-index', [
        'drugs' => $drugs,
        'manufacturers' => $manufacturers,
    ])->layout('layouts.app');
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }
        
        $this->sortField = $field;
    }

    public function showForm()
    {
        $this->showForm = true;
    }

    public function edit($id)
    {
        $drug = Drug::findOrFail($id);
        
        $this->drugId = $id;
        $this->name = $drug->name;
        $this->cost_price = $drug->cost_price;
        $this->manufacturer = $drug->manufacturer;
        $this->expiration_date = $drug->expiration_date->format('Y-m-d');
        $this->dosage = $drug->dosage;
        $this->side_effects = $drug->side_effects;
        $this->description = $drug->description;
        $this->existingMedia = $drug->media;
        $this->showForm = true;
    }

   
public function save()
{
    $this->validate();
    
    try {
        $mediaPath = null;
        if ($this->media) {
            $mediaPath = $this->media->store('drugs', 'public');
        }
        
        Drug::create([
            'name' => $this->name,
            'cost_price' => $this->cost_price,
            'manufacturer' => $this->manufacturer,
            'expiration_date' => $this->expiration_date,
            'dosage' => $this->dosage,
            'side_effects' => $this->side_effects,
            'description' => $this->description,
            'media' => $mediaPath,
        ]);
        
        $this->closeForm();
        session()->flash('success', 'Drug successfully created.');
    } catch (\Exception $e) {
        session()->flash('error', 'Error creating drug: ' . $e->getMessage());
    }
}

public function update()
{
    $this->validate();
    
    try {
        $drug = Drug::findOrFail($this->drugId);
        $mediaPath = $drug->media;
        
        if ($this->media) {
            // Delete old file if exists
            if ($mediaPath && Storage::disk('public')->exists($mediaPath)) {
                Storage::disk('public')->delete($mediaPath);
            }
            $mediaPath = $this->media->store('drugs', 'public');
        }
        
        $drug->update([
            'name' => $this->name,
            'cost_price' => $this->cost_price,
            'manufacturer' => $this->manufacturer,
            'expiration_date' => $this->expiration_date,
            'dosage' => $this->dosage,
            'side_effects' => $this->side_effects,
            'description' => $this->description,
            'media' => $mediaPath,
        ]);
        
        $this->closeForm();
        session()->flash('success', 'Drug successfully updated.');
    } catch (\Exception $e) {
        session()->flash('error', 'Error updating drug: ' . $e->getMessage());
    }
}

 

    public function confirmDelete($id = null)
    {
        $this->confirmingDelete = true;
        $this->drugId = $id;
        $this->deleteMode = $id ? 'single' : 'multiple';
    }

    public function delete()
    {
        $drug = Drug::findOrFail($this->drugId);
        
        // Delete associated media file if exists
        if ($drug->media && file_exists(storage_path('app/public/' . $drug->media))) {
            unlink(storage_path('app/public/' . $drug->media));
        }
        
        $drug->delete();
        $this->confirmingDelete = false;
        session()->flash('success', 'Drug successfully deleted.');
    }

    public function deleteSelected()
    {
        $drugs = Drug::whereIn('id', $this->selectedDrugs)->get();
        
        foreach ($drugs as $drug) {
            // Delete associated media files
            if ($drug->media && file_exists(storage_path('app/public/' . $drug->media))) {
                unlink(storage_path('app/public/' . $drug->media));
            }
        }
        
        Drug::whereIn('id', $this->selectedDrugs)->delete();
        $this->selectedDrugs = [];
        $this->selectAll = false;
        $this->confirmingDelete = false;
        session()->flash('success', 'Selected drugs successfully deleted.');
    }

    public function resetFilters()
    {
        $this->reset('filters');
    }

    public function exportExcel()
    {
        return Excel::download(new DrugsExport(
            $this->search,
            $this->filters,
            $this->sortField,
            $this->sortDirection
        ), 'drugs-'.now()->format('Y-m-d').'.xlsx');
    }



public function exportPDF()
{
    return Excel::download(
        new DrugsExport(
            $this->search,
            $this->filters,
            $this->sortField,
            $this->sortDirection
        ),
        'drugs-' . now()->format('Y-m-d') . '.pdf',
        ExcelFormat::DOMPDF
    );
}  public function closeForm()
    {
        $this->showForm = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset([
            'drugId',
            'name',
            'cost_price',
            'manufacturer',
            'expiration_date',
            'dosage',
            'side_effects',
            'description',
            'media',
            'existingMedia',
        ]);
        $this->resetErrorBag();
    }

    public function updatedSelectAll($value)
    {
        $this->selectedDrugs = $value 
            ? $this->drugs->pluck('id')->toArray() 
            : [];
    }
    
    public function updatedSelectedDrugs()
    {
        $this->selectAll = false;
    }
}