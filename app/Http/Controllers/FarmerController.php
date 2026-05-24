<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Farmer;
use App\Services\FarmerRegistryService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\FarmerRegistered;
use App\Rules\ValidAadhaar;


class FarmerController extends Controller
{
    protected $registryService;

    public function __construct(FarmerRegistryService $registryService)
    {
        $this->registryService = $registryService;
    }

    public function index(Request $request)
    {
        $farmers = Farmer::with('lands')
            ->when($request->search, fn($q) =>
                $q->where('full_name','like',"%{$request->search}%")
                  ->orWhere('village','like',"%{$request->search}%")
                  ->orWhere('phone','like',"%{$request->search}%")
                  ->orWhere('unique_farmer_id','like',"%{$request->search}%")
            )
            ->when($request->status, fn($q) =>
                $q->where('registration_status', $request->status)
            )
            ->latest()
            ->paginate(15);

        $stats = [
            'total' => Farmer::count(),
            'verified' => Farmer::where('verification_status', 'verified')->count(),
            'pending' => Farmer::where('registration_status', 'pending')->count(),
            'avg_sustainability' => round(Farmer::avg('sustainability_score'), 1),
            'crop_distribution' => Farmer::select('primary_crop', \DB::raw('count(*) as count'))
                ->groupBy('primary_crop')
                ->pluck('count', 'primary_crop'),
            'registration_growth' => Farmer::select(\DB::raw('DATE(created_at) as date'), \DB::raw('count(*) as count'))
                ->groupBy('date')
                ->orderBy('date', 'desc')
                ->limit(7)
                ->pluck('count', 'date')
        ];

        $search = $request->search;

        return view('admin.farmers.index', compact('farmers', 'stats', 'search'));
    }

    public function create()
    {
        return view('farmers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|size:10|unique:farmers',
            'email' => 'nullable|email|max:255',
            'gender' => 'required|in:Male,Female,Other',
            'date_of_birth' => 'required|date',
            'aadhaar_number' => ['required','string','size:12','unique:farmers', new ValidAadhaar],
            'state' => 'required|string',
            'district' => 'required|string',
            'village' => 'required|string',
            'pincode' => 'required|string|size:6',
            'farming_experience' => 'required|integer',
            'primary_crop' => 'required|string',
            'farming_type' => 'required|string',
            'annual_income' => 'required|numeric',
            'profile_photo' => 'nullable|image|max:2048',
            'documents' => 'nullable|array',
            'documents.*' => 'file|max:5120'
        ]);

        // Generate Unique ID
        $validated['unique_farmer_id'] = $this->registryService->generateFarmerId();
        $validated['registration_status'] = 'completed';
        $validated['verification_status'] = 'pending';
        $validated['sustainability_score'] = rand(60, 95); // Simulated AI score

        if ($request->hasFile('profile_photo')) {
            $validated['profile_photo'] = $request->file('profile_photo')->store('farmers/profiles', 'public');
        }

        $farmer = Farmer::create($validated);

        // Store Documents
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                $path = $file->store('farmers/documents', 'public');
                $farmer->documents()->create([
                    'document_type' => $file->getClientOriginalName(),
                    'document_path' => $path,
                    'verification_status' => 'pending',
                    'uploaded_at' => now()
                ]);
            }
        }

        // Dispatch Realtime Event
        event(new \App\Events\FarmerRegistered($farmer));

        // Send Registration Email (Syllabus: Sending Emails)
        if ($farmer->email) {
            try {
                Mail::to($farmer->email)->send(new FarmerRegistered($farmer));
            } catch (\Exception $e) {
                logger()->warning('Farmer registration email failed: ' . $e->getMessage());
            }
        }

        // Log Activity
        $farmer->internalLogs()->create([
            'activity'   => 'Identity Initialization: ' . $farmer->unique_farmer_id,
            'ip_address' => $request->ip(),
            'device_info'=> $request->userAgent()
        ]);

        return redirect()->route('admin.farmers.show', $farmer->id)
            ->with('success', 'Farmer registration complete! Digital ID generated.');
    }

    public function show($id)
    {
        $farmer = Farmer::with(['lands', 'schemes', 'documents', 'internalLogs'])->findOrFail($id);
        
        $aiInsights = $this->registryService->generateAiInsights($farmer);
        $eligibleSchemes = $this->registryService->detectEligibility($farmer);
        
        return view('farmers.show', compact('farmer', 'aiInsights', 'eligibleSchemes'));
    }

    public function identityCard($id)
    {
        $farmer = Farmer::findOrFail($id);
        return view('farmers.identity_card', compact('farmer'));
    }

    public function edit(Farmer $farmer)
    {
        return view('farmers.edit', compact('farmer'));
    }

    public function update(Request $request, Farmer $farmer)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|size:10|unique:farmers,phone,' . $farmer->id,
            'email' => 'nullable|email|max:255',
            'verification_status' => 'required|in:unverified,pending,verified,rejected',
            'sustainability_score' => 'required|integer|min:0|max:100',
        ]);

        $farmer->update($validated);

        return redirect()->route('admin.farmers.index')->with('success', 'Farmer updated successfully!');
    }

    public function destroy(Farmer $farmer)
    {
        $farmer->delete();
        return redirect()->route('admin.farmers.index')->with('success', 'Farmer deleted successfully!');
    }
}
