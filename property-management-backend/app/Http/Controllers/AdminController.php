<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Models\Booking;
use App\Models\Billing;
use App\Models\Payment;
use App\Models\Complaint;
use App\Models\MaintenanceRequest;
use App\Models\ActivityHistory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_units'        => Unit::count(),
            'available_units'    => Unit::where('status', 'available')->count(),
            'occupied_units'     => Unit::where('status', 'occupied')->count(),
            'pending_bookings'   => Booking::where('status', 'pending')->count(),
            'total_bookings'     => Booking::count(),
            'total_billings'     => Billing::count(),
            'unpaid_billings'    => Billing::where('status', 'unpaid')->count(),
            'active_complaints'  => Complaint::where('status', 'pending')->count(),
            'total_complaints'   => Complaint::count(),
            'pending_maintenance'=> MaintenanceRequest::where('status', 'pending')->count(),
            'total_maintenance'  => MaintenanceRequest::count(),
            'total_tenants'      => User::where('role', 'tenant')->count(),
        ];

        $recent_bookings = Booking::with(['user', 'unit'])->latest()->take(5)->get();
        $recent_activities = ActivityHistory::with('user')->latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'recent_bookings', 'recent_activities'));
    }

    // ─── Units ─────────────────────────────────────────────────────────────────

    public function units()
    {
        $units = Unit::all();
        return view('admin.units.index', compact('units'));
    }

    public function createUnit()
    {
        return view('admin.units.create');
    }

    public function storeUnit(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required',
            'type'        => 'required',
            'price'       => 'required|numeric',
            'status'      => 'required',
            'description' => 'nullable',
            'image_url'   => 'nullable|url',
        ]);

        Unit::create($validated);

        return redirect('/admin/units')->with('success', 'Unit created successfully');
    }

    public function editUnit($id)
    {
        $unit = Unit::findOrFail($id);
        return view('admin.units.edit', compact('unit'));
    }

    public function updateUnit(Request $request, $id)
    {
        $unit      = Unit::findOrFail($id);
        $validated = $request->validate([
            'name'        => 'required',
            'type'        => 'required',
            'price'       => 'required|numeric',
            'status'      => 'required',
            'description' => 'nullable',
            'image_url'   => 'nullable|url',
        ]);

        $unit->update($validated);

        return redirect('/admin/units')->with('success', 'Unit updated successfully');
    }

    public function destroyUnit($id)
    {
        $unit = Unit::findOrFail($id);
        $unit->delete();
        return redirect('/admin/units')->with('success', 'Unit deleted successfully');
    }

    // ─── Tenants ────────────────────────────────────────────────────────────────

    public function tenants()
    {
        $tenants = User::where('role', 'tenant')->latest()->get();
        return view('admin.tenants.index', compact('tenants'));
    }

    // ─── Bookings ───────────────────────────────────────────────────────────────

    public function bookings()
    {
        $bookings = Booking::with(['user', 'unit'])->latest()->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function approveBooking($id)
    {
        $booking = Booking::findOrFail($id);

        \Illuminate\Support\Facades\DB::transaction(function () use ($booking) {
            $booking->update([
                'status' => 'approved_waiting_payment',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);

            $unit = $booking->unit;
            $unit->update(['status' => 'reserved']);

            // Auto-create first billing when booking is approved
            if (!$booking->billing) {
                Billing::create([
                    'booking_id' => $booking->id,
                    'user_id'  => $booking->user_id,
                    'unit_id'  => $booking->unit_id,
                    'amount'   => $unit->price,
                    'period'   => now()->format('F Y'),
                    'due_date' => now()->addDays(7)->toDateString(),
                    'status'   => 'unpaid',
                ]);
            }

            ActivityHistory::create([
                'user_id'       => $booking->user_id,
                'activity_type' => 'booking',
                'description'   => 'Booking for ' . $unit->name . ' was approved by admin',
            ]);
        });

        return redirect('/admin/bookings')->with('success', 'Booking approved and first bill generated.');
    }

    public function rejectBooking($id)
    {
        $booking = Booking::findOrFail($id);
        
        \Illuminate\Support\Facades\DB::transaction(function () use ($booking) {
            if ($booking->status === 'approved_waiting_payment' && $booking->unit->status === 'reserved') {
                $booking->unit->update(['status' => 'available']);
            }

            $booking->update(['status' => 'rejected']);

            ActivityHistory::create([
                'user_id'       => $booking->user_id,
                'activity_type' => 'booking',
                'description'   => 'Booking for ' . $booking->unit->name . ' was rejected by admin',
            ]);
        });

        return redirect('/admin/bookings')->with('success', 'Booking rejected.');
    }

    // ─── Billings ───────────────────────────────────────────────────────────────

    public function billings()
    {
        $billings = Billing::with('user', 'unit')->latest()->get();
        return view('admin.billings.index', compact('billings'));
    }

    public function createBilling()
    {
        $tenants = User::where('role', 'tenant')->get();
        $units   = Unit::all();
        return view('admin.billings.create', compact('tenants', 'units'));
    }

    public function storeBilling(Request $request)
    {
        $validated = $request->validate([
            'user_id'  => 'required|exists:users,id',
            'unit_id'  => 'required|exists:units,id',
            'amount'   => 'required|numeric',
            'period'   => 'required|string',
            'due_date' => 'required|date',
        ]);

        $billing = Billing::create(array_merge($validated, ['status' => 'unpaid']));

        ActivityHistory::create([
            'user_id'       => $validated['user_id'],
            'activity_type' => 'billing',
            'description'   => 'New billing created for period ' . $validated['period'],
        ]);

        return redirect('/admin/billings')->with('success', 'Billing created successfully.');
    }

    // ─── Complaints ─────────────────────────────────────────────────────────────

    public function complaints()
    {
        $complaints = Complaint::with('user')->latest()->get();
        return view('admin.complaints.index', compact('complaints'));
    }

    public function updateComplaintStatus(Request $request, $id)
    {
        $complaint = Complaint::findOrFail($id);
        $complaint->update(['status' => $request->status]);

        return redirect('/admin/complaints')->with('success', 'Complaint status updated.');
    }

    // ─── Maintenance ────────────────────────────────────────────────────────────

    public function maintenance()
    {
        $requests = MaintenanceRequest::with(['user', 'unit'])->latest()->get();
        return view('admin.maintenance.index', compact('requests'));
    }

    public function updateMaintenanceStatus(Request $request, $id)
    {
        $maintenance = MaintenanceRequest::findOrFail($id);
        $maintenance->update(['status' => $request->status]);

        ActivityHistory::create([
            'user_id'       => $maintenance->user_id,
            'activity_type' => 'maintenance',
            'description'   => 'Maintenance request "' . $maintenance->title . '" updated to ' . $request->status,
        ]);

        return redirect('/admin/maintenance')->with('success', 'Maintenance status updated.');
    }
}
