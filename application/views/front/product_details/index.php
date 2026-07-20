<section class="single-product-page">

    <div class="single-product-card">

        <!-- LEFT SIDE IMAGE -->

        <div class="single-product-image">

            <img src="<?php echo base_url('uploads/products/'.$product->image); ?>"
                 alt="<?php echo $product->name; ?>">

        </div>


        <!-- RIGHT SIDE DETAILS -->

        <div class="single-product-content">

            <h1><?php echo $product->name; ?></h1>

            <h3>₹<?php echo $product->price; ?></h3>

            <div class="product-buttons">

    <!-- Add to Cart -->
    <form action="<?php echo base_url('index.php/home/add_to_cart'); ?>" method="post">

    <input type="hidden"
           name="product_id"
           value="<?php echo $product->id; ?>">

    <button type="submit" class="add-cart-btn">
        Add to Cart
    </button>

</form>

    <!-- Buy Now -->
    <form action="<?php echo base_url('index.php/home/buy_now'); ?>" method="post">

        <input type="hidden"
               name="product_id"
               value="<?php echo $product->id; ?>">

        <button type="submit" class="buy-now-btn">
            Buy Now
        </button>

    </form>

    <!-- Wishlist -->
    <form action="<?php echo base_url('index.php/home/add_to_wishlist'); ?>" method="post">

        <input type="hidden"
               name="product_id"
               value="<?php echo $product->id; ?>">

        <button type="submit" class="wish-btn">
            Wishlist
        </button>

    </form>

</div>
            
            
            <div class="product-info-box">

                <p>
                    <strong>Description:</strong><br>
                    <?php echo $product->description; ?>
                </p>

            </div>

            <p>
                <strong>Planet:</strong>
                <?php echo $product->planet; ?>
            </p>

            <p>
                <strong>Element:</strong>
                <?php echo $product->element; ?>
            </p>

            <p>
                <strong>Mineral Name:</strong>
                <?php echo $product->mineral_name; ?>
            </p>

            <p>
                <strong>Location:</strong>
                <?php echo $product->location; ?>
            </p>

                        <p>
                <strong>Chakra:</strong>
                <?php echo $product->chakra; ?>
            </p>
            
            <div class="product-info">
    <strong>Who Can Use:</strong>

    <ul>
        <?php
        $points = preg_split('/\d+\.\s*/', $product->who_can_use);

        foreach($points as $point)
        {
            $point = trim($point);

            if(!empty($point))
            {
                echo "<li>$point</li>";
            }
        }
        ?>
    </ul>
</div>

            <div class="product-info">
    <strong>How To Use:</strong>

    <ul>
        <?php
        $points = preg_split('/\d+\.\s*/', $product->how_can_use);

        foreach($points as $point)
        {
            $point = trim($point);

            if(!empty($point))
            {
                echo "<li>$point</li>";
            }
        }
        ?>
    </ul>
</div>
<div class="product-info">
    <strong>Benefits:</strong>

    <ul>
        <?php
        $points = preg_split('/\d+\.\s*/', $product->benefits);

        foreach($points as $point)
        {
            $point = trim($point);

            if(!empty($point))
            {
                echo "<li>$point</li>";
            }
        }
        ?>
    </ul>
</div>


        </div>

    </div>

</section>