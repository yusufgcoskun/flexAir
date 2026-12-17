<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerAuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:customers,email'],
            'phone'    => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // 'password' => 'hashed' cast olduğu için otomatik hash'lenir
        $customer = Customer::create($validated);

        $token = auth('customer')->login($customer);

        return response()->json([
            'message'  => 'Müşteri kaydı başarılı.',
            'customer' => $customer,
            'token'    => $token,
        ], 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! $token = auth('customer')->attempt($credentials)) {
            return response()->json(['message' => 'E-posta veya şifre hatalı.'], 401);
        }

        $customer = auth('customer')->user();

        if (! $customer->is_active) {
            auth('customer')->logout();
            return response()->json(['message' => 'Hesabınız pasif durumdadır.'], 403);
        }

        return response()->json([
            'customer' => $customer,
            'token'    => $token,
        ]);
    }

    public function me()
    {
        return response()->json(auth('customer')->user());
    }

    public function logout()
    {
        auth('customer')->logout();

        return response()->json(['message' => 'Çıkış yapıldı.']);
    }
}