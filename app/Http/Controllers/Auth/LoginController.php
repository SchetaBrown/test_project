<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Auth;
use Exception;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function create()
    {
        return view('pages.auth.login');
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|string|exists:users,email',
            'password' => 'required|string',
        ]);

        try {
            if (Auth::attempt($request->only(['email', 'password']))) {
                return redirect()->route('index')->with('success', 'Вход выполнен');
            }

            return back()->with('error', 'Неверные учетные данные');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
