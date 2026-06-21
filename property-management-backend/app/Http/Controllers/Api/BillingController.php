<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Billing;
use App\Models\Payment;
use App\Models\ActivityHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BillingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            return response()->json(Billing::with(['user', 'unit', 'booking', 'payment'])->orderBy('created_at', 'desc')->get());
        }
        
        return response()->json(Billing::with(['unit', 'booking', 'payment'])
            ->where(function($query) use ($user) {
                $query->where('user_id', $user->id)
                      ->orWhereHas('booking', function($q) use ($user) {
                          $q->where('user_id', $user->id);
                      });
            })
            ->orderBy('created_at', 'desc')->get());
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'booking_id' => 'nullable|exists:bookings,id',
            'user_id' => 'nullable|exists:users,id',
            'unit_id' => 'required|exists:units,id',
            'amount' => 'required|numeric|min:0',
            'period' => 'required|string',
            'due_date' => 'required|date',
        ]);

        if (!empty($validated['booking_id'])) {
            $booking = \App\Models\Booking::find($validated['booking_id']);
            if ($booking) {
                $validated['user_id'] = $booking->user_id;
            }
        }

        if (empty($validated['user_id'])) {
            return response()->json(['message' => 'user_id is required if booking_id is not provided'], 422);
        }

        $validated['status'] = 'unpaid';

        $billing = Billing::create($validated);
        return response()->json($billing, 201);
    }

    public function pay(Request $request, $id)
    {
        $billing = Billing::with('booking')->find($id);
        if (!$billing) {
            return response()->json(['message' => 'Billing not found'], 404);
        }

        $isOwner = $billing->user_id === Auth::id() || ($billing->booking && $billing->booking->user_id === Auth::id());
        
        if (!$isOwner && Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'This billing does not belong to the authenticated user.'], 403);
        }

        if ($billing->status === 'paid' || $billing->status === 'LUNAS' || $billing->status === 'lunas' || $billing->paid_at !== null) {
            return response()->json(['message' => 'Billing already paid'], 400);
        }

        $booking = $billing->booking;
        if (!$booking) {
            return response()->json(['message' => 'Billing has no associated booking'], 400);
        }

        if ($booking->status !== 'approved_waiting_payment') {
            return response()->json(['message' => 'Booking is not in waiting payment status'], 400);
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($billing, $booking) {
            // 1. Update billing
            $billing->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            // 2. Create payment record
            Payment::create([
                'billing_id' => $billing->id,
                'amount' => $billing->amount,
                'payment_date' => now(),
                'payment_method' => 'simulation',
                'transaction_id' => 'SIM-' . strtoupper(uniqid()),
                'status' => 'paid',
            ]);

            // 3. Update booking status
            $booking->update(['status' => 'active']);

            // 4. Update unit status
            $unit = $booking->unit;
            if ($unit) {
                $unit->update(['status' => 'occupied']);
            }

            // 5. Create active rental record if not exists
            if (!$booking->rental) {
                \App\Models\Rental::create([
                    'user_id' => $billing->user_id,
                    'unit_id' => $billing->unit_id,
                    'start_date' => now()->toDateString(),
                    'end_date' => null,
                    'status' => 'active',
                ]);
            }

            ActivityHistory::create([
                'user_id' => Auth::id(),
                'activity_type' => 'payment',
                'description' => 'Paid bill for ' . $billing->period . ' and activated booking',
            ]);
        });

        return response()->json([
            'message' => 'Payment successful and unit activated', 
            'billing' => $billing->fresh()->load(['booking', 'unit', 'payment'])
        ]);
    }
}
