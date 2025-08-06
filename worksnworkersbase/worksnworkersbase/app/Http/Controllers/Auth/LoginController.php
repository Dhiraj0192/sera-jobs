<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Foundation\Auth\ThrottlesLogins;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers, ThrottlesLogins;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::CANDIDATE_DASHBOARD;
    protected $maxAttempts = 5;
    protected $decayMinutes = 1;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function login(Request $request){
        $customMessages = [
            'email.exists' => 'This :attribute does not exist.'
        ];

        $validatedData = $this->validate($request, [
            'email' => 'required|email|exists:users,email',
            'password' => 'required'
        ], $customMessages);

        $AuthValidation = Auth::validate($validatedData);

        if(!$AuthValidation){
            $this->incrementLoginAttempts($request);

            if ($this->hasTooManyLoginAttempts($request)) {
                $this->fireLockoutEvent($request);
                return $this->sendLockoutResponse($request);
            }

            return redirect()->back()->withInput()->withErrors(
                [
                    'email' => 'Email or Password is incorrect',
                    // 'password' => ' ',
                ]
            );
        }
            
        if (Auth::attempt($validatedData, $request->has('remember'))) {
            $this->clearLoginAttempts($request);

            switch(Auth::user()->role->slug){
                case 'admin':
                    $redirectUrl = RouteServiceProvider::ADMIN_DASHBOARD;
                break;
                case 'employer':
                    $redirectUrl = RouteServiceProvider::EMPLOYER_DASHBOARD;
                break;
                case 'candidate':
                    $redirectUrl = RouteServiceProvider::CANDIDATE_DASHBOARD;
                break;
                default:
                    $redirectUrl = route('homepage');
            }

            return redirect($redirectUrl);
        }
    }
}
