<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Activity;

class HomeController extends Controller
{
	public function index()
	{
		Auth::loginUsingId(8);

		$user = User::find(7);

		$user->update([
			'name' => 'Pedro',
			'email' => 'email@email.com.br',
		]);

		$user = Auth::user();

		dd(Activity::find(4)->attribute_changes['old']);

		// $user->delete();

		return view('home');
	}
}
