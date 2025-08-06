@extends('admin.layouts.app')

@section('page_title', 'Uploaded CVs')

@php
    $breadcrumbs = [
        [
            'title' => 'Dashboard',
            'link' => route('admin.dashboard')
        ],
        [
            'title' => 'Uploaded CVs',
            'active' => true
        ]
    ];
@endphp

@section('content')
    <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <div class="row">
            <div class="col-lg-6">
                <h4 class="tx-gray-800 mg-b-5">Uploaded CVs</h4>
                <p class="mg-b-0">Manage Uploaded CVs.</p>
            </div>
            {{-- <div class="col-lg-6 text-right">
                <a href="{{ route('admin.guest-cvs.create') }}" class="btn btn-info"><i class="ion-plus-round"></i> Add New</a>
            </div> --}}
        </div>
    </div>

    <div class="br-pagebody">
        <div class="br-section-wrapper">
            <div class="table-wrapper">
                @if ($cvs->isEmpty())
                    <p>No Records Found.</p>
                @else
                    <table id="datatable1" class="table display responsive nowrap">
                        <thead>
                            <tr>
                                <th class="wd-15p">#</th>
                                <th class="wd-15p">Cv</th>
                                <th class="wd-20p text-center">Status</th>
                                <th class="wd-20p">Uploaded At</th>
                                <th class="wd-10p text-center"><i class="ion-flash"></i></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cvs as $cv)
                            <tr>
                                <td>{{ $cv->id }}</td>
                                <td>
                                    @if ($cv->cv_path)
                                        <a href="{{ $cv->cv_path }}" target="_blank">
                                            <i class="fa fa-file-pdf-o" aria-hidden="true" style="font-size: 28px;"></i>
                                        </a>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($cv->status == 1)
                                        <a href="javascript:void(0)" class="badge badge-success">
                                            <strong> Processed</strong>
                                        </a>
                                        @else
                                        <a href="javascript:void(0)" class="badge badge-danger">
                                            <strong> Pending</strong>
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    {{ $cv->created_at }}
                                </td>
                                <td class="text-center">
                                    @if ($cv->status == 0)
                                        <a href="javascript:void(0)" data-form_id="mark-complete-{{ $cv->id }}" class="pd-x-4 btn-action" title="Mark as complete">
                                            <i class="ion-checkmark"></i>
                                        </a>

                                        <form id="mark-complete-{{ $cv->id }}" class="d-none" action="{{ route('admin.guest-cvs.change-status', $cv->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="1">
                                        </form>
                                    @else
                                        <a href="javascript:void(0)" data-form_id="mark-incomplete-{{ $cv->id }}" class="pd-x-4 btn-action" title="Mark as incomplete">
                                            <i class="ion-close"></i>
                                        </a>

                                        <form id="mark-incomplete-{{ $cv->id }}" class="d-none" action="{{ route('admin.guest-cvs.change-status', $cv->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="0">
                                        </form>
                                    @endif

                                    {{-- <a href="{{ route('admin.guest-cvs.show', $cv->id) }}" class="pd-x-4">
                                        <i class="ion-trash-a"></i>
                                    </a> --}}

                                    
                                    
                                    <a href="javascript:void(0)" data-form_id="delete-cv-{{ $cv->id }}" class="pd-x-4 btn-delete">
                                        <i class="ion-trash-a"></i>
                                    </a>
                                    
                                    <form id="delete-cv-{{ $cv->id }}" action="{{ route('admin.guest-cvs.destroy', $cv->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                    </form>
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
                order: [[ 2, "asc" ]],
                responsive: true,
                language: {
                    searchPlaceholder: 'Search...',
                    sSearch: '',
                    lengthMenu: '_MENU_ items/page',
                },
                columnDefs: [
                { responsivePriority: 1, targets: 1 },
                { responsivePriority: 2, targets: 2 },
                { responsivePriority: 1, targets: 4 }
                ]
            });
            
            // Select2
            $('.dataTables_length select').select2({ 
                minimumResultsForSearch: Infinity,
                // width: 'resolve',
                width: '60px'
            });
        });

        $('body').on('click', '.btn-action', function(){
            var form_id = $(this).data('form_id');
            $('#' + form_id).submit();
        });
    </script>
@endsection