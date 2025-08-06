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
                        <div class="about-us">
                            <div class="row">
                                <div class="col-lg-12">
                                    <h3>{{ $model->name }}</h3>
                                </div>
                                <div class="col-lg-7">
                                    {!! $model->content !!}
                                </div>
                                <div class="col-lg-5">
                                    <img src="{{ $model->image_path }}" alt="" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
