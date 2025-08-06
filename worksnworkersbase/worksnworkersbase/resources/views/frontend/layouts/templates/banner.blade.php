@if (request()->is('/'))

    <section>
        <div class="block no-padding overlape">
            <div class="container fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="main-featured-sec style3">
                            <ul class="main-slider-sec style3 text-arrows">
                                @if ($sliders->isEmpty())
                                    <li><img src="{{ asset('frontend/images/resource/sn1.jpg') }}" alt="" /></li>
                                @else
                                    @foreach ($sliders as $slider)
                                        <li><img src="{{ $slider->image_path }}" alt="" /></li>
                                    @endforeach
                                @endif
                            </ul>
                            <div class="job-search-sec">
                                <div class="job-search">
                                    <h3>The Easiest Way to Get Your New Job</h3>
                                    <span>Find Jobs, Employment & Career Opportunities</span>
                                    <form method="GET" action="{{ route('job.index') }}">
                                        <div class="row">
                                            <div class="col-lg-11 col-md-10 col-sm-12 col-xs-12">
                                                <div class="job-field">
                                                    <input type="text" name="search"
                                                        placeholder="Job title or keywords" />
                                                    @php
                                                        $all_categories = App\Models\Category::all();
                                                    @endphp
                                                    <select class="form-select form-control" name="category" aria-label="Default select example">
                                                        
                                                        @if(!$all_categories->isEmpty())
                                                            <option value="">Select Category</option>
                                                            @foreach($all_categories as $category)
                                                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>

                                                    <i class="la la-angle-double-down"></i>
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-2 col-sm-12 col-xs-12">
                                                <button type="submit"><i class="la la-search"></i></button>
                                            </div>

                                            <div class="slider-buttons">
                                                <a href="{{ route('register') }}" class="">Create Your Profile</a>
                                                <a href="{{ route('upload-cv') }}" class="">Upload Your CV</a>
                                            </div>


                                        </div>
                                    </form>

                                    {{-- temp --}}
                                    {{-- <div class="row">
                                        <div class="col-md-12 col-sm-12">


                                            <div class="banner-form-area">
                                                <form>
                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <div class="form-group">
                                                                <input type="text" class="form-control"
                                                                    placeholder="Job Title">
                                                                <label>
                                                                    <i class="icofont-search-1"></i>
                                                                </label>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-6">
                                                            <div class="form-group">
                                                                <select class="form-select form-control"
                                                                    aria-label="Default select example">
                                                                    <option>Job Category</option>
                                                                    <option>ICT</option>
                                                                    <option>Finance</option>
                                                                    <option>Marketing</option>
                                                                    <option>Production</option>
                                                                    <option>Bank</option>
                                                                    <option>Hospitality</option>
                                                                    <option>NGO</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <button type="submit" class="btn banner-form-btn">Search</button>
                                                </form>
                                            </div>

                                        </div>
                                    </div> --}}

                                    {{-- temp --}}
                                </div>
                            </div>
                            {{-- <div class="scroll-to">
                                <a href="#scroll-here" title=""><i class="la la-arrow-down"></i></a>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="account-area">
            <div class="container">
                <div class="row account-wrap">
                    <div class="col-sm-6 col-lg-4">
                        <div class="account-item">
                            <i class="la la-user-plus"></i>
                            <span>Register Your Account</span>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div class="account-item">
                            <i class="la la-file-text"></i>
                            <span>Upload Your Resume</span>
                        </div>
                    </div>
                    <div class="col-sm-6 offset-sm-3 offset-lg-0 col-lg-4">
                        <div class="account-item account-last">
                            <i class="la la-check"></i>
                            <span>Apply for Dream Job</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@else
    <section>
        <div class="block no-padding">
            <div class="container fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="main-featured-sec" style="background: unset;">
                            <div class="new-slide-2">
                                <img src="{{ asset('frontend/images/resource/vector-2.png') }}">
                            </div>
                            <div class="job-search-sec inner-page">
                                <div class="job-search">
                                    <h3>The Easiest Way to Get Your New Job</h3>
                                    <span>Find Jobs, Employment & Career Opportunities</span>
                                    <form method="GET" action="{{ route('job.index') }}">
                                        <div class="row">
                                            <div class="col-lg-11 col-md-10 col-sm-12 col-xs-12">
                                                <div class="job-field">
                                                    <input type="text" name="search"
                                                        placeholder="Job title or keywords" />

                                                    @php
                                                        $all_categories = App\Models\Category::all();
                                                    @endphp
                                                    <select class="form-select form-control" name="category" aria-label="Default select example">
                                                        @if(!$all_categories->isEmpty())
                                                            <option value="">Select Category</option>
                                                            @foreach($all_categories as $category)
                                                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>

                                                    <i class="la la-keyboard-o"></i>
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-2 col-sm-12 col-xs-12">
                                                <button type="submit"><i class="la la-search"></i></button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="scroll-to">
                                <a href="#scroll-here" title=""><i class="la la-arrow-down"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
