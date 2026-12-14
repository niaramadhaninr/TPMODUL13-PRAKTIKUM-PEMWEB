<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiteController extends Controller
{
    public function auth(Request $request)
    {
        if (Auth::attempt(['email' => $request->em, 'password' => $request->pwd])) {
            $request->session()->regenerate();
            return redirect()->route('tasks.index');
        }

        return redirect('/login')->with('msg', 'Email / password salah');
    }
}