<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Activity;

class HomeController extends Controller
{
	public function index()
	{
		// User::create([
		// 	'name' => 'João',
		// 	'email' => 'joao@email.com.br',
		// 	'password' => bcrypt('123'),
		// ]);

		Auth::loginUsingId(8);

		$user = User::find(6);

		// $user->update([
		// 	'name' => 'Alexandre',
		// 	'email' => 'email3@email.com.br',
		// ]);

		// dd(Auth::user());

		$user = Auth::user();

		dd(Activity::causedBy($user)->get());
		// dd(Activity::all()->last()->attribute_changes['old']);

		// dd(Auth::user()->activitiesAsCauser->last()->attribute_changes['attributes']);

		// $user->delete();

		return view('home');
	}
}
