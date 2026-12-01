<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Support\Audit;

class AuthController extends Controller
{
    public function login(Request $r)
    {
        $r->validate(['email' => 'required|email', 'password' => 'required']);

        $user = User::where('email', $r->email)->first();

        if (! $user || ! Hash::check($r->password, $user->password) || ! $user->hasRole('rider')) {
            Audit::log('login_failed', $user, description: 'Failed rider-app sign-in for ' . $r->email);
            return response()->json(['message' => 'Invalid credentials.'], 401);
        }

        Audit::log('login', $user, description: 'Signed in (rider app)', by: $user);

        return ['token' => $user->createToken('rider-app')->plainTextToken, 'name' => $user->name];
    }
}
