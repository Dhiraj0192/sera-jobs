@extends('admin.layouts.app')

@section('page_title', 'Add Employer')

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
        'title' => 'Employers',
        'link' => route('admin.users.type', 'employers')
        ],
        [
        'title' => 'Add Employer',
        'active' => true
        ]
    ];
@endphp

@section('content')
    <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <div class="row">
            <div class="col-lg-6">
                <h4 class="tx-gray-800 mg-b-5">Add Employer</h4>
            </div>
            <div class="col-lg-6 text-right">
                <a href="javascript:void(0)" class="btn btn-light" onclick="goBack('{{ route('admin.users.type', 'employers') }}')"><i class="ion-android-arrow-back"></i> Back</a>
            </div>
        </div>
    </div>

    <div class="br-pagebody">
        <div class="br-section-wrapper">
            <div class="form-layout form-layout-1">
                <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10 mg-b-30">Employer Details</h6>
                    {{-- <p class="mg-b-30 tx-gray-600">A form with a label on top of each form control.</p> --}}

                    <div class="row mg-b-25">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label">Organization Name: <span class="tx-danger">*</span></label>
                                <input class="form-control @error('name') is-invalid @enderror" type="text" name="name" value="{{ old('name') }}" placeholder="Enter Organization Name">
                                @error('name')
                                    <p class="invalid-feedback">{{ $message }}</p>
                                @enderror
                            </div>
                        </div><!-- col-4 -->

                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label">Official Email: <span class="tx-danger">*</span></label>
                                <input class="form-control @error('email') is-invalid @enderror" type="text" name="email" value="{{ old('email') }}" placeholder="Enter Official Email">
                                @error('email')
                                    <p class="invalid-feedback">{{ $message }}</p>
                                @enderror
                            </div>
                        </div><!-- col-4 -->

                        <div class="w-100"></div>

                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label">Organization Mobile Number: <span class="tx-danger">*</span></label>
                                <input class="form-control @error('phone') is-invalid @enderror" type="text" name="phone" value="{{ old('phone') }}" placeholder="Enter Organization Mobile Number">
                                @error('phone')
                                    <p class="invalid-feedback">{{ $message }}</p>
                                @enderror
                            </div>
                        </div><!-- col-4 -->

                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label">Organization Land Line Number:</label>
                                <input class="form-control @error('land_line_number') is-invalid @enderror" type="text" name="land_line_number" value="{{ old('land_line_number') }}" placeholder="Enter Organization Land Line Number">
                                @error('land_line_number')
                                    <p class="invalid-feedback">{{ $message }}</p>
                                @enderror
                            </div>
                        </div><!-- col-4 -->

                        <div class="w-100"></div>

                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label">Password: <span class="tx-danger">*</span></label>
                                <input class="form-control @error('password') is-invalid @enderror" type="password" name="password" placeholder="*****">
                                @error('password')
                                    <p class="invalid-feedback">{{ $message }}</p>
                                @enderror
                            </div>
                        </div><!-- col-4 -->

                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label">Confirm Password: <span class="tx-danger">*</span></label>
                                <input class="form-control @error('password_confirmation') is-invalid @enderror" type="password" name="password_confirmation" placeholder="*****">
                                @error('password_confirmation')
                                    <p class="invalid-feedback">{{ $message }}</p>
                                @enderror
                            </div>
                        </div><!-- col-4 -->

                    </div><!-- row -->

                    <button type="submit" class="btn btn-info">Save</button>
                    <a href="{{ route('admin.users.type', 'employers') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div><!-- br-section-wrapper -->
    </div><!-- br-pagebody -->
@endsection

@section('styles')
    {{-- <link href="{{ asset('admin/lib/select2/css/select2.min.css') }}" rel="stylesheet"> --}}
@endsection

@section('scripts')
    {{-- <script src="{{ asset('admin/lib/select2/js/select2.min.js') }}"></script> --}}
    {{-- <script src="//cdn.ckeditor.com/4.15.1/standard/ckeditor.js"></script> --}}

    <script type="text/javascript">
        /* $(function() {
            $("input:file").change(function (){
                var fileName = $(this).val().split('\\').pop();;
                $(".custom-file-control").html(fileName);
            });
        });
        
        // text editor
        CKEDITOR.replace( 'short-description', {
            filebrowserUploadUrl: "{{route('editorFile.upload', ['_token' => csrf_token() ])}}",
            filebrowserUploadMethod: 'form'
        }); */
    </script>
@endsection