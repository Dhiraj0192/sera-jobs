@extends('admin.layouts.app')

@section('page_title', 'Job Applications (' . $job->title . ')')

@php
    $breadcrumbs = [
        [
            'title' => 'Dashboard',
            'link' => route('admin.dashboard')
        ],
        [
            'title' => 'Jobs',
            'link' => route('admin.jobs.index')
        ],
        [
            'title' => 'Applications',
            'active' => true
        ]
    ];
@endphp

@section('content')
    <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <div class="row">
            <div class="col-lg-6">
                <h4 class="tx-gray-800 mg-b-5">Jobs Applications - {{ $job->title }}</h4>
                <p class="mg-b-0">View Job Applications.</p>
            </div>
        </div>
    </div>

    <div class="br-pagebody">
        <div class="br-section-wrapper">
            <div class="table-wrapper">
                @if ($job_applications->isEmpty())
                    <p>No Records Found.</p>
                @else
                    <table id="datatable1" class="table display responsive nowrap">
                        <thead>
                            <tr>
                                <th class="wd-5p">#</th>
                                <th class="wd-15p">Candidate Name </th>
                                <th class="wd-15p">Email </th>
                                <th class="wd-15p">Phone </th>
                                <th class="wd-15p">Address </th>
                                <th class="wd-15p text-center"><i class="ion-flash"></i></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($job_applications as $application)
                            <tr>
                                <td>{{ $application->id }}</td>
                                <td>{{ $application->candidate->name }}</td>
                                <td>{{ $application->candidate->email }}</td>
                                <td>{{ $application->candidate->phone }}</td>
                                <td>{{ $application->candidate->address }}</td>
                                <td class="text-center">
                                    <a href="{{ route('admin.job-application.show', $application->id) }}" class="pd-x-4">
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
                { responsivePriority: 1, targets: 1 },
                { responsivePriority: 2, targets: 2 },
                { responsivePriority: 1, targets: 5 }
                ]
            });
            
            // Select2
            $('.dataTables_length select').select2({ 
                minimumResultsForSearch: Infinity,
                // width: 'resolve',
                width: '60px'
            });
        });
    </script>
@endsection