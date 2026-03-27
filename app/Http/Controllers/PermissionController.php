<?php

namespace App\Http\Controllers;

// Import necessary classes
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class PermissionController extends Controller implements HasMiddleware
{
    public static function middleware():array{
        return [
            new Middleware('permission:view permissions', only: ['index', 'show']),
            new Middleware('permission:edit permissions', only: ['edit', 'update']),
            new Middleware('permission:create permissions', only: ['create', 'store']),
            new Middleware('permission:delete permissions', only: ['destroy']),
        ];
    }
    // Method to show permissions list
    public function index()
    {
        $permissions = Permission::orderBy('created_at', 'DESC')->paginate(10);
        return view('permissions.list', [
            'permissions' => $permissions,
        ]);
    }

    // Method to show create permission form
    public function create()
    {
        return view('permissions.create');
    }

    // Method to store new permission
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:permissions|min:3',
        ]);
        if ($validator->passes()) {
            Permission::create([
                // Db name   Form name
                'name' => $request->name,
            ]);

            return redirect()->route('permissions.index')->with('success', 'Permission created successfully.');
        } else {
            // Store permission logic here
            return redirect()->route('permissions.create')->withInput()->withErrors($validator);
        }
    }

    // Method to show edit permission form
    public function edit($id)
    {
        $permission = Permission::findById($id);

        return view('permissions.edit', compact('permission'));
    }

    // Method to update permission
    public function update(Request $request, $id)
    {
        // dd('Update Code here');
        $permission = Permission::findById($id);
        $validator = Validator::make($request->all(), [
            'name' => 'required|min:3|unique:permissions,name,'.$id.'id'
        ]);
        if ($validator->passes()) {
            $permission->update([
                'name' => $request->name,
            ]);

            return redirect()->route('permissions.index')->with('success', 'Permission updated successfully.');
        } else {
            // Store permission logic here
            return redirect()->route('permissions.edit', $id)->withInput()->withErrors($validator);
        };
    }

    // Method to delete permission
    public function destroy(Request $request) {
        $id = $request->id;
        $permission = Permission::find($id);

        // JSON Format Response
        if($permission == null){
            session()->flash('error', 'Permission not found.');
            return response()->json([
                'status' => false
            ]);
        } 

        $permission->delete();
        session()->flash('success', 'Permission deleted successfully.');
        return response()->json([
            'status' => true,
        ]);
    }
}
