<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Helpers\AuthorizedUserRolesHelper;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Foundation\Auth\RedirectsUsers;
use Illuminate\Foundation\Auth\ThrottlesLogins;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Intervention\Image\Facades\Image;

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
    protected $redirectTo = RouteServiceProvider::HOME;
    protected $maxAttempts = 5; // Default is 5
    protected $decayMinutes = 1; // Default is 1

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        // $this->middleware('throttle:login')->only('login');
    }

    /**
     * Show the application's login form.
     *
     * @return \Illuminate\Http\Response
     */
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }


    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function login(Request $request){
        $customMessages = [
            // 'email.exists' => 'This :attribute does not exist.'
            'email.exists' => 'Email or Password is incorrect.'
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
                    'email' => 'Email or Password is incorrect.',
                    'password' => ' ',
                ]
            );
        }

        if (Auth::attempt($validatedData, $request->remember)) {
            $this->clearLoginAttempts($request);

            if(in_array(Auth::user()->role->slug, AuthorizedUserRolesHelper::getAuthorizedUserRoles()))
                return redirect()->intended(RouteServiceProvider::ADMIN_DASHBOARD);

            return redirect($this->redirectTo);
        }
    }

}
