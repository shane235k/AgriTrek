<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cookie;

/**
 * HomeController
 * Syllabus: Controllers, Routing, Views, Passing Data to Views,
 *           Responses, Cookies, Sessions, Localization
 *
 * Handles public-facing pages: landing, about, contact.
 */
class HomeController extends Controller
{
    /**
     * Landing page — passes dynamic stats to view.
     * Syllabus: Controllers, Passing Data to Views
     */
    public function index()
    {
        // Dynamic stats from DB (Eloquent + Query Builder)
        $stats = [
            'total_farmers' => \App\Models\Farmer::count(),
            'total_lands'   => \App\Models\Land::count(),
            'total_schemes' => \App\Models\BeneficiaryScheme::count(),
            'total_acres'   => round(\App\Models\Land::sum('area_in_acres'), 0),
        ];

        // Shared view data — schemes for public listing
        $schemes = \App\Models\BeneficiaryScheme::where('is_active', true)
            ->latest()
            ->take(5)
            ->get();

        return view('welcome', compact('stats', 'schemes'));
    }

    /**
     * About page.
     * Syllabus: Views, Named Routes
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Contact page (GET).
     * Syllabus: Views, Old Input, CSRF Protection
     */
    public function contact()
    {
        return view('contact');
    }

    /**
     * Handle contact form submission (POST).
     * Syllabus: Request Data Retrieval, Form Validation, Query Builder CRUD,
     *           Redirections, Session (flash messages)
     */
    public function sendContact(Request $request)
    {
        // Form Validation
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'required|email|max:255',
            'message'    => 'required|string|min:20|max:2000',
        ]);

        // Query Builder CRUD (INSERT)
        DB::table('contact_messages')->insert([
            'first_name' => $validated['first_name'],
            'last_name'  => $validated['last_name'],
            'email'      => $validated['email'],
            'message'    => $validated['message'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Redirect with flash message (Session)
        return redirect()->route('contact')
            ->with('success', 'Thank you for reaching out! We will get back to you within 24 hours.');
    }

    /**
     * Switch application locale.
     * Syllabus: Localization, Cookies, Sessions
     */
    public function setLanguage(Request $request, string $locale)
    {
        // Validate locale
        $supportedLocales = ['en', 'hi'];
        if (!in_array($locale, $supportedLocales)) {
            $locale = 'en';
        }

        // Store in session (Syllabus: Sessions)
        $request->session()->put('locale', $locale);

        // Also store in cookie for persistence (Syllabus: Cookies)
        Cookie::queue('locale', $locale, 60 * 24 * 30); // 30 days

        return redirect()->back()
            ->with('info', 'Language changed successfully.');
    }
}
