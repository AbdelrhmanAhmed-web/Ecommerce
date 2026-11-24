<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    include("database.php");

    // header("content-type:text/html; charset=UTF-8");

    if (!isset($_SESSION["emp_email"]) || !isset($_SESSION["emp_role"]) || ($_SESSION["emp_role"] !== "Admin")){
        http_response_code(403);
        echo "<p style='text-align:center; color:#fff;'>Unauthorized access.</p>";
        exit();
    }
    
    $role = $_SESSION["emp_role"];

    $current_sort = isset($_GET["sort"]) ? strtolower(trim($_GET["sort"])) : "";

    
    $quantity_sort = ($current_sort === "desc") ? "asc" : "desc";

    
    $profit_sort = ($current_sort === "profit_desc") ? "profit_asc" : "profit_desc";

    $order_by = "";
    if ($current_sort === "desc") {
        $order_by = " ORDER BY purchased_count DESC, p.product_name ASC";
    } elseif ($current_sort === "asc") {
        $order_by = " ORDER BY purchased_count ASC, p.product_name ASC";
    } elseif ($current_sort === "profit_desc") {
        $order_by = " ORDER BY ((p.price - p.buing_price) * COUNT(pur.product_id)) DESC, p.product_name ASC";
    } elseif ($current_sort === "profit_asc") {
        $order_by = " ORDER BY ((p.price - p.buing_price) * COUNT(pur.product_id)) ASC, p.product_name ASC";
    }

    $sql = "
        SELECT
            p.pro_code,
            p.product_name,
            p.price,
            p.buing_price,
            p.stock,
            COUNT(pur.product_id) AS purchased_count
        FROM products p
        LEFT JOIN purchased pur ON pur.product_id = p.pro_code
        GROUP BY p.pro_code, p.product_name, p.price, p.buing_price, p.stock
        $order_by
    ";

    $result = mysqli_query($connection,$sql);

    if(!$result){
        echo "<p style='text-align:center; color:#fff;'>SQL Error: " . htmlspecialchars(mysqli_error($connection)) . "</p>";
        exit();
    }

    if (mysqli_num_rows($result) == 0) {
        echo "<div class='no-products-box'><p>😢 No products found for summary.</p></div>";
        exit();                     
    }

    echo "<h3 class='pro_title'>Summary</h3>";
    if($role==='Admin'){

        
        $sort_label = ($current_sort === "desc") ? "⇵ ↓" : (($current_sort === "asc") ? "⇵ ↑" : "⇵");
        $sort_title = ($current_sort === "desc")
            ? "Sorted by Quantity Sold: Highest first (Click for Lowest)"
            : (($current_sort === "asc")
            ? "Sorted by Quantity Sold: Lowest first (Click for Highest)"
            : "Sort by Quantity Sold");

        
        $profit_sort_label = ($current_sort === "profit_desc") ? "⇵ ↓" : (($current_sort === "profit_asc") ? "⇵ ↑" : "⇵");
        $profit_sort_title = ($current_sort === "profit_desc")
            ? "Sorted by Total Profit: Highest first (Click for Lowest)"
            : (($current_sort === "profit_asc")
            ? "Sorted by Total Profit: Lowest first (Click for Highest)"
            : "Sort by Total Profit");

        echo "
            <div class='product_container_header'>
                <p><strong>Product Name</strong></p>
                <p><strong>Buying Price</strong></p>
                <p><strong>Selling Price</strong></p>
                <p><strong>Stock</strong></p>
                <p style='text-align: center;'>
                    <strong>Quantity Sold</strong><br>
                    <a href='manager_page.php?action=Summary&sort=" . htmlspecialchars($quantity_sort, ENT_QUOTES, 'UTF-8') . "' title='" . htmlspecialchars($sort_title, ENT_QUOTES, 'UTF-8') . "' style='text-decoration: none;'>
                        <button type='button' style='cursor: pointer; padding: 2px 8px; border-radius: 5px; border: 1px solid #94a3b8; background: #ffffff; color: #1e293b; font-weight: bold;'>" . $sort_label . "</button>
                    </a>
                </p>
                <p style='text-align: center;'>
                    <strong>Total Profit</strong><br>
                    <a href='manager_page.php?action=Summary&sort=" . htmlspecialchars($profit_sort, ENT_QUOTES, 'UTF-8') . "' title='" . htmlspecialchars($profit_sort_title, ENT_QUOTES, 'UTF-8') . "' style='text-decoration: none;'>
                        <button type='button' style='cursor: pointer; padding: 2px 8px; border-radius: 5px; border: 1px solid #94a3b8; background: #ffffff; color: #1e293b; font-weight: bold;'>" . $profit_sort_label . "</button>
                    </a>
                </p>
            </div>
        ";

        $total_profit_for_all_products = 0;

        while($row=mysqli_fetch_assoc($result)){
            $product_name = htmlspecialchars($row["product_name"], ENT_QUOTES, 'UTF-8');
            $buing_price =(float)$row["buing_price"];
            $selling_price = (float)$row["price"];
            $stock = (int)$row["stock"];
            $purchased_count = (int)$row["purchased_count"];

            $profit_per_unit = $selling_price - $buing_price;
            $total_product_profit = $profit_per_unit * $purchased_count;
            $total_profit_for_all_products += $total_product_profit;

            echo"
                <div class='products_container'>
                    <p>".$product_name."</p>
                    <p>".$buing_price." $</p>
                    <p>".$selling_price." $</p>
                    <p>".$stock."</p>
                    <p>".$purchased_count."</p>
                    <p>".$total_product_profit." $</p>
                </div>
                ";
        }

        $profit_color = $total_profit_for_all_products >= 0 ? "#15803d" : "#b91c1c";

        echo "
            <div class='products_container' style='background: #eff6ff; border-top: 2px solid #3b82f6; border-bottom: 2px solid #3b82f6; padding: 10px 0; align-items: center;'>
                <p style='margin: 0;'></p>
                <p style='margin: 0 0 0 24px; font-size: 15px; font-weight: 700; color: #1e3a8a; background-color: #dbeafe; padding: 6px 12px; border-radius: 6px; border-left: 4px solid #2563eb;'>Total Profit:</p>
                <p style='margin: 0;'></p>
                <p style='margin: 0;'></p>
                <p style='margin: 0;'></p>
                <p style='margin: 0 24px 0 0; font-size: 16px; font-weight: 800; color: " . $profit_color . "; background-color: #ffffff; padding: 6px 12px; border-radius: 6px; border: 1px solid #cbd5e1;'>" . number_format($total_profit_for_all_products, 2) . " $</p>
            </div>
        ";
    }
    else{
        echo "";
    }
            
    if (isset($connection) && $connection instanceof mysqli && !$connection->connect_errno) {
        // mysqli_close($connection);
    }
?>