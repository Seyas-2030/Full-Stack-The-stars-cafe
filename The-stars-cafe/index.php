<?php include('layouts/header.php'); ?>
<section id="home">
  <div class="container">
    <h5>NEW VISITORS</h5>
    <h1><span>Best prices</span> this season</h1>
    <p>Eshop offers the best types of coffees in the world with the high quality and best prices</p>
    <a href="shop.php">
      <button>Order Now</button>
    </a>
  </div>
</section>
<section id="brand" class="container">
  <div class="row">
    <img class="img-fluid col-lg-3 col-md-10 col-sm-12 p-1" src="assets/imgs/Americano.jpg">
    <img class="img-fluid col-lg-3 col-md-10 col-sm-12 p-1" src="assets/imgs/Cappuccino.jpg">
    <img class="img-fluid col-lg-3 col-md-10 col-sm-12 p-1" src="assets/imgs/Classic.jpg">
    <img class="img-fluid col-lg-3 col-md-10 col-sm-12 p-1" src="assets/imgs/Korean.jpg">
  </div>
</section>
<section id="new" class="w-100">
  <div class="row p-0 m-0">
    <div class="one col-lg-4 col-md-12 col-sm-12 p-0">
      <?php include('server/gat_icecoffe.php'); ?>
      <?php while ($row = $ice_coffee->fetch_assoc()) { ?>
        <img class="img-fluid" src="assets/imgs/<?php echo $row['product_image']; ?>">
        <div class="details">
          <h2>Extreamely awesome coffees</h2>
          <a href="<?php echo "single_product.php?product_id=" . $row['product_id']; ?>"><button class="text-uppercase">Order Now</button></a>
        </div>
      <?php } ?>
    </div>
    <div class="one col-lg-4 col-md-12 col-sm-12 p-0">
      <?php include('server/get_awesometea.php'); ?>
      <?php while ($row = $awesome_tea->fetch_assoc()) { ?>
        <img class="img-fluid" src="assets/imgs/<?php echo $row['product_image']; ?>">
        <div class="details">
          <h2>Awesome Tea</h2>
          <a href="<?php echo "single_product.php?product_id=" . $row['product_id']; ?>"><button class="text-uppercase">Order Now</button></a>
        </div>
      <?php } ?>
    </div>
    <div class="one col-lg-4 col-md-12 col-sm-12 p-0">
      <?php include('server/get_black_coffee.php'); ?>
      <?php while ($row = $black_coffee->fetch_assoc()) { ?>
        <img class="img-fluid" src="assets/imgs/<?php echo $row['product_image']; ?>">
        <div class="details">
          <h2>50% OFF black coffee</h2>
          <a href="<?php echo "single_product.php?product_id=" . $row['product_id']; ?>"><button class="text-uppercase">Order Now</button></a>
        </div>
      <?php } ?>
    </div>
  </div>
</section>
<section id="featured" class="my-5 pd-5">
  <div class="container text-center mt-5 py-5">
    <h3>Our featured</h3>
    <hr class="mx-auto">
    <p>Here you can check out our featured product</p>
  </div>
  <div class=" row mx-auto container-fluid">
    <?php include('server/get_featured_products.php'); ?>
    <?php while ($row = $featured_products->fetch_assoc()) { ?>
      <div class="product text-center col-lg-3 col-md-4 col-sm-12">
        <img class="img-fluid mb-3" src="assets/imgs/<?php echo $row['product_image']; ?>">
        <div class="star">
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
        </div>
        <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
        <h4 class="p-price">JOD <?php echo $row['product_price']; ?></h4>
        <a href="<?php echo "single_product.php?product_id=" . $row['product_id']; ?>"><button class="buy-btn">Buy Now</button></a>
      </div>
    <?php } ?>
  </div>
</section>
<section id="banner" class="my-5 py-5">
  <div class="container">
    <h4>MID SEASON'S SALE</h4>
    <h1>Autumn collection <br>UP to 30% OFF</h1>
    <a href="shop.php">
      <button class="text-uppercase">shop now</button>
    </a>
  </div>
</section>
<section id="featured" class="my-5">
  <div class="container text-center mt-5 py-5">
    <h3>Hot drinks</h3>
    <hr class="mx-auto">
    <p>Here you can check out our hot drinks</p>
  </div>
  <div class=" row mx-auto container-fluid">
    <?php include('server/get_hot_drinks.php'); ?>
    <?php while ($row = $hots_products->fetch_assoc()) { ?>
      <div class="product text-center col-lg-3 col-md-4 col-sm-12">
        <img class="img-fluid mb-3" src="assets/imgs/<?php echo $row['product_image']; ?>">
        <div class="star">
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
        </div>
        <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
        <h4 class="p-price">JOD<?php echo $row['product_price']; ?></h4>
        <a href="<?php echo "single_product.php?product_id=" . $row['product_id']; ?>"><button class="buy-btn">Buy Now</button></a>
      </div>
    <?php } ?>
  </div>
</section>
<section id="teas" class="my-5">
  <div class="container text-center mt-5 py-5">
    <h3>Teas</h3>
    <hr class="mx-auto">
    <p>Here you can check out our teas</p>
  </div>
  <div class=" row mx-auto container-fluid">
    <?php include('server/get_tea.php'); ?>
    <?php while ($row = $teas_products->fetch_assoc()) { ?>
      <div class="product text-center col-lg-3 col-md-4 col-sm-12">
        <img class="img-fluid mb-3" src="assets/imgs/<?php echo $row['product_image']; ?>">
        <div class="star">
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
        </div>
        <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
        <h4 class="p-price">JOD<?php echo $row['product_price']; ?></h4>
        <a href="<?php echo "single_product.php?product_id=" . $row['product_id']; ?>"><button class="buy-btn">Buy Now</button></a>
      </div>
    <?php } ?>
</section>
<section id="iceDrink" class="my-5">
  <div class="container text-center mt-5 py-5">
    <h3>Ice drinks</h3>
    <hr class="mx-auto">
    <p>Here you can check out our ice drinks</p>
  </div>
  <div class=" row mx-auto container-fluid">
    <?php include('server/get_ice_drinks.php'); ?>
    <?php while ($row = $ices_products->fetch_assoc()) { ?>
      <div class="product text-center col-lg-3 col-md-4 col-sm-12">
        <img class="img-fluid mb-3" src="assets/imgs/<?php echo $row['product_image']; ?>">
        <div class="star">
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
        </div>
        <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
        <h4 class="p-price">JOD<?php echo $row['product_price']; ?></h4>
        <a href="<?php echo "single_product.php?product_id=" . $row['product_id']; ?>"><button class="buy-btn">Buy Now</button></a>
      </div>
    <?php } ?>
  </div>
</section>
<?php include('layouts/footer.php'); ?>