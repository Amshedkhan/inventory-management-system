$(document).on('click','.add-new-user',function(){
     $("#createUserModal").removeClass('hidden');
     $("#createUserModal").addClass('flex');
     $('#submitForm')[0].reset();
     $(".err").text("");
     $("select[name=role_id]").val(null).trigger('change');
});


$(document).on('click','.submit-record',function(){
    var form = $('#submitForm')[0];
    var data = new FormData(form);
    $(".err").text("");
    $.ajax({
        type: "POST",
        enctype: "multipart/form-data",
        url: "/user",
        enctype: 'multipart/form-data',
        data: data,
        contentType: false,
        cache: false,
        processData: false,
        success: function (response) {
           console.log(response);
           showSuccessMessage("Success Done");
           
        },
        error: function (xhr) {
            const errors = xhr.responseJSON?.error || {};
            $('.err').html('');  

            $.each(errors, function(field, messages) {
                $(`.${field}_err`).html(messages[0]);
            });
            
            console.log(errors);
            
        }
    });
});