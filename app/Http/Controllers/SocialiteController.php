<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    public function redirect($service)
    {
        abort_unless($service === 'facebook', 404);

        $host = parse_url(config("services.$service.redirect"), PHP_URL_HOST);

        // لو فاتح من 127.0.0.1 حوّله لنفس دومين الـ callback
        if (request()->getHost() !== $host) {
            return redirect()->away("http://localhost:8000/redirect/$service");
        }

        return Socialite::driver($service)->redirect();
    }

    public function callback($service)
    {
        abort_unless($service === 'facebook', 404);

        $social = Socialite::driver($service)->user();

        $user = User::where('facebook_id', $social->getId())->first();

        if (! $user) {
            // مفيش إيميل، أو الإيميل متسجل قبل كده
            if (! $social->getEmail() || User::where('email', $social->getEmail())->exists()) {
                return redirect()->route('login')
                    ->withErrors(['email' => 'سجّل أو ادخل بالإيميل الأول']);
            }

            $user = User::create([
                'name'        => $social->getName(),
                'email'       => $social->getEmail(),
                'facebook_id' => $social->getId(),
                'password'    => Hash::make(Str::random(32)),
            ]);

            $user->markEmailAsVerified();
        }

        Auth::login($user, true);
        request()->session()->regenerate();

        return redirect('/');
    }
}
