<?php
    session_start();
    include("database.php");
    if(!isset($_SESSION["emp_role"]) || !isset($_SESSION["emp_email"]) || $_SESSION["emp_role"] !=="Admin"){
        http_response_code(403);
        echo "<p style='color: #b91c1c; text-align: center;'>Unauthorized access. Admin only.</p>";
        exit();
    }

    $email = isset($_GET["email"])? trim($_GET["email"]):"" ;

    if ($email === "") {
        echo "<p style='color: #b91c1c; text-align: center;'>Invalid user email.</p>";
        exit();
    }
    if($_SESSION["emp_role"]==="Admin"){
        $stmt_user = mysqli_prepare($connection,"SELECT user_code, username,email,phone_number FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt_user, "s", $email);
        mysqli_stmt_execute($stmt_user);
        $res_user = mysqli_stmt_get_result($stmt_user);
        $user = mysqli_fetch_assoc($res_user);

        if (!$user) {
            echo "<p style='text-align: center; color: #ffffff;'>User not found.</p>";
            exit();
        }

        $stmt_purchased = mysqli_prepare($connection,"SELECT products.pro_code, products.product_name, products.price, COUNT(purchased.product_id) AS quantity
                                        FROM purchased 
                                        INNER JOIN products on purchased.product_id = products.pro_code
                                        WHERE purchased.customer_id = ? 
                                        GROUP BY products.pro_code, products.product_name, products.price
                                        ");
        mysqli_stmt_bind_param($stmt_purchased,"s",$user["user_code"]);
        mysqli_stmt_execute($stmt_purchased);
        $res_purchases = mysqli_stmt_get_result($stmt_purchased);

        $total_spent=0;
        $rows_html = "";

        while ($item = mysqli_fetch_assoc($res_purchases)) {
            $qty = (int) $item["quantity"];
            $price = (float) $item["price"];
            $subtotal = $qty * $price;
            $total_spent += $subtotal;
            $grid_style = "display: grid; grid-template-columns: 2.5fr 1fr 1fr 1fr; align-items: center; gap: 12px;";

            $rows_html .= "
                <div style='{$grid_style} background: #ffffff; color: #1e293b; padding: 10px 16px; border-radius: 8px; margin-bottom: 8px;'>
                    <p style='margin: 0;'>" . htmlspecialchars($item["product_name"]) . "</p>
                    <p style='margin: 0;'>" . $qty . "</p>
                    <p style='margin: 0;'>" . number_format($price, 2) . " $</p>
                    <p style='margin: 0; font-weight: 700;'>" . number_format($subtotal, 2) . " $</p>
                </div>
            ";
        }

        echo "<div style='background: linear-gradient(135deg, #312e81, #4c1d95); padding: 16px; border-radius: 12px; color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.25); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);'>";
        echo "<h4 style='margin-top: 0; text-align:center;'>Purchases for: " . htmlspecialchars($user["username"]) . " (" . htmlspecialchars($user["email"]) . ")</h4>";
        
        if ($rows_html === "") {
            echo "<p style='text-align: center; margin: 10px 0;'>No purchases found for this user.</p>";
        }

        else {
            echo "
                <div style='{$grid_style} font-weight: 700; padding: 8px 16px; background: #dbeafe; color: #1e3a8a; border-radius: 8px; margin-bottom: 10px;'>
                    <p style='margin: 0;'>Product Name</p>
                    <p style='margin: 0;'>Quantity</p>
                    <p style='margin: 0;'>Unit Price</p>
                    <p style='margin: 0;'>Subtotal</p>
                </div>
            ";
            echo $rows_html;
            echo "
                <div style='display: flex; justify-content: center; align-items: center; gap: 24px; background: #eff6ff; color: #1e3a8a; padding: 12px 16px; border-radius: 8px; border-left: 4px solid #2563eb; margin-top: 12px; font-weight: 800;'>
                    <span>Total Spent:</span>
                    <span style='color: #15803d; font-size: 16px;'>" . number_format($total_spent, 2) . " $</span>
                </div>
            ";
        }
    echo "</div>";




    }
?>