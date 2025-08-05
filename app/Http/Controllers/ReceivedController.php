<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReceivedController extends Controller
{
    public function index()
    {
        return view('received.index');
    }

    // Handle update payment
    public function update(Request $request)
    {
        $request->validate([
            'guest_id' => 'required|string|exists:guests,guest_id',
            'payment_method' => 'required|string|max:255',
            'currency' => 'required|string|max:10',
            'amount' => 'required|numeric|min:0',
        ]);

        DB::table('guests')
            ->where('guest_id', $request->guest_id)
            ->update([
                'payment_method' => $request->payment_method,
                'currency' => $request->currency,
                'amount' => $request->amount,
            ]);

        return redirect()->route('received.index')->with('success', 'Payment updated successfully for guest ID: ' . $request->guest_id);
    }
}
