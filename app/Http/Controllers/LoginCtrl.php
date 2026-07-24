<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Hash;

class LoginCtrl extends Controller
{
	public function index()
	{
		if (Auth::check()) {
			return redirect(route('admin.dashboard'));
		}
		
		return view('login');
	}

	public function login(Request $request)
	{
		$credentials = ['username' => $request->username, 'password' => $request->password];

		if (Auth::attempt($credentials)) {
			// return  Auth::user();
			return redirect(route('admin.dashboard'))->with('success', 'Login berhasil.');
		} else {
			return redirect(route('admin'))->with('error', 'Login gagal, silahkan coba lagi.');
		}
	}

	public function logout()
	{
		Auth::logout();
		return redirect(route('admin'));
	}
}