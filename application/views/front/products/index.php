<?php
/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
?>

<section class="products-banner">

    <div class="banner-content">

        <h1>Healing Crystals</h1>

        <p>
            Discover authentic crystals curated for wellness,
            balance and positive energy.
        </p>

    </div>

</section>



<section class="products-page">


    <!-- ===========================
         LEFT SIDEBAR
    =========================== -->

    <div class="products-sidebar">

        <h3>Categories</h3>

        <ul>

            <li><a href="#">All Products</a></li>
            <li><a href="#">Bracelets</a></li>
            <li><a href="#">Ring</a></li>
            <li><a href="#">Tumble</a></li>
            <li><a href="#">Ganesh</a></li>
            <li><a href="#">Crystal</a></li>
            <li><a href="#">Door Hanger</a></li>
            <li><a href="#">Angel </a></li>
            <li><a href="#">Mala </a></li>
            <li><a href="#">Pendant </a></li>
            <li><a href="#">Pyramid </a></li>
            <li><a href="#">Raw Stone </a></li>
            <li><a href="#">Tower </a></li>
            <li><a href="#">Coin </a></li>
            <li><a href="#">Chips </a></li>
            <li><a href="#">Plate </a></li>
            <li><a href="#">Ball </a></li>
            <li><a href="#">Keychain </a></li>
            <li><a href="#">Tree </a></li>
            <li><a href="#">Duck  </a></li>
            <li><a href="#">Duck Family </a></li>
            <li><a href="#">Duck Pair </a></li>
            <li><a href="#">Bowl </a></li>
            <li><a href="#">Tray </a></li>
            <li><a href="#">Selenite Plate </a></li>


        </ul>

    </div>



    <!-- ===========================
         RIGHT SIDE PRODUCTS
    =========================== -->

    <div class="products-content">

        <div class="products-grid">

            <?php if(!empty($products)){ ?>

                <?php foreach($products as $row){ ?>

                    <div class="product-card">

                        <img
                            src="<?php echo base_url('uploads/products/'.$row->image); ?>"
                            alt="<?php echo $row->name; ?>"
                        >

                        <div class="product-content">

                            <h4>

                                <?php echo $row->name; ?>

                            </h4>

                            <p>

                                <?php echo substr($row->description,0,100); ?>...
                                
                            </p>
                            
                            <p class="product-price">
                                ₹<?php echo $row->price; ?>
                            </p>

                          
                           <a href="<?php echo base_url('index.php/home/product_details/'.$row->id); ?>" class="read-more-link">
    Read More →
</a>
                            
                            
                            


                        </div>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <h2>No Products Found.</h2>

            <?php } ?>

        </div>
        



        <!-- ===========================
             PAGINATION
        =========================== -->

        <div class="pagination-links">

            <?php echo $links; ?>

        </div>

    </div>

</section>