<?php
?>

<div class="cart-section">

    <h2 class="cart-title">My Cart</h2>

    <?php

    if(empty($cart))
    {
        echo '

        <div class="empty-cart">

            <h3>Your cart is empty.</h3>

            <p>Add products to your cart.</p>

        </div>

        ';
    }
    else
    {
    ?>

        <!-- CART TABLE -->

        <table class="cart-table">

            <thead>

                <tr>

                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th></th>

                </tr>

            </thead>


            <tbody>

            <?php

            $grand_total = 0;

            foreach($cart as $product)
            {

                $item_total = $product->price * $product->quantity;

                $grand_total += $item_total;

            ?>

                <tr>

                    <!-- PRODUCT -->

                    <td>

                        <div class="cart-product">

                            <div class="cart-product-image">

                                <img src="<?php echo base_url('uploads/products/'.$product->image); ?>">

                            </div>


                            <div class="cart-product-details">

                                <div class="cart-product-name">

                                    <?php echo $product->name; ?>

                                </div>

                            </div>

                        </div>

                    </td>


                    <!-- PRICE -->

                    <td class="cart-price">

                        ₹<?php echo number_format($product->price, 2); ?>

                    </td>


                    <!-- QUANTITY -->

                    <td>

                        <div class="cart-quantity">

                            <!-- MINUS BUTTON -->

                            <button type="button"
                                    class="qty-btn minus"
                                    data-cart="<?php echo $product->cart_id; ?>">

                                −

                            </button>


                            <!-- QUANTITY -->

                            <span class="qty-value"
                                  id="qty-<?php echo $product->cart_id; ?>">

                                <?php echo $product->quantity; ?>

                            </span>


                            <!-- PLUS BUTTON -->

                            <button type="button"
                                    class="qty-btn plus"
                                    data-cart="<?php echo $product->cart_id; ?>">

                                +

                            </button>

                        </div>

                    </td>


                    <!-- ITEM TOTAL -->

                    <td class="cart-total"
                        id="total-<?php echo $product->cart_id; ?>">

                        ₹<?php echo number_format($item_total, 2); ?>

                    </td>


                    <!-- REMOVE -->

                    <td>

                        <a href="<?php echo base_url('index.php/home/remove_cart/'.$product->cart_id); ?>"
                           class="cart-remove">

                            ×

                        </a>

                    </td>

                </tr>

            <?php
            }

            ?>

            </tbody>

        </table>


        <!-- CART ACTIONS -->

        <div class="cart-actions">

            <div class="promo-code">

                <input type="text"
                       placeholder="Promo Code Here">

                <button type="button">

                    Apply

                </button>

            </div>

        </div>


        <!-- CART TOTALS -->

        <div class="cart-bottom">

            <div></div>


            <div class="cart-totals">

                <div class="cart-totals-title">

                    Cart Totals

                </div>


                <!-- SUBTOTAL -->

                <div class="cart-total-row">

                    <span>

                        Subtotal

                    </span>

                    <strong id="cart-subtotal">

                        ₹<?php echo number_format($grand_total, 2); ?>

                    </strong>

                </div>


                <!-- TOTAL -->

                <div class="cart-total-row">

                    <strong>

                        Total

                    </strong>

                    <strong id="cart-grand-total">

                        ₹<?php echo number_format($grand_total, 2); ?>

                    </strong>

                </div>


                <!-- CHECKOUT -->

                <a href="<?php echo base_url('index.php/home/checkout'); ?>"
                   class="checkout-btn">

                    Proceed to Checkout

                </a>

            </div>

        </div>

    <?php
    }

    ?>

</div>


<!-- =========================================
     QUANTITY UPDATE JAVASCRIPT
========================================= -->
<script>

document.querySelectorAll(".qty-btn").forEach(function(button){

    button.addEventListener("click", function(event){

        event.preventDefault();

        // Prevent multiple requests from one click
        if(this.disabled)
        {
            return;
        }

        this.disabled = true;

        var button = this;

        var cart_id = this.getAttribute("data-cart");

        var action = this.classList.contains("plus")
                    ? "plus"
                    : "minus";

        var xhr = new XMLHttpRequest();

        xhr.open(
            "POST",
            "<?php echo base_url('index.php/home/update_cart_quantity'); ?>",
            true
        );

        xhr.setRequestHeader(
            "Content-type",
            "application/x-www-form-urlencoded"
        );

        xhr.onload = function(){

            button.disabled = false;

            if(xhr.status == 200)
            {

                var response = xhr.responseText.trim();

                console.log("Response:", response);

                if(response != "error")
                {

                    var newQuantity = parseInt(response);

                    document.getElementById(
                        "qty-" + cart_id
                    ).innerHTML = newQuantity;

                }
                else
                {
                    alert("Unable to update cart quantity.");
                }

            }
            else
            {
                button.disabled = false;

                alert("Unable to update cart quantity.");
            }

        };

        xhr.onerror = function(){

            button.disabled = false;

            alert("Unable to connect to server.");

        };


        xhr.send(
            "cart_id=" + encodeURIComponent(cart_id) +
            "&action=" + encodeURIComponent(action)
        );

    });

});

</script>