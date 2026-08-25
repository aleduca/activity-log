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

		$user = Auth::user();

		$subject = User::find(4);

		// dd($user->activitiesAsCauser->get(1)->attribute_changes['old']);

		// dd(Activity::with(['causer', 'subject'])->latest()->get());

		// dd(Activity::forSubject($subject)->causedBy($user)->forEvent('updated')->get());

		// dd(Activity::inLog('login', 'logout')->get());

		return view('home');
	}
}
