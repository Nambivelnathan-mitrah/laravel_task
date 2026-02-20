<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    // Show Login Page
    public function index()
    {
        return view('login');
    }

    // Check Login
    public function checkLogin(Request $request)
    {
        $username = $request->username;
        $password = $request->password;

        // Check in database
        $user = DB::table('data')
            ->where('username', $username)
            ->where('password', $password)
            ->first();

        if ($user) {
            return redirect('/home'); // success page
        } else {
            return back()->with('error', 'Login Failed! Wrong Username or Password');
        }
    }

    // Next Page after login
    public function home()
    {
        return view('home');
    }

}
