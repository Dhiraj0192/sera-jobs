<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\MediaHelper;
use App\Http\Requests\Employer\ProfileRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();

        return view('employer.profile.index', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit()
    {
        $user = Auth::user();

        return view('employer.profile.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        if($request->hasFile('image') || $request->has('edited_image')){
            if($request->hasFile('image'))
            {
                $filelocation = MediaHelper::upload($request->file('image'), 'user/profile_picture', true, true);

                $img_path = $filelocation['storage'];
                
                if(!empty($user->image)){
                    MediaHelper::destroy($user->image);
                }

                $user->image = $img_path;
            }

            if($request->has('edited_image')){
                $user->edited_image = $request->edited_image;
            }

            $user->save();
            $user->refresh();
        }

        $profileRequest = new ProfileRequest();

        $this->validate($request, $profileRequest->rules(), [], $profileRequest->attributes());

        $employerData = $request->only([
            'name',
            'email',
            'phone',
            'address',
        ]);

        $employerDetailData = $request->only([
            'established_date',
            'land_line_number',
            'team_size',
            'description',
            'facebook',
            'twitter',
            'linkedin',
            'instagram',
            'website'
        ]);

        $user->fill($employerData);
        $user->employerDetail->fill($employerDetailData);

        if($request->has('new_password') && !empty($request->new_password)){
            $user->password = Hash::make($request->new_password);
        }

        DB::beginTransaction();
        
        if($user->save() && $user->employerDetail->save()){
            DB::commit();

            return redirect()->route('employer.profile.index')->with('flash_success', 'Profile updated successfully');
        }

        DB::rollBack();

        return back()->with('flash_error', 'Profile could not be updated.');
    }

    public function remove_profile_picture(Request $request){
        if(!$request->ajax()){
            abort(403);
        }

        $current_image = null;
        if($request->has('current_image'))
            $current_image = $request->current_image;

        $user = Auth::user();

        if(!empty($user->image) && !empty($current_image) && $user->image == $current_image ){
            MediaHelper::destroy($user->image);
            
            $user->image = null;
            $user->edited_image = null;
            $user->save();

            $user->refresh();
        }

        $fallback_original_image = $user->original_image_path;
        $fallback_image = $user->image_thumb_path;

        $response = [
            'status' => 'success',
            'message' => 'Profile picture removed successfully.',
            'fallback_original_image' => $fallback_original_image,
            'fallback_image' => $fallback_image,
            'user_image' => $user->image
        ];

        return json_encode($response);
    }
}
