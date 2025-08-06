$(document).ready(function(){
    // store status of collapsable left panel in cookie
    $('#btnLeftMenu i').click(function(){
        if($('body').hasClass('collapsed-menu')){
            document.cookie="collapse_left_panel=false";
        }else{
            document.cookie="collapse_left_panel=true";
        }
    });

    // delete form submit start
    $(document).on('click', '.btn-delete', function(){
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                var form_id = $(this).data('form_id');
                $('#' + form_id).submit();
            }
        });
    });
    // delete form submit end
});

function goBack(url = ''){
    //if it was the first page
    if(history.length === 1){
        if(url)
            window.location = url;
        else
            window.location = adminBaseUrl;
    } else {
        history.back();
    }
}