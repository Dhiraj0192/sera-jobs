<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\MediaHelper;
use App\Http\Controllers\Controller;
use App\Models\GuestCv;
use Illuminate\Http\Request;

class GuestCvController extends Controller
{
    public function index(){
        $cvs = GuestCv::get();

        return view('admin.guest-cvs.index', compact('cvs'));
    }

    public function changeStatus(Request $request, GuestCv $guestCv){
        $guestCv->status = $request->get('status');

        if($guestCv->save()){
            toast()->success('Status changed successfully.');

            return redirect()->route('admin.guest-cvs.index');
        }

        toast()->error('Status could not be changed.');

        return back();
    }

    public function destroy(GuestCv $guestCv){
        if(!empty($guestCv->cv)){
            MediaHelper::destroy($guestCv->cv);
        }

        if($guestCv->delete()){
            toast()->success('CV deleted successfully.');

            return redirect()->route('admin.guest-cvs.index');
        }

        toast()->error('CV could not be deleted.');

        return back();
    }
}
