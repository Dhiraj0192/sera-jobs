@extends('admin.layouts.app')

@section('page_title', 'Newsletters')

@php
    $breadcrumbs = [
        [
            'title' => 'Dashboard',
            'link' => route('admin.dashboard')
        ],
        [
            'title' => 'Newsletters',
            'active' => true
        ]
    ];
@endphp

@section('content')
    <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <div class="row">
            <div class="col-lg-6">
                <h4 class="tx-gray-800 mg-b-5">Newsletters</h4>
                <p class="mg-b-0">Manage Newsletters.</p>
            </div>
            <div class="col-lg-6 text-right">
                <a href="javascript::void(0)" class="btn btn-info"><i class="ion-email"></i> Send Bulk Email</a>

            </div>
        </div>
    </div>

    <div class="br-pagebody">
        <div class="br-section-wrapper">
            <div class="table-wrapper">
                @if ($newsletters->isEmpty())
                    <p>No Records Found.</p>
                @else
                    <table id="datatable1" class="table display responsive nowrap">
                        <thead>
                            <tr>
                                <th class="wd-15p">#</th>
                                <th class="wd-15p">Email</th>
                                <th class="wd-20p text-center">Status</th>
                                <th class="wd-20p text-center">Last Email Sent</th>
                                <th class="wd-10p text-center"><i class="ion-flash"></i></th>
                            </tr>
                        </thead>
                        <tbody class="">
                            @foreach($newsletters as $newsletter)
                            <tr>
                                <td>{{ $newsletter->id }}</td>
                                
                                <td class="text-center">{{ $newsletter->email }}</td>
                                <td class="text-center">{{ $newsletter->status }}</td>
                                <td class="text-center">{{ $newsletter->last_email_sent }}</td>
                                
                                <td class="text-center">
                                    <a href="javascript:void(0)" id="newsletter_{{ $newsletter->id }}" data-id="{{ $newsletter->id }}" class="news_mail"><i class=""></i> Send Email</a>


                                    <a href="javascript:void(0)" data-form_id="delete-page-{{ $newsletter->id }}" class="pd-x-4 btn-delete">
                                        <i class="ion-trash-a"></i>
                                    </a>
                                    
                                    <form id="delete-page-{{ $newsletter->id }}" action="{{ route('admin.newsletter.destroy', $newsletter->id) }}" method="POST">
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
                { responsivePriority: 2, targets: 3 },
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

        $(document).ready(function(){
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
                var id = $(this).data('id');
                if(id){
                    $.ajax({
                        url: "{{ route('admin.sliders.changeStatus') }}",
                        type: "PUT",
                        data: {"id": id, "_token": token},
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

            $('#datatable1').on('click', 'news_mail',function() {
                alert('clicked');
            });


        });
    </script>
@endsection