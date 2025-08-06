@extends('frontend.layouts.main')
@section('title', 'Categories')

@section('content')
    <section id="scroll-here">
        <div class="block">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="filterbar">
                            <h5>{{ $categories->count() }} Categories</h5>
                        </div>
                        @if ($categories->isEmpty())
                            <div class="cat-sec">
                                <div class="row no-gape">
                                    <div class="col-lg-12 text-center">
                                        <p>No Record Found.</p>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="cat-sec">
                                <div class="row no-gape">
                                    @php
                                        $i = 0;
                                    @endphp
                                    @foreach ($categories as $category)
                                        <div class="col-lg-3 col-md-3 col-sm-6">
                                            <div class="p-category slide-up-effect">
                                                <a href="{{ route('job.index', ['category' => $category->id]) }}" title="">
                                                    @if (!empty($category->image) && Storage::disk('uploads')->exists($category->image))
                                                        <img src="{{ $category->image_path }}" alt="{{ $category->name }}" style="max-width: 70px; margin-top: 10px; margin-bottom: 5px;">
                                                    @else
                                                        <i class="la la-image"></i>
                                                        {{-- <i class="la la-tag"></i> --}}
                                                    @endif
                                                    <span>{{ $category->name }}</span>
                                                    <p>({{ $category->active_jobs->count() }} open positions)</p>
                                                </a>
                                            </div>
                                        </div>
                                        @php
                                            $i++;
                                        @endphp
                                        @if ($i % 4 == 0 && $categories->count() > $i)
                                                </div>
                                            </div>
                                            <div class="cat-sec">
                                                <div class="row no-gape">
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="mt-2 w-100">&nbsp;</div>
                        
                        {{ $categories->appends(request()->input())->links('vendor.pagination.theme') }}
                        
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
