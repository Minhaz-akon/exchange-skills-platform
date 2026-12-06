<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Skill;
use App\Models\ExchangeRequest;
use Illuminate\Http\Request;

class ExchangeRequestController extends Controller
{
    // Send a new exchange request
    public function store(Request $request, Skill $skill)
    {
        if ($skill->user_id === auth()->id()) {
            return back()->with('error', 'You cannot send a request for your own skill.');
        }

        $validated = $request->validate([
            'message' => 'nullable|string|max:1000',
        ]);

        $existingRequest = ExchangeRequest::where('sender_id', auth()->id())
            ->where('skill_id', $skill->id)
            ->whereIn('status', ['pending', 'accepted'])
            ->exists();

        if ($existingRequest) {
            return back()->with('error', 'You have already sent a request for this skill.');
        }

        ExchangeRequest::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $skill->user_id,
            'skill_id' => $skill->id,
            'message' => $validated['message'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Exchange request sent successfully!');
    }

    // View sent requests
    public function sent()
    {
        $requests = ExchangeRequest::with(['receiver', 'skill'])
            ->where('sender_id', auth()->id())
            ->latest()
            ->get();

        return view('exchange-requests.sent', compact('requests'));
    }

    // View received requests
    public function received()
    {
        $requests = ExchangeRequest::with(['sender', 'skill'])
            ->where('receiver_id', auth()->id())
            ->latest()
            ->get();

        return view('exchange-requests.received', compact('requests'));
    }

    // Accept a request
    public function accept(ExchangeRequest $exchangeRequest)
    {
        abort_unless($exchangeRequest->receiver_id === auth()->id(), 403);

        if ($exchangeRequest->status !== 'pending') {
            return back()->with('error', 'This request cannot be accepted.');
        }

        $exchangeRequest->update([
            'status' => 'accepted',
        ]);

        Conversation::firstOrCreate(
        [
            'exchange_request_id' => $exchangeRequest->id,
        ],
        [
            'user_one_id' => $exchangeRequest->sender_id,
            'user_two_id' => $exchangeRequest->receiver_id,
        ]
    );

        return back()->with('success', 'Exchange request accepted!');
    }

    // Reject a request
    public function reject(ExchangeRequest $exchangeRequest)
    {
        abort_unless($exchangeRequest->receiver_id === auth()->id(), 403);

        if ($exchangeRequest->status !== 'pending') {
            return back()->with('error', 'This request cannot be rejected.');
        }

        $exchangeRequest->update([
            'status' => 'rejected',
        ]);

        return back()->with('success', 'Exchange request rejected!');
    }

    // Mark an accepted request as completed
    public function complete(ExchangeRequest $exchangeRequest)
    {
        abort_unless(
            in_array(auth()->id(), [
                $exchangeRequest->sender_id,
                $exchangeRequest->receiver_id,
            ]),
            403
        );

        if ($exchangeRequest->status !== 'accepted') {
            return back()->with('error', 'Only accepted requests can be completed.');
        }

        $exchangeRequest->update([
            'status' => 'completed',
        ]);

        return back()->with('success', 'Exchange marked as completed!');
    }
}
