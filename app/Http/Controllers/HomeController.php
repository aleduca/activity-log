<?php

namespace App\Http\Controllers;

use App\Models\User;

class HomeController extends Controller
{
	public function index()
	{
		$user = User::find(4);

		$user->delete();

		return view('home');
	}
}
