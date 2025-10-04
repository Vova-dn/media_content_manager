<?php

namespace App\Service;

use App\Mail\TestMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class UserProcess
{
    public function chooseButton(Request $request)
    {
        if($request->action == 'log_in') return redirect()->route('login');
        if($request->action == 'sign_up') return redirect()->route('sign_up');

    }

    public function emailRequest(Request $request)
    {


        $request->validate([
           'name' => 'required|string|unique:users',
           'email' => 'required|string|email|unique:users',
        ]);

        $user = User::create([
           'name' => $request->name,
           'email' => $request->email,
           'password' => $request->password,
           'verification_token' => Str::random(64),
        ]);

        $link = "http://localhost/verify/" .$user->verification_token;
        $data = ['name'=>$request->name, 'link'=>$link];

        Mail::to($request->email)->send(new TestMail($data));

    }

    public function login(Request $request)
    {
        $request->validate(['name'=>'string|email',
                            'password'=>'required']);
        if (Auth::attempt(['email' => $request->name, 'password' => $request->password]))
        {
                $request->session()->regenerate();
                return redirect()->route('main');
        } else {
                return redirect()->route('login');
        }

    }
}
