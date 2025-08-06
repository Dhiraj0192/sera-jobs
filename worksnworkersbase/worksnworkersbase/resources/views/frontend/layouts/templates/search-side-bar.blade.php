<aside id="sidebar-filter-options" class="col-lg-3 column">
    @if (!$categories->isEmpty())
        @php
            $option_array = [];
            if(request()->has('category')){
                $option_array = explode(',', request()->category);
            }
        @endphp
        <div class="widget border">
            <h3 class="sb-title open">Categories</h3>
            <div class="specialism_widget">
                <div class="simple-checkbox scrollbar">
                    @foreach ($categories as $category)
                        <p><input type="checkbox" name="category" id="cat-{{ $category->id }}" value="{{ $category->id }}" {{ in_array($category->id, $option_array) ? 'checked' : '' }}><label for="cat-{{ $category->id }}">{{ $category->name }}</label></p>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    @if (isset($filterOptions['job_types']) && !empty($filterOptions['job_types']))
        @php
            $option_array = [];
            if(request()->has('job_type')){
                $option_array = explode(',', request()->job_type);
            }
        @endphp
        <div class="widget border">
            <h3 class="sb-title open">Job Types</h3>
            <div class="specialism_widget">
                <div class="simple-checkbox">
                    @foreach ($filterOptions['job_types'] as $key => $job_type)
                        <p><input type="checkbox" name="job_type" value="{{ $job_type }}" id="job-type-{{ $key }}" {{ in_array($job_type, $option_array) ? 'checked' : '' }}><label for="job-type-{{ $key }}">{{ $job_type }}</label></p>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    @if (isset($filterOptions['salary_ranges']) && !empty($filterOptions['salary_ranges']))
        @php
            $option_array = [];
            if(request()->has('salary')){
                $option_array = explode(',', request()->salary);
            }
        @endphp
        <div class="widget border">
            <h3 class="sb-title open">Offered Salary</h3>
            <div class="specialism_widget">
                <div class="simple-checkbox">
                    @foreach ($filterOptions['salary_ranges'] as $key => $salary_range)
                        <p><input type="checkbox" name="salary" value="{{ $salary_range }}" id="salary-{{ $key }}" {{ in_array($salary_range, $option_array) ? 'checked' : '' }}><label for="salary-{{ $key }}">{{ $salary_range }}</label></p>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    @if (isset($filterOptions['job_levels']) && !empty($filterOptions['job_levels']))
        @php
            $option_array = [];
            if(request()->has('job_level')){
                $option_array = explode(',', request()->job_level);
            }
        @endphp
        <div class="widget border">
            <h3 class="sb-title open">Career Levels</h3>
            <div class="specialism_widget">
                <div class="simple-checkbox">
                    @foreach ($filterOptions['job_levels'] as $key => $job_level)
                        <p><input type="checkbox" name="job_level" value="{{ $job_level }}" id="job-level-{{ $key }}" {{ in_array($job_level, $option_array) ? 'checked' : '' }}><label for="job-level-{{ $key }}">{{ $job_level }}</label></p>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    @if (isset($filterOptions['experiences']) && !empty($filterOptions['experiences']))
        @php
            $option_array = [];
            if(request()->has('experience')){
                $option_array = explode(',', request()->experience);
            }
        @endphp
        <div class="widget border">
            <h3 class="sb-title open">Experiences</h3>
            <div class="specialism_widget">
                <div class="simple-checkbox">
                    @foreach ($filterOptions['experiences'] as $key => $experience)
                        <p><input type="checkbox" name="experience" value="{{ $experience }}" id="experience-{{ $key }}" {{ in_array($experience, $option_array) ? 'checked' : '' }}><label for="experience-{{ $key }}">{{ $experience }}</label></p>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    @if (isset($filterOptions['qualifications']) && !empty($filterOptions['qualifications']))
        @php
            $option_array = [];
            if(request()->has('qualification')){
                $option_array = explode(',', request()->qualification);
            }
        @endphp
        <div class="widget border">
            <h3 class="sb-title open">Qualifications</h3>
            <div class="specialism_widget">
                <div class="simple-checkbox">
                    @foreach ($filterOptions['qualifications'] as $key => $qualification)
                        <p><input type="checkbox" name="qualification" value="{{ $qualification }}" id="qualification-{{ $key }}" {{ in_array($qualification, $option_array) ? 'checked' : '' }}><label for="qualification-{{ $key }}">{{ $qualification }}</label></p>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <div class="col-lg-12 pl-0">
        <div class="browse-all-cat mt-3 text-left">
            <a href="javascript:void(0)" class="btn-filter" title="">Filter</a>
        </div>
    </div>

    {{-- <div class="banner_widget">
        <a href="#" title=""><img src="" alt="" /></a>
    </div> --}}
</aside>