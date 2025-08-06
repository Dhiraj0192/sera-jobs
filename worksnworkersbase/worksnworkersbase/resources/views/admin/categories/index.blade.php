@extends('admin.layouts.app')

@section('page_title', 'Categories')

@php
    $breadcrumbs = [
        [
            'title' => 'Dashboard',
            'link' => route('admin.dashboard')
        ],
        [
            'title' => 'Categories',
            'active' => true
        ]
    ];
@endphp

@section('content')
    <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <div class="row">
            <div class="col-lg-6">
                <h4 class="tx-gray-800 mg-b-5">Categories</h4>
                <p class="mg-b-0">Manage Categories.</p>
            </div>
            <div class="col-lg-6 text-right">
                <a href="{{ route('admin.categories.create') }}" class="btn btn-info"><i class="ion-plus-round"></i> Add New</a>
            </div>
        </div>
    </div>

    <div class="br-pagebody">
        <div class="br-section-wrapper">
            <div class="table-wrapper">
                @if ($categories->isEmpty())
                <p>No Records Found.</p>
                @else
                <table id="datatable1" class="table display responsive nowrap">
                    <thead>
                        <tr>
                            <th class="wd-10p">#</th>
                            <th class="wd-15p">Image</th>
                            <th class="wd-25p">Name</th>
                            {{-- <th class="wd-15p">Slug</th> --}}
                            <th class="wd-20p">Parent</th>
                            {{-- <th class="wd-20p text-center">Menu</th> --}}
                            {{-- <th class="wd-20p text-center">Order</th> --}}
                            <th class="wd-10p text-center"><i class="ion-flash"></i></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td>
                                @if ($category->image)
                                <img src="{{ $category->image_path }}" width="100" class="img-thumbnail" alt="{{ $category->name }}">
                                @else
                                <img src="https://placehold.it/60x60" class="img-thumbnail" alt="{{ $category->name }}">
                                @endif
                            </td>
                            <td>{{ $category->name }}</td>
                            {{-- <td>{{ $category->slug }}</td> --}}
                            <td>{{ $category->parent->name ?? "Parent" }}</td>
                            {{-- <td class="text-center">
                                @if ($category->menu == 1)
                                <span class="badge badge-success">Yes</span>
                                @else
                                <span class="badge badge-danger">No</span>
                                @endif
                            </td> --}}
                            {{-- <td class="text-center">
                                {{ $category->order }}
                            </td> --}}
                            <td class="text-center">
                                {{-- <a href="{{ route('admin.categories.show', $category->id) }}" class="pd-x-4">
                                    <i class="ion-eye"></i>
                                </a> --}}
                                
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="pd-x-4">
                                    <i class="ion-edit"></i>
                                </a>
                                
                                <a href="javascript:void(0)" data-form_id="delete-category-{{ $category->id }}" class="pd-x-4 btn-delete">
                                    <i class="ion-trash-a"></i>
                                </a>
                                
                                <form id="delete-category-{{ $category->id }}" action="{{ route('admin.categories.destroy', $category->id) }}" method="POST">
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
                responsive: true,
                language: {
                    searchPlaceholder: 'Search...',
                    sSearch: '',
                    lengthMenu: '_MENU_ items/page',
                },
                columnDefs: [
                { responsivePriority: 1, targets: 0 },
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
    </script>
@endsection