<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\MediaHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AccountRequest;
use App\Mail\Admin\EmployerCreated;
use App\Models\EmployerDetail;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($type=null)
    {
        switch($type){
            case 'employers':
                $title = 'Employers';

                $employerRole = Role::where('slug', 'employer')->first();

                $users = null;
                if($employerRole){
                    $users = User::where('role_id', $employerRole->id)->get();
                }
            break;
            case 'candidates':
                $title = 'Candidates';

                $candidateRole = Role::where('slug', 'candidate')->first();

                $users = null;
                if($candidateRole){
                    $users = User::where('role_id', $candidateRole->id)->get();
                }
            break;
            default:
                $title = 'Users';

                $users = User::get();
            break;
        }

        return view('admin.users.index', compact('users', 'title', 'type'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $roles = Role::get();

        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $accountRequest = new AccountRequest();
        $rules = $accountRequest->rules();
        $rules['phone'] = ['required', 'unique:users,phone'];
        $rules['land_line_number'] = ['nullable', 'unique:employer_details,land_line_number'];

        $validatedData = $this->validate($request, $rules, $accountRequest->messages());
        $password = $validatedData['password'];

        unset($validatedData['password']);

        if($request->has('password') && $request->password != null){
            $validatedData['password'] = Hash::make($request->password);
        }

        $role = Role::where('title', 'Employer')->first();
        $validatedData['role_id'] = $role->id;

        $user = User::create($validatedData);

        if($user){
            EmployerDetail::create([
                'employer_id' => $user->id,
                'land_line_number' => isset($validatedData['land_line_number']) ? $validatedData['land_line_number'] : null
            ]);

            // Verify Employer email
            $user->markEmailAsVerified();

            $setting = Setting::where('id', 1)->first();
            
            Mail::to($user->email)->send(new EmployerCreated($setting, $user, $password));

            toast()->success('Employer account created successfully.');

            return redirect()->route('admin.users.show', $user->id);
        }

        toast()->error('Employer account could not be created.');

        return back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if(Auth::user()->id != $id)
            abort(403);

        $user = User::findOrFail($id);
        $roles = Role::get();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $accountRequest = new AccountRequest();
        $rules = $accountRequest->rules();
        $rules['email'] = 'required|email|unique:users,email,'.$id;
        $rules['password'] = 'nullable|string|confirmed|min:6';

        $validatedData = $this->validate($request, $rules, $accountRequest->messages());
        unset($validatedData['password']);

        if($request->has('password') && $request->password != null){
            $validatedData['password'] = Hash::make($request->password);
        }

        if($request->hasFile('image')){
            $filelocation = MediaHelper::upload($request->file('image'), 'user/profile_picture', true, true);
            $img_path = $filelocation['storage'];
            
            if(!empty($user->image)){
                MediaHelper::destroy($user->image);
            }

            $validatedData['image'] = $img_path;
        }

        $user->fill($validatedData);

        if($user->save()){
            toast()->success('Account updated successfully.');

            return redirect()->route('admin.users.edit', $id);
        }

        toast()->error('Account could not be updated.');

        return back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if($user->delete()){
            toast()->success('Account deleted successfully.');

            return redirect()->route('admin.users.index');
        }

        toast()->error('Account could not be deleted.');

        return back();
    }

    public function verifyEmail($id){
        $user = User::findOrFail($id);

        if($user->markEmailAsVerified()){
            toast()->success('Email Verified successfully.');

            return redirect()->route('admin.users.show', $id);
        }

        toast()->error('Email could not be verified.');

        return back();
    }
}
