<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function viewLogin()
    {
        return view('login');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->stateless()->user(); //Verificar porque no redirige despues de iniciar sesion con Google

        $user = User::updateOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name' => $googleUser->getName(),
                'google_id' => $googleUser->getId(),
                'password' => Hash::make(str()->random(16))
            ]
        );

        //DEscargar avatar de Google y guardar localmente
        if ($googleUser->getAvatar()){
            $avatarContents = file_get_contents($googleUser->getAvatar());
            $avatarName = 'avatars/' . $user->id . '.jpg';
            Storage::disk('public')->put($avatarName, $avatarContents);
            $user->avatar = '/storage/' . $avatarName;
            $user->save();
        }

        Auth::login($user);
        return redirect()->route('carrito');
    }
    
}
