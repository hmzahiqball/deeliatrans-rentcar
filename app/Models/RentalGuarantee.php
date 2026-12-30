<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RentalGuarantee extends Model
{
    protected $fillable = [
        'rental_id',
        'guarantee_type',
        'other_type_label',
        'owner_name',
        'file_path',
        'is_sensitive',
        'return_status',
    ];

    protected function casts(): array
    {
        return [
            'is_sensitive' => 'boolean',
        ];
    }

    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class);
    }

    public function displayType(): string
    {
        if ($this->guarantee_type === 'other' && $this->other_type_label) {
            return $this->other_type_label;
        }
        return strtoupper($this->guarantee_type);
    }
}
