<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Activity;

class HomeController extends Controller
{
	public function index()
	{
		Auth::loginUsingId(8);

		$activities = Activity::with(['causer', 'subject'])->latest()->paginate(20);

		return view('home', compact('activities'));
	}
}
