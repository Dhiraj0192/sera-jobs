@extends('candidate.layouts.main')
@section('title', 'Edit Profile')

@section('content')
    <section>
        <div class="block no-padding">
            <div class="container">
                <div class="row no-gape">
                    
                    @include('candidate.layouts.templates.sidebar')

                    <div class="col-lg-9 column">
                        <div class="padding-left">
                            <div class="profile-title">
                                <h3>My Profile</h3>
                            </div>
                            <div class="candidate-profile profile-form-edit">
                                <form method="POST" action="{{ route('candidate.profile.update') }}" enctype="multipart/form-data">
                                    @method('PATCH')
                                    @csrf

                                    <div class="upload-img-bar">
                                        <span class="round">
                                            <img src="{{ $user->image_thumb_path }}" alt="" />
                                            @php
                                                $imageIconClass = 'd-none';
                                                if (!empty($user->image) && Storage::disk('uploads')->exists($user->image)){
                                                    $imageIconClass = '';
                                                }
                                            @endphp

                                            <i class="remove-image {{ $imageIconClass }}" title="remove image" data-current_image="{{ $user->image }}" data-url="{{ route('candidate.profile.remove-profile-picture') }}">x</i>
                                            <i class="la la-crop crop-image {{ $imageIconClass }}" title="crop image" data-toggle="modal" data-target="#cropImageModal"></i>
                                        </span>

                                        <div class="upload-info">
                                            <a id="user-image-input-trigger" href="javascript:void(0)" title="">Browse</a>
                                            <span class="file-name font-italic"></span>

                                            <input type="file" name="image" class="user-image-input d-none">
                                            <span>Max file size is 5MB And Suitable files are .jpg & .png</span>
                                            @error('image')
                                                <div class="invalid-feedback font-weight-bold d-block float-left">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <input type="hidden" id="edited-image" name="edited_image" value="{{ $user->edited_image }}">

                                    <div class="row">
                                        <div class="col-lg-6">
                                            <span class="pf-title">Full Name <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" />
                                                @error('name')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <span class="pf-title">Email <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <input type="text" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror"/>
                                                @error('email')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <span class="pf-title">Mobile Number <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control @error('phone') is-invalid @enderror"/>
                                                @error('phone')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <span class="pf-title">Address <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <input type="text" name="address" value="{{ old('address', $user->address) }}" class="form-control @error('address') is-invalid @enderror"/>
                                                @error('address')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <span class="pf-title">Current Password</span>
                                            <div class="pf-field">
                                                <input type="password" name="password" placeholder="*****" class="form-control @error('password') is-invalid @enderror"/>
                                                @error('password')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="w-100"></div>
                                        <div class="col-lg-6">
                                            <span class="pf-title">New Password</span>
                                            <div class="pf-field">
                                                <input type="password" name="new_password" placeholder="*****" class="form-control @error('new_password') is-invalid @enderror"/>
                                                @error('new_password')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <span class="pf-title">Confirm Password</span>
                                            <div class="pf-field">
                                                <input type="password" name="new_password_confirmation" placeholder="*****" />
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <button type="submit" class="float-left">Update</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Crop image Modal -->
    <div class="modal fade" id="cropImageModal" tabindex="-1" role="dialog" aria-labelledby="cropImageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content candidate-profile profile-form-edit">
                <div class="modal-header">
                    <h5 class="modal-title" id="cropImageModalLabel">Crop Image</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center pb-5 pt-4">
                    <img class="img-fluid cropable" src="{{ $user->original_image_path }}" alt="">
                </div>
                <form class="pl-0">
                    <div class="modal-footer justify-content-start">
                        <button type="button" class="" id="btn-crop">Crop</button>
                        <button type="button" class="cancel-btn" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/croppie.min.css') }}">

    <style>
        .croppie-container {
            height: 50vh;
        }
    </style>
@endsection

@section('scripts')
    <script src="{{ asset('js/croppie.min.js') }}"></script>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                
                reader.onload = function (e) {
                    $('.upload-img-bar .round img').attr('src', e.target.result);

                    // Load image on modal
                    loadImageOnModal(e.target.result);

                    $('.upload-img-bar .round i.remove-image').data('current_image', e.target.result);
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }

        function loadImageOnModal(image){
            $('#cropImageModal .modal-body img').attr('src', image);
        }

        $(document).ready(function(){
            // Delete Image
            $('body').on('click', '.upload-img-bar .round i.remove-image', function(e){
                e.preventDefault();
                
                var confirmation = confirm('Are you sure? This action cannot be undone.');

                if(confirmation === false){
                    return;
                }

                var url = $(this).data('url');
                var current_image = $(this).data('current_image');

                $.ajax({
                    url: url,
                    type: 'DELETE',
                    data: {current_image: current_image},
                    success: function(response){
                        response = JSON.parse(response);

                        if(response.status == 'success'){
                            $('.upload-img-bar .round img').attr('src', response.fallback_image);

                            loadImageOnModal(response.fallback_original_image);

                            $('.upload-img-bar .round i.remove-image').data('current_image', response.user_image);

                            if(response.user_image == null)
                                $('.upload-img-bar .round i').addClass('d-none');

                            // Clear input fields
                            $('.user-image-input').val('');
                            $('#edited-image').val('');
                            // Clear span containing filename
                            $('span.file-name').text('');
                        }
                    }
                });
            });

            // Trigger click event on file input
            $('#user-image-input-trigger').click(function(){
                $('.user-image-input').trigger('click');
            });

            $('.user-image-input').change(function(e){
                var fileName = e.target.files[0].name;
                $('span.file-name').text(fileName);

                $('.upload-img-bar .round i').removeClass('d-none');

                $('#edited-image').val('');

                previewImage(this);
            });

            // Initialize Croppie after modal shown
            var croppie;
            $('#cropImageModal').on('shown.bs.modal', function(){
                croppie = $('.cropable').croppie({
                    viewport: {
                        width: 150,
                        height: 200
                    }
                });

                // Set zoom value
                croppie.croppie('bind', {
                    zoom: 0.25,
                });
            });

            $('#btn-crop').click(function(e){
                e.preventDefault();

                croppie.croppie('result', {
                    type: 'base64',
                    format: 'jpeg',
                    size: {width: 270, height: 270}
                }).then(function (response) {
                    $('#edited-image').val(response);
                    $('.upload-img-bar .round img').attr('src', response);
                }).then(function(){
                    $('#cropImageModal').modal('hide');
                });
            });

            // Destroy croppie after modal closes
            $('#cropImageModal').on('hidden.bs.modal', function(){
                croppie.croppie('destroy');
            });
        });
    </script>    
@endsection