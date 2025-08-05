<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\GuestsExport;
use App\Imports\GuestsImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;

class GuestController extends Controller
{
    public function index()
    {
        $guests = DB::table('guests')->paginate(10); // Show 10 guests per page
        return view('guest.index', compact('guests'));
    }

    public function create()
    {
        return view('guest.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'guest_id' => 'required|string|max:200|unique:guests,guest_id',
            'name' => 'required|string|max:200',
            'payment_method' => 'nullable|string|max:200',
            'currency' => 'nullable|string|max:100',
            'amount' => 'nullable|numeric'
        ]);

        DB::table('guests')->insert([
            'guest_id' => $request->guest_id,
            'name' => $request->name,
            'payment_method' => $request->payment_method,
            'currency' => $request->currency,
            'amount' => $request->amount
        ]);

        return redirect()->route('guests.index')->with('success', 'Guest created successfully.');
    }

    public function edit($id)
    {
        $guest = DB::table('guests')->where('id', $id)->first();
        return view('guest.edit', compact('guest'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'guest_id' => 'required|string|max:200|unique:guests,guest_id,' . $id,
            'name' => 'required|string|max:200',
            'payment_method' => 'nullable|string|max:200',
            'currency' => 'nullable|string|max:100',
            'amount' => 'nullable|numeric'
        ]);

        DB::table('guests')->where('id', $id)->update([
            'guest_id' => $request->guest_id,
            'name' => $request->name,
            'payment_method' => $request->payment_method,
            'currency' => $request->currency,
            'amount' => $request->amount
        ]);

        return redirect()->route('guests.index')->with('success', 'Guest updated successfully.');
    }

    public function destroy($id)
    {
        DB::table('guests')->where('id', $id)->delete();
        return redirect()->route('guests.index')->with('success', 'Guest deleted successfully.');
    }



    public function export()
    {
        return Excel::download(new GuestsExport, 'guests.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls'
        ]);
        // Uncomment this line to enable import
        Excel::import(new GuestsImport, $request->file('file'));
        return back()->with('success', 'Guests imported successfully.');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('login');
    }
}

