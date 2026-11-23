<?php
    session_start();
    include("database.php");

    $query = isset($_POST["query"]) ? trim($_POST["query"]) : "";
    $sort = isset($_POST["sort"]) ? $_POST["sort"] : "default";
    $order_by = "";

    if ($sort === "price_asc") {
        $order_by = " ORDER BY price ASC";
    } elseif ($sort === "price_desc") {
        $order_by = " ORDER BY price DESC";
    }

    

    if (mb_strlen($query) < 3) {
        exit();
    }

    $search_term = "%" . $query . "%";
    $sql = "SELECT * FROM products WHERE product_name LIKE ? OR discreption LIKE ?" . $order_by;
    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $search_term, $search_term);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $raw_code    = $row["pro_code"];
            $code        = htmlspecialchars($raw_code, ENT_QUOTES, 'UTF-8');
            $name        = htmlspecialchars($row["product_name"], ENT_QUOTES, 'UTF-8');
            $price       = htmlspecialchars($row["price"], ENT_QUOTES, 'UTF-8');
            $desc        = htmlspecialchars($row["discreption"], ENT_QUOTES, 'UTF-8');
            $image       = htmlspecialchars($row["image"], ENT_QUOTES, 'UTF-8');
            $stock       = (int)$row["stock"];
            $in_cart_qty = isset($_SESSION["cart"][$raw_code]) ? (int)$_SESSION["cart"][$raw_code]["qty"] : 0;

            if ($stock == 0) {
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
                $btn_class  = ($stock < 5) ? "low_amount-btn" : "buy-btn";
                $stock_note = ($stock < 5) ? '<span class="low-stock-text">⚠️ Low Stock (Only ' . $stock . ' left!)</span>' : '';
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
                        <h3>Product: ' . $name . '</h3>
                        <p class="price">Price: ' . $price . ' $</p>
                        <p class="desc">Description: ' . $desc . '</p>
                        <form action="user_page.php" method="post">
                            ' . $action_btn . '
                        </form>
                    </div>
                    <div>
                        <img src="' . $image . '" alt="product_image">
                    </div>
                </div>
            ';
        }
    } else {
        echo '<p style="text-align:center; color:#ffffff; background:rgba(0,0,0,0.35); padding:15px; border-radius:10px; max-width:800px; margin:20px auto;">No matching products found.</p>';
    }

    mysqli_stmt_close($stmt);
    mysqli_close($connection);
?>