@extends('admin.app')
@section('title') User Profile @endsection
@section('content')
<div class="app-title">
        <div>
            <h1><i class="fa fa-shopping-bag"></i> User Profile</h1>
        </div>
    </div>
   <div class="row">
    <div class="col-md-8 mx-auto">
          <div class="tile">
            <div class="tile-body">

             <div class="col-md-12">
              <div class="profile">
                <div class="info">
                  <div class="text-center">
                    @if ($user->image)
                       <img class="user-img mr-0 app-sidebar__user-avatar img-circle" width="80" src="{{ $user->image_path }}">
                    @endif
                    <br>
                    @if ($user->status == 'active')
                      <p class="mt-3 mb-1 badge badge-success badge-pill">{{ ucfirst($user->status) }}</p>
                    @else
                      <p class="mt-3 mb-1 badge badge-danger badge-pill">{{ ucfirst($user->status) }}</p>
                    @endif
                    <h4>{{ $user->name }} ({{ $user->email }})</h4>
                  </div>
                  <form action="{{ route('admin.userProfileUpdate') }}" method="post" enctype="multipart/form-data">

                      {{ csrf_field() }}
                      <input type="hidden" name="id" value="{{ $user->id }}">

                    <div class="form-group">
                      <label class="control-label">Name <span class="text-danger">*</span></label>
                      <input class="form-control" id="name" name="name" type="text" value="{{ $user->name }}">
                       @if ($errors->has('name'))
                        <span class="required">{{ $errors->first('name') }}</span>
                       @endif
                    </div>

                    <div class="form-group">
                      <label class="control-label">Email <span class="text-danger">*</span></label>
                      <input class="form-control" id="email" name="email" type="text" value="{{ $user->email }}">
                       @if ($errors->has('email'))
                        <span class="required">{{ $errors->first('email') }}</span>
                       @endif
                    </div>


                    <div class="form-group">
                      <label class="control-label">Phone <span class="text-danger">*</span></label>
                      <input class="form-control" placeholder="Phone Number" id="phone" name="phone" type="text" value="{{ $user->phone }}">
                       @if ($errors->has('phone'))
                        <span class="required">{{ $errors->first('phone') }}</span>
                       @endif
                    </div>

                    <div class="form-group">
                      <label class="control-label">Address <span class="text-danger">*</span></label>
                      <input class="form-control" placeholder="Address" id="address" name="address" type="text" value="{{ $user->address }}">
                       @if ($errors->has('address'))
                        <span class="required">{{ $errors->first('address') }}</span>
                       @endif
                    </div>

                    <div class="form-group">
                      <label class="control-label">Image <span class="text-danger">*</span></label>
                      <input id="user_image" name="user_image" class="form-control" accept="image/*" type="file">
                      @if ($errors->has('user_image'))
                        <span class="required">{{ $errors->first('user_image') }}</span>
                       @endif
                    </div><br>

                    <div class="form-group align-self-end">
                      <button class="btn btn-success" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i>Update</button>
                      <a href="#" class="btn btn-warning pull-right" data-placement="top" title="Change Password" data-placement="top" title="Delete" data-toggle="modal" data-target="#passwordChange"><i class="fa fa-key"></i>Change Password</a>
                      <a href="{{ route('admin.dashboard') }}" class="btn btn-danger"><i class="fa fa-fw fa-lg fa-times-circle"></i> Cancle</a>
                    </div>

                  </form>
                </div>
                <div class="cover-image"></div>
              </div>
            </div>
              
            </div>
          </div>
        </div>


         
   </div>

   <div id="passwordChange" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Change Password</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <form action="{{ route('admin.changePassword') }}" method="post">
        {{csrf_field()}}
      <div class="modal-body">
        <div class="form-group {{ ($errors->has('old_password'))?'has-error':'' }}">
          <label for="old_password">Old Password</label>
          <input type="password" name="old_password" class="form-control">
          @if ($errors->has('old_password'))
                  <span class="error">{{ $errors->first('old_password') }}</span>
              @endif
        </div>
         <div class="form-group {{ ($errors->has('password'))?'has-error':'' }}">
          <label for="password">New Password</label>
          <input type="password" name="password" class="form-control">
          @if ($errors->has('password'))
                  <span class="error">{{ $errors->first('password') }}</span>
              @endif
        </div>
         <div class="form-group">
          <label for="old_password">Confirm Password</label>
          <input type="password" name="password_confirmation" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-fw fa-lg fa-times-circle"></i> Close</button>
        <button type="submit" class="btn btn-success"><i class="fa fa-fw fa-lg fa-check-circle"></i> Save</button>
      </div>
      </form>
    </div>

  </div>
</div>

@endsection

@section('footer')
  
@endsection