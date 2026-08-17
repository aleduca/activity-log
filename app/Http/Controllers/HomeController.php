<?php

namespace App\Http\Controllers;

use App\Models\User;

class HomeController extends Controller
{
	public function index()
	{
		// User::create([
		// 	'name' => 'Alexandre',
		// 	'email' => 'email@email.com.br',
		// 	'password' => bcrypt('123'),
		// ]);

		return view('home');
	}
}
