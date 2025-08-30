<?php

namespace App\Exports;

use App\Models\Drug;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DrugsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $search;
    protected $filters;
    protected $sortField;
    protected $sortDirection;
    
   public function __construct($search = '', $filters = [], $sortField = 'name', $sortDirection = 'asc')
    {
        $this->search = $search;
        $this->filters = $filters;
        $this->sortField = $sortField;
        $this->sortDirection = $sortDirection;
    }
    
    public function collection()
    {
        return Drug::query()
            ->when($this->search, function ($query) {
                $query->where(function($q) {
                    $q->where('name', 'like', '%'.$this->search.'%')
                      ->orWhere('manufacturer', 'like', '%'.$this->search.'%')
                      ->orWhere('dosage', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->filters['price_min'], function ($query) {
                $query->where('cost_price', '>=', $this->filters['price_min']);
            })
            ->when($this->filters['price_max'], function ($query) {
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
            ->get();
    }
     public function view(): View
    {
        // Get filtered drugs data (adjust model & filtering logic as needed)
        $drugs = \App\Models\Drug::query()
            ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->when($this->filters['category'] ?? null, fn($q, $cat) => $q->where('category_id', $cat))
            ->orderBy($this->sortField, $this->sortDirection)
            ->get();

        return view('print.drugs', [
            'drugs' => $drugs
        ]);
    }
    
    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Cost Price',
            'Manufacturer',
            'Expiration Date',
            'Dosage',
            'Side Effects',
            'Description',
            'Status',
        ];
    }
    
    public function map($drug): array
    {
        return [
            $drug->id,
            $drug->name,
            '$' . number_format($drug->cost_price, 2),
            $drug->manufacturer,
            $drug->expiration_date->format('M d, Y'),
            $drug->dosage,
            $drug->side_effects,
            $drug->description,
            $drug->expiration_date->isPast() ? 'Expired' : ($drug->expiration_date->diffInDays(now()) < 30 ? 'Expiring Soon' : 'Active'),
        ];
    }
    
    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text
            1 => ['font' => ['bold' => true]],
            
            // Style expired drugs with red text
            'A2:Z1000' => [
                'font' => [
                    'color' => ['rgb' => 'FF0000'],
                ],
            ],
        ];
    }
}