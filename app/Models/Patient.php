<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Patient extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'age',
        'nid',
        'father_name',
        'material_status',
        'husband_name',
        'phone_number',
        'secondary_phone_number',
        'address',
        'secondary_address',
        'profile',
        'voice',
        'sex',
        'interducer',
        'email',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
        ];
    }


    

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function medicalInfo(): HasOne
    {
        return $this->hasOne(MedicalInfo::class);
    }
}
