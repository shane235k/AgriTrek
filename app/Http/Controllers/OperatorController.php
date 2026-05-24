<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Farmer;
use App\Models\Land;

class OperatorController extends Controller
{
    public function dashboard()
    {
        // Load farmers with their schemes and lands
        $farmers = Farmer::with(['schemes', 'lands'])->latest()->get();
        $totalLands = Land::count();

        return view('operator.dashboard', compact('farmers', 'totalLands'));
    }

    public function create()
    {
        return view('operator.farmers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'phone' => 'required|string|size:10|unique:farmers',
            'aadhar_number' => 'required|string|size:12|unique:farmers',
            'address' => 'required|string',
            'village' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'pincode' => 'required|string|size:6',
        ]);

        Farmer::create($validated);

        return redirect()->route('operator.dashboard')->with('success', 'Farmer added successfully!');
    }

    public function createLand(Farmer $farmer)
    {
        return view('operator.lands.create', compact('farmer'));
    }

    public function storeLand(Request $request, Farmer $farmer)
    {
        $validated = $request->validate([
            'khasra_number' => 'required|string|max:255',
            'area_in_acres' => 'required|numeric|min:0.01',
            'land_type' => 'required|string|in:irrigated,non-irrigated,barren',
            'longitude' => 'nullable|numeric',
            'latitude' => 'nullable|numeric',
        ]);

        $farmer->lands()->create($validated);

        return redirect()->route('operator.dashboard')->with('success', 'Land details added successfully for ' . $farmer->name . '!');
    }

    public function enrollScheme(Farmer $farmer)
    {
        $schemes = \App\Models\BeneficiaryScheme::all();
        return view('operator.schemes.enroll', compact('farmer', 'schemes'));
    }

    public function storeScheme(Request $request, Farmer $farmer)
    {
        $validated = $request->validate([
            'scheme_id' => 'required|exists:beneficiary_schemes,id',
            'status' => 'required|string|in:applied,approved,rejected',
            'applied_date' => 'required|date',
            'approved_date' => 'nullable|date',
        ]);

        // Attach without detaching existing ones
        $farmer->schemes()->attach($validated['scheme_id'], [
            'status' => $validated['status'],
            'applied_date' => $validated['applied_date'],
            'approved_date' => $validated['approved_date'],
        ]);

        return redirect()->route('operator.dashboard')->with('success', 'Farmer successfully enrolled in scheme!');
    }
}
