@extends('admin.layouts.app')

@section('page_title', 'Jobs')

@php
    $breadcrumbs = [
        [
            'title' => 'Dashboard',
            'link' => route('admin.dashboard')
        ],
        [
            'title' => 'Jobs',
            'active' => true
        ]
    ];
@endphp

@section('content')
    <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <div class="row">
            <div class="col-lg-6">
                <h4 class="tx-gray-800 mg-b-5">Jobs</h4>
                <p class="mg-b-0">Manage Jobs.</p>
            </div>
            <div class="col-lg-6">
                <h4 class="tx-gray-800 mg-b-5">Jobs</h4>
                <p class="mg-b-0">Manage Jobs.</p>
            </div>
        </div>
    </div>

    <div class="br-pagebody">
        <div class="br-section-wrapper">
            <div class="table-wrapper">
                @if ($jobs->isEmpty())
                    <p>No Records Found.</p>
                @else
                    <table id="datatable1" class="table display responsive nowrap">
                        <thead>
                            <tr>
                                <th class="wd-5p">#</th>
                                <th class="wd-15p">Title</th>
                                <th class="wd-15p">Organization</th>
                                <th class="wd-15p">Category</th>
                                {{-- <th class="wd-15p">Salary (NPR.)</th> --}}
                                <th class="wd-10p text-center">Deadline</th>
                                <th class="wd-10p text-center">Views</th>
                                <th class="wd-10p text-center">Applications</th>
                                <th class="wd-10p text-center">Premium</th>
                                <th class="wd-10p text-center">Featured</th>
                                <th class="wd-10p text-center">Status</th>
                                <th class="wd-5p text-center"><i class="ion-flash"></i></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($jobs as $job)
                            <tr>
                                <td>{{ $job->id }}</td>
                                <td>{{ $job->title }}</td>
                                <td>{{ $job->employer->name }}</td>
                                <td>{{ $job->category->name }}</td>
                                {{-- <td>{{ $job->min_salary . '-' . $job->max_salary }}</td> --}}
                                {{-- <td class="text-center">{{ $job->job_type }}</td> --}}
                                <td class="text-center {{ date('Y-m-d') > $job->deadline ? 'text-danger' : '' }}">{{ $job->deadline }}</td>
                                {{-- <td class="text-center">{{ $job->vacant_post }}</td> --}}
                                <td class="text-center">{{ $job->views }}</td>
                                <td class="text-center">{{ $job->applications->count() }}</td>
                                <td class="text-center">
                                    <label class="switch" for="job_premium_{{ $job->id }}">
                                        <input id="job_premium_{{ $job->id }}" class="toggle-premium-status" type="checkbox" data-job_id="{{ $job->id }}" {{ $job->premium == 1 ? 'checked' : '' }} >
                                        <span class="slider round"></span>
                                    </label>
                                </td>
                                <td class="text-center">
                                    <label class="switch" for="job_featured_{{ $job->id }}">
                                        <input id="job_featured_{{ $job->id }}" class="toggle-featured-status" type="checkbox" data-job_id="{{ $job->id }}" {{ $job->featured == 1 ? 'checked' : '' }} >
                                        <span class="slider round"></span>
                                    </label>
                                </td>
                                <td class="text-center">
                                    <label class="switch" for="jobct_{{ $job->id }}">
                                        <input id="jobct_{{ $job->id }}" class="check" type="checkbox" data-job_id="{{ $job->id }}" {{ $job->status == 1 ? 'checked' : '' }} >
                                        <span class="slider round"></span>
                                    </label>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.jobs.show', $job->id) }}" class="pd-x-4">
                                        <i class="ion-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div><!-- table-wrapper -->
        </div><!-- br-section-wrapper -->
    </div><!-- br-pagebody -->
@endsection

@section('styles')
    <link href="{{ asset('admin/lib/datatables/jquery.dataTables.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/lib/select2/css/select2.min.css') }}" rel="stylesheet">
    
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
@endsection

@section('scripts')
    <script src="{{ asset('admin/lib/datatables/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('admin/lib/datatables-responsive/dataTables.responsive.js') }}"></script>
    <script src="{{ asset('admin/lib/select2/js/select2.min.js') }}"></script>

    <script>
        $(function(){
            'use strict';
            
            $('#datatable1').DataTable({
                responsive: true,
                language: {
                    searchPlaceholder: 'Search...',
                    sSearch: '',
                    lengthMenu: '_MENU_ items/page',
                },
                columnDefs: [
                { responsivePriority: 1, targets: 0 },
                { responsivePriority: 2, targets: 1 },
                { responsivePriority: 1, targets: 10 }
                ]
            });
            
            // Select2
            $('.dataTables_length select').select2({ 
                minimumResultsForSearch: Infinity,
                // width: 'resolve',
                width: '60px'
            });
        });

        $(document).ready(function() {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                width: '32rem',
                showConfirmButton: false,
                timer: 5000,
                timerProgressBar: false,
                showCloseButton: true,
            });

            $('#datatable1').on('click', '.check', function() {
                var token = $("meta[name='csrf-token']").attr("content");
                var job_id = $(this).data('job_id');
                if(job_id){
                    $.ajax({
                        url: "{{ route('admin.jobs.changeStatus') }}",
                        type: "PUT",
                        data: {"id": job_id, "_token": token},
                        dataType: 'json',
                        success: function (data) {
                            Toast.fire({
                                icon: 'success',
                                title: data.message
                            });
                        }
                    });
                }
            });
            
            $('#datatable1').on('click', '.toggle-premium-status', function() {
                var element = this;
                var token = $("meta[name='csrf-token']").attr("content");
                var job_id = $(this).data('job_id');
                var value = $(this).is(":checked") ? 1 : 0;
                if(job_id){
                    $.ajax({
                        url: "{{ route('admin.jobs.togglePremiumStatus') }}",
                        type: "PUT",
                        data: {"id": job_id, "_token": token, 'value': value},
                        dataType: 'json',
                        success: function (data) {
                            Toast.fire({
                                icon: 'success',
                                title: data.message
                            });
                        },
                        error: function(data){
                            $(element).prop('checked', !$(element).is(":checked"));
                            Toast.fire({
                                icon: 'error',
                                title: data.responseJSON.title,
                                text: data.responseJSON.message
                            });
                        }
                    });
                }
            });

            $('#datatable1').on('click', '.toggle-featured-status', function() {
                var element = this;
                var token = $("meta[name='csrf-token']").attr("content");
                var job_id = $(this).data('job_id');
                var value = $(this).is(":checked") ? 1 : 0;
                if(job_id){
                    $.ajax({
                        url: "{{ route('admin.jobs.toggleFeaturedStatus') }}",
                        type: "PUT",
                        data: {"id": job_id, "_token": token, 'value': value},
                        dataType: 'json',
                        success: function (data) {
                            Toast.fire({
                                icon: 'success',
                                title: data.message
                            });
                        },
                        error: function(data){
                            $(element).prop('checked', !$(element).is(":checked"));
                            Toast.fire({
                                icon: 'error',
                                title: data.responseJSON.title,
                                text: data.responseJSON.message
                            });
                        }
                    });
                }
            });
        });
    </script>
@endsection
