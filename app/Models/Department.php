<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    use HasFactory;

    
   protected $fillable = ['name', 'description'];

   
    protected function casts(): array
    {
        return [
            'id' => 'integer',
        ];
    }
     public function scopeSearch($query, $searchTerm)
    {
        if ($searchTerm) {
            $query->where('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('description', 'like', '%' . $searchTerm . '%');
        }
        return $query;
    }

    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class);
    }

   public function services(): HasMany
    {
        return $this->hasMany(DepartmentService::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }
}
