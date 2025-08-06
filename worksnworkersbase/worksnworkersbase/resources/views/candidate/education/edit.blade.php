@extends('candidate.layouts.main')
@section('title', 'Edit Education')

@section('content')
    <section>
        <div class="block no-padding">
            <div class="container">
                <div class="row no-gape">
                    
                    @include('candidate.layouts.templates.sidebar')

                    <div class="col-lg-9 column">
                        <div class="padding-left">
                            <div class="profile-title">
                                <h3>Edit Education</h3>
                            </div>
                            <div class="candidate-profile profile-form-edit">
                                <form method="POST" action="{{ route('candidate.education.update', $education->id) }}">
                                    @csrf
                                    @method('PATCH')

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <span class="pf-title">Institution <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <input type="text" name="institution" value="{{ old('institution', $education->institution) }}" class="form-control @error('institution') is-invalid @enderror" />
                                                @error('institution')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <span class="pf-title">From <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <input type="text" name="from" value="{{ old('from', $education->from) }}" class="form-control datepicker @error('from') is-invalid @enderror" autocomplete="off" />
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
                                                <input type="text" name="to" value="{{ old('to', $education->to) }}" class="form-control datepicker @error('to') is-invalid @enderror" autocomplete="off" />
                                                @error('to')
                                                    <div class="invalid-feedback font-weight-bold mb-4">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <p class="pf-title">
                                                <input id="cb1" type="checkbox" name="currently_studying" value="1" {{ old('currently_studying', $education->currently_studying) == 1 ? 'checked' : '' }}>
                                                <label for="cb1">I am currently studying here.</label>
                                            </p>
                                        </div>

                                        <div class="col-lg-6">
                                            <span class="pf-title">Degree <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <select name="degree" class="chosen @error('degree') is-invalid @enderror">
                                                   <option value="">--Select--</option>
                                                   <option value="SLC/SEE" {{ old('degree', $education->degree) == 'SLC/SEE' ? 'selected' : '' }}>SLC/SEE</option>
                                                   <option value="Intermediate" {{ old('degree', $education->degree) == 'Intermediate' ? 'selected' : '' }}>Intermediate</option>
                                                   <option value="Diploma" {{ old('degree', $education->degree) == 'Diploma' ? 'selected' : '' }}>Diploma</option>
                                                   <option value="Bachelors" {{ old('degree', $education->degree) == 'Bachelors' ? 'selected' : '' }}>Bachelors</option>
                                                   <option value="Masters" {{ old('degree', $education->degree) == 'Masters' ? 'selected' : '' }}>Masters</option>
                                                   <option value="PhD" {{ old('degree', $education->degree) == 'PhD' ? 'selected' : '' }}>PhD</option>
                                               </select>
                                               @error('degree')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <span class="pf-title">Subject <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <input type="text" name="subject" value="{{ old('subject', $education->subject) }}" class="form-control @error('subject') is-invalid @enderror" placeholder="Computer Science" />
                                                @error('subject')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-lg-12">
                                            <span class="pf-title">Description</span>
                                            <div class="pf-field">
                                                <textarea name="description" class="form-control @error('description') is-invalid @enderror" cols="30" rows="10">{{ old('description', $education->description) }}</textarea>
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