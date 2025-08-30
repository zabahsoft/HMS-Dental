<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Document extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'type',
        'status',
        'description',
        'stomatology_plan_a',
        'stomatology_plan_b',
        'stomatology_plan_c',
        'stomatology_plan_d',
        'patient_id',
        'discount',
        'ended_at',
        'user_id',
        'department_services_id',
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
            'patient_id' => 'integer',
            'user_id' => 'integer',
        ];
    }

  // Total fee of all selected services
    public function getTotalFeeAttribute()
    {
        return $this->departmentServices->sum('price');
    }

    // Total discount (if you store it as a column)
    public function getDiscountAmountAttribute()
    {
        return $this->discount ?? 0;
    }

    // Total payable = total fee - discount
    public function getPayableFeeAttribute()
    {
        return max(0, $this->total_fee - $this->discount_amount);
    }

    // Optional: already paid amount
    public function getPaidAmountAttribute()
    {
        return $this->payments()->sum('amount');
    }

    // Remaining payable after payments
    public function getRemainingPayableAttribute()
    {
        return max(0, $this->payable_fee - $this->paid_amount);
    }



    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

public function departmentServices(): BelongsToMany
{
    return $this->belongsToMany(DepartmentService::class, 'department_service_document');
}

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
    public function prescription(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}
