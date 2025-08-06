<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use Auth;
use App\Models\Order;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
	/**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('candidate');
    }

    public function index()
    {
        $user = Auth::user();
        $orders = Order::where('user_id', Auth::user()->id)->orderBy('created_at', 'desc')->get();
        $wishlists = Wishlist::where('user_id', Auth::user()->id)->get();

    	return view('frontend.dashboard.index', compact('user', 'orders', 'wishlists'));
    }

    public function viewOrder($order_number){
        $model = Order::where(['user_id' => Auth::user()->id, 'order_number' => $order_number])->firstOrFail();
        
        return view('frontend.dashboard.view-order', compact('model'));
    }

    public function updateProfile(Request $request){
        $profileValidator = new ProfileRequest();
        $validator = Validator::make($request->all(), $profileValidator->rules(), $profileValidator->messages());
    
        if ($validator->fails()) {
            return redirect(route('user.dashboard', '#account-detail'))->withInput()->withErrors($validator);
        }

        $user = Auth::user();
        $user->fill($request->except(['password']));

        if(!empty($request->new_password))
            $user->password = Hash::make($request->new_password);

        if($user->save()){
            return redirect()->route('user.dashboard')/* ->with('flash_success', trans('general.update', ['title' => 'Profile'])) */;
        }

        return redirect()->route('user.dashboard')/* ->with('flash_error', trans('general.update-error', ['title' => 'Profile'])) */;
    }
}
