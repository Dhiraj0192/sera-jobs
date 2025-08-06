@extends('candidate.layouts.main')
@section('title', 'Edit Work Experience')

@section('content')
    <section>
        <div class="block no-padding">
            <div class="container">
                <div class="row no-gape">
                    
                    @include('candidate.layouts.templates.sidebar')

                    <div class="col-lg-9 column">
                        <div class="padding-left">
                            <div class="profile-title">
                                <h3>Edit Work Experience</h3>
                            </div>
                            <div class="candidate-profile profile-form-edit">
                                <form method="POST" action="{{ route('candidate.work-experience.update', $workExperience->id) }}">
                                    @csrf
                                    @method('PATCH')

                                    <div class="row">
                                        <div class="col-lg-6">
                                            <span class="pf-title">Organization <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <input type="text" name="organization" value="{{ old('organization', $workExperience->organization) }}" class="form-control @error('organization') is-invalid @enderror" />
                                                @error('organization')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <span class="pf-title">Location <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <input type="text" name="location" value="{{ old('location', $workExperience->location) }}" class="form-control @error('location') is-invalid @enderror" />
                                                @error('location')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <span class="pf-title">Designation <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <input type="text" name="designation" value="{{ old('designation', $workExperience->designation) }}" class="form-control @error('designation') is-invalid @enderror" />
                                                @error('designation')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="w-100"></div>

                                        <div class="col-lg-6">
                                            <span class="pf-title">From <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <input type="text" name="from" value="{{ old('from', $workExperience->from) }}" class="form-control datepicker @error('from') is-invalid @enderror" autocomplete="off" />
                                                @error('from')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6 to-date">
                                            <span class="pf-title">To <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <input type="text" name="to" value="{{ old('to', $workExperience->to) }}" class="form-control datepicker @error('to') is-invalid @enderror" autocomplete="off" />
                                                @error('to')
                                                    <div class="invalid-feedback font-weight-bold mb-4">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <p class="pf-field">
                                                <input id="cb1" type="checkbox" name="currently_working" value="1" {{ old('currently_working', $workExperience->currently_working) == 1 ? 'checked' : '' }}>
                                                <label for="cb1">I am currently working here.</label>
                                            </p>
                                        </div>

                                        <div class="col-lg-12">
                                            <span class="pf-title">Description</span>
                                            <div class="pf-field">
                                                <textarea name="description" class="form-control @error('description') is-invalid @enderror" cols="30" rows="10">{{ old('description', $workExperience->description) }}</textarea>
                                                @error('description')
                                                    <div class="invalid-feedback font-weight-bold">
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

@section('styles')
    <link rel="stylesheet" href="{{ asset('frontend/bootstrap-datepicker/css/bootstrap-datepicker.css') }}">
@endsection

@section('scripts')
    <script src="{{ asset('frontend/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
    <script>
        $(document).ready(function(){
            $('.datepicker').datepicker({
                clearBtn: true,
                format: 'yyyy-mm-dd',
                startView: 'years',
                endDate: '0d'
            });

            $('#cb1').change(function(){
                // to-date
                var checked = $(this).is(":checked");
                if(checked === true){
                    $('.to-date').css('visibility', 'hidden');
                    return;
                }

                $('.to-date').css('visibility', 'visible');
            });

            if( $('#cb1').is(':checked') ){
                $('#cb1').trigger('change');
            }
        });
    </script>
@endsection