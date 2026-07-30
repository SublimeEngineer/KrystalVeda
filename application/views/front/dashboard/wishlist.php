<?php
?>

<div class="wishlist-section">

    <!-- Wishlist Heading -->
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
    ?>


        <!-- Wishlist Table -->
        <div class="wishlist-table">


            <!-- Table Header -->
            <div class="wishlist-header">

                <div>Product</div>

                <div>Price</div>

                <div>Stock Status</div>

                <div>Added On</div>

                <div>Actions</div>

            </div>



            <!-- Wishlist Products -->
            <?php foreach($wishlist as $product) { ?>


                <div class="wishlist-row">


                    <!-- Product Column -->
                    <div class="wishlist-product">


                        <!-- Remove Icon -->
                        <a href="<?php echo base_url('index.php/home/remove_wishlist/'.$product->wishlist_id); ?>"
                           class="wishlist-remove"
                           title="Remove from Wishlist">
                            ×
                            <i class="fa-solid fa-trash"></i>

                        </a>


                        <!-- Product Image -->
                        <div class="wishlist-image">

                            <img src="<?php echo base_url('uploads/products/'.$product->image); ?>">

                        </div>


                        <!-- Product Name -->
                        <div class="wishlist-content">

                            <h3>
                                <?php echo $product->name; ?>
                            </h3>

                        </div>


                    </div>



                    <!-- Price -->
                    <div class="wishlist-price">

                        ₹<?php echo number_format($product->price,2); ?>

                    </div>



                    <!-- Stock -->
                    <div class="wishlist-stock">

                        <span>In Stock</span>

                    </div>



                    <!-- Added On -->
                    <div class="wishlist-date">

                        <?php
                        if(isset($product->created_at))
                        {
                            echo date('M d, Y', strtotime($product->created_at));
                        }
                        else
                        {
                            echo date('M d, Y');
                        }
                        ?>

                    </div>



                    <!-- Actions -->
                    <div class="wishlist-actions">

    <form action="<?php echo base_url('index.php/home/add_to_cart'); ?>" method="post">

        <input type="hidden"
               name="product_id"
               value="<?php echo $product->id; ?>">

        <button type="submit" class="wishlist-cart">
            Add to Cart
        </button>

    </form>

</div>


                </div>


            <?php } ?>


        </div>  



        <!-- Remove All -->
        <div class="wishlist-bottom">

            <a href="<?php echo base_url('index.php/home/remove_all_wishlist'); ?>"
               class="remove-all-wishlist">

                Remove All Wishlists

            </a>

        </div>


    <?php
    }
    ?>


</div>