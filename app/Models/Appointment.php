<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'start',
        'end',
        'status',
        'description',
        'document_id',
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
            'time' => 'timestamp',
            'document_id' => 'integer',
        ];
    }
    protected $casts = [
    'time' => 'datetime',
];

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }
}
