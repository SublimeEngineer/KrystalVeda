<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
?>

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

    echo '<div class="cart-grid">';

    foreach($cart as $product)
    {

        echo '

        <div class="cart-card">

            <a href="'.base_url('index.php/home/remove_cart/'.$product->cart_id).'" class="cart-remove">
                ✕
            </a>

            <div class="cart-image">

                <img src="'.base_url('uploads/products/'.$product->image).'">

            </div>

            <div class="cart-content">

                <h3>'.$product->name.'</h3>

                <div class="cart-price">

                    ₹'.$product->price.'

                </div>

                <div class="quantity-box">

    <button type="button"
            class="qty-btn minus"
            data-cart="'.$product->cart_id.'">
        -
    </button>

    <span class="qty-value"
          id="qty-'.$product->cart_id.'">

        '.$product->quantity.'

    </span>

    <button type="button"
            class="qty-btn plus"
            data-cart="'.$product->cart_id.'">
        +
    </button>

</div>

            </div>

            <div class="cart-footer">

                <a href="'.base_url('index.php/home/product_details/'.$product->product_id).'" class="cart-view">

                    View Product

                </a>

            </div>

        </div>

        ';

    }

    echo '</div>';

}

?>

<script>

document.querySelectorAll(".qty-btn").forEach(function(button){

    button.addEventListener("click",function(){

        var cart_id=this.dataset.cart;

        var action=this.classList.contains("plus")
                    ?"plus":"minus";

        var xhr=new XMLHttpRequest();

        xhr.open(
            "POST",
            "<?php echo base_url('index.php/home/update_cart_quantity');?>",
            true
        );

        xhr.setRequestHeader(
            "Content-type",
            "application/x-www-form-urlencoded"
        );

        xhr.onload=function(){

            if(this.status==200)
            {
                document.getElementById("qty-"+cart_id).innerHTML=this.responseText;
            }

        };

        xhr.send(
            "cart_id="+cart_id+
            "&action="+action
        );

    });

});

</script>