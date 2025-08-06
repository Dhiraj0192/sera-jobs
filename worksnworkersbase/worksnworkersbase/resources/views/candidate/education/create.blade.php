@extends('candidate.layouts.main')
@section('title', 'Add Education')

@section('content')
    <section>
        <div class="block no-padding">
            <div class="container">
                <div class="row no-gape">
                    
                    @include('candidate.layouts.templates.sidebar')

                    <div class="col-lg-9 column">
                        <div class="padding-left">
                            <div class="profile-title">
                                <h3>Add Education</h3>
                            </div>
                            <div class="candidate-profile profile-form-edit">
                                <form method="POST" action="{{ route('candidate.education.store') }}">
                                    @csrf

                                    <div id="main-div" class="row">
                                        
                                        <div class="border-title pr-3">
                                            <a href="javascript:void(0)" class="add-more" title=""><i class="la la-plus"></i> Add More</a>
                                        </div>

                                        <div class="col-lg-12">
                                            <button type="submit" class="float-left">Save</button>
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
@endsection

@section('styles')
    <link rel="stylesheet" href="{{ asset('frontend/bootstrap-datepicker/css/bootstrap-datepicker.css') }}">
    <style>
        .form-block:nth-child(n+2){
            border-top: 1px solid #edeff7;
            margin-top: 18px;
        }
    </style>
@endsection

@section('scripts')
    <script src="{{ asset('frontend/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
    <script>
        $(document).ready(function(){
            var oldInputsString = '{!! json_encode(session()->getOldInput()) !!}';
            var oldInputsObj = JSON.parse(oldInputsString);

            var errors = '{!! $errors->toJson() !!}';

            if(typeof(oldInputsObj.education) !== 'undefined'){
                Object.keys(oldInputsObj.education).forEach(key => {
                    addFields(oldInputsString, errors, key);
                });
            }else{
                addFields();
            }

            if( $('.cb').is(':checked') ){
                $('.cb').trigger('change');
            }

            $(".add-more").click(function(){
                addFields();
            });

        });

        function getIndex(){
            var length = $('#main-div').find('.form-block').length;
            var index = length;
            if(length > 0) {
                var dataIndex = $('div.form-block:last').data('index');
                index = (parseInt(dataIndex) + 1);
            }

            return index;
        }

        function addFields(oldInputsString, errors, index){
            if (index === undefined)
                var index = getIndex();

            var fieldsUrl = "{{ route('candidate.education.get-fields') }}";

            $.ajax({
                async: false,
                url: fieldsUrl,
                type: 'POST',
                data: {
                    index: index,
                    oldInputsString: oldInputsString,
                    errors: errors
                },
                success: function(response){
                    if(index == 0){
                        $(response).insertBefore($('.add-more').parent());
                        var datePickerElement = $('.datepicker');
                        var chosenElement = $('select.chosen');
                    }else{
                        $(response).insertAfter("div.form-block:last");
                        datePickerElement = $("div.form-block:last").find('.datepicker');
                        chosenElement = $("div.form-block:last").find('select.chosen');
                    }

                    // Initialize datepicker
                    $(datePickerElement).datepicker({
                        clearBtn: true,
                        format: 'yyyy-mm-dd',
                        startView: 'years',
                        endDate: '0d'
                    });

                    // Initialize select chosen
                    $(chosenElement).chosen();

                    // chosen dropdown validation start
                    if($('.chosen.is-invalid').length > 0){
                        $('.chosen.is-invalid').parent().find('div.chosen-container').addClass('border-danger');
                        $('.chosen.is-invalid').parent().find('div.invalid-feedback').show();
                    }
                    // chosen dropdown validation end

                    if(index > 0)
                        updatePage();
                }
            });
        }

        $('body').on('click', '.btn-remove', function(){
            $(this).closest('.form-block').remove();

            updatePage();
        });

        $('body').on('change', '.cb', function(){
            var elementCb1Parent = $(this).parent().parent();
            // to-date
            var checked = $(this).is(":checked");
            if(checked === true){
                elementCb1Parent.prev('.to-date').css('visibility', 'hidden');
                return;
            }

            elementCb1Parent.prev('.to-date').css('visibility', 'visible');
        });

        function updatePage(){
            if($('.form-block').length > 1){
                $('.remove-div').css('margin-bottom', '0px').find('.remove-link').removeClass('d-none');
            }else{
                $('.remove-div').css('margin-bottom', '30px').find('.remove-link').addClass('d-none');
            }
        }
    </script>
@endsection