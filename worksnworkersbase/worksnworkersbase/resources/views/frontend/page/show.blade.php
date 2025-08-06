@extends('frontend.layouts.inner-page-layout')
@section('title', $model->name)

@php
    $page_title = $model->name;
    $breadcrumbs = [
        [
            'title' => 'Home',
            'link' => route('homepage')
        ],
        [
            'title' => $model->name,
            'active' => true
        ]
    ];
@endphp

@section('content')
    <section>
        <div class="block">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="page">
                            <div class="row">
                                <div class="col-lg-12">
                                    <h3>{{ $model->name }}</h3>
                                </div>

                                @php
                                    $imageExists = false;
                                    $contentDivClass = 'col-lg-12';

                                    if(!empty($model->image) && Storage::disk('uploads')->exists($model->image)){
                                        $imageExists = true;
                                        $contentDivClass = 'col-lg-7';
                                    }
                                @endphp

                                <div class="{{ $contentDivClass }}">
                                    {!! $model->content !!}
                                </div>

                                @if ($imageExists)
                                    <div class="col-lg-5">
                                        <img src="{{ $model->image_path }}" alt="" />
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
