@extends('employer.layouts.main')
@section('title', 'Edit Profile')

@section('content')
    <section>
        <div class="block no-padding">
            <div class="container">
                <div class="row no-gape">
                    
                    @include('employer.layouts.templates.sidebar')

                    <div class="col-lg-9 column">
                        <div class="padding-left">
                            <div class="profile-title">
                                <h3>My Profile</h3>
                            </div>
                            <div class="employer-profile profile-form-edit">
                                <form method="POST" action="{{ route('employer.profile.update') }}" enctype="multipart/form-data">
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

                                            <i class="remove-image {{ $imageIconClass }}" title="remove image" data-current_image="{{ $user->image }}" data-url="{{ route('employer.profile.remove-profile-picture') }}">x</i>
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
                                            <span class="pf-title">Company Name <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" />
                                                @error('name')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="w-100"></div>

                                        <div class="col-lg-6">
                                            <span class="pf-title">Established On</span>
                                            <div class="pf-field">
                                                <input type="text" name="established_date" value="{{ old('established_date', $user->employerDetail->established_date) }}" class="form-control datepicker @error('established_date') is-invalid @enderror" placeholder="2005" />
                                                @error('established_date')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <span class="pf-title">Team Size</span>
                                            <div class="pf-field">
                                                <input type="text" name="team_size" value="{{ old('team_size', $user->employerDetail->team_size) }}" class="form-control @error('team_size') is-invalid @enderror" placeholder="100 - 201" />
                                                @error('team_size')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <span class="pf-title">Description <span class="text-danger">*</span></span>
                                            <div class="pf-field">
                                                <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror">{{ old('description', $user->employerDetail->description) }}</textarea>
                                                @error('description')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-lg-12 ml-n30">
                                            <h3 class="form-section-heading">Social</h3>
                                        </div>

                                        <div class="col-lg-6">
                                            <span class="pf-title">Facebook</span>
                                            <div class="pf-field">
                                                <input type="text" name="facebook" value="{{ old('facebook', $user->employerDetail->facebook) }}" class="form-control @error('facebook') is-invalid @enderror" placeholder="https://facebook.com" />
                                                <i class="fa fa-facebook"></i>
                                                @error('facebook')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <span class="pf-title">Twitter</span>
                                            <div class="pf-field">
                                                <input type="text" name="twitter" value="{{ old('twitter', $user->employerDetail->twitter) }}" class="form-control @error('twitter') is-invalid @enderror" placeholder="https://twitter.com" />
                                                <i class="fa fa-twitter"></i>
                                                @error('twitter')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <span class="pf-title">Linkedin</span>
                                            <div class="pf-field">
                                                <input type="text" name="linkedin" value="{{ old('instagram', $user->employerDetail->linkedin) }}" class="form-control @error('linkedin') is-invalid @enderror" placeholder="https://Linkedin.com" />
                                                <i class="la la-linkedin"></i>
                                                @error('linkedin')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <span class="pf-title">Instagram</span>
                                            <div class="pf-field">
                                                <input type="text" name="instagram" value="{{ old('instagram', $user->employerDetail->instagram) }}" class="form-control @error('instagram') is-invalid @enderror" placeholder="https://instagram.com" />
                                                <i class="fa fa-instagram"></i>
                                                @error('instagram')
                                                    <div class="invalid-feedback font-weight-bold">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-lg-12 ml-n30">
                                            <h3 class="form-section-heading">Contact Details</h3>
                                        </div>

                                        <div class="col-lg-6">
                                            <span class="pf-title">Website</span>
                                            <div class="pf-field">
                                                <input type="text" name="website" value="{{ old('website', $user->employerDetail->website) }}" class="form-control @error('website') is-invalid @enderror" placeholder="{{ route('homepage') }}"/>
                                                @error('website')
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
                                            <span class="pf-title">Mobile <span class="text-danger">*</span></span>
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
                                            <span class="pf-title">Land Line Number</span>
                                            <div class="pf-field">
                                                <input type="text" name="land_line_number" value="{{ old('land_line_number', $user->employerDetail->land_line_number) }}" class="form-control @error('land_line_number') is-invalid @enderror"/>
                                                @error('land_line_number')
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

                                        <div class="col-lg-12 ml-n30">
                                            <h3 class="form-section-heading">Change Password</h3>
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

@section('scripts')
    <script src="{{ asset('js/croppie.min.js') }}"></script>

    <script src="{{ asset('frontend/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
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

            $('.datepicker').datepicker({
                clearBtn: true,
                format: 'yyyy-mm-dd',
                startView: 'years',
                endDate: '0d'
            });
        });
    </script>

    <script src="//cdn.ckeditor.com/4.15.1/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace( 'description');
    </script>
@endsection

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/croppie.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/bootstrap-datepicker/css/bootstrap-datepicker.css') }}">

    <style>
        .croppie-container {
            height: 50vh;
        }
        .ml-n30 {margin-left: -30px;}
        .form-section-heading {
            float: left;
            width: 100%;
            margin-top: 40px;
            border-bottom: 1px solid #edeff7;
            font-size: 20px;
            color: #202020;
            font-weight: bold;
            margin: 0;
            margin-top: 0px;
            margin-top: 0px;
            padding-bottom: 20px;
            padding-left: 30px;
            margin-top: 40px;
        }
    </style>
@endsection