<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BeneficiaryScheme;
use App\Models\Farmer;
use App\Mail\ApplicationStatusChanged;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

/**
 * BeneficiarySchemeController
 * Syllabus: Resource Controllers, Eloquent ORM CRUD, Query Builder CRUD,
 *           Form Validation, Redirections, Sending Emails
 */
class BeneficiarySchemeController extends Controller
{
    /**
     * List all schemes.
     * Syllabus: Eloquent ORM (index), Passing Data to Views
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        // Eloquent ORM with eager loading and count
        $schemes = BeneficiaryScheme::withCount('farmers')
            ->when($search, fn($q) => $q->where('scheme_name', 'like', "%{$search}%"))
            ->latest()
            ->paginate(10);

        return view('admin.schemes.index', compact('schemes', 'search'));
    }

    public function create()
    {
        return view('admin.schemes.create');
    }

    /**
     * Store a new scheme.
     * Syllabus: Query Builder CRUD (INSERT), Form Validation, Redirections
     */
    public function store(Request $request)
    {
        // Validation (Syllabus: Form Validation, Validation Rules)
        $validated = $request->validate([
            'scheme_name'          => 'required|string|max:255|unique:beneficiary_schemes',
            'description'          => 'required|string',
            'eligibility_criteria' => 'required|string',
            'amount'               => 'required|numeric|min:0',
            'subsidy_amount'       => 'nullable|numeric|min:0',
            'last_date'            => 'nullable|date|after:today',
            'is_active'            => 'nullable|boolean',
        ]);

        // Query Builder INSERT (Syllabus: Query Builder CRUD)
        $id = DB::table('beneficiary_schemes')->insertGetId([
            'scheme_name'          => $validated['scheme_name'],
            'description'          => $validated['description'],
            'eligibility_criteria' => $validated['eligibility_criteria'],
            'amount'               => $validated['amount'],
            'subsidy_amount'       => $validated['subsidy_amount'] ?? $validated['amount'],
            'last_date'            => $validated['last_date'] ?? null,
            'is_active'            => $request->has('is_active') ? 1 : 1,
            'created_at'           => now(),
            'updated_at'           => now(),
        ]);

        return redirect()->route('admin.schemes.index')
            ->with('success', 'Scheme created successfully!');
    }

    /**
     * Show a scheme with its enrolled farmers.
     */
    public function show(BeneficiaryScheme $scheme)
    {
        $scheme->load('farmers');
        return view('admin.schemes.show', compact('scheme'));
    }

    public function edit(BeneficiaryScheme $scheme)
    {
        return view('admin.schemes.edit', compact('scheme'));
    }

    /**
     * Update a scheme.
     * Syllabus: Eloquent ORM (update), Form Validation
     */
    public function update(Request $request, BeneficiaryScheme $scheme)
    {
        $validated = $request->validate([
            'scheme_name'          => 'required|string|max:255|unique:beneficiary_schemes,scheme_name,' . $scheme->id,
            'description'          => 'required|string',
            'eligibility_criteria' => 'required|string',
            'amount'               => 'required|numeric|min:0',
            'subsidy_amount'       => 'nullable|numeric|min:0',
            'last_date'            => 'nullable|date',
        ]);

        $scheme->update($validated);

        return redirect()->route('admin.schemes.index')
            ->with('success', 'Scheme updated successfully!');
    }

    /**
     * Delete a scheme.
     * Syllabus: Eloquent ORM (delete)
     */
    public function destroy(BeneficiaryScheme $scheme)
    {
        $scheme->delete();
        return redirect()->route('admin.schemes.index')
            ->with('success', 'Scheme deleted successfully!');
    }

    /**
     * Update enrollment (application) status for a farmer.
     * Syllabus: Eloquent ORM, Sending Emails, Redirections
     */
    public function updateEnrollmentStatus(Request $request, BeneficiaryScheme $scheme, Farmer $farmer)
    {
        $validated = $request->validate([
            'status'  => 'required|in:applied,approved,rejected,disbursed',
            'remarks' => 'nullable|string|max:500',
        ]);

        $updateData = [
            'status'     => $validated['status'],
            'updated_at' => now(),
        ];

        if ($validated['status'] === 'approved') {
            $updateData['approved_date'] = now();
        }

        // Eloquent ORM pivot update
        $scheme->farmers()->updateExistingPivot($farmer->id, $updateData);

        // Send email notification (Syllabus: Sending Emails)
        if ($farmer->email) {
            try {
                Mail::to($farmer->email)->send(
                    new ApplicationStatusChanged($farmer, $scheme, $validated['status'], $validated['remarks'] ?? null)
                );
            } catch (\Exception $e) {
                // Mail failure should not block the response
                logger()->warning('Mail send failed: ' . $e->getMessage());
            }
        }

        // Create notification record
        \App\Models\Notification::create([
            'user_id' => \App\Models\User::where('email', $farmer->email)->value('id') ?? 1,
            'title'   => "Application {$validated['status']}: {$scheme->scheme_name}",
            'message' => $validated['remarks'] ?? "Your application for {$scheme->scheme_name} has been {$validated['status']}.",
            'type'    => 'scheme_status',
            'read'    => false,
        ]);

        return redirect()->route('admin.schemes.show', $scheme->id)
            ->with('success', "Status updated to '{$validated['status']}' for {$farmer->full_name}.");
    }
}
