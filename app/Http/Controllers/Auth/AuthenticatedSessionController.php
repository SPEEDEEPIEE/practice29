<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        Auth::attempt($request->only('email','password'));
        return redirect('/');
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        return redirect('/login');
    }
}