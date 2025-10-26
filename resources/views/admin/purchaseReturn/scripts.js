
    var items = [] ;
    var deleted_index = 0 ;
    $(document).ready(function() {

    $('#product_search_input').on('input', function() {
        const query = $(this).val().trim();

        if (query.length < 2) {
            $('#autocomplete_results').hide().empty();
            return;
        }

        // Show loading state (optional)
        $('#autocomplete_results').html('<div style="padding:10px;">Searching...</div>').show();

        $.ajax({
            url: '/search-products', // Replace with your actual endpoint
            method: 'GET',
            data: { q: query },
            success: function(response) {
                // Expecting: response = array of product objects
                if (response.length > 0) {
                    let html = '';
                    response.forEach(product => {
                        html += `<div class="autocomplete-item" style="padding: 10px; cursor: pointer; border-bottom: 1px solid #eee;" data-id="${product.id}">
                                    ${product.name} <small style="color:#888;">(${product.code})</small>
                                 </div>`;
                    });
                    $('#autocomplete_results').html(html).show();
                } else {
                    $('#autocomplete_results').html('<div style="padding:10px;">No products found.</div>').show();
                }
            },
            error: function() {
                console.log('error');
                $('#autocomplete_results').html('<div style="padding:10px;color:red;">Error searching products.</div>').show();
            }
        });
    });

    // Handle clicking a result
    $(document).on('click', '.autocomplete-item', function() {
    const name = $(this).text();
    const id = $(this).data('id');
    $('#product_search_input').val(name);
    $('#autocomplete_results').hide().empty();

    // Optional: trigger action on selection (e.g., load product info)
    console.log("Selected product ID:", id);
});



    $(document).on('click', '#itemsBtn', function(event) {


    let store = $('#store_id').val();

    if(store != "") {

    $.ajax({
    type:'get',
    url:'/getStoreMeals' + '/' + store,
    dataType: 'json',

    success:function(meals){
    console.log(meals);

    event.preventDefault();
    let href = $(this).attr('data-attr');
    $.ajax({
    url: href,
    beforeSend: function () {
    $('#loader').show();
},
    // return the result
    success: function (result) {
    $('#itemsModal').modal("show");
    $('#mstore_id').val(store);

    const mealSelect = $('#meal_id');
    mealSelect.empty();
    meals.forEach(meal => {
    const option = $('<option></option>')
    .val(meal.id)
    .text(meal.meal_code);
    mealSelect.append(option);
});

    getMealItems($('#meal_id').val());

},
    complete: function () {
    $('#loader').hide();
},
    error: function (jqXHR, testStatus, error) {
    console.log(error);
    alert("Page " + href + " cannot open. Error:" + error);
    $('#loader').hide();
},
    timeout: 8000
})

}
});







}
    else {
    var translatedText = "{{ __('main.select_store_first') }}";
    console.log(translatedText );
    showalert(translatedText);
}
});

    $('#meal_id').change( function(event) {
    let id = $(this).val();

    getMealItems(id);


});

    $(document).on('click' , '.selectBtn' , function (event){
    const id = $(this).data('id');
    const meal = $(this).data('meal');
    $(".modal-body #id").val(id);
    $(".modal-body #selected_meal_id").val(meal);
    //  addItemToTable(id);
    $('#itemsModal').modal("hide");
} );



    $('#itemsModal').on('hidden.bs.modal', function () {
    var id =   $(".modal-body #id").val();
    var meal =   $(".modal-body #selected_meal_id").val();
    if(id > 0){

    if(items.filter(c=> c.item_id == id && c.cheese_meal_id == meal).length >  0){
    showalert("هذا المنتج تم إضافته من قبل إلي الفاتورة يمكنك زيادة كميته إذا أردت");
    $(".modal-body #id").val(0);
    $(".modal-body #selected_meal_id").val(0);
    return ;

}
    // Ensure all existing items have the same cheese_meal_id as the selected meal
    var allSameMeal = items.every(c => c.cheese_meal_id == meal);
    if (!allSameMeal) {
    showalert(" جميع الأصناف يجب أن تكون من نفس الوجبة و نفس المخزن");
    $(".modal-body #id").val(0);
    $(".modal-body #selected_meal_id").val(0);
    return;
}

    addItemToTable(id);

} else {
    console.log('no item selected');
}

    $(".modal-body #id").val(0);
    $(".modal-body #selected_meal_id").val(0);
});


    $.ajax({
    type:'get',
    url:'/purchase-code',
    dataType: 'json',

    success:function(code){

    $("#bill_number").val(code);
}
});

});

    function addItemToTable(id){
    //console.log('item-select' + '/' + id + '/' + $('#store_id').val() + '/' + $('#meal_id').val());
    $.ajax({
        type:'get',
        url:'item-select' + '/' + id + '/' + $('#store_id').val() + '/' + $('#meal_id').val(),
        dataType: 'json',
        success:function(response){
            console.log(response);
            var item = {
                'details_id': 0 ,
                'item_id': response['id'],
                'code': response['code'],
                'name': response['name'],
                'available_quantity': response['available_quantity'],
                'quantity': 0 ,
                'weight': 0 ,
                'price': response['default_selling_price'] ,
                'total': 0,
                'cheese_meal_id':response['cheese_meal_id'],
                'item_store_id':response['item_store_id']
            }
            items.push(item);

            if(response){
                setItems();
            }

        }
    });
}

    function setItems(){

    var body = document.getElementById('bond-details');
    var html = '' ;
    var translatedText = "{{ __('main.delete_action') }}";
    let index = 0 ;
    let total = 0 ;
    for (let i = 0; i < items.length; i++) {
    index = i + 1;
    html += '<tr data-item-index="' + i + '">\
                <td class="text-center" hidden="hidden"> <input type="hidden" class="form-control" name="details_id[]" value="' + items[i]['details_id'] + '" /> </td>\
                <td class="text-center" hidden="hidden"> <input type="hidden" class="form-control" name="item_id[]" value="' + items[i]['item_id'] + '" /> \
                 <input type="hidden" class="form-control" name="item_store_id[]" value="' + items[i]['item_store_id'] + '" />  \
                 <input type="hidden" class="form-control" name="cheese_meal_id[]" value="' + items[i]['cheese_meal_id'] + '" />\
                </td>\
                <td class="text-center">' + items[i]['code'] + '--' + items[i]['name'] + '</td>\
                <td class="text-center" hidden="hidden"> <input type="number" step="any" readonly class="form-control" name="available_quantity[]" value="' + items[i]['available_quantity'] + '" /> </td>\
                <td class="text-center"> <input type="number" step="any" class="form-control quantity" name="quantity[]" id="quantity_' + i + '" min="1" max="' + items[i]['available_quantity'] + '" value="' + items[i]['quantity'] + '" /> </td>\
                <td class="text-center"> <input type="number" step="any" class="form-control weight" name="weight[]" id="weight_' + i + '" value="' + items[i]['weight'] + '" /> </td>\
                <td class="text-center"> <input type="number" step="any" class="form-control price" name="price[]" id="price_' + i + '" value="' + items[i]['price'] + '" /> </td>\
                <td class="text-center"> <input type="number" step="any" class="form-control total" readonly name="total[]" id="total_' + i + '" value="' + items[i]['total'] + '" /> </td>\
                <td class="text-center"> <i class="bx bxs-trash text-danger deleteBtn" style="font-size: 25px; cursor: pointer" data-toggle="tooltip" data-placement="top" title="' + translatedText + '" data-id="' + i + '"></i> </td>\
            </tr>';
    total += Number(items[i]['total']);
}
    console.log(total);

    body.innerHTML = html ;
    $('#billTotal').val(total);
    $('#discount').val(0);
    $('#net').val(total);


}

    function valdiateRequest(){
    var msg = '' ;
    if($('#code').val() == "")
    msg =  'حقل الكود مطلوب' + "\n" ;
    if($('#store_id').val() == "")
    msg =  'حقل المخزن مطلوب ' + "\n" ;
    if($('#client_id').val() == "")
    msg =  'حقل العميل مطلوب' + "\n" ;
    if( items.length ==  0)
    msg =  'يجب إضافة أصناف إلي تفاصيل الصنف' + "\n" ;

    const allQuantitiesValid = items.every(item => item.quantity && parseFloat(item.quantity) > 0);

    if( !allQuantitiesValid)
    msg =  'يجب تحديد الكمية المباعة من كل الأصناف ويجب ان تكون اكبر من 0' + "\n" ;

    if(msg == ''){
    $('#MealForm').submit();

} else {
    showalert(msg);
    return ;
}
}
    function showalert(msg){

    event.preventDefault();
    let href = $(this).attr('data-attr');
    $.ajax({
    url: href,
    beforeSend: function() {
    $('#loader').show();
},
    // return the result
    success: function(result) {

    $('#confirmModal').modal("show");
    $(" #msg").html( msg.replace(/\n/g, "<br>") );
    $(".modal-body #post").hide();
    $(".modal-body #agree_btn").show();
},
    complete: function() {
    $('#loader').hide();
},
    error: function(jqXHR, testStatus, error) {
    console.log(error);
    alert("Page " + href + " cannot open. Error:" + error);
    $('#loader').hide();
},
    timeout: 8000
})

}
    $(document).on('click', '.submit-btn', function(event) {
    $('#confirmtModal').modal("hide");
});

    $(document).on('keyup change', 'input[name="quantity[]"]', function () {
    const $quantityInput = $(this);
    let enteredValue = parseFloat($quantityInput.val()) || 0;

    // Get the corresponding table row
    const $row = $quantityInput.closest('tr');
    const maxAvailable = parseFloat($row.find('input[name="available_quantity[]"]').val());
    const index = $row.data('item-index'); // Ensure <tr data-item-index="...">

    // Validation: not more than available
    if (enteredValue > maxAvailable) {
    enteredValue = maxAvailable;
    $quantityInput.val(maxAvailable);
    showalert('عفوا لا يمكن ان تتخطي الكمية المباعة الكمية المتاحة في المخزن');
}

    // Validation: not less than 1
    if (enteredValue < 1) {
    enteredValue = 1;
    $quantityInput.val(1);
}

    // ✅ Update the items array
    if (typeof items[index] !== 'undefined') {
    items[index]['quantity'] = enteredValue;

    // Get the unit price


    console.log(`Item ${index} quantity updated to:`, enteredValue);

} else {
    console.warn('Invalid index for quantity update:', index);
}


});



    $(document).on('keyup change', 'input[name="weight[]"]', function () {
    const $quantityInput = $(this);
    let enteredValue = parseFloat($quantityInput.val()) || 0;

    // Get the corresponding table row
    const $row = $quantityInput.closest('tr');

    const index = $row.data('item-index'); // Make sure data-item-index is set in your <tr>

    // ✅ Update the items array
    if (typeof items[index] !== 'undefined') {
    items[index]['weight'] = enteredValue;

    const price = parseFloat($row.find('input[name="price[]"]').val()) || 0;

    // Calculate total
    const total = enteredValue * price;
    items[index]['total'] = total;

    // Set total value in the input or span
    $row.find('input[name="total[]"]').val(total.toFixed(2)); // or use .text() if it's not an input


    console.log(`Item ${index} weight updated to:`, enteredValue);
} else {
    console.warn('Invalid index for weight update:', index);
}
    calcTotals();
});

    $(document).on('keyup change', 'input[name="price[]"]', function () {
    const $quantityInput = $(this);
    let enteredValue = parseFloat($quantityInput.val()) || 0;

    // Get the corresponding table row
    const $row = $quantityInput.closest('tr');

    const index = $row.data('item-index'); // Make sure data-item-index is set in your <tr>

    // ✅ Update the items array
    if (typeof items[index] !== 'undefined') {
    items[index]['price'] = enteredValue;
    console.log(`Item ${index} price updated to:`, enteredValue);

    const weight = parseFloat($row.find('input[name="weight[]"]').val()) || 0;

    const total = enteredValue * weight;
    items[index]['total'] = total;
    $row.find('input[name="total[]"]').val(total.toFixed(2));



} else {
    console.warn('Invalid index for price update:', index);
}

    calcTotals();
});


    $(document).on('click','.deleteBtn',function () {
    deleted_index = $(this).data('id')
    console.log(deleted_index);
    event.preventDefault();
    let href = $(this).attr('data-attr');
    $.ajax({
    url: href,
    beforeSend: function() {
    $('#loader').show();
},
    // return the result
    success: function(result) {
    $('#deleteItemModal').modal("show");
},
    complete: function() {
    $('#loader').hide();
},
    error: function(jqXHR, testStatus, error) {
    console.log(error);
    alert("Page " + href + " cannot open. Error:" + error);
    $('#loader').hide();
},
    timeout: 8000
})

});
    $(document).on('click', '.btnConfirmDelete', function(event) {
    confirmDelete();
});
    $(document).on('click', '.cancel-modal', function(event) {
    $('#deleteItemModal').modal("hide");
    deleted_index = 0 ;
});
    function confirmDelete(){
    console.log('clicked' , deleted_index);
    items.splice(deleted_index , 1);
    $('#deleteItemModal').modal("hide");
    setItems();
}

    $(document).on('click', '.agree_btn', function(event) {
    $('#confirmModal').modal("hide");
});

    function calcTotals(){
    let totalSum = 0;

    $('input[name="total[]"]').each(function () {
    const value = parseFloat($(this).val()) || 0;
    totalSum += value;
});

    $('#billTotal').val(totalSum);
    var discount = Number($('#discount').val());

    $('#net').val(totalSum - discount);
}

    $(document).on('change keyup', '#discount', function () {
    // Get bill total and discount
    let billTotal = parseFloat($('#billTotal').val()) || 0;
    let discount = parseFloat($(this).val()) || 0;

    // Calculate net
    let net = billTotal - discount;
    if (net < 0) net = 0; // Optional: prevent negative net

    // Set net value
    $('#net').val(net.toFixed(2)); // If it's an input
    // Or use: $('#netTotal').text(net.toFixed(2)); // if it's a <span>
});


    function getMealItems(meal_id){
    let store_id = $('#store_id').val();
    $.ajax({
    type:'get',
    url:'/getMealItems' + '/' + meal_id + '/' + store_id,
    dataType: 'json',

    success:function(items){
    var body = document.getElementById('items-body');
    var html = '' ;

    for (let i = 0; i < items.length; i++) {
    index = i + 1;
    html += '<tr data-item-index="' + i + '">\
                <td class="text-center" hidden="hidden">\
                 <input type="hidden" class="form-control" name="item_id[]" value="' + items[i]['id'] + '" /> \
                 <input type="number" step="any" readonly class="form-control" name="balance[]" value="' + items[i]['balance'] + '" /> \
                 <input type="number" step="any" readonly class="form-control" name="item_store_id[]" value="' + items[i]['item_store_id'] + '" />\
                 <input type="number" step="any" readonly class="form-control" name="cheese_meal_id[]" value="' + items[i]['cheese_meal_id'] + '" />\
                </td>\
                <td class="text-center">' + items[i]['code'] + '</td>\
                <td class="text-center">' + items[i]['name'] + '</td>\
                <td class="text-center">' + items[i]['balance'] + '</td>\
                <td class="text-center"> <i class="bx bxs-pointer text-primary selectBtn" style="font-size: 25px; cursor: pointer" data-toggle="tooltip" data-placement="top" title="" data-id="' + items[i]['id'] + '"  data-meal="' + items[i]['cheese_meal_id'] + '"></i> </td>\
            </tr>';

}
    body.innerHTML = html ;
}
});

}


    document.addEventListener('DOMContentLoaded', function () {
    const table = document.querySelector('.view_table');

    table.addEventListener('keydown', function (e) {
    if (e.key === 'Enter') {
    const inputs = table.querySelectorAll('input:not([type="hidden"]):not([readonly])');
    const currentIndex = Array.from(inputs).indexOf(e.target);

    if (currentIndex > -1 && currentIndex < inputs.length - 1) {
    e.preventDefault(); // prevent form submit
    inputs[currentIndex + 1].focus();
}
}
});
});
