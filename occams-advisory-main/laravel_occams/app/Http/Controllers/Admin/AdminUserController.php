<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Utils;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Services\AdminActivityLogger;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;

class AdminUserController extends Controller
{
    protected function hasSuperAdminRole() 
    {
        $admin = Auth::guard('admin')->user();

        if (!$admin || !$admin->hasRole('Super Admin'))
        {
            abort(403);
        }
    }

    public function index()
    {
        $this->hasSuperAdminRole();

        $admins = Admin::all();
        return view('admins.index', compact('admins'));
    }

    public function create()
    {
        $this->hasSuperAdminRole();

        $data['users'] = Admin::where('id', '!=', Auth::guard('admin')->id())->get();
        $data['roles'] = Role::where('name', '!=', 'Super Admin')->get();

        return view('admin.admin_user.create', $data);
    }

    public function store(Request $request)
    {
        $this->hasSuperAdminRole();

        $validatedData = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:admins',
            'password' => 'required',
            'role' => 'required',
        ]);

        $admin = new Admin;
        $admin->name = $request['name'];
        $admin->email = $request['email'];
        $admin->password = bcrypt($request['password']);
        $admin->save();

        $admin->syncRoles([$request['role']]);

        AdminActivityLogger::log(
            'admin_user.created',
            $admin,
            'Admin user created',
            'A new admin account was added to the CMS.',
            [
                'role' => $request['role'],
                'email' => $admin->email,
            ]
        );

        $response['status'] = 200;
        $response['message'] = "OK";

        $request->session()->flash('success', 'Admin user added successfully!');

        return response()->json($response);
    }

    public function show($id)
    {
        // 
    }

    public function edit($adminId)
    {
        $this->hasSuperAdminRole();

        
        $data['roles'] = Role::where('name', '!=', 'Super Admin')->get();
        $admin = Admin::findOrFail($adminId);
        $data['admin'] = $admin;
        $data['adminRole'] = $admin->getRoleNames()[0] ?? "";

        return view('admin.admin_user.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $this->hasSuperAdminRole();

        $validatedData = $request->validate([
            /*'name' => 'required',
            'email' => 'required|email|unique:admins,email,'.$admin->id,
            'password' => 'required',*/
            'role' => 'required',
        ]);

        /*$admin->name = $validatedData['name'];
        $admin->email = $validatedData['email'];
        $admin->password = bcrypt($validatedData['password']);
        $admin->save();*/

        $admin = Admin::findOrFail($id);
        $admin->syncRoles([ $request['role'] ]);

        AdminActivityLogger::log(
            'admin_user.updated',
            $admin,
            'Admin role updated',
            'An admin user role was updated.',
            [
                'role' => $request['role'],
                'email' => $admin->email,
            ]
        );

        $response['status'] = 200;
        $response['message'] = "OK";

        $request->session()->flash('success', 'Admin user updated successfully!');

        return response()->json($response);
    }

    public function destroy(Admin $admin_user)
    {
        $this->hasSuperAdminRole();

        if ((int) $admin_user->id === (int) Auth::guard('admin')->id()) {
            $message = 'You cannot delete your own admin account.';

            if (request()->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return redirect()->route('admin.admin-users.create')->withErrors(['admin' => $message]);
        }
        
        AdminActivityLogger::log(
            'admin_user.deleted',
            $admin_user,
            'Admin user deleted',
            'An admin account was removed from the CMS.',
            [
                'email' => $admin_user->email,
            ]
        );

        $admin_user->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Admin deleted successfully.']);
        }

        return redirect()->route('admin.admin-users.create')->with('success', 'Admin deleted successfully');
    }
}
