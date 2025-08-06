@extends('admin.layouts.app')

@section('page_title', 'Sliders')

@php
    $breadcrumbs = [
        [
            'title' => 'Dashboard',
            'link' => route('admin.dashboard')
        ],
        [
            'title' => 'Sliders',
            'active' => true
        ]
    ];
@endphp

@section('content')
    <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <div class="row">
            <div class="col-lg-6">
                <h4 class="tx-gray-800 mg-b-5">Sliders</h4>
                <p class="mg-b-0">Manage Sliders.</p>
            </div>
            <div class="col-lg-6 text-right">
                <a href="{{ route('admin.sliders.create') }}" class="btn btn-info"><i class="ion-plus-round"></i> Add New</a>
            </div>
        </div>
    </div>

    <div class="br-pagebody">
        <div class="br-section-wrapper">
            <div class="table-wrapper">
                @if ($sliders->isEmpty())
                    <p>No Records Found.</p>
                @else
                    <table id="datatable1" class="table display responsive nowrap">
                        <thead>
                            <tr>
                                <th class="wd-15p">#</th>
                                <th class="wd-15p">Image</th>
                                {{-- <th class="wd-25p">Title</th> --}}
                                {{-- <th class="wd-15p">Short Description</th> --}}
                                <th class="wd-20p text-center">Order</th>
                                <th class="wd-20p text-center">Status</th>
                                <th class="wd-10p text-center"><i class="ion-flash"></i></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sliders as $slider)
                            <tr>
                                <td>{{ $slider->id }}</td>
                                <td>
                                    @if ($slider->image)
                                        <img src="{{ $slider->image_path }}" width="100" class="img-thumbnail" alt="{{ $slider->name }}">
                                    @else
                                        <img src="https://placehold.it/60x60" class="img-thumbnail" alt="{{ $slider->name }}">
                                    @endif
                                </td>
                                {{-- <td>{{ $slider->title }}</td> --}}
                                {{-- <td>
                                    {!! StringHelper::truncate($slider->short_description, 0, 109) !!}
                                </td> --}}
                                <td class="text-center">{{ $slider->order_by }}</td>
                                <td class="text-center">
                                    <label class="switch" for="ct_{{ $slider->id }}">
                                        <input id="ct_{{ $slider->id }}" class="check" type="checkbox" data-id="{{ $slider->id }}" {{ $slider->status == 1 ? 'checked' : '' }} >
                                        <span class="slider round"></span>
                                    </label>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.sliders.show', $slider->id) }}" class="pd-x-4">
                                        <i class="ion-eye"></i>
                                    </a>
                                    
                                    <a href="{{ route('admin.sliders.edit', $slider->id) }}" class="pd-x-4">
                                        <i class="ion-edit"></i>
                                    </a>
                                    
                                    <a href="javascript:void(0)" data-form_id="delete-page-{{ $slider->id }}" class="pd-x-4 btn-delete">
                                        <i class="ion-trash-a"></i>
                                    </a>
                                    
                                    <form id="delete-page-{{ $slider->id }}" action="{{ route('admin.sliders.destroy', $slider->id) }}" method="POST">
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
        });
    </script>
@endsection