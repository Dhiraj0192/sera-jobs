@extends('candidate.layouts.main')

@section('title', 'Edit Prefered Job Categories')

@section('content')
    <section>
        <div class="block no-padding">
            <div class="container">
                <div class="row no-gape">
                    
                    @include('candidate.layouts.templates.sidebar')

                    <div class="col-lg-9 column">
                        <div class="padding-left">
                            <div class="profile-title">
                                <h3>Edit Preference</h3>
                            </div>
                            <div class="candidate-profile profile-form-edit">
                                <form method="POST" action="{{ route('candidate.prefered-job-categories.store') }}">
                                    @csrf

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <span class="pf-title">Prefered Job Categories <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                @php
                                                    $oldSelectedCategories = $preferedJobCategories;
                                                    if($errors->any()){
                                                        $oldSelectedCategories = !empty(old('categories')) ? old('categories') : [];
                                                    }
                                                @endphp
                                                <select name="categories[]" class="@error('categories') is-invalid border-danger @enderror ui dropdown" multiple="multiple">
                                                    <option value="">--Select--</option>
                                                    @foreach ($categories as $category)
                                                        <option value="{{ $category->id }}" {{ in_array($category->id, $oldSelectedCategories) ? 'selected' : '' }}>{{ $category->name }}</option>
                                                    @endforeach
                                               </select>
                                               @error('categories')
                                                    <div class="invalid-feedback font-weight-bold d-block">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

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


@section('styles_top')
    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/semantic-ui@2.2.13/dist/semantic.min.css"> --}}
    <link rel="stylesheet" href="{{ asset('frontend/semantic-ui/semantic.min.css') }}">
@endsection

@section('styles')
    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/semantic-ui@2.2.13/dist/semantic.min.css"> --}}
    <style>
        .candidate-profile.profile-form-edit {
            min-height: 400px;
        }
        div.ui.dropdown.selection {
            width: 100%;
            border: 2px solid #e8ecec;
            margin-bottom: 20px;
        }
    </style>
@endsection

@section('scripts')
    <script src="{{ asset('frontend/semantic-ui/semantic.min.js') }}"></script>
    {{-- <script src="https://cdn.jsdelivr.net/npm/semantic-ui@2.2.13/dist/semantic.min.js"></script> --}}
    <script>
        $(document).ready(function(){
            $('.dropdown').dropdown();
        });
    </script>
@endsection