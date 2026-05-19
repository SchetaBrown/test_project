<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\Auth\Register\StoreUserRequest;
use App\Models\User;
use Auth;
use Exception;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function create()
    {
        return view('pages.auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'email' => 'required|string|email:rfc,dns',
            'phone' => 'required|string|min:11|max:11',
            'password' => 'required|string|min:8|max:20',
        ]);

        try {
            $user = User::create([
                'login' => $request->login,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => $request->password,
                'role' => 'client'
            ]);

            Auth::login($user);

            return redirect()->route('index')->with('success', 'Регистрация успешна');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
