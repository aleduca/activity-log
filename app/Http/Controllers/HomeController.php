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

		$i = 1;
		foreach (['Maria', 'Alexandre', 'Pedro', 'Joana'] as $name) {
			// activity('log de teste')
			// ->event('teste')
			// ->log('Log do user ' . $name);

			$user->create([
				'name' => $name,
				'email' => 'email' . $i . '@email.com.br',
				'password' => bcrypt('123'),
			]);

			$i++;
		}

		sleep(10);

		return view('home');
	}
}
