<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Rental extends Model
{
    protected $fillable = [
        'rental_code',
        'unique_token',
        'vehicle_id',
        'created_by',
        'customer_id_number',
        'customer_name',
        'customer_phone',
        'customer_address',
        'customer_instagram',
        'start_at',
        'end_at',
        'actual_return_at',
        'duration_days',
        'base_price',
        'delivery_fee',
        'pickup_fee',
        'extension_fee',
        'penalty_fee',
        'total_amount',
        'payment_status',
        'rental_status',
        'terms_accepted',
        'terms_accepted_at',
        'customer_signature_path',
        'admin_signature_path',
    ];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'actual_return_at' => 'datetime',
            'terms_accepted' => 'boolean',
            'terms_accepted_at' => 'datetime',
            'base_price' => 'integer',
            'delivery_fee' => 'integer',
            'pickup_fee' => 'integer',
            'extension_fee' => 'integer',
            'penalty_fee' => 'integer',
            'total_amount' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Rental $rental) {
            if (empty($rental->unique_token)) {
                $rental->unique_token = (string) Str::uuid();
            }
            if (empty($rental->rental_code)) {
                $prefix = 'DT-' . now()->format('Ym') . '-';
                $count = static::where('rental_code', 'like', $prefix . '%')->count() + 1;
                $rental->rental_code = $prefix . str_pad((string) $count, 3, '0', STR_PAD_LEFT);
            }
            $rental->total_amount = ($rental->base_price ?? 0)
                + ($rental->delivery_fee ?? 0)
                + ($rental->pickup_fee ?? 0)
                + ($rental->extension_fee ?? 0)
                + ($rental->penalty_fee ?? 0);
        });
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function guarantees(): HasMany
    {
        return $this->hasMany(RentalGuarantee::class);
    }

    public function inspections(): HasMany
    {
        return $this->hasMany(VehicleInspection::class);
    }

    public function checkoutInspection(): HasOne
    {
        return $this->hasOne(VehicleInspection::class)->where('inspection_type', 'checkout');
    }

    public function checkinInspection(): HasOne
    {
        return $this->hasOne(VehicleInspection::class)->where('inspection_type', 'checkin');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(RentalPayment::class)->latest('paid_at');
    }

    public function totalPaid(): int
    {
        return (int) $this->payments()->sum('amount');
    }

    public function remainingBalance(): int
    {
        return max(0, $this->total_amount - $this->totalPaid());
    }

    public function recalculateTotalsAndPaymentStatus(): void
    {
        $this->total_amount = $this->base_price + $this->delivery_fee + $this->pickup_fee + $this->extension_fee + $this->penalty_fee;
        $paid = $this->totalPaid();
        if ($paid <= 0) {
            $this->payment_status = 'unpaid';
        } elseif ($paid < $this->total_amount) {
            $this->payment_status = 'dp';
        } else {
            $this->payment_status = 'paid';
        }
        $this->save();
    }

    public function isEffectivelyOverdue(): bool
    {
        return $this->rental_status === 'overdue'
            || ($this->rental_status === 'active' && $this->end_at && $this->end_at->isPast());
    }
}
