@extends('frontend.layouts.job-layout')
@section('title', $blog->name)
@section('job_title', $blog->name)

@section('content')
    <section>
        <div class="block">
            <div class="container">
                <div class="row">
                    <div class="col-lg-9 column">
                        <div class="blog-single">
                            @if (!empty($blog->image) && Storage::disk('uploads')->exists($blog->image))
                                <div class="bs-thumb">
                                    <img src="{{ $blog->image_path }}" alt="{{ $blog->name }}" />
                                </div>
                            @endif

                            <ul class="post-metas">
                                <li><a href="javascript:void(0)" title=""><i class="la la-calendar-o"></i>{{ date('F j, Y', strtotime($blog->created_at)) }}</a></li>
                            </ul>

                            <h2>{{ $blog->name }}</h2>
                            
                            {!! $blog->content !!}

                            <div class="post-navigation ">
                                <div class="post-hist prev">
                                    @if ($previousBlog)
                                        <a href="{{ route('blog.show', $previousBlog->slug) }}" title="{{ $previousBlog->name }}"><i class="la la-arrow-left"></i><span class="post-histext">Prev Post<i>{{ $previousBlog->name }}</i></span></a>
                                    @else
                                        &nbsp;
                                    @endif
                                </div>
                                <div class="post-hist next">
                                    @if ($nextBlog)
                                        <a href="{{ route('blog.show', $nextBlog->slug) }}" title="{{ $nextBlog->name }}"><span class="post-histext">Next Post<i>{{ $nextBlog->name }}</i></span><i class="la la-arrow-right"></i></a>
                                    @else
                                        &nbsp;
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <aside class="col-lg-3 column">
                        <div class="widget">
                            <h3>Recent Posts</h3>
                            @if ($recentBlogs->isEmpty())
                                <p class="small">No Record Found.</p>
                            @else
                                <div class="post_widget">
                                    @foreach ($recentBlogs as $recentBlog)
                                        <div class="mini-blog">
                                            @if (!empty($recentBlog->image) && Storage::disk('uploads')->exists($recentBlog->image))
                                                <span><a href="{{ route('blog.show', $recentBlog->slug) }}" title="{{ $recentBlog->name }}">
                                                    <img src="{{ $recentBlog->image_path }}" alt="{{ $recentBlog->name }}" /></a>
                                                </span>
                                            @endif
                                            
                                            <div class="mb-info">
                                                <h3><a href="{{ route('blog.show', $recentBlog->slug) }}" title="">{{ $recentBlog->name }}</a></h3>
                                                <span>{{ date('F j, Y', strtotime($recentBlog->created_at)) }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
@endsection
