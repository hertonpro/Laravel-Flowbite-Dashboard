<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $contacts = Contact::latest()->paginate(10);
        return view('admin.contacts.index', compact('contacts'));
    }

    public function show(Contact $contact)
    {
        // Ouvrir un message le marque comme lu (il disparaît des notifications)
        if ($contact->status === 'new') {
            $contact->update(['status' => 'read']);
        }

        return view('admin.contacts.show', compact('contact'));
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('admin.contacts.index')->with('success', 'Contact deleted successfully.');
    }

    public function markAllAsRead()
    {
        Contact::where('status', 'new')->update(['status' => 'read']);

        return redirect()->back()->with('success', 'Tous les messages ont été marqués comme lus.');
    }

    public function markAsRead(Contact $contact)
    {
        $contact->update(['status' => 'read']);
        return redirect()->back()->with('success', 'Contact marked as read.');
    }
}
