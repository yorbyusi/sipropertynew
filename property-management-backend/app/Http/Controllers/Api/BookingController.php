<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Unit;
use App\Models\ActivityHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            return response()->json(Booking::with(['user', 'unit', 'billing'])->orderBy('created_at', 'desc')->get());
        }
        return response()->json(Booking::with(['unit', 'billing'])->where('user_id', $user->id)->orderBy('created_at', 'desc')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'unit_id' => 'required|exists:units,id',
            'booking_date' => 'required|date',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'notes' => 'nullable|string',
        ]);

        $unit = Unit::find($request->unit_id);
        if ($unit->status !== 'available') {
            return response()->json(['message' => 'Unit is not available'], 400);
        }

        // Check if user already has a pending booking for this unit
        $existing = Booking::where('user_id', Auth::id())
            ->where('unit_id', $request->unit_id)
            ->where('status', 'pending')
            ->first();

        if ($existing) {
            return response()->json(['message' => 'You already have a pending booking for this unit'], 400);
        }

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'unit_id' => $request->unit_id,
            'booking_date' => $request->booking_date,
            'start_date' => $request->start_date ?? null,
            'end_date' => $request->end_date ?? null,
            'status' => 'pending',
            'notes' => $request->notes,
        ]);

        ActivityHistory::create([
            'user_id' => Auth::id(),
            'activity_type' => 'booking',
            'description' => 'Created booking for ' . $unit->name,
        ]);

        return response()->json($booking->load('unit'), 201);
    }

    public function approve($id)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $booking = Booking::with('unit')->find($id);
        if (!$booking) {
            return response()->json(['message' => 'Booking not found'], 404);
        }

        if ($booking->status !== 'pending') {
            return response()->json(['message' => 'Booking is not in pending status'], 400);
        }

        $unit = $booking->unit;
        if ($unit->status !== 'available') {
            return response()->json(['message' => 'Unit is not available anymore'], 400);
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($booking, $unit) {
            $booking->update([
                'status' => 'approved_waiting_payment',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);

            // Update unit status to reserved
            $unit->update(['status' => 'reserved']);

            // Auto-create first billing if not exists
            if (!$booking->billing) {
                \App\Models\Billing::create([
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

        return response()->json($booking->fresh()->load(['user', 'unit', 'billing']));
    }

    public function reject($id)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $booking = Booking::with('unit')->find($id);
        if (!$booking) {
            return response()->json(['message' => 'Booking not found'], 404);
        }

        if (!in_array($booking->status, ['pending', 'approved_waiting_payment'])) {
            return response()->json(['message' => 'Booking cannot be rejected in current status'], 400);
        }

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

        return response()->json($booking->fresh()->load(['user', 'unit']));
    }
}
