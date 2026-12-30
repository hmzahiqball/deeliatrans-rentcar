<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleInspection extends Model
{
    public const EQUIPMENT_LABELS = [
        'stnk' => 'STNK',
        'tool_kit' => 'Tool Kit',
        'ban_serep' => 'Ban Serep',
        'dongkrak_handle' => 'Dongkrak + Handle',
        'kunci_roda' => 'Kunci Roda',
        'segitiga_pengaman' => 'Segitiga Pengaman',
        'radio_lcd_speaker' => 'Radio Disc/LCD + Speaker',
        'velg_racing' => 'Velg Racing',
        'kotak_p3k' => 'Kotak P3K',
        'kunci_stir' => 'Kunci Stir',
        'sarung_stir' => 'Sarung Stir',
        'karpet' => 'Karpet',
    ];

    protected $fillable = [
        'rental_id',
        'inspected_by',
        'inspection_type',
        'odometer_km',
        'fuel_level',
        'equipment_checklist',
        'canvas_annotations',
        'canvas_image_path',
        'general_notes',
        'inspected_at',
    ];

    protected function casts(): array
    {
        return [
            'equipment_checklist' => 'array',
            'canvas_annotations' => 'array',
            'inspected_at' => 'datetime',
            'odometer_km' => 'integer',
            'fuel_level' => 'integer',
        ];
    }

    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class);
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspected_by');
    }
}
