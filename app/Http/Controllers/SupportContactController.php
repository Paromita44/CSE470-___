<?php

namespace App\Http\Controllers;

use App\Models\SupportContact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupportContactController extends Controller
{
    // User-facing directory page
    public function index(Request $request)
    {
        $query = SupportContact::active()->verified();

        // Apply filters
        if ($request->filled('type')) {
            $query->byType($request->type);
        }

        if ($request->filled('area')) {
            $query->byArea($request->area);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('services_offered', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $contacts = $query->orderBy('type')->orderBy('name')->get();

        // Get filter options
        $areas = SupportContact::active()->verified()
                    ->distinct()
                    ->pluck('area')
                    ->sort();

        $types = [
            'ngo' => 'NGOs & Women\'s Organizations',
            'police' => 'Police Stations',
            'helpline' => 'Emergency Helplines',
            'legal_aid' => 'Legal Aid',
            'medical' => 'Medical Support'
        ];

        return view('support.directory', compact('contacts', 'areas', 'types'));
    }

    // Admin management methods
    public function adminIndex()
    {
        if (!Auth::user()->is_admin) {
            abort(403);
        }

        $contacts = SupportContact::orderBy('created_at', 'desc')->get();
        return view('admin.support-contacts.index', compact('contacts'));
    }

    public function create()
    {
        if (!Auth::user()->is_admin) {
            abort(403);
        }

        return redirect()->route('admin.support-contacts.index');
    }

    public function store(Request $request)
    {
        if (!Auth::user()->is_admin) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:ngo,police,helpline,legal_aid,medical',
            'phone_primary' => 'required|string|max:20',
            'phone_secondary' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'required|string',
            'area' => 'required|string|max:255',
            'services_offered' => 'required|string',
            'availability' => 'required|string|max:100',
            'description' => 'nullable|string',
            'website' => 'nullable|url|max:255'
        ]);

        SupportContact::create($request->all());

        return redirect()->route('admin.support-contacts.index')
                        ->with('success', 'Support contact added successfully!');
    }

    public function edit(SupportContact $supportContact)
    {
        if (!Auth::user()->is_admin) {
            abort(403);
        }

        return view('admin.support-contacts.edit', compact('supportContact'));
    }

    public function update(Request $request, SupportContact $supportContact)
    {
        if (!Auth::user()->is_admin) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:ngo,police,helpline,legal_aid,medical',
            'phone_primary' => 'required|string|max:20',
            'phone_secondary' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'required|string',
            'area' => 'required|string|max:255',
            'services_offered' => 'required|string',
            'availability' => 'required|string|max:100',
            'description' => 'nullable|string',
            'website' => 'nullable|url|max:255'
        ]);

        $supportContact->update(array_merge($request->all(), ['is_verified' => $request->boolean('is_verified'), 'is_active' => $request->boolean('is_active')]));

        return redirect()->route('admin.support-contacts.index')
                        ->with('success', 'Support contact updated successfully!');
    }

    public function destroy(SupportContact $supportContact)
    {
        if (!Auth::user()->is_admin) {
            abort(403);
        }

        $supportContact->delete();

        return redirect()->route('admin.support-contacts.index')
                        ->with('success', 'Support contact deleted successfully!');
    }

    // Toggle verification status
    public function toggleVerification(SupportContact $supportContact)
    {
        if (!Auth::user()->is_admin) {
            abort(403);
        }

        $supportContact->update([
            'is_verified' => !$supportContact->is_verified
        ]);

        return back()->with('success', 'Verification status updated!');
    }

    // Toggle active status
    public function toggleActive(SupportContact $supportContact)
    {
        if (!Auth::user()->is_admin) {
            abort(403);
        }

        $supportContact->update([
            'is_active' => !$supportContact->is_active
        ]);

        return back()->with('success', 'Active status updated!');
    }
}