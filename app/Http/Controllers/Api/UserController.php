<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        return User::orderBy('name')->get();
    }

    public function store(Request $request){
        $data = $request->validate([
            'name' => 'required|string|max:50|min:3|not_regex:/<[^>]*>/',
            'email' => 'required|string|email|max:50|min:3|unique:users,email|not_regex:/<[^>]*>/',
            'password' => 'required|string|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/|not_regex:/<[^>]*>/',
        ],
        [
            'name.required' => 'İsim alanı zorunludur.',
            'name.string' => 'İsim alanı metin olmalıdır.',
            'name.max' => 'İsim alanı en fazla 50 karakter olabilir.',
            'name.not_regex' => 'İsim alanı yasaklı etiketleri içermemelidir.',
            'email.required' => 'Email alanı zorunludur.',
            'email.string' => 'Email alanı metin olmalıdır.',
            'email.max' => 'Email alanı en fazla 50 karakter olabilir.',
            'email.not_regex' => 'Email alanı yasaklı etiketleri içermemelidir.',
            'email.email' => 'Email formatı geçersiz.',
            'email.unique' => 'İstenen email adresi zaten mevcut.',
            'password.required' => 'Password alanı zorunludur.',
            'password.min' => 'Password en az 8 karakter olmalıdır.',
            'password.not_regex' => 'Password alanı yasaklı etiketleri içermemelidir.',
        ]);

        $data['password'] = Hash::make($data['password']);
        User::create($data);
        
        return response()->json(['Kayıt başarılı' => true], 201);
    }

    public function update(Request $request, $id){
        
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name' => 'sometimes|required|string|max:50|min:3|not_regex:/<[^>]*>/',
            'email' => 'sometimes|required|string|email|max:50|min:3|unique:users,email,' . $id . '|not_regex:/<[^>]*>/',
            'password' => 'sometimes|nullable|string|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/|not_regex:/<[^>]*>/',
        ],
        [
            'name.required' => 'İsim alanı zorunludur.',
            'name.string' => 'İsim alanı metin olmalıdır.',
            'name.max' => 'İsim alanı en fazla 50 karakter olabilir.',
            'name.not_regex' => 'İsim alanı yasaklı etiketleri içermemelidir.',
            'email.required' => 'Email alanı zorunludur.',
            'email.string' => 'Email alanı metin olmalıdır.',
            'email.max' => 'Email alanı en fazla 50 karakter olabilir.',
            'email.not_regex' => 'Email alanı yasaklı etiketleri içermemelidir.',
            'email.email' => 'Email formatı geçersiz.',
            'email.unique' => 'İstenen email adresi zaten mevcut.',
            'password.min' => 'Password en az 8 karakter olmalıdır.',
            'password.not_regex' => 'Password alanı yasaklı etiketleri içermemelidir.',
        ]);
       
        if (array_key_exists('password', $data)) {
            if (!empty($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']);
            }
        }

        $user->update($data);
        return response()->json(['message' => 'Kullanıcı başarıyla güncellendi','user' => $user], 200);
    }

    public function destroy($id){
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'Kullanıcı bulunamadı'], 404);
        }

        $user->delete();

        return response()->json(['message' => 'Kullanıcı silindi']);
    }
}
