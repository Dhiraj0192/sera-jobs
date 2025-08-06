$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$(document).ready(function(){
    var scrollup = $('.scrollup');
    $(window).scroll(function(){
        var scrollPos = $(document).scrollTop();
        if(scrollPos > 700){
            $(scrollup).removeClass('d-none');
        }else{
            $(scrollup).addClass('d-none');
        }
    });

    // Search Banner start
    /* var banner_search_form = $('.banner-form form.search-form');
    $(banner_search_form).find('button:submit').click(function(e){
        e.preventDefault();

        var selected_category = $(banner_search_form).find('.category-dropdown .change-text').text();
        $(banner_search_form).find('.category-input').val(selected_category);

        $(banner_search_form).submit();
    }); */
    // Search Banner end

    // Newsletter subscription start
    /* $('.btn-subscribe').click(function(e){
        e.preventDefault();
        var action = $(this).data('action');
        var email = $('#newsletter-subscription-form').find('input[name=email]').val();
        if(email.length == 0){
            $('#subscription-feedback').text('Email Address is required.').removeClass('d-none');
            return;
        }
        $('#subscription-feedback').text('').addClass('d-none');

        $.ajax({
            url: action,
            data: {email: email},
            type: 'post',
            success: function(response){
                console.log(response);
                if(response.status == 'success'){
                    $('#subscription-feedback').text(response.message).addClass('text-success').removeClass('d-none text-light');
                    
                    setTimeout(function(){
                        $('#subscription-feedback').text('').removeClass('text-success').addClass('d-none text-light');
                    }, 3000);
                }
            },
            error: function (error) {
                console.log(error);
                var message = error.responseJSON.message;
                if(error.responseJSON.errors.email[0].length > 0)
                    message = error.responseJSON.errors.email[0];

                $('#subscription-feedback').text(message).removeClass('d-none');
            }
        });
    }); */
    // Newsletter subscription end

    // logout form submit start
    $('.btn-logout').click(function(){
        console.log('logout');
        if($('form#logout-form').length > 0){
            $('form#logout-form').submit();
            console.log('submit');
        }
    });
    // logout form submit end

    // delete form submit start
    $(document).on('click', '.btn-delete', function(){
        var confirmation = confirm('Are you sure you want to delete?');
        if(confirmation == false)
            return;
        
        var form_id = $(this).data('form_id');
        $('#' + form_id).submit();
    });
    // delete form submit end
    
    // delete form submit start
    $(document).on('click', '.btn-close-job', function(){
        var confirmation = confirm('Are you sure you want to close this job? This will notify the applicants that their application have been declined.');
        if(confirmation == false)
            return;
        
        var form_id = $(this).data('form_id');
        $('#' + form_id).submit();
    });
    // delete form submit end

    // chosen dropdown validation start
    if($('.chosen.is-invalid').length > 0){
        $('.chosen.is-invalid').parent().find('div.chosen-container').addClass('border-danger');
        $('.chosen.is-invalid').parent().find('div.invalid-feedback').show();
    }
    // chosen dropdown validation end

    // Job Toggle shortlist start
    $('.toggle-wishlist-product').click(function(){
        var action = $(this).data('action');
        // remove table tr on user dashboard
        var remove_tr = $(this).data('remove_tr_id');
        $.ajax({
            url: action,
            type: 'post',
            success: function(response){
                if(response.status == 'success'){
                    switch(response.action){
                        case 'add':
                            $('a.add-to-wishlist').addClass('d-none');
                            $('a.remove-from-wishlist').removeClass('d-none');

                            $('.add-to-wishlist-feedback').css('display','block').addClass('text-success').removeClass('text-danger').html('Added to Wishlist.').delay(1000).fadeOut();
                        break;
                        case 'delete':
                            $('a.add-to-wishlist').removeClass('d-none');
                            $('a.remove-from-wishlist').addClass('d-none');
                            $('.add-to-wishlist-feedback').css('display','block').addClass('text-success').removeClass('text-danger').html('Removed from Wishlist.').delay(1000).fadeOut();

                            if(remove_tr){
                                $('#'+remove_tr).remove();
                            }
                        break;
                    }
                }
            },
            error: function (error) {
                if(error.responseJSON.message == 'Unauthenticated.'){
                    window.location.replace(login_url);
                }
            }
        });
    });
    // Job Toggle shortlist end

    $(document).on('click', '.btn-action', function(){
        var url = $(this).data('url');
        
        if(typeof(url) != undefined){
            window.location.href = url;
        }
    });
});