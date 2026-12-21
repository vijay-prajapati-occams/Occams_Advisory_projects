<?php

namespace App\Http\Repositories;

use App\Models\Admin;

class AdminRepo
{
	public static function getUsersByRole($roleName)
	{
        $usersWithRole = Admin::role($roleName)->get();

        return ['adminUsers' => $usersWithRole];
	}
}