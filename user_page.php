<?php
    session_start();
    include("database.php");

    if(!isset($_SESSION["cart"]) || !is_array($_SESSION["cart"])){
        $_SESSION["cart"]=[];
    }

    if(isset($_POST["buy"])){
        $product_code = mysqli_real_escape_string($connection,$_POST["buy"]);
        $sql_get_pro = "SELECT * FROM products WHERE pro_code = '$product_code'";
        $query_get_pro = mysqli_query($connection, $sql_get_pro);
        if ($row_pro = mysqli_fetch_assoc($query_get_pro)){
            if($row_pro["stock"]>0){
                $_SESSION["cart"][$product_code] = [
                    'code'  => $row_pro['pro_code'],
                    'name'  => $row_pro['product_name'],
                    'price' => $row_pro['price'],
                    'stock' => $row_pro['stock'],
                    'qty'   => 1
                ];
            }
        }
        header("Location: user_page.php");
        exit();
    }

    if(isset($_POST["inc_qty"])){
        $code = $_POST["inc_qty"];
        if(isset($_SESSION["cart"][$code])){
            $max_stock = $_SESSION["cart"][$code]["stock"];
            if ($_SESSION["cart"][$code]["qty"] < $max_stock){
                $_SESSION["cart"][$code]["qty"]++;
            }
        }
        header("Location: user_page.php");
        exit();
    }

    if (isset($_POST["dec_qty"])) {
        $code = $_POST["dec_qty"];
        if (isset($_SESSION["cart"][$code])) {
            $_SESSION["cart"][$code]["qty"]--;
            if ($_SESSION["cart"][$code]["qty"] <= 0) {
                unset($_SESSION["cart"][$code]);
            }
        }
        header("Location: user_page.php");
        exit();
    }

    if(isset($_POST["clear-cart"])){
        $_SESSION["cart"]=[];
        header("Location:user_page.php");
        exit();
    }

    $cart_count = 0;
    foreach ($_SESSION['cart'] as $item) {
        
            $cart_count += $item['qty'];
        
        
    }
    
    $user_profile_data = null;
    if(isset($_GET["action"]) && $_GET["action"] == "profile"){
        $email_session = $_SESSION['user_email'];
        $sql_user = "SELECT * FROM users WHERE email = '$email_session'";
        $query_sql_user = mysqli_query($connection, $sql_user);
        if($query_sql_user && mysqli_num_rows($query_sql_user) > 0){
            $user_profile_data = mysqli_fetch_assoc($query_sql_user);
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
<style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 20px;
            background-image: url(background-img-for-website/background-img-for-website-users.jpg);
            background-size: cover;        
            background-position: center;   
            background-repeat: no-repeat;  
            background-attachment: fixed;
        }

        header {
            max-width: 800px;
            margin: 0 auto 30px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, rgba(118, 75, 162, 0.9), rgba(102, 126, 234, 0.9));
            backdrop-filter: blur(8px);
            padding: 15px 25px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(118, 75, 162, 0.15);
            position: sticky;
            top: 20px;
            z-index: 99999;
        }

        header h2 {
            margin: 0;
            color: #2c3e50;
            font-size: 22px;
        }

        .clear-cart {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }

        .cart-btn {
            background-color: #667eea;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .cart-btn:hover {
            background-color: #5563c1;
            transform: translateY(-2px);
        }

        .cart-badge {
            background-color: #e74c3c;
            color: white;
            padding: 2px 8px;
            border-radius: 50%;
            font-size: 13px;
        }

        .product-card {
            background: rgba(248, 195, 195, 0.65);
            backdrop-filter: blur(8px);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            margin: 15px auto;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(118, 75, 162, 0.15);
            max-width: 800px;
            transition: transform 0.2s ease;
            position: relative;
            z-index: 1; 
        }

        .product-card:hover {
            transform: translateY(-3px);
        }

        .product-info {
            display: flex;
            flex-direction: column;
            gap: 10px;
            text-align: left;
        }

        .product-info h3 {
            margin: 0;
            color: #2c3e50;
            font-size: 20px;
        }

        .product-info .price {
            margin: 0;
            color: #27ae60;
            font-weight: bold;
            font-size: 16px;
        }

        .product-info .desc {
            margin: 0;
            color: #666;
            font-size: 14px;
            max-width: 400px;
            word-break: break-word;
        }

        .buy-btn {
            background-color: #2ecc71;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
            font-weight: bold;
            font-size: 14px;
            cursor: pointer;
            width: fit-content;
            transition: all 0.3s ease;
            box-shadow: 0 2px 5px rgba(46, 204, 113, 0.3);
        }

        .out_of_stk-btn {
            background-color: #f41e22;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
            font-weight: bold;
            font-size: 14px;
            width: fit-content;
            transition: all 0.3s ease;
            box-shadow: 0 2px 5px rgba(46, 204, 113, 0.3);
        }

        .low_amount-btn {
            background-color: #f39c12;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
            font-weight: bold;
            font-size: 14px;
            cursor: pointer;
            width: fit-content;
            transition: all 0.3s ease;
            box-shadow: 0 2px 5px rgba(46, 204, 113, 0.3);
        }

        .low-stock-container {
            display: flex;
            flex-direction: column;
            gap: 4px;
            align-items: flex-start;
        }

        .low-stock-text {
            font-size: 11px;
            color: #e67e22;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .qty-control {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.85);
            padding: 5px 10px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
        }

        .qty-btn {
            background-color: #667eea;
            color: white;
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 6px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            line-height: 1;
            transition: all 0.2s ease;
        }

        .qty-btn:hover {
            background-color: #5563c1;
            transform: scale(1.05);
        }

        .qty-value {
            font-size: 16px;
            font-weight: bold;
            color: #2c3e50;
            min-width: 20px;
            text-align: center;
        }

        .product-card img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .profile-dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-content {
            position: absolute;
            right: 0;
            top: 50px;
            background: #ffffff;
            min-width: 260px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            border-radius: 12px;
            padding: 15px;
            z-index: 999999; 
            text-align: left;
            border: 1px solid #dcd6f7;
        }

        .dropdown-content h3 {
            margin: 0 0 10px 0;
            color: #764ba2;
            font-size: 16px;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 5px;
        }

        .dropdown-content p {
            margin: 6px 0;
            color: #2c3e50;
            font-size: 13px;
        }

    .search {
        margin: 0;
        flex: 1;
        min-width: 170px;
        max-width: 250px;
    }

    #live-search {
        width: 100%;
        box-sizing: border-box;
        padding: 9px 14px;
        border-radius: 10px;
        border: 1.5px solid rgba(255, 255, 255, 0.45);
        background: rgba(255, 255, 255, 0.92);
        color: #2c3e50;
        font-size: 14px;
        font-family: inherit;
        outline: none;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        transition: all 0.25s ease;
    }

    #live-search::placeholder {
        color: #7f8c8d;
        font-size: 13px;
    }

    #live-search:focus {
        background: #ffffff;
        border-color: #ffffff;
        box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.35), 0 6px 14px rgba(0, 0, 0, 0.12);
        transform: translateY(-1px);
    }

        </style>
