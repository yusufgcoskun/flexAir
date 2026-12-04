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
            'name.required' => 'Name is required.',
            'name.string' => 'Name must be a string.',
            'name.max' => 'Name may not exceed 50 characters.',
            'name.not_regex' => 'Name may not contain prohibited tags.',
            'email.required' => 'Email is required.',
            'email.string' => 'Email must be a string.',
            'email.max' => 'Email may not exceed 50 characters.',
            'email.not_regex' => 'Email may not contain prohibited tags.',
            'email.email' => 'Email format is invalid.',
            'email.unique' => 'The requested email address is already in use.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password.not_regex' => 'Password may not contain prohibited tags.',
        ]);

        $data['password'] = Hash::make($data['password']);
        User::create($data);
        
        return response()->json(['Registration successful' => true], 201);
    }

    public function update(Request $request, $id){
        
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name' => 'sometimes|required|string|max:50|min:3|not_regex:/<[^>]*>/',
            'email' => 'sometimes|required|string|email|max:50|min:3|unique:users,email,' . $id . '|not_regex:/<[^>]*>/',
            'password' => 'sometimes|nullable|string|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/|not_regex:/<[^>]*>/',
        ],
        [
            'name.required' => 'Name is required.',
            'name.string' => 'Name must be a string.',
            'name.max' => 'Name may not exceed 50 characters.',
            'name.not_regex' => 'Name may not contain prohibited tags.',
            'email.required' => 'Email is required.',
            'email.string' => 'Email must be a string.',
            'email.max' => 'Email may not exceed 50 characters.',
            'email.not_regex' => 'Email may not contain prohibited tags.',
            'email.email' => 'Email format is invalid.',
            'email.unique' => 'The requested email address is already in use.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password.not_regex' => 'Password may not contain prohibited tags.',
        ]);
       
        if (array_key_exists('password', $data)) {
            if (!empty($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']);
            }
        }

        $user->update($data);
        return response()->json(['message' => 'User updated successfully', 'user' => $user], 200);
    }

    public function destroy($id){
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $user->delete();

        return response()->json(['message' => 'User deleted successfully'], 200);
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:50|min:3|not_regex:/<[^>]*>/',
            'email'    => 'required|string|email|max:50|min:3|not_regex:/<[^>]*>/',
            'password' => 'required|string|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/|not_regex:/<[^>]*>/',
        ],
        [
            'name.required'      => 'Name is required.',
            'email.required'     => 'Email is required.',
            'email.email'        => 'Email format is invalid.',
            'password.required'  => 'Password is required.',
            'password.min'       => 'Password must be at least 8 characters long.',
            'password.regex'     => 'Password must contain uppercase, lowercase, number, and special character.',
            'password.not_regex' => 'Password may not contain prohibited tags.',
        ]);

        $user = User::where('name', $data['name'])
                    ->where('email', $data['email'])
                    ->first();

        if (!$user) {
            return response()->json(['error' => 'User not found.'], 404);
        }

        $user->password = Hash::make($data['password']);
        $user->save();

        return response()->json(['Password updated' => true], 200);
    }
}
