<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
	public function index()
	{
		Auth::loginUsingId(8);

		$user = User::find(2);

		foreach (['Maria', 'Alexandre', 'Pedro', 'Joana'] as $name) {
			activity('log de teste')
			->event('teste')
			->log('Log do user ' . $name);
		}

		sleep(10);

		return view('home');
	}
}
