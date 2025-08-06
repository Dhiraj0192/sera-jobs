<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    public function impersonate($id)
    {
        $user = User::find($id);
        
        // Guard against administrator impersonate
        if(! $user->isAdmin())
        {
            Auth::user()->setImpersonating($user->id);
        }
        else
        {
            // flash()->error('Impersonate disabled for this user.');
        }
        // return redirect()->back();
        return redirect()->route('employer.dashboard');
    }
    
    public function stopImpersonate()
    {
        $impersonated_id = Session::get('impersonate');

        Auth::user()->stopImpersonating();
        
        // flash()->success('Welcome back!');
        
        return redirect()->route('admin.users.show', $impersonated_id);
    }
}
