<?php
include('server/connection.php');
if (isset($_POST['search'])) {
  if (isset($_GET['page_no']) && $_GET['page_no'] != "") {
    $page_no = $_GET['page_no'];
  } else {
    $page_no = 1;
  }
  $category = $_POST['category'];
  $price = $_POST['price'];
  $statement1 = $connect->prepare("SELECT COUNT(*) As total_records FROM products WHERE product_category = ? AND product_price <= ?");
  $statement1->bind_param('si', $category, $price);
  $statement1->execute();
  $statement1->bind_result($total_records);
  $statement1->store_result();
  $statement1->fetch();
  $total_records_per_page = 8;
  $offset = ($page_no - 1) * $total_records_per_page;
  $previous_page = $page_no - 1;
  $next_page = $page_no + 1;
  $adjacents = "2";
  $total_no_of_pages = ceil($total_records / $total_records_per_page);
  $statement2 = $connect->prepare("SELECT * FROM products WHERE product_category = ? AND product_price <= ? LIMIT $offset, $total_records_per_page");
  $statement2->bind_param("si", $category, $price);
  $statement2->execute();
  $products = $statement2->get_result();
} else {
  if (isset($_GET['page_no']) && $_GET['page_no'] != "") {
    $page_no = $_GET['page_no'];
  } else {
    $page_no = 1;
  }
  $statement1 = $connect->prepare("SELECT COUNT(*) As total_records FROM products");
  $statement1->execute();
  $statement1->bind_result($total_records);
  $statement1->store_result();
  $statement1->fetch();
  $total_records_per_page = 8;
  $offset = ($page_no - 1) * $total_records_per_page;
  $previous_page = $page_no - 1;
  $next_page = $page_no + 1;
  $adjacents = "2";
  $total_no_of_pages = ceil($total_records / $total_records_per_page);
  $statement2 = $connect->prepare("SELECT * FROM products LIMIT $offset, $total_records_per_page");
  $statement2->execute();
  $products = $statement2->get_result();
}
?>
<?php include('layouts/header.php'); ?>
<div class="container mt-5 py-5">
  <div class="row">
    <section id="search" class="col-lg-3 col-md-4 col-sm-12 my-5 py-5">
      <div class="container">
        <p>Search products</p>
        <hr>
      </div>
      <form action="shop.php" method="post">
        <div class="row mx-auto container">
          <div class="col-lg-12 col-md-12 col-sm-12">
            <p>Category</p>
            <div class="form-check">
              <input class="form-check-input" value="cacks" type="radio" name="category" id="category_one" <?php if (isset($category) && $category == 'cacks') {
                                                                                                              echo 'checked';
                                                                                                            } ?>>
              <label class="form-check-label" for="flexRadioDefault1">Cacks</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" value="hot drinks" type="radio" name="category" id="category_two" <?php if (isset($category) && $category == 'hot drinks') {
                                                                                                                  echo 'checked';
                                                                                                                } ?>>
              <label class="form-check-label" for="flexRadioDefault2">Hot drinks</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" value="ice drinks" type="radio" name="category" id="category_two" <?php if (isset($category) && $category == 'ice drinks') {
                                                                                                                  echo 'checked';
                                                                                                                } ?>>
              <label class="form-check-label" for="flexRadioDefault2">Ice drinks</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" value="teas" type="radio" name="category" id="category_one" <?php if (isset($category) && $category == 'teas') {
                                                                                                            echo 'checked';
                                                                                                          } ?>>
              <label class="form-check-label" for="flexRadioDefault2">Teas</label>
            </div>
          </div>
        </div>
        <div class="row mx-auto container mt-5">
          <div class="col-lg-12 col-md-12 col-sm-12">
            <p>Price</p>
            <input type="range" class="form-range-w-50" name="price" value="<?php if (isset($price)) {
                                                                              echo $price;
                                                                            } else {
                                                                              echo "2";
                                                                            } ?>" min="1" max="10" id="customRange2">
            <div class="w-50">
              <span style="float: left;">1</span>
              <span style="float: right;">10</span>
            </div>
          </div>
        </div>
        <div class="form-group my-3 mx-3">
          <input type="submit" name="search" value="Search" class="btn btn-primary">
        </div>
      </form>
    </section>
    <section id="shop" class="col-lg-9 col-md-8 col-sm-12 my-5 py-5">
      <div class="container">
        <h3>Get some fun</h3>
        <hr>
        <p>Here you can take your time and enjoy the shop</p>
      </div>
      <div class="row mx-auto container">
        <?php while ($row = $products->fetch_assoc()) { ?>
          <div onclick="window.location.href='single_product.html';" class="product text-center col-lg-3 col-md-4 col-sm-12">
            <img class="img-fluid mb-3" src="assets/imgs/<?php echo $row['product_image']; ?>">
            <div class="star">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
            <h4 class="p-price"><?php echo $row['product_price']; ?></h4>
            <a class="btn buy-btn" href="<?php echo "single_product.php?product_id=" . $row['product_id']; ?>">Buy now</a>
          </div>
        <?php } ?>
        <nav aria-label="Page navigation example" class="mx-auto">
          <ul class="pagination mt-5 mx-auto">
            <li class="page-item <?php if ($page_no <= 1) {
                                    echo 'disabled';
                                  } ?>">
              <a class="page-link" href="<?php if ($page_no <= 1) {
                                            echo '#';
                                          } else {
                                            echo "?page_no=" . ($page_no - 1);
                                          } ?>">Previous</a>
            </li>
            <li class="page-item"><a class="page-link" href="?page_no=1">1</a></li>
            <li class="page-item"><a class="page-link" href="?page_no=2">2</a></li>
            <?php if ($page_no >= 3) { ?>
              <li class="page-item"><a class="page-link" href="#">....</a></li>
              <li class="page-item"><a class="page-link" href="<?php echo "?page_no" . $page_no; ?>"><?php echo $page_no; ?></a></li>
            <?php } ?>
            <li class="page-item <?php if ($page_no >= $total_no_of_pages) {
                                    echo 'disabled';
                                  } ?>">
              <a class="page-link" href="<?php if ($page_no >= $total_no_of_pages) {
                                            echo '#';
                                          } else {
                                            echo "?page_no=" . ($page_no + 1);
                                          } ?>">Next</a>
            </li>
          </ul>
        </nav>
      </div>
    </section>
  </div>
</div>
<?php include('layouts/footer.php'); ?>