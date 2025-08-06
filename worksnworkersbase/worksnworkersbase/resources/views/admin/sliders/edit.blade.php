@extends('admin.layouts.app')

@section('page_title', 'Edit Slider')

@php
    $breadcrumbs = [
        [
            'title' => 'Dashboard',
            'link' => route('admin.dashboard')
        ],
        [
            'title' => 'Sliders',
            'link' => route('admin.sliders.index')
        ],
        [
            'title' => 'Edit Slider',
            'active' => true
        ]
    ];
@endphp

@section('content')
    <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <div class="row">
            <div class="col-lg-6">
                <h4 class="tx-gray-800 mg-b-5">Edit Slider</h4>
            </div>
            <div class="col-lg-6 text-right">
                <a href="javascript:void(0)" class="btn btn-light" onclick="goBack('{{ route('admin.sliders.index') }}')"><i class="ion-android-arrow-back"></i> Back</a>
                <a href="{{ route('admin.sliders.create') }}" class="btn btn-info"><i class="ion-plus-round"></i> Add New</a>
            </div>
        </div>
    </div>

    <div class="br-pagebody">
        <div class="br-section-wrapper">
            <div class="form-layout form-layout-1">
                <form action="{{ route('admin.sliders.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10 mg-b-30">Slider Details</h6>
                    {{-- <p class="mg-b-30 tx-gray-600">A form with a label on top of each form control.</p> --}}
                    
                    <div class="row mg-b-25">
                        {{-- <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label">Title:</label>
                                <input class="form-control @error('title') is-invalid @enderror" type="text" name="title" value="{{ old('title', $slider->title) }}" placeholder="Enter title">
                                @error('title')
                                <p class="invalid-feedback">{{ $message }}</p>
                                @enderror
                            </div>
                        </div><!-- col-4 -->
                        
                        <div class="w-100"></div> --}}
                        
                        <div class="col-lg-4 mg-t-40 mg-lg-t-0">
                            <div class="form-group">
                                <label class="form-control-label w-100">Image:</label>
                                
                                <label class="custom-file">
                                    <input type="file" name="image" id="file" class="custom-file-input form-control @error('image') is-invalid @enderror">
                                    <span class="custom-file-control"></span>
                                    <small class="form-text text-muted">Appropriate size: 1920x675 px</small>
                                    @error('image')
                                    <p class="invalid-feedback">{{ $message }}</p>
                                    @enderror
                                </label>
                            </div>
                        </div>

                        <div class="w-100"></div>

                        @if (!empty($slider->image) && Storage::disk('uploads')->exists($slider->image))
                            <div class="col-lg-4 mg-t-40 mg-lg-t-0 mg-b-30">
                                <img src="{{ $slider->image_path }}" alt="" style="max-height: 100px;">
                            </div>

                            <div class="w-100"></div>
                        @endif

                        {{-- <div class="col-lg-8">
                            <div class="form-group">
                                <label class="form-control-label">Short Description:</label>
                                <textarea id="short-description" name="short_description" rows="3" class="form-control @error('short_description') is-invalid @enderror" placeholder="Short Description">{{ old('short_description', $slider->short_description) }}</textarea>
                                @error('short_description')
                                    <p class="invalid-feedback">{{ $message }}</p>
                                @enderror
                            </div>
                        </div><!-- col-4 -->

                        <div class="w-100"></div> --}}

                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label">Status:</label>
                                <select name="status" class="form-control @error('status') is-invalid @enderror select2" data-placeholder="Choose Status">
                                    <option label="Choose Status"></option>
                                    <option value="1" {{ old('status', $slider->status) == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('status', $slider->status) == 0 ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                <p class="invalid-feedback d-block">{{ $message }}</p>
                                @enderror
                            </div>
                        </div><!-- col-4 -->
                        
                        <div class="w-100"></div>
                        
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label">Order:</label>
                                <input class="form-control @error('order_by') is-invalid @enderror" type="number" name="order_by" min="0" value="{{ old('order_by', $slider->order_by) }}" placeholder="Enter Slider Order">
                                @error('order_by')
                                <p class="invalid-feedback d-block">{{ $message }}</p>
                                @enderror
                            </div>
                        </div><!-- col-4 -->
                    </div><!-- row -->
                    
                    <button type="submit" class="btn btn-info">Update</button>
                    <a href="{{ route('admin.sliders.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div><!-- br-section-wrapper -->
    </div><!-- br-pagebody -->
@endsection

@section('styles')
    <link href="{{ asset('admin/lib/select2/css/select2.min.css') }}" rel="stylesheet">
@endsection

@section('scripts')
    <script src="{{ asset('admin/lib/select2/js/select2.min.js') }}"></script>
    <script src="//cdn.ckeditor.com/4.15.1/standard/ckeditor.js"></script>

    <script type="text/javascript">
        $(function() {
            $("input:file").change(function (){
                var fileName = $(this).val().split('\\').pop();;
                $(".custom-file-control").html(fileName);
            });
        });
        
        // text editor
        CKEDITOR.replace( 'short-description', {
            filebrowserUploadUrl: "{{route('editorFile.upload', ['_token' => csrf_token() ])}}",
            filebrowserUploadMethod: 'form'
        });
    </script>
@endsection