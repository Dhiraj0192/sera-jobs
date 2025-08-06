@extends('candidate.layouts.main')
@section('title', 'Edit Skill')

@section('content')
    <section>
        <div class="block no-padding">
            <div class="container">
                <div class="row no-gape">
                    
                    @include('candidate.layouts.templates.sidebar')

                    <div class="col-lg-9 column">
                        <div class="padding-left">
                            <div class="profile-title">
                                <h3>Edit Skill</h3>
                            </div>
                            <div class="candidate-profile profile-form-edit">
                                <form method="POST" action="{{ route('candidate.skill.update', $skill->id) }}">
                                    @csrf
                                    @method('PATCH')

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <span class="pf-title">Skill <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <input type="text" name="skill" value="{{ old('skill', $skill->skill) }}" class="form-control @error('skill') is-invalid @enderror" />
                                                @error('skill')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-lg-12">
                                            <span class="pf-title">Level (<span class="level"></span>%) <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <input type="range" name="level" id="level-input" class="px-0" value="{{ old('level', $skill->level) }}" min="0" max="100">
                                                @error('level')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-lg-12">
                                            <span class="pf-title">Description</span>
                                            <div class="pf-field">
                                                <textarea name="description" class="form-control @error('description') is-invalid @enderror" cols="30" rows="10">{{ old('description', $skill->description) }}</textarea>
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

@section('scripts')
    <script>
        $(document).ready(function(){
            $('#level-input').change(function(){
                $('.level').text($(this).val());
            });

            $('#level-input').trigger('change');
        });
    </script>
@endsection