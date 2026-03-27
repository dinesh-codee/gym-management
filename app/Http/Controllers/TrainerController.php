<?php

namespace App\Http\Controllers;

use App\Models\Trainer;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;


class TrainerController extends Controller implements HasMiddleware
{
    public static function middleware():array{
        return [
            new Middleware('permission:view trainers', only: ['index', 'show']),
            new Middleware('permission:edit trainers', only: ['edit', 'update']),
            new Middleware('permission:create trainers', only: ['create', 'store']),
            new Middleware('permission:delete trainers', only: ['destroy']),
        ];
    }
    public function index()
    {
        $trainers = Trainer::OrderBy('created_at', 'DESC')->paginate(10);

        return view('trainers.list', compact('trainers'));
    }

    public function create()
    {
        return view('trainers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:trainers,email',
            'experience' => 'nullable|string|max:255',
            'phone' => 'nullable|string|min:10',
            'address' => 'nullable|string|max:255',
            'status' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imageName = 'image.png';
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->storeAs('trainers', $imageName, 'public');
        }

        Trainer::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'experience' => $validated['experience'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'status' => $validated['status'],
            'image' => $imageName,
        ]);

        return redirect()->route('trainers.index')->with('success', 'Trainer created successfully.');
    }

    public function edit(Request $request, $id)
    {
        $trainer = Trainer::findOrFail($id);

        return view('trainers.edit', compact('trainer'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:trainers,email,'.$id,

            'experience' => 'nullable|string|max:255',
            'phone' => 'nullable|string|min:10',
            'address' => 'nullable|string|max:255',
            'status' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $trainer = Trainer::findOrFail($id);
        $imageName = $trainer->image ?? 'image.png';
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->storeAs('trainers', $imageName, 'public');
            if ($trainer->image && $trainer->image !== 'image.png' && file_exists(storage_path('app/public/trainers/'.$trainer->image))) {
                unlink(storage_path('app/public/trainers/'.$trainer->image));
            }
        }

        $trainer->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'experience' => $validated['experience'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'status' => $validated['status'],
            'image' => $imageName,
        ]);

        return redirect()->route('trainers.index')->with('success', 'Trainer updated successfully');
    }

    public function destroy(Request $request)
    {
        $id = $request->id;
        $product = Trainer::find($id);

        // JSON Format Response
        if ($product == null) {
            session()->flash('error', 'Trainer not found.');

            return response()->json([
                'status' => false,
            ]);
        }

        $product->delete();
        session()->flash('success', 'Trainer deleted successfully.');

        return response()->json([
            'status' => true,
        ]);
    }
}
