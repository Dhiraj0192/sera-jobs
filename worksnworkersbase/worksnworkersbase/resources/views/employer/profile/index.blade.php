@extends('employer.layouts.main')
@section('title', 'Profile')

@section('content')
    <section>
        <div class="block remove-top">
            <div class="container">
                <div class="row no-gape">
                    
                    @include('employer.layouts.templates.sidebar')

                    <div class="col-lg-9 column">
                        <div class="padding-left">
                            <div class="manage-jobs-sec">
                                <div class="border-title"><h3>Personal Information</h3><a href="{{ route('employer.profile.edit') }}" title=""><i class="la la-pencil"></i> Edit</a></div>
                                <div class="personal-info-sec">
                                    <div class="row">
                                        <div class="col-md-10">
                                            <p><strong>Full Name:</strong> {{ $user->name }}</p>
                                            @if (!empty($user->employerDetail))
                                                <p><strong>Established Date:</strong> {{ $user->employerDetail->established_date }}</p>
                                                <p><strong>Team Size:</strong> {{ $user->employerDetail->team_size }}</p>
                                                <p><strong>Description:</strong></p>
                                                {!! $user->employerDetail->description !!}
                                            @endif
                                            
                                            <p><strong>Email:</strong> {{ $user->email }}</p>
                                            <p><strong>Mobile Number:</strong> {{ $user->phone }}</p>
                                            <p><strong>Land Line Number:</strong> {{ $user->employerDetail->land_line_number }}</p>
                                            <p><strong>Address:</strong> {{ $user->address }}</p>
                                            
                                            @if (!empty($user->employerDetail))
                                                <p><strong>Website:</strong> {{ $user->employerDetail->website }}</p>
                                                <p><strong>Facebook:</strong> {{ $user->employerDetail->facebook }}</p>
                                                <p><strong>Twitter:</strong> {{ $user->employerDetail->twitter }}</p>
                                                <p><strong>Linkedin:</strong> {{ $user->employerDetail->linkedin }}</p>
                                                <p><strong>Instagram:</strong> {{ $user->employerDetail->instagram }}</p>
                                            @endif
                                        </div>
                                        <div class="col-md-2">
                                            <span class="round"><img src="{{ $user->image_thumb_path }}" alt="" class="img-fluid rounded float-right" /></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                   </div>
                </div>
            </div>
        </div>
    </section>
@endsection
