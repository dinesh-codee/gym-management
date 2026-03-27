<?php

namespace App\Http\Controllers;

use App\Models\ContactUs;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;


class ContactusController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view contact us', only: ['index', 'show']),
            new Middleware('permission:edit contact us', only: ['edit', 'update']),
            new Middleware('permission:create contact us', only: ['create', 'store']),
            new Middleware('permission:delete contact us', only: ['destroy']),
        ];
    }

    public function index()
    {
        $contacts = ContactUs::orderBy('created_at', 'DESC')->paginate(10);

        return view('contacts.list', compact('contacts'));
    }

    public function create()
    {
        return view('contacts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            // dd('hey'),
            'message' => 'required|string|max:1000',
        ]);
        ContactUs::create($validated);

        return redirect()->route('contact-us.index')->with('success', 'User created successfully.');

    }

    public function edit($id)
    {
        $contact = ContactUs::findOrfail($id);

        return view('contacts.edit', compact('contact'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:1000',
        ]);

        $contact = ContactUs::findOrFail($id);
        $contact->update($validated);

        return redirect()->route('contact-us.index')->with('success', 'User updated successfully.');
    }

    public function destroy(Request $request)
    {
        $id = $request->id;
        $permission = ContactUs::find($id);

        // JSON Format Response
        if ($permission == null) {
            session()->flash('error', 'Permission not found.');

            return response()->json([
                'status' => false,
            ]);
        }

        $permission->delete();
        session()->flash('success', 'Permission deleted successfully.');

        return response()->json([
            'status' => true,
        ]);
    }

    // Store from Frontend
    public function storecontact(Request $request)
    {
        // dd('hey');
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:1000',
        ]);

        ContactUs::create($validated);

        return redirect()->route('welcome.home');

    }
}
