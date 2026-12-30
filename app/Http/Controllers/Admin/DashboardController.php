<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Models\RentalPayment;
use App\Models\Vehicle;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Auto-flag overdue active rentals
        Rental::where('rental_status', 'active')
            ->where('end_at', '<', now())
            ->update(['rental_status' => 'overdue']);

        $kpi = [
            'available_vehicles' => Vehicle::where('status', 'available')->count(),
            'rented_vehicles' => Vehicle::where('status', 'rented')->count(),
            'maintenance_vehicles' => Vehicle::where('status', 'maintenance')->count(),
            'active_rentals' => Rental::whereIn('rental_status', ['active', 'overdue'])->count(),
            'due_today' => Rental::whereIn('rental_status', ['active', 'overdue'])
                ->whereDate('end_at', today())
                ->count(),
            'overdue_rentals' => Rental::where('rental_status', 'overdue')->count(),
            'pending_client' => Rental::where('rental_status', 'pending_client')->count(),
            'monthly_revenue' => (int) RentalPayment::whereMonth('paid_at', now()->month)
                ->whereYear('paid_at', now()->year)
                ->sum('amount'),
        ];

        $monitoringRentals = Rental::with(['vehicle', 'checkoutInspection', 'guarantees'])
            ->whereIn('rental_status', ['overdue', 'active', 'pending_client', 'draft'])
            ->orderByRaw("CASE rental_status WHEN 'overdue' THEN 1 WHEN 'active' THEN 2 WHEN 'pending_client' THEN 3 ELSE 4 END")
            ->orderBy('end_at')
            ->get();

        $vehicles = Vehicle::withCount(['unresolvedHealthLogs'])
            ->orderBy('status')
            ->orderBy('vehicle_type')
            ->get();

        return view('admin.dashboard', compact('kpi', 'monitoringRentals', 'vehicles'));
    }
}
