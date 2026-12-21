<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Facades\Mail;
use Closure;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    public function sendEmailVerificationOtp(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,16}$/'],
            // 'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // $otp = 1234;
        $otp = random_int(100000, 999999);

        session([ 'register_email_otp' => [
                'email' => $request['email'],
                'otp' => $otp
            ]
        ]);

        $emailData = [
            'name' => $request['name'],
            'otp' => $otp
        ];
        
        Mail::send('emails.register_otp', $emailData, function ($message) use ($request) {
            $message->to($request['email']);
            $message->subject('One-Time Password (OTP) Verification');
        });

        $response['status'] = 200;
        $response['message'] = "OTP sent on email.";

        return response()->json($response);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,16}$/'],
            'otp' => [
                'required',
                function (string $attribute, mixed $value, Closure $fail) use ($request) {
                    $email = $request['email'];
                    if ( $value != session('register_email_otp')['otp'] || $email != session('register_email_otp')['email'] ) {
                    // if ($value != session('register_otp')) {
                        $fail("The {$attribute} is invalid.");
                    }
                },
            ]
        ]);

        $user = new User;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->ip_address = $request->ip();
        $user->email_verified_at = date('Y-m-d H:i:s');
        $user->save();
        
        event(new Registered($user));

        Auth::login($user);

        $response['status'] = 200;
        $response['message'] = 'OK';

        return response()->json($response);
        // return redirect(RouteServiceProvider::HOME);
    }
}
