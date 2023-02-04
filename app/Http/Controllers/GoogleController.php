<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        $data = Socialite::driver('google')->user();

        $user = User::updateOrCreate([
            'email' => $data->user['email'],
        ], [
            'name' => $data->user['name'],
            'email' => $data->user['email'],
            'photo' => $data->user['picture'],
            'is_admin' => 0,
        ]);

        Auth::login($user, true);

        return redirect()->route('news')
            ->with('success', 'Login successful!! You can now like and comment.');
    }
}
