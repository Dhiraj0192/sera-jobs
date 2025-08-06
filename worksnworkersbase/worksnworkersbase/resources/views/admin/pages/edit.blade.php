@extends('admin.layouts.app')

@section('page_title', 'Edit Page')

@php
    $breadcrumbs = [
        [
            'title' => 'Dashboard',
            'link' => route('admin.dashboard')
        ],
        [
            'title' => 'Pages',
            'link' => route('admin.pages.index')
        ],
        [
            'title' => 'Edit Page',
            'active' => true
        ]
    ];
@endphp

@section('content')
    <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <div class="row">
            <div class="col-lg-6">
                <h4 class="tx-gray-800 mg-b-5">Edit Page</h4>
            </div>
            <div class="col-lg-6 text-right">
                <a href="javascript:void(0)" class="btn btn-light" onclick="goBack('{{ route('admin.pages.index') }}')"><i class="ion-android-arrow-back"></i> Back</a>
                <a href="{{ route('admin.pages.create') }}" class="btn btn-info"><i class="ion-plus-round"></i> Add New</a>
            </div>
        </div>
    </div>

    <div class="br-pagebody">
        <div class="br-section-wrapper">
            <div class="form-layout form-layout-1">
                <form action="{{ route('admin.pages.update', $page->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10 mg-b-30">Page Details</h6>
                    {{-- <p class="mg-b-30 tx-gray-600">A form with a label on top of each form control.</p> --}}
                    
                    <div class="row mg-b-25">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label">Page Name: <span class="tx-danger">*</span></label>
                                <input class="form-control @error('name') is-invalid @enderror" type="text" name="name" value="{{ old('name', $page->name) }}" placeholder="Enter name">
                                @error('name')
                                <p class="invalid-feedback">{{ $message }}</p>
                                @enderror
                            </div>
                        </div><!-- col-4 -->
                        
                        <div class="col-lg-4">
                            <div class="form-group mg-b-10-force">
                                <label class="form-control-label">Status:</label>
                                <select name="status" class="form-control @error('status') is-invalid @enderror select2" data-placeholder="Choose Status">
                                    <option label="Choose Status"></option>
                                    <option value="active" {{ old('status', $page->status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $page->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                <p class="invalid-feedback d-block">{{ $message }}</p>
                                @enderror
                            </div>
                        </div><!-- col-4 -->
                        
                        <div class="w-100"></div>
                        
                        <div class="col-lg-4">
                            <div class="form-group mg-b-10-force">
                                <label class="form-control-label">Parent Page:</label>
                                <select name="parent_id" class="form-control @error('parent_id') is-invalid @enderror select2" data-placeholder="Choose Parent">
                                    <option label="Choose Parent"></option>
                                    <option value="0" {{ old('parent_id', $page->parent_id) == '0' ? 'selected' : '' }}>Parent</option>
                                    @foreach ($pages as $pag)
                                    <?php $childs = App\Models\Page::getChildPage($pag->id);  ?>
                                    <option  style="font-weight:600;" label="{{ $pag->name }}" value="{{ $pag->id }}" {{ old('parent_id', $page->parent_id) == $pag->id ? 'selected' : '' }}>{{ $pag->name }}
                                        @foreach ($childs as $child)
                                        <option value="{{ $child->id }}" style="color:;" {{ old('parent_id', $page->parent_id) == $child->id ? 'selected' : '' }}> -- {{ $child->name }}</option>
                                        @endforeach
                                    </option>
                                    @endforeach
                                </select>
                                @error('parent_id')
                                <p class="invalid-feedback d-block">{{ $message }}</p>
                                @enderror
                            </div>
                        </div><!-- col-4 -->
                        
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label">Order:</label>
                                <input class="form-control @error('order_by') is-invalid @enderror" type="number" name="order_by" min="0" value="{{ old('order_by', $page->order_by) }}" placeholder="Enter Page Order">
                                @error('order_by')
                                <p class="invalid-feedback d-block">{{ $message }}</p>
                                @enderror
                            </div>
                        </div><!-- col-4 -->
                        
                        <div class="w-100"></div>
                        
                        <div class="col-lg-8">
                            <div class="form-group">
                                <label class="form-control-label">Content:</label>
                                <textarea id="content" name="content" rows="3" class="form-control @error('content') is-invalid @enderror" placeholder="Content">{{ old('content', $page->content) }}</textarea>
                                @error('content')
                                <p class="invalid-feedback">{{ $message }}</p>
                                @enderror
                            </div>
                        </div><!-- col-4 -->
                        
                        <div class="w-100"></div>
                        
                        <div class="col-lg-4 mg-t-40 mg-lg-t-0">
                            <div class="form-group">
                                <label class="form-control-label w-100">Banner Image:</label>
                                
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
                            <img src="{{ $page->image_path }}" class="img-thumbnail" width="100" alt="{{ $page->name }}">
                        </div>
                    </div><!-- row -->
                    
                    <button type="submit" class="btn btn-info">Update</button>
                    <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div><!-- form-layout form-layout-1 -->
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
        CKEDITOR.replace( 'content', {
            filebrowserUploadUrl: "{{route('editorFile.upload', ['_token' => csrf_token() ])}}",
            filebrowserUploadMethod: 'form'
        });
    </script>
@endsection