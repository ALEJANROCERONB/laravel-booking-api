<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Booking::with(['room', 'guest']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('from') && $request->has('to')) {
            $query->whereBetween('check_in', [$request->from, $request->to]);
        }

        $bookings = $query->orderByDesc('created_at')->paginate(20);

        return response()->json($bookings);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'room_id'    => 'required|exists:rooms,id',
            'guest_name' => 'required|string|max:100',
            'guest_email'=> 'required|email',
            'check_in'   => 'required|date|after:today',
            'check_out'  => 'required|date|after:check_in',
            'guests'     => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($validated) {
            $room = Room::lockForUpdate()->findOrFail($validated['room_id']);

            $conflict = Booking::where('room_id', $validated['room_id'])
                ->where('status', '!=', 'cancelled')
                ->where(function ($q) use ($validated) {
                    $q->whereBetween('check_in', [$validated['check_in'], $validated['check_out']])
                      ->orWhereBetween('check_out', [$validated['check_in'], $validated['check_out']]);
                })->exists();

            if ($conflict) {
                return response()->json(['error' => 'Room not available for selected dates'], 409);
            }

            $nights = \Carbon\Carbon::parse($validated['check_in'])
                ->diffInDays($validated['check_out']);

            $booking = Booking::create([
                ...$validated,
                'total_price' => $room->price_per_night * $nights,
                'status'      => 'confirmed',
            ]);

            return response()->json($booking->load('room'), 201);
        });
    }

    public function show(Booking $booking): JsonResponse
    {
        return response()->json($booking->load(['room', 'guest']));
    }

    public function update(Request $request, Booking $booking): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'sometimes|in:confirmed,cancelled,checked_in,checked_out',
            'notes'  => 'sometimes|string|max:500',
        ]);

        $booking->update($validated);

        return response()->json($booking);
    }

    public function destroy(Booking $booking): JsonResponse
    {
        if ($booking->status === 'checked_in') {
            return response()->json(['error' => 'Cannot cancel an active booking'], 422);
        }

        $booking->update(['status' => 'cancelled']);

        return response()->json(['message' => 'Booking cancelled']);
    }

    public function availability(Request $request): JsonResponse
    {
        $request->validate([
            'check_in'  => 'required|date|after:today',
            'check_out' => 'required|date|after:check_in',
            'guests'    => 'sometimes|integer|min:1',
        ]);

        $bookedRoomIds = Booking::where('status', '!=', 'cancelled')
            ->where(function ($q) use ($request) {
                $q->whereBetween('check_in', [$request->check_in, $request->check_out])
                  ->orWhereBetween('check_out', [$request->check_in, $request->check_out]);
            })->pluck('room_id');

        $rooms = Room::whereNotIn('id', $bookedRoomIds)
            ->when($request->guests, fn($q) => $q->where('capacity', '>=', $request->guests))
            ->get();

        return response()->json($rooms);
    }
}
