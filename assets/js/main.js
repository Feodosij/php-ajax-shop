$(document).ready( function() {

    let searchTimeout;
    let currentPage = 1;

    // pagination render
    function renderPagination(totalPages, currentPage) {
        const container = $('#pagination_container');
        container.html('');

        if (totalPages <= 1) {
            return;
        }

        for (let i = 1; i <= totalPages; i++) {
            const pageLink = $(`<a href="#" class="page-link" data-page="${i}">${i}</a>`);

            if (currentPage === i) {
                pageLink.addClass('active');
            }

            container.append(pageLink);
        }
    }

    // main function for render products
    function fetchProducts(page = 1) {
        currentPage = page;

        const sortBy = $('#sort-by').val();
        const sortOrder = $('#sort-order').val();
        const searchTerm = $('#search-input').val();
        const category = $('#category-filter').val();

        $.ajax({
            url: 'api/get_products.php',
            type: 'GET',
            data: {
                sort_by: sortBy,
                sort_order: sortOrder,
                search: searchTerm,
                page: currentPage,
                category: category
            },
            dataType: 'json',
            success: function(response) {
                
                $('#product_grid').html('');

                response.products.forEach(function(product) {
                    const productCardHtml = `
                        <div class="product_card">
                            <a href="product.php?id=${product.id}">
                                <img class="card-image" src="assets/img/${product.image}" alt="${product.name}">
                                <h3>${product.name}</h3>
                            </a>

                            <p>${product.short_description}</p>
                            
                            <p class="price">Price: ${product.price}</p>

                            <button class="add-to-cart-btn" data-product-id="${product.id}">
                                Add to cart
                            </button>
                        </div>
                    `;

                    $('#product_grid').append(productCardHtml)
                });

                renderPagination(response.totalPages, response.currentPage);
                
            },
            error: function() {
                alert('There was an error adding the product.');
            }
        });
    }

    // checker for filters change
    $('#sort-by, #sort-order, #category-filter').on('change', function () {
        fetchProducts(1);
    });

    // search result timer
    $('#search-input').on('keyup', function () {
        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(function () {
            fetchProducts(1);
        }, 300);
    });

    // pagination hamdler
    $('#pagination_container').on('click', '.page-link', function (e) {
        e.preventDefault();

        const page = $(this).data('page');

        fetchProducts(page);
    });

    // add to cart button 
    $(document).on('click', '.add-to-cart-btn', function() {
        const button = $(this);
        const productId = button.data('product-id');

        $.ajax({
            url: 'api/cart_handler.php',
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'add',
                product_id: productId
            },
            success: function(response) {
                if (response.success) {
                    $('#cart-count').text(response.cart_count);

                    button.text('Added!');
                    setTimeout(function() {
                        button.text('Add to cart');
                    }, 1000);
                } else {
                    alert(response.message);
                }
            },
            error: function() {
                alert('Error adding to cart');
            }
        });
    });

    fetchProducts(1);


    // cookie popup
    if (!localStorage.getItem('cookies_accepted')) {
        $('#cookie-popup').addClass('show');
    }

    $('#accept-cookies').on('click', function() {
        localStorage.setItem('cookies_accepted', 'true');
        $('#cookie-popup').removeClass('show');
    });
});