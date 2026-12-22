<?php

namespace App\Http\Controllers;

use App\Http\Requests\loginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function login()
    {
        $data = [
            'title' => 'Login'
        ];

        return View('auth.login', $data);
    }

    public function auth(loginRequest $request)
    {
        $credentials = $request->validated();
        $attempt = Auth::attempt($credentials);
        if($attempt){
            $request->session()->regenerate();
            return $request->route('/');
        }


        return back()->with([
            'error'=>'неверные данные'
        ]);
    }
}
