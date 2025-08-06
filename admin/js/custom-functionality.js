$('document').ready(function(){
    // Login throttle countdown
    if($('span.enable-countdown').length > 0){
        var countDown  = $('span.enable-countdown');
        var countDownTime = countDown.data('seconds');
        
        if(countDownTime > 0){
            $('.count-down-btn').prop('disabled', true);
            $('.count-down-btn').addClass('disabled');

            var interval = setInterval(function() {
                countDownTime--;
                countDown.text(countDownTime);

                if (countDownTime == 0) {
                    $('.count-down-btn').prop('disabled', false);
                    $('.count-down-btn').removeClass('disabled');

                    clearInterval(interval);
                }
            }, 1000);
        }
    }

    $('span.toggle-password-visibility i').click(function(){
        var icon = $(this);
        var topParentElement = $(icon).parent().parent();
        var passwordField = $(topParentElement).find('input.password');
        var fieldType = $(passwordField).prop('type');

        if(fieldType == 'password'){
            $(passwordField).prop('type', 'text');
            $(icon).removeClass('la-eye-slash').addClass('la-eye');
        }else{
            $(passwordField).prop('type', 'password');
            $(icon).removeClass('la-eye').addClass('la-eye-slash');
        }
    });

    $('input[type=checkbox].toggle-password-visibility').change(function(){
        var passwordField = $('#password');
        if($(this).is(':checked')){
            $(passwordField).prop('type', 'text');
        }else{
            $(passwordField).prop('type', 'password');
        }
    });
});