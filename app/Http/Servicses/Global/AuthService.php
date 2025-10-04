<?php

namespace App\Http\Servicses\Global;

use App\Enums\RoleUserEnum;
use App\Exceptions\GeneralException;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function register($attrs, $role = RoleUserEnum::Client)
    {
        $attrs['password'] = Hash::make($attrs['password']);

        $user = User::create(array_merge(
            $attrs,
            [
                "role" => $role
            ]
        ));

        // Passport
        $user->access_token = $user->createToken("API Token")->accessToken;

        return $user;
    }

    public function login($attrs, $role = RoleUserEnum::Client)
    {
        // تسجيل الدخول باستخدام الإيميل والباسورد فقط
        if (Auth::attempt([
            "email" => $attrs["email"],
            "password" => $attrs["password"]
        ])) {
            $user = Auth::user();

            // التحقق من الدور
            if ($user->role !== $role) {
                Auth::logout();
                throw new GeneralException("Invalid role for this account", 401);
            }

            // إنشاء التوكن مع Passport
            $user->access_token = $user->createToken("API Token")->accessToken;

            return $user;
        }

        throw new GeneralException("Invalid credentials", 401);
    }

    public function profile()
    {
        return Auth::user();
    }
}
