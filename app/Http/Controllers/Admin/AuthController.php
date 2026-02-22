<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function loginForm()
    {
        // jika sudah login → langsung dashboard
        if (Session::get('admin_status') == 'login') {
            return redirect('/admin/dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $user = $request->username;
        $pass = md5($request->password); // sama persis native

        $admin = DB::table('admins')
            ->where('username', $user)
            ->where('password', $pass)
            ->first();

        if ($admin) {
            Session::put('admin_status', 'login');

            return redirect('/admin/dashboard');
        }

        return back()->with('error', 'Username atau Password Salah!');
    }

    public function logout()
    {
        Session::flush();
        return redirect('/admin/login');
    }
}