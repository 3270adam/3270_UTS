<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function create(Transaction $transaction)
    {
        if ($transaction->user_id != Auth::id()) {
            abort(403);
        }

        if ($transaction->status != 'success') {
            abort(403);
        }

        if ($transaction->review) {
            return redirect()->back()
                ->with('error', 'Review sudah diberikan.');
        }

        if ($transaction->event->date->isFuture()) {
            return redirect()->back()
                ->with('error', 'Review hanya dapat diberikan setelah acara selesai.');
        }

        return view('review.create', compact('transaction'));
    }

    public function store(Request $request, Transaction $transaction)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|min:10|max:1000'
        ]);

        Review::create([

            'transaction_id' => $transaction->id,

            'event_id' => $transaction->event_id,

            'user_id' => Auth::id(),

            'rating' => $request->rating,

            'review' => $request->review

        ]);

        return redirect()
            ->route('ticket.show', $transaction)
            ->with('success', 'Terima kasih atas ulasannya.');
    }
}
