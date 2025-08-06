@extends('admin.layouts.app')

@section('page_title', 'View Page')

@php
    $breadcrumbs = [
        [
            'title' => 'Dashboard',
            'link' => route('admin.dashboard')
        ],
        [
            'title' => 'Pages',
            'link' => route('admin.pages.index')
        ],
        [
            'title' => 'View Page',
            'active' => true
        ]
    ];
@endphp

@section('content')
    <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <div class="row">
            <div class="col-lg-6">
                <h4 class="tx-gray-800 mg-b-5">View Page #{{ $page->id }}</h4>
            </div>
            <div class="col-lg-6 text-right">
                <a href="javascript:void(0)" class="btn btn-light" onclick="goBack()"><i class="ion-android-arrow-back"></i> Back</a>
                <a href="{{ route('admin.pages.create') }}" class="btn btn-info"><i class="ion-plus-round"></i> Add New</a>
            </div>
        </div>
    </div>

    <div class="br-pagebody">
        <div class="br-section-wrapper">
            
            <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10">Details</h6>

            <div class="bd bd-gray-300 rounded table-responsive">
                <table class="table mg-b-0">
                    <tbody>
                        <tr>
                            <th scope="row">Page Name</th>
                            <td>{{ $page->name }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Banner Image</th>
                            <td><span class="round"><img src="{{ $page->image_path }}" alt="" class="img-50x50 rounded" /></span></td>
                        </tr>
                        <tr>
                            <th scope="row">Content</th>
                            <td>{!! htmlspecialchars_decode($page->content) !!}</td>
                        </tr>
                        <tr>
                            <th scope="row">Order</th>
                            <td>{{ $page->order_by }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Status</th>
                            <td>
                                @if ($page->status=='active')
                                    <a href="javascript:void(0)" class="badge badge-success">
                                        <strong> Active</strong>
                                    </a>
                                @else
                                    <a href="javascript:void(0)" class="badge badge-danger">
                                        <strong> Inactive</strong>
                                    </a>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Created At</th>
                            <td>{{ $page->created_at }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div><!-- br-section-wrapper -->
    </div><!-- br-pagebody -->
@endsection

@section('styles')
    <style>
        img.img-50x50 {
            max-width: 50px;
            max-height: 50px;
        }
    </style>
@endsection