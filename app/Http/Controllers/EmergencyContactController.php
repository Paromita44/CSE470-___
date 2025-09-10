<?php

namespace App\Http\Controllers;

use App\Models\EmergencyContact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmergencyContactController extends Controller
{
    // List all contacts for the logged-in user
    public function index()
    {
        $contacts = EmergencyContact::where('user_id', Auth::id())->get();
        return view('contacts.index', compact('contacts'));
    }

    // Show create form
    public function create()
    {
        return view('contacts.create');
    }

    // Store a new contact
    public function store(Request $request)
    {
        $data = $request->validate([
            'contact_name'  => 'required|string|max:255',
            'contact_phone' => 'required|string|max:20',
            'relationship'  => 'required|string|max:255',
        ]);

        EmergencyContact::create([
            'user_id'       => Auth::id(),
            'contact_name'  => $data['contact_name'],
            'contact_phone' => $data['contact_phone'],
            'relationship'  => $data['relationship'],
        ]);

        return redirect()->route('contacts.index')
            ->with('success', 'Emergency contact added successfully.');
    }

    // Show edit form
    public function edit($id)
    {
        $contact = EmergencyContact::where('user_id', Auth::id())->findOrFail($id);
        return view('contacts.edit', compact('contact'));
    }

    // Update a contact
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'contact_name'  => 'required|string|max:255',
            'contact_phone' => 'required|string|max:20',
            'relationship'  => 'required|string|max:255',
        ]);

        $contact = EmergencyContact::where('user_id', Auth::id())->findOrFail($id);
        $contact->update($data);

        return redirect()->route('contacts.index')
            ->with('success', 'Emergency contact updated successfully.');
    }

    // Delete a contact
    public function destroy($id)
    {
        $contact = EmergencyContact::where('user_id', Auth::id())->findOrFail($id);
        $contact->delete();

        return redirect()->route('contacts.index')
            ->with('success', 'Emergency contact deleted successfully.');
    }
}