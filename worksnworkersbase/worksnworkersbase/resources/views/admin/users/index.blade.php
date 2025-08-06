@extends('admin.layouts.app')

@section('page_title', $title)

@php
    $breadcrumbs = [
        [
        'title' => 'Dashboard',
        'link' => route('admin.dashboard')
        ],
        [
        'title' => 'Users',
        // 'link' => route('admin.users.index')
        ],
        [
        'title' => $title,
        'active' => true
        ]
    ];
@endphp

@section('content')
    <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <div class="row">
            <div class="col-lg-6">
                <h4 class="tx-gray-800 mg-b-5">{{ $title }}</h4>
                <p class="mg-b-0">Manage {{ $title }}.</p>
            </div>
            <div class="col-lg-6 text-right">
                @if ($type == 'employers')
                    <a href="{{ route('admin.users.create') }}" class="btn btn-info"><i class="ion-plus-round"></i> Add New</a>
                @endif
            </div>
        </div>
        
    </div>

    <div class="br-pagebody">
        <div class="br-section-wrapper">
            <div class="table-wrapper">
                @if ($users->isEmpty())
                    <p>No Records Found.</p>
                @else
                    <table id="datatable1" class="table display responsive nowrap">
                        <thead>
                            <tr>
                                <th class="wd-15p">Image</th>
                                <th class="wd-15p">Name</th>
                                <th class="wd-25p">Email</th>
                                <th class="wd-15p">Email Verified</th>
                                <th class="wd-20p">Created At</th>
                                <th class="wd-10p text-center"><i class="ion-flash"></i></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td><img src="{{ $user->image_thumb_path }}" class="rounded" style="width: 40px;" alt=""></td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->hasVerifiedEmail() ? 'true' : 'false' }}</td>
                                    <td>{{ $user->created_at }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.users.show', $user->id) }}" class="pd-x-4">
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
@endsection

@section('scripts')
    <script src="{{ asset('admin/lib/datatables/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('admin/lib/datatables-responsive/dataTables.responsive.js') }}"></script>
    <script src="{{ asset('admin/lib/select2/js/select2.min.js') }}"></script>

    <script>
        $(function(){
            'use strict';
            
            $('#datatable1').DataTable({
                order: [[ 1, "asc" ]],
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