<?php

namespace App\Helpers;

use redirect;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class Utils
{
	public static function slug($string)
	{
		return Str::slug($string, '-');
	}

	public static function isFree($isFree)
	{
		if($isFree || Auth::check()){
			// can access if content is free or user is login
        }else{
            header('Location: '.url('login'));
            exit;
        }
	}

	public static function hasPermission($permission)
	{
		if( !Auth::user()->can($permission) ) {
			abort(403);
		}
	}
}