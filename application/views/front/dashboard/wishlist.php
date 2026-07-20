<h2 class="wishlist-title">Wishlist</h2>

<?php

if(empty($wishlist))
{

    echo '

    <div class="empty-wishlist">

        <h3>Your wishlist is empty.</h3>

        <p>
            Looks like you haven\'t added anything yet.
            Explore our products and save your favourites.
        </p>

    </div>

    ';

}
else
{

    echo '<div class="wishlist-grid">';

    foreach($wishlist as $product)
    {

        echo '

        <div class="wishlist-card">

            <a href="'.base_url('index.php/home/remove_wishlist/'.$product->wishlist_id).'" class="wishlist-remove">
    ✕
</a>

            <div class="wishlist-image">

                <img src="'.base_url('uploads/products/'.$product->image).'">

            </div>

            <div class="wishlist-content">

                <h3>'.$product->name.'</h3>

                <div class="wishlist-price">
                    ₹'.$product->price.'
                </div>

            </div>

            <div class="wishlist-footer">

                <a href="'.base_url('index.php/home/product_details/'.$product->id).'" class="wishlist-view">
                    View Product
                </a>

            </div>

        </div>

        ';

    }

    echo '</div>';

}

?>