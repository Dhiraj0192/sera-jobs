@extends('candidate.layouts.main')

@section('title', 'Upload CV')

@section('content')
    <section>
        <div class="block no-padding">
            <div class="container">
                <div class="row no-gape">
                    
                    @include('candidate.layouts.templates.sidebar')

                    <div class="col-lg-9 column">
                        <div class="padding-left">
                            <div class="profile-title">
                                <h3>Upload CV</h3>
                            </div>
                            <div class="candidate-profile profile-form-edit">
                                <form method="POST" action="{{ route('candidate.cv.store') }}" enctype="multipart/form-data">
                                    @csrf

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <span class="pf-title">CV <span class="text-danger">*</span></span>
                                            <div class="input-group mb-3">
                                                <div class="custom-file">
                                                    <input type="file" name="cv" class="custom-file-input" id="inputGroupFile01">
                                                    <label class="custom-file-label @error('cv') border border-danger mb-0 @enderror" for="inputGroupFile01">Choose file</label>
                                                </div>
                                            </div>
                                            <small class="form-text text-muted">Accepted formats: pdf, doc.</small>

                                            @error('cv')
                                                <div style="margin-bottom: 20px;"><small class="text-danger text-left font-weight-bold">{{ $message }}</small></div>
                                            @enderror
                                        </div>

                                        @if ($user->cv_path)
                                            <div class="col-lg-12">
                                                <p class="mt-3">
                                                    <a href="{{ $user->cv_path }}" target="_blank">
                                                        <i class="la la-file-pdf-o" style="font-size: 28px;"></i>
                                                    </a>
                                                </p>
                                            </div>
                                        @endif

                                        <div class="col-lg-12">
                                            <button type="submit" class="float-left">Update</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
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