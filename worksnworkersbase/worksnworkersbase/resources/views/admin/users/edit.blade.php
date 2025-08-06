@extends('admin.layouts.app')

@section('page_title', 'Edit User')

@php
    $breadcrumbs = [
        [
            'title' => 'Dashboard',
            'link' => route('admin.dashboard')
        ],
        [
            'title' => 'Users',
            // 'link' => route('admin.users.index')
        ],
        [
            'title' => 'Edit User',
            'active' => true
        ]
    ];
@endphp

@section('content')
    <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <div class="row">
            <div class="col-lg-6">
                <h4 class="tx-gray-800 mg-b-5">Edit User #{{ $user->id }}</h4>
            </div>
            <div class="col-lg-6 text-right">
                <a href="javascript:void(0)" class="btn btn-light" onclick="goBack('{{ route('admin.dashboard') }}')"><i class="ion-android-arrow-back"></i> Back</a>
                {{-- <a href="{{ route('admin.users.create') }}" class="btn btn-info"><i class="ion-plus-round"></i> Add New</a> --}}
            </div>
        </div>
    </div>

    <div class="br-pagebody">
        <div class="br-section-wrapper">
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10 mg-b-30">User Details</h6>
                {{-- <p class="mg-b-30 tx-gray-600">A form with a label on top of each form control.</p> --}}

                <div class="row mg-b-25">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label class="form-control-label">Name: <span class="tx-danger">*</span></label>
                            <input class="form-control @error('name') is-invalid @enderror" type="text" name="name" value="{{ old('name', $user->name) }}" placeholder="Enter name">
                            @error('name')
                                <p class="invalid-feedback">{{ $message }}</p>
                            @enderror
                        </div>
                    </div><!-- col-4 -->

                    <div class="col-lg-4">
                        <div class="form-group">
                            <label class="form-control-label">Email Address: <span class="tx-danger">*</span></label>
                            <input class="form-control @error('email') is-invalid @enderror" type="text" name="email" value="{{ old('email', $user->email) }}" placeholder="Enter email address">
                            @error('email')
                                <p class="invalid-feedback d-block">{{ $message }}</p>
                            @enderror
                        </div>
                    </div><!-- col-4 -->

                    <div class="col-lg-4">
                        <div class="form-group mg-b-10-force">
                            <label class="form-control-label">Role: <span class="tx-danger">*</span></label>
                            <select name="role_id" class="form-control @error('role_id') is-invalid @enderror select2" data-placeholder="Choose role" disabled>
                                <option label="Choose role"></option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}" {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>{{ $role->title }}</option>
                                @endforeach
                            </select>
                            @error('role_id')
                                <p class="invalid-feedback d-block">{{ $message }}</p>
                            @enderror
                        </div>
                    </div><!-- col-4 -->

                    <div class="w-100"></div>

                    <div class="col-lg-4">
                        <div class="form-group">
                            <label class="form-control-label">Phone:</label>
                            <input class="form-control @error('phone') is-invalid @enderror" type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Enter Phone">
                            @error('phone')
                                <p class="invalid-feedback">{{ $message }}</p>
                            @enderror
                        </div>
                    </div><!-- col-4 -->

                    <div class="col-lg-4">
                        <div class="form-group">
                            <label class="form-control-label">Address:</label>
                            <input class="form-control @error('address') is-invalid @enderror" type="text" name="address" value="{{ old('address', $user->address) }}" placeholder="Enter Address">
                            @error('address')
                                <p class="invalid-feedback">{{ $message }}</p>
                            @enderror
                        </div>
                    </div><!-- col-4 -->

                    <div class="w-100"></div>

                    <div class="col-lg-4 mg-t-40 mg-lg-t-0">
                        <div class="form-group">
                            <label class="form-control-label w-100">Image:</label>

                            <label class="custom-file">
                                <input type="file" name="image" id="file" class="custom-file-input form-control @error('image') is-invalid @enderror">
                                <span class="custom-file-control"></span>
                                @error('image')
                                    <p class="invalid-feedback">{{ $message }}</p>
                                @enderror
                            </label>
                        </div>
                    </div>
                </div><!-- row -->

                <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10 mg-b-30">Password</h6>

                <div class="row mg-b-25">
                    <div class="col-lg-4">
                        <div class="form-group mg-b-10-force">
                            <label class="form-control-label">Password:</label>
                            <input class="form-control @error('password') is-invalid @enderror" type="password" name="password" placeholder="*****">
                            @error('password')
                                <p class="invalid-feedback d-block">{{ $message }}</p>
                            @enderror
                        </div>
                    </div><!-- col-8 -->
                    <div class="col-lg-4">
                        <div class="form-group mg-b-10-force">
                            <label class="form-control-label">Confirm Password:</label>
                            <input class="form-control" type="password" name="password_confirmation" placeholder="*****">
                        </div>
                    </div><!-- col-8 -->
                </div><!-- row -->
                
                <button type="submit" class="btn btn-info">Update</button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div><!-- br-section-wrapper -->
    </div><!-- br-pagebody -->

@endsection

@section('styles')
    <link href="{{ asset('admin/lib/select2/css/select2.min.css') }}" rel="stylesheet">
@endsection

@section('scripts')
    <script src="{{ asset('admin/lib/select2/js/select2.min.js') }}"></script>

    <script type="text/javascript">
        $(function() {
            $("input:file").change(function (){
                var fileName = $(this).val().split('\\').pop();;
                $(".custom-file-control").html(fileName);
            });
        });
    </script>
@endsection