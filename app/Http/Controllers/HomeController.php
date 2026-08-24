<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
	public function index()
	{
		Auth::loginUsingId(8);

		$user = User::find(3);

		$user->update([
			'password' => bcrypt('12345678909999999'),
		]);

		return view('home');
	}
}
