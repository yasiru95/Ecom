<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
</head>
<body>
    <h1>Welcome to Laravel</h1>
<div class="mb-3">
<label>Category</label>
<select id="categories" class="form-control">
<option value="">Select Category</option>
</select>
</div>

<div class="mb-3">
<label>Items</label>
<select id="items" class="form-control">
<option value="">Select Item</option>
</select> 
</div>

<div class="mb-3">
<label>Meta_Category</label>
<select id="meta_categories" class="form-control">
<option value="">Select Meta Category</option>
</select> 
</div>


<div class="mb-3">
<label>Item Meta Values</label>
<select id="item_meta_values" class="form-control">
<option value="">Select Item Meta Value</option>
</select> 
</div>

</body>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    var categoryId;
  
            $.ajax({
                url: 'http://127.0.0.1:8000/categories/',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    console.log(data);
                    $.each(data.data, function(key, value) {
                        $("#categories").append("<option value=\"" + value.id + "\">" + value.name + "</option>");
                    });
                }
            });
            
            $('#categories').change(function() {
                categoryId = $(this).val();
                $('#items').empty().append('<option value="">Select Item</option>');

                if (!categoryId) {
                    return;
                }

                $.ajax({
                    url: 'http://127.0.0.1:8000/categories/' + categoryId + '/items',
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        console.log(data);
                        $.each(data, function(key, value) {
                            $('#items').append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                });
            });


            $('#items').change(function() {
                $('#meta_categories').empty().append('<option value="">Select Meta Category</option>');

               

                $.ajax({
                    url: 'http://127.0.0.1:8000/categories/' + categoryId + '/meta-fields',
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        console.log(data.data.category_meta_fields);
                        $.each(data.data.category_meta_fields, function(key, value) {
                            $('#meta_categories').append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                });
            });

            $('#meta_categories').change(function() {
                $('#item_meta_values').empty().append('<option value="">Select Item Meta Value</option>');

               

                $.ajax({
                    url: 'http://127.0.0.1:8000/item/' + $('#items').val() + '/cat-meta-fields/' + $('#meta_categories').val() + '/item-meta-values',
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        console.log(data.data);
                        $.each(data.data, function(key, value) {
                            $('#item_meta_values').append('<option value="' + value.id + '">' + value.value + '</option>');
                        });
                    }
                });
            })
 
</script>

</html>