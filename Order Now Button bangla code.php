

add_action('wp_footer', function() {
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.direct_order_now_button').forEach(function(el) {
            // Get the closest product container
            var product = el.closest('.product, .post-type-product, li.product, .wc-block-grid__product');
            if (!product) return;

            // Find the product link within that container
            var link = product.querySelector('a.woocommerce-loop-product__link, a.product_type_simple, a[href*="product"]');
            if (!link) return;

            var url = link.href;

            if (el.tagName === 'A') {
                el.href = url;
            } else {
                el.style.cursor = 'pointer';
                el.addEventListener('click', function() {
                    window.location.href = url;
                });
            }
        });
    });
    </script>
    <?php
});


// Paste "direct_order_now_button" this class where you want to show product link. It will automatically link to the product page. You can use it in any element like button, a, div etc. Example: <a class="direct_order_now_button">Order Now</a> 