</head>
<body>

    <header>
        <?php echo '<h4>Welcome, '.$_SESSION['user_username'].'</h4>'; ?>
        <form class="search" onsubmit="return false;">
            <input type="text" id="live-search" name="search_bar" placeholder="Search products..." autocomplete="off">
        </form>
        <select id="sort-price" style="padding: 8px 12px; border-radius: 8px; border: none; font-size: 13px; font-weight: bold; color: #2c3e50; background: #ffffff; cursor: pointer; outline: none;">
            <option value="default">Sort: Default</option>
            <option value="price_asc">Price: Low to High</option>
            <option value="price_desc">Price: High to Low</option>
        </select>
        <div style="display: flex; align-items: center; gap: 10px;">
            <a href="checkout.php" class="cart-btn">
                🛒 Cart <span class="cart-badge"><?php echo $cart_count; ?></span>
            </a>
            
            <div class="profile-dropdown">
                <?php 
                    $toggle_link = (isset($_GET["action"]) && $_GET["action"] == "profile") ? "user_page.php" : "user_page.php?action=profile";
                ?>
                <a href="<?php echo $toggle_link; ?>" class="cart-btn" style="padding: 10px 14px;">👤</a>

                <?php
                    if($user_profile_data){
                        echo '
                            <div class="dropdown-content">
                                <h3>👤 User Profile</h3>
                                <p><strong>Username:</strong> '.$user_profile_data["username"].'</p>
                                <p><strong>Email:</strong> '.$user_profile_data["email"].'</p>
                                <p><strong>Phone:</strong> '.$user_profile_data["phone_number"].'</p>
                                <hr style="margin: 10px 0; border: 0; border-top: 1px solid #eee;">
                                <a href="login.php" style="display: block; text-align: center; background-color: #8630fe; color: #f1f0f2; border: 2px solid #764ba2; padding: 8px 12px; border-radius: 6px; text-decoration: none; font-weight: bold; font-family: sans-serif; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">🚪 Logout</a>
                            </div>
                        ';
                    }
                ?>
            </div>
        </div>
    </header>
    <div id="search-results"></div>
    
    <?php
        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'default';
            $order_by = "";

        if ($sort === 'price_asc') {
            $order_by = " ORDER BY price ASC";
        } elseif ($sort === 'price_desc') {
            $order_by = " ORDER BY price DESC";
        }

        $sql_products = "SELECT * FROM products" . $order_by;
        $query_products = mysqli_query($connection, $sql_products);
        
        
        echo '<div id="all-products-list">';
        if(mysqli_num_rows($query_products) > 0){
            while($row = mysqli_fetch_assoc($query_products)){
                $code = $row["pro_code"];
                $in_cart_qty = isset($_SESSION["cart"][$code])? $_SESSION["cart"][$code]["qty"]:0;

                if ($row["stock"] == 0) {
                    $action_btn = '<p class="out_of_stk-btn">Out Of Stock</p>';
                } elseif ($in_cart_qty > 0) {
                    $action_btn = '
                        <div class="qty-control">
                            <button type="submit" name="dec_qty" value="' . $code . '" class="qty-btn">-</button>
                            <span class="qty-value">' . $in_cart_qty . '</span>
                            <button type="submit" name="inc_qty" value="' . $code . '" class="qty-btn">+</button>
                        </div>
                    ';
                } else {
                    $btn_class = ($row["stock"] < 5) ? "low_amount-btn" : "buy-btn";
                    $stock_note = ($row["stock"] < 5) ? '<span class="low-stock-text">⚠️ Low Stock (Only ' . $row["stock"] . ' left!)</span>' : '';
                    $action_btn = '
                        <div class="low-stock-container">
                            <button type="submit" class="' . $btn_class . '" name="buy" value="' . $code . '">BUY 🚀</button>
                            ' . $stock_note . '
                        </div>
                    ';
                }

                echo '
                    <div class="product-card">
                        <div class="product-info">
                            <h3>Product: '.$row["product_name"].'</h3>
                            <p class="price">Price: '.$row["price"].' $</p>
                            <p class="desc">Description: '.$row["discreption"].'</p>
                            <form action="user_page.php" method="post">
                                '.$action_btn.'
                            </form>
                        </div>
                        <div>
                            <img src="'.$row["image"].'" alt="product_image">
                        </div>
                    </div>
                ';
            }
        } else {
            echo '<p style="text-align:center; color: #666;">No products available right now.</p>';
        }
        echo '</div>';
    ?>
