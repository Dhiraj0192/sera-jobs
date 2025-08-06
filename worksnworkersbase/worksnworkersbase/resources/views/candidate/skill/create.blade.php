@extends('candidate.layouts.main')
@section('title', 'Add Skill')

@section('content')
    <section>
        <div class="block no-padding">
            <div class="container">
                <div class="row no-gape">
                    
                    @include('candidate.layouts.templates.sidebar')

                    <div class="col-lg-9 column">
                        <div class="padding-left">
                            <div class="profile-title">
                                <h3>Add Skill</h3>
                            </div>
                            <div class="candidate-profile profile-form-edit">
                                <form method="POST" action="{{ route('candidate.skill.store') }}">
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
    <style>
        .form-block:nth-child(n+2){
            border-top: 1px solid #edeff7;
            margin-top: 18px;
        }
    </style>
@endsection

@section('scripts')
    <script>
        $(document).ready(function(){
            var oldInputsString = '{!! json_encode(session()->getOldInput()) !!}';
            var oldInputsObj = JSON.parse(oldInputsString);

            var errors = '{!! $errors->toJson() !!}';

            if(typeof(oldInputsObj.skill) !== 'undefined'){
                Object.keys(oldInputsObj.skill).forEach(key => {
                    addFields(oldInputsString, errors, key);
                });
            }else{
                addFields();
            }

            $(document).on('change', '.level-input', function(){
                $(this).parent().parent().find('.level').text($(this).val());
            });

            $('.level-input').trigger('change');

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

            var fieldsUrl = "{{ route('candidate.skill.get-fields') }}";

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
                    }else{
                        $(response).insertAfter("div.form-block:last");
                    }

                    if(index > 0)
                        updatePage();

                    $('div.form-block:last').find('.level-input').trigger('change');
                }
            });
        }

        $('body').on('click', '.btn-remove', function(){
            $(this).closest('.form-block').remove();

            updatePage();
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