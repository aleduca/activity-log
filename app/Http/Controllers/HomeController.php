<?php

namespace App\Http\Controllers;

use App\Models\User;

class HomeController extends Controller
{
	public function index()
	{
		// User::create([
		// 	'name' => 'João',
		// 	'email' => 'joao@email.com.br',
		// 	'password' => bcrypt('123'),
		// ]);

		$user = User::find(6);

		$user->update([
			'name' => 'Maria',
		]);

		// $user->delete();

		return view('home');
	}
}
