$(document).ready(function() {
    //click handler for delete 1 product
    $('.remove-from-cart-btn').on('click', function() {
        const productId = $(this).data('product-id');

        $.ajax({
            url: 'api/cart_handler.php',
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'remove',
                product_id: productId
            },
            success: function(response) {
                if (response.success) {
                    location.reload();
                } else {
                    alert(response.message);
                }
            }
        });
    });
    // click handler for clear cart
    $('#clear-cart-btn').on('click', function() {
        if(confirm('Are you sure you want to empty your cart?')) {
            $.ajax({
                url: 'api/cart_handler.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'clear'
                },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert(response.message);
                    }
                }
            });
        }
    });
});