<script>
    const searchInput = document.getElementById("live-search");
    const sortSelect = document.getElementById("sort-price");
    const resultsBox = document.getElementById("search-results");
    const allProductsList = document.getElementById("all-products-list");

    function runSearchOrSort() {
        const query = searchInput.value.trim();
        const sortValue = sortSelect ? sortSelect.value : "default";

        if (query.length < 3) {
            resultsBox.innerHTML = "";
            if (allProductsList) {
                allProductsList.style.display = "block";
            }
            return;
        }

        if (allProductsList) {
            allProductsList.style.display = "none";
        }

        const formData = new URLSearchParams();
        formData.append("query", query);
        formData.append("sort", sortValue);

        fetch("search_user_products.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: formData.toString()
        })
        .then(res => res.text())
        .then(html => {
            resultsBox.innerHTML = html;
        });
    }

    searchInput.addEventListener("input", runSearchOrSort);

    if (sortSelect) {
        sortSelect.addEventListener("change", function () {
            const query = searchInput.value.trim();

            if (query.length >= 3) {
                runSearchOrSort();
            } else {
                const url = new URL(window.location.href);
                if (this.value === "default") {
                    url.searchParams.delete("sort");
                } else {
                    url.searchParams.set("sort", this.value);
                }
                window.location.href = url.toString();
            }
        });
    }
    window.addEventListener("beforeunload", function () {
        sessionStorage.setItem("scrollPos", window.scrollY);
    });
    window.addEventListener("DOMContentLoaded", function () {
        const savedPos = sessionStorage.getItem("scrollPos");
        if (savedPos !== null) {
            window.scrollTo(0, parseInt(savedPos, 10));
            sessionStorage.removeItem("scrollPos");
        }
    });
</script>
</body>
</html>

<?php
    mysqli_close($connection);
?>