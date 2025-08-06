@extends('frontend.layouts.job-layout')
@section('title', 'Blogs')
@section('job_title', 'Blogs')

@section('content')
    <section>
        <div class="block">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="blog-sec">
                            @if ($blogs->isEmpty())
                                <div class="row">
                                    <div class="col-12 mt-2 mt-md-4">
                                        <p>No Blog Posts Found.</p>
                                    </div>
                                </div>
                            @else
                                <div class="row" id="masonry">
                                    @foreach ($blogs as $blog)
                                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                            <div class="my-blog">
                                                <div class="blog-thumb">
                                                    @if (!empty($blog->image) && Storage::disk('uploads')->exists($blog->image))
                                                        <a href="{{ route('blog.show', $blog->slug) }}" title="">
                                                            <img src="{{ $blog->image_path }}" alt="{{ $blog->name }}" />
                                                        </a>
                                                    @endif
                                                    
                                                    <div class="blog-metas">
                                                        <a href="#" title="">{{ date('F j, Y', strtotime($blog->created_at)) }}</a>
                                                        {{-- <a href="#" title="">0 Comments</a> --}}
                                                    </div>
                                                </div>
                                                <div class="blog-details">
                                                    <h3><a href="{{ route('blog.show', $blog->slug) }}" title="{{ $blog->name }}">{{ $blog->name }}</a></h3>
                                                    {{-- {!! StringHelper::truncate($blog->content, 0, 109) !!} --}}
                                                    {!! mb_strimwidth($blog->content, 0, 100, '...') !!}
                                                    <a href="{{ route('blog.show', $blog->slug) }}" title="">Read More <i class="la la-long-arrow-right"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        
                        <div class="mt-2 w-100">&nbsp;</div>

                        {{ $blogs->appends(request()->input())->links('vendor.pagination.theme') }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
