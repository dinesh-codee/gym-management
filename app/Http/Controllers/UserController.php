<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role as ModelsRole;

class UserController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view users', only: ['index', 'show']),
            new Middleware('permission:edit users', only: ['edit', 'update']),
            new Middleware('permission:create users', only: ['create', 'store']),
            new Middleware('permission:delete users', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::latest()->paginate(10);

        return view('users.list', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = ModelsRole::orderBy('name', 'ASC')->get();

        return view('users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'confirm_password' => 'required|same:password',
        ]);

        if ($validator->fails()) {
            return redirect()->route('users.create')->withInput()->withErrors($validator);
        }
        $user = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => bcrypt($request->input('password')),
        ]);

        // if ($request->filled('roles')) {
        //     $user->syncRoles($request->roles);
        // }

        $role = $request->input('role', 'user'); 
        $user->assignRole($role);

        // TRAINER ROLE
        if ($role === 'trainer') {
            Trainer::create([
                'user_id' => $user->id,
                'phone' => $request->phone,
                'address' => $request->address,
                'experience' => $request->experience,
                'status' => true,
            ]);
        }

        if ($role === 'member') {
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $filename = time().'_'.$user->id.'.'.$image->getClientOriginalExtension();
                $imagePath = $image->storeAs('members', $filename, 'public');
            } else {
                // No file uploaded, use default image
                $imagePath = 'members/default.png';
            }

            Member::create([
                'user_id' => $user->id,
                'phone' => $request->phone,
                'address' => $request->address,
                'package' => $request->package,
                'image' => $imagePath,
            ]);
        }

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = ModelsRole::orderBy('name', 'ASC')->get();
        $hasRoles = $user->roles->pluck('id');
        // dd($hasRoles);

        return view('users.edit', compact('user', 'roles', 'hasRoles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id.',id',
        ]);

        if ($validator->fails()) {
            return redirect()->route('users.edit', $id)->withInput()->withErrors($validator);
        }
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->save();

        $user->syncRoles($request->roles);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');

        // $user->update($request->only('name', 'email'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $id = $request->id;
        $user = User::find($id);

        if ($user == null) {
            session()->flash('error', 'User Not Found.');

            return response()->json([
                'status' => false,
            ]);
        }

        $user->delete();

        session()->flash('success', 'User deleted successfully.');

        return response()->json([
            'status' => true,
        ]);
    }

    // MEMBERS INDEX
    public function membersIndex()
    {
        // $members = Member::latest()->with('user')->get();
        // $members = User::role('member')->with('member')->paginate(10);
        $members = Member::with('user')->latest()->paginate(10);

        return view('members.list', compact('members'));
    }

    // MEMBERS CREATE
    public function membersCreate(Request $request)
    {
        $members = User::role('member')->with('member')->get();

        return view('members.create', compact('members'));
    }

    public function membersStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email',
            'payment' => 'nullable|in:paid,due',
            'payment_method' => 'nullable|in:bank,cash,esewa,wallet',
            'password' => 'required|min:8',
            'confirm_password' => 'required|same:password',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->storeAs('members', $imageName, 'public');
        } else {
            $imageName = 'default.jpg';
        }

        Member::create([
            'name' => $request->name,
            'email' => $request->email,
            'payment' => $request->payment,
            'payment_method' => $request->payment_method,
            'password' => Hash::make($request->password),
            'image' => $imageName,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('members.index')->with('success', 'Member created successfully.');
    }

    public function membersEdit($id)
    {

        $member = Member::find($id);

        return view('members.edit', compact('member'));

    }

    public function membersUpdate(Request $request, $id)
    {
        $member = Member::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email,'.$member->id,
            'payment' => 'required|in:paid,due',
            'payment_method' => 'nullable|in:bank,cash',
            'password' => 'nullable|min:8',
            'confirm_password' => 'nullable|same:password',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        // FIX: Start with the existing image name
        $imageName = $member->image;

        if ($request->hasFile('image')) {
            // Optional: Delete old image file from storage if it exists and isn't a default
            if ($member->image && $member->image !== 'default.jpg') {
                \Storage::disk('public')->delete('members/'.$member->image);
            }

            $image = $request->file('image');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->storeAs('members', $imageName, 'public');
        }

        // Update model properties
        $member->name = $validated['name'];
        $member->email = $validated['email'];
        $member->payment = $validated['payment'];
        $member->payment_method = $validated['payment_method'] ?? $member->payment_method;

        // FIX: Assign the $imageName string, NOT the file object from $validated
        $member->image = $imageName;

        if (! empty($validated['password'])) {
            $member->password = \Hash::make($validated['password']);
        }

        $member->save();

        return redirect()->route('members.index')->with('success', 'Member updated successfully!');
    }


    public function membersDestroy(Request $request) {
        $id = $request->id;
        $member = Member::find($id);

        if ($member == null) {
            session()->flash('error', 'Member Not Found.');

            return response()->json([
                'status' => false,
            ]);
        }

        $member->delete();

        session()->flash('success', 'Member deleted successfully.');

        return response()->json([
            'status' => true,
        ]);
    }
}
