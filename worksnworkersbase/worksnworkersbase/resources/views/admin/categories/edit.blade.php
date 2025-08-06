@extends('admin.layouts.app')

@section('page_title', 'Edit Category')

@php
    $breadcrumbs = [
        [
        'title' => 'Dashboard',
        'link' => route('admin.dashboard')
        ],
        [
        'title' => 'Categories',
        'link' => route('admin.categories.index')
        ],
        [
        'title' => 'Edit Category',
        'active' => true
        ]
    ];
@endphp

@section('content')
    <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <div class="row">
            <div class="col-lg-6">
                <h4 class="tx-gray-800 mg-b-5">Edit Category #{{ $category->id }}</h4>
            </div>
            <div class="col-lg-6 text-right">
                <a href="javascript:void(0)" class="btn btn-light" onclick="goBack('{{ route('admin.categories.index') }}')"><i class="ion-android-arrow-back"></i> Back</a>
                <a href="{{ route('admin.categories.create') }}" class="btn btn-info"><i class="ion-plus-round"></i> Add New</a>
            </div>
        </div>
    </div>

    <div class="br-pagebody">
        <div class="br-section-wrapper">
            <div class="form-layout form-layout-1">
                <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10 mg-b-30">Category Details</h6>
                    {{-- <p class="mg-b-30 tx-gray-600">A form with a label on top of each form control.</p> --}}

                    <div class="row mg-b-25">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label">Name: <span class="tx-danger">*</span></label>
                                <input class="form-control @error('name') is-invalid @enderror" type="text" name="name" value="{{ old('name', $category->name) }}" placeholder="Enter name">
                                @error('name')
                                    <p class="invalid-feedback">{{ $message }}</p>
                                @enderror
                            </div>
                        </div><!-- col-4 -->
                        
                        <div class="col-lg-4">
                            <div class="form-group mg-b-10-force">
                                <label class="form-control-label">Parent Category: <span class="tx-danger">*</span></label>
                                <select name="parent_id" class="form-control @error('parent_id') is-invalid @enderror select2" data-placeholder="Choose Parent Category">
                                    <option label="Choose Parent Category"></option>
                                    {!! $parentsSelect !!}
                                </select>
                                
                                @error('parent_id')
                                    <p class="invalid-feedback d-block">{{ $message }}</p>
                                @enderror
                            </div>
                        </div><!-- col-4 -->

                        <div class="w-100"></div>

                        <div class="col-lg-8">
                            <div class="form-group">
                                <label class="form-control-label">Description:</label>
                                <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror" placeholder="Description">{{ old('description', $category->description) }}</textarea>
                                @error('description')
                                    <p class="invalid-feedback">{{ $message }}</p>
                                @enderror
                            </div>
                        </div><!-- col-4 -->

                        <div class="w-100"></div>

                        <div class="col-lg-4">
                            <div class="row">
                                <label class="col-sm-4 form-control-label">Featured: <span class="tx-danger">*</span></label>
                                <div class="col-sm-8 mg-t-0 mg-sm-t-0">
                                    <label class="switch" for="featured">
                                        <input id="featured" class="toggle-featured-status @error('featured') is-invalid @enderror" type="checkbox" name="featured" value="1" {{ $category->featured == 1 ? 'checked' : '' }} >
                                        <span class="slider round"></span>
                                    </label>
                                    @error('featured')
                                        <p class="invalid-feedback d-block">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div><!-- col-4 -->

                        {{-- <div class="w-100"></div>

                        <div class="col-lg-4">
                            <div class="row">
                                <label class="col-sm-4 form-control-label">Show in Menu: <span class="tx-danger">*</span></label>
                                <div class="col-sm-8 mg-t-0 mg-sm-t-0">
                                    <input class="form-control @error('menu') is-invalid @enderror" type="checkbox" name="menu" {{ old('menu', $category->menu) == 1 ? 'checked' : '' }}>
                                    @error('menu')
                                        <p class="invalid-feedback d-block">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div><!-- col-4 --> --}}

                        <div class="w-100"></div>

                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label">Order: <span class="tx-danger">*</span></label>
                                <input class="form-control @error('order') is-invalid @enderror" type="number" name="order" min="0" value="{{ old('order', $category->order) }}" placeholder="Enter Category Order">
                                @error('order')
                                    <p class="invalid-feedback d-block">{{ $message }}</p>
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
                        
                        <div class="w-100"></div>

                        <div class="col-lg-4 mg-t-40 mg-lg-t-0">
                            @if ($category->image)
                                <img src="{{ $category->image_path }}" class="img-thumbnail" width="100" alt="{{ $category->name }}">
                            @else
                                <img src="https://placehold.it/60x60" class="img-thumbnail" alt="{{ $category->name }}">
                            @endif
                        </div>
                    </div><!-- row -->

                    <button type="submit" class="btn btn-info">Update</button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div><!-- form-layout form-layout-1 -->
        </div><!-- br-section-wrapper -->
    </div><!-- br-pagebody -->

@endsection

@section('styles')
    <link href="{{ asset('admin/lib/select2/css/select2.min.css') }}" rel="stylesheet">
    {{-- <link href="{{ asset('admin/lib/jquery-toggles/toggles-full.css') }}" rel="stylesheet"> --}}
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">

    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
@endsection

@section('scripts')
    <script src="{{ asset('admin/lib/select2/js/select2.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
    {{-- <script src="{{ asset('admin/lib/jquery-toggles/toggles.min.js') }}"></script> --}}

    <script type="text/javascript">
        $(function() {
            $("input:file").change(function (){
                var fileName = $(this).val().split('\\').pop();;
                $(".custom-file-control").html(fileName);
            });
        });

        // text editor
        $('#description').summernote({
            placeholder: 'Category Details',
            tabsize: 2,
            height: 200
        });
    </script>
@endsection