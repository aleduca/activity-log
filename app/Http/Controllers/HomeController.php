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

		$user = User::find(4);

		// $user->update([
		// 	'name' => 'Joana',
		// ]);

		// $user->delete();

		return view('home');
	}
}
