@extends('frontend.layouts.inner-page-layout')
@section('title', 'Upload CV')
@php
    $page_title = 'Upload CV';
    $breadcrumbs = [
        [
            'title' => 'Home',
            'link' => route('homepage')
        ],
        [
            'title' => 'Upload CV',
            'active' => true
        ]
    ];
@endphp

@section('content')
    <section>
        <div class="block">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 column">
                        <div class="contact-form">
                            <h3>Upload CV</h3>
                            <form method="post" action="{{ route('upload-cv.store') }}" enctype="multipart/form-data">
                                @csrf

                                <div class="row">
                                    <div class="col-lg-12">
                                        <span class="pf-title">CV <span class="text-danger">*</span></span>
                                        <div class="input-group mb-3">
                                            <div class="custom-file">
                                                <input type="file" name="cv" class="custom-file-input" id="inputGroupFile01">
                                                <label class="custom-file-label @error('cv') border border-danger mb-0 @enderror" for="inputGroupFile01">Choose file</label>
                                            </div>
                                            <small class="form-text text-muted">Accepted formats: pdf, doc.</small>
                                        </div>

                                        @error('cv')
                                            <div style="margin-bottom: 20px;"><small class="text-danger text-left font-weight-bold">{{ $message }}</small></div>
                                        @enderror
                                    </div>

                                    <div class="col-lg-12">
                                        <button type="submit" class="float-left">Upload</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-6 column">
                        <div class="contact-textinfo style2">
                            <h3>Note</h3>
                            <p>Submit your CV and we will create an account for you and complete all the necessary steps for you to get started.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('styles')
    <style>
        .candidate-profile.profile-form-edit {
            min-height: 400px;
        }
        .custom-file-label::before {
            content: none;
        }
        .custom-file-label::after {
            right: 0;
            width: auto !important;
            height: auto !important;
            left: unset;
        }
        .custom-file-input {
            cursor: pointer;
        }
    </style>
@endsection

@section('scripts')
    <script>
        $(function() {
            $("input:file").change(function (){
                var fileName = $(this).val().split('\\').pop();;
                $(".custom-file-label").html(fileName);
            });
        });
    </script>
@endsection