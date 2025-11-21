$(document).on('change','input[name=item_type]',function(){
    let value = $(this).val().replace(/[-_]/g, ' ');
    value = value.replace(/\b\w/g, c => c.toUpperCase());
    $(".request-type").html(value);
})  
$(document).on('change','select[name=category_id]',function(){
   let categories = window.categories.find(category => category.id == $(this).val())
   $(".request-category").html(categories.name);
})  

$(document).on('input','input[name=product_name]',function(){
    $(".product-name").html($(this).val());
})
$(document).on('input','input[name=quantity]',function(){
    $(".quantity").html($(this).val());
})
$(document).on('change input keyup keydown blur focus changeDate hide show apply', 'input[name=request_date]', function () {
    let date = $(this).val(); 
    if (date.includes('/')) {
        let [month, day, year] = date.split('/');
        $(".request-date").html(`${day}-${month}-${year}`);
    } else {
        $(".request-date").html(date);
    }
});



