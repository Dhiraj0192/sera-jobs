<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\MediaHelper;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $setting = Setting::first();
        return view('admin.setting.index',compact('setting'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Setting $setting)
    {
        $this->validate($request, [
            'site_name' => 'required',
            'site_title' => 'required',
            'site_logo' => 'nullable|image|mimes:jpeg,jpg,png|max:5120',
            'site_favicon' => 'nullable|image|mimes:jpeg,jpg,png|max:5120',
        ]);

        $data = $request->except(['site_logo', 'site_favicon']);

        if($request->hasFile('site_logo')){
            $filelocation = MediaHelper::upload($request->file('site_logo'), 'setting', true, true);
            $img_path = $filelocation['storage'];
            
            if(!empty($setting->site_logo)){
                MediaHelper::destroy($setting->site_logo);
            }

            $data['site_logo'] = $img_path;
        }

        if($request->hasFile('site_favicon')){
            $filelocation = MediaHelper::upload($request->file('site_favicon'), 'setting', true, true);
            $img_path = $filelocation['storage'];
            
            if(!empty($setting->site_favicon)){
                MediaHelper::destroy($setting->site_favicon);
            }

            $data['site_favicon'] = $img_path;
        }

        $setting->fill($data);

        if($setting->save()){
            toast()->success('Settings updated successfully.');

            return redirect()->route('admin.settings.index');
        }

        toast()->error('Settings could not be updated.');

        return back();
    }
}
