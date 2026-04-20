<?php
namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserDetails;
use App\Models\UserIdentification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // REGISTER
    public function register(Request $request)
    {
        $request->validate([
            // User
            'firstname' => 'required|string',
            'middlename' => 'nullable|string',
            'lastname' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required',
            'dob' => 'required|date',
            'username' => 'required|unique:users,username',
            'password' => 'required|min:6|confirmed',

            // Profile
            'employment_status' => 'required',
            'annual_income' => 'required|numeric',
            'account_type' => 'required',
            'transaction_pin' => 'required|digits:4',
            'debit_card' => 'required|boolean',

            // Identity
            'identity_type' => 'required',
            'identity_number' => 'required',
            'identity_image' => 'required|image',
        ]);

        DB::beginTransaction();

        try {
            // ✅ Create User
            $user = User::create([
                'firstname' => $request->firstname,
                'middlename' => $request->middlename,
                'lastname' => $request->lastname,
                'email' => $request->email,
                'phone' => $request->phone,
                'username' => $request->username,
                'gender' => $request->gender,
                'dob' => $request->dob,
                'ssn_itin' => $request->ssn_itin,
                'street_address' => $request->street_address,
                'city' => $request->city,
                'state' => $request->state,
                'zip_code' => $request->zip_code,
                'password' => Hash::make($request->password),
            ]);

            // ✅ Profile
            UserDetails::create([
                'employment_status' => $request->employment_status,
                'annual_income' => $request->annual_income,
                'account_type' => $request->account_type,
                'debit_card' => $request->debit_card,
                'transaction_pin' => Hash::make($request->transaction_pin),
                'security_question' => $request->security_question,
                'security_answer' => $request->security_answer,
                'user_id' => $user->id,
            ]);

            // ✅ Identity (File Upload)
            $imagePath = $request->file('identity_image')->store('identities', 'public');

            UserIdentification::create([
                'identity_type' => $request->identity_type,
                'identity_number' => $request->identity_number,
                'identity_image' => $imagePath,
                'user_id' => $user->id,
            ]);

            DB::commit();

            // ✅ Token
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'status' => true,
                'message' => 'Registration successful',
                'token' => $token,
                'user' => $user
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'error' => 'Registration failed',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // 🔵 LOGIN
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required'
        ]);

        $user = User::where('username', $request->username)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'username' => ['Invalid credentials']
            ]);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Login successful',
            'token' => $token,
            'user' => $user
        ]);
    }

    // 🔴 LOGOUT
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Logged out successfully'
        ]);
    }
}