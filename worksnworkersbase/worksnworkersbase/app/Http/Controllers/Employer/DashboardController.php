<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    /* public function __construct()
    {
        $this->middleware('employer');
    } */

    public function index(){
        $postedJobCount = Auth::user()->jobs->count();

        return view('employer.dashboard.index', compact('postedJobCount'));
    }
}
