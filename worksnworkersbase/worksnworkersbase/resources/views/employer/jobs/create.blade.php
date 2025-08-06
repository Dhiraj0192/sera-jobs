@extends('employer.layouts.main')
@section('title', 'Add Job')

@section('content')
    <section>
        <div class="block no-padding">
            <div class="container">
                <div class="row no-gape">
                    
                    @include('employer.layouts.templates.sidebar')

                    <div class="col-lg-9 column">
                        <div class="padding-left">
                            <div class="profile-title">
                                <h3>Post a New Job</h3>
                            </div>
                            <div class="profile-form-edit" style="margin-bottom: 60px;">
                                <form method="POST" action="{{ route('employer.jobs.store') }}">
                                    @csrf

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <span class="pf-title">Job Title <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <input type="text" name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" />
                                                @error('title')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <span class="pf-title">Category <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <select name="category_id" class="chosen @error('category_id') is-invalid @enderror">
                                                    <option value="">--Select--</option>
                                                    @if (!$categories->isEmpty())
                                                        @foreach ($categories as $category)
                                                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                                @error('category_id')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="w-100"></div>

                                        <div class="col-lg-12">
                                            <p class="pf-title">
                                                <input id="cb-salary-negotiable" type="checkbox" name="salary_negotiable" value="1" {{ old('salary_negotiable') ? 'checked' : '' }}>
                                                <label for="cb-salary-negotiable">Salary Negotiable</label>
                                            </p>
                                        </div>

                                        <div class="w-100"></div>

                                        <div id="salary-container" class="col-lg-12">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <span class="pf-title">Min. Salary <span class="text-danger">*</span></span>
                                                    <div class="pf-field">
                                                        <input type="text" name="min_salary" value="{{ old('min_salary') }}" class="form-control @error('min_salary') is-invalid @enderror" placeholder="30000" />
                                                        @error('min_salary')
                                                            <div class="invalid-feedback font-weight-bold">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-lg-6">
                                                    <span class="pf-title">Max. Salary <span class="text-danger">*</span></span>
                                                    <div class="pf-field">
                                                        <input type="text" name="max_salary" value="{{ old('max_salary') }}" class="form-control @error('max_salary') is-invalid @enderror" placeholder="30000" />
                                                        @error('max_salary')
                                                            <div class="invalid-feedback font-weight-bold">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="w-100"></div>

                                        <div class="col-lg-6">
                                            <span class="pf-title">Experience Required (months)</span>
                                            <div class="pf-field">
                                                <input type="text" name="experience" value="{{ old('experience') }}" class="form-control @error('experience') is-invalid @enderror" />
                                                @error('experience')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <span class="pf-title">Location <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <input type="text" name="location" value="{{ old('location') }}" class="form-control @error('location') is-invalid @enderror" />
                                                @error('location')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-lg-12">
                                            <span class="pf-title">Job Description <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                                                @error('description')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12">
                                            <span class="pf-title">Job Specification</span>
                                            <div class="pf-field">
                                                <textarea name="job_specification" id="job_specification" class="form-control @error('job_specification') is-invalid @enderror">{{ old('job_specification') }}</textarea>
                                                @error('job_specification')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <span class="pf-title">Job Type <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <select name="job_type" class="chosen @error('job_type') is-invalid @enderror">
                                                    <option value="">--Select--</option>
                                                    <option value="Freelance" {{ old('job_type') == 'Freelance' ? 'selected' : '' }}>Freelance</option>
                                                    <option value="Full Time" {{ old('job_type') == 'Full Time' ? 'selected' : '' }}>Full Time</option>
                                                    <option value="Internship" {{ old('job_type') == 'Internship' ? 'selected' : '' }}>Internship</option>
                                                    <option value="Part Time" {{ old('job_type') == 'Part Time' ? 'selected' : '' }}>Part Time</option>
                                                    <option value="Temporary" {{ old('job_type') == 'Temporary' ? 'selected' : '' }}>Temporary</option>
                                                    <option value="Volunteer" {{ old('job_type') == 'Volunteer' ? 'selected' : '' }}>Volunteer</option>
                                                </select>
                                                @error('job_type')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <span class="pf-title">Job Level <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <select name="job_level" class="chosen @error('job_level') is-invalid @enderror">
                                                    <option value="">--Select--</option>
                                                    <option value="Entry Level" {{ old('job_level') == 'Entry Level' ? 'selected' : '' }}>Entry Level</option>
                                                    <option value="Mid Level" {{ old('job_level') == 'Mid Level' ? 'selected' : '' }}>Mid Level</option>
                                                    <option value="Top Level" {{ old('job_level') == 'Top Level' ? 'selected' : '' }}>Top Level</option>
                                                </select>
                                                @error('job_level')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <span class="pf-title">Qualification <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <select name="qualification" class="chosen @error('qualification') is-invalid @enderror">
                                                    <option value="">--Select--</option>
                                                    <option value="None" {{ old('qualification') == 'None' ? 'selected' : '' }}>None</option>
                                                    <option value="SLC/SEE" {{ old('qualification') == 'SLC/SEE' ? 'selected' : '' }}>SLC/SEE</option>
                                                    <option value="Intermediate" {{ old('qualification') == 'Intermediate' ? 'selected' : '' }}>Intermediate</option>
                                                    <option value="Diploma" {{ old('qualification') == 'Diploma' ? 'selected' : '' }}>Diploma</option>
                                                    <option value="Bachelors" {{ old('qualification') == 'Bachelors' ? 'selected' : '' }}>Bachelors</option>
                                                    <option value="Masters" {{ old('qualification') == 'Masters' ? 'selected' : '' }}>Masters</option>
                                                    <option value="PhD" {{ old('qualification') == 'PhD' ? 'selected' : '' }}>PhD</option>
                                                </select>
                                                @error('qualification')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <span class="pf-title">Application Deadline <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <input type="text" name="deadline" value="{{ old('deadline') }}" class="form-control datepicker @error('deadline') is-invalid @enderror" autocomplete="off" />
                                                @error('deadline')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <span class="pf-title">No. of candidates <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <input type="text" name="vacant_post" value="{{ old('vacant_post') }}" class="form-control @error('vacant_post') is-invalid @enderror" />
                                                @error('vacant_post')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <span class="pf-title">Gender <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <select name="gender" class="chosen">
                                                    <option value="Both" {{ old('gender') == 'Both' ? 'selected' : '' }}>Both</option>
                                                    <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                                    <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <span class="pf-title">Status</span>
                                            <div class="pf-field">
                                                <select name="status" class="chosen">
                                                    <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Active</option>
                                                    <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Inactive</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-12">
                                            <button type="submit" class="float-left">Save</button>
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

@section('scripts')
    <script src="{{ asset('frontend/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
    <script>
        $(document).ready(function(){
            $('.datepicker').datepicker({
                clearBtn: true,
                format: 'yyyy-mm-dd',
                // startView: 'years',
                startDate: '0d'
            });

            $('#cb-salary-negotiable').change(function(){
                if($(this).is(':checked')){
                    $('#salary-container').addClass('d-none');
                    $('input[name=min_salary]').attr('disabled', true);
                    $('input[name=max_salary]').attr('disabled', true);
                }else{
                    $('#salary-container').removeClass('d-none');
                    $('input[name=min_salary]').attr('disabled', false);
                    $('input[name=max_salary]').attr('disabled', false);
                }
            });

            $('#cb-salary-negotiable').trigger('change');
        });
    </script>

    <script src="//cdn.ckeditor.com/4.15.1/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace( 'description');
        CKEDITOR.replace( 'job_specification');
    </script>
@endsection

@section('styles')
    <link rel="stylesheet" href="{{ asset('frontend/bootstrap-datepicker/css/bootstrap-datepicker.css') }}">
@endsection