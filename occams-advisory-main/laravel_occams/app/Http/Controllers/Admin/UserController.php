<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AdminActivityLogger;
use Illuminate\Http\Request;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['users'] = User::all();
        return view('admin.user.index', $data);
    }

    public function exportUsers()
    {
        $users = User::all();

        $csvFileName = 'users.csv';

        $headers = array(
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$csvFileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0",
        );

        return response()->stream(function () use ($users) {
                $handle = fopen('php://output', 'w');
                fputcsv($handle, ['Name', 'Email', 'IP Address', 'Registered At']); // Column headers

                foreach ($users as $user) {
                    fputcsv($handle, [$user->name, $user->email, $user->ip_address, $user->created_at]);
                }

                fclose($handle);
                
            },200,$headers
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    public function updateStatus(Request $request, $id) 
    {
        $user = User::findOrFail($id);
        $user->active = $request['active'];
        $user->save();

        AdminActivityLogger::log(
            'user.status_updated',
            $user,
            'User access updated',
            'User access status was updated from the CMS.',
            [
                'active' => (bool) $user->active,
                'email' => $user->email,
            ]
        );

        $response['status'] = 200;
        $response['message'] = "User updated successfully!";

        return response()->json($response);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
