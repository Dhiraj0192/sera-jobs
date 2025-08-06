<?php

namespace App\Http\Controllers;

use App\Helpers\MediaHelper;
use App\Mail\GuestCvUpload;
use App\Models\GuestCv;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class GuestCvController extends Controller
{
    public function index(){
        return view('frontend.upload-cv.index');
    }

    public function store(Request $request){
        $request->validate([
            'cv' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        if($request->hasFile('cv'))
        {
            $filelocation = MediaHelper::upload($request->file('cv'), 'guest/cv', false, false);

            $cv_path = $filelocation['storage'];

            $data['cv'] = $cv_path;
        }

        if($model = GuestCv::create($data)){
            $setting = Setting::where('id', 1)->first();

            if(!empty($setting->default_email_address))
                $to[] = $setting->default_email_address;
            if(!empty($setting->email) && $setting->email != $setting->default_email_address)
                $to[] = $setting->email;

            $admins = User::where('role_id', 1)->get();
            if(!$admins->isEmpty()){
                foreach($admins as $admin){
                    $to[] = $admin->email;
                }
            }

            Mail::to($to)->send(new GuestCvUpload($setting, $model));

            return redirect()->route('upload-cv')->with('flash_success', 'CV uploaded successfully');
        }

        return back()->with('flash_error', 'CV could not be uploaded.');
    }
}
