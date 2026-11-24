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

        $stmt_purchased = mysqli_prepare($connection,"SELECT products.pro_code, products.product_name, products.price, purchased.date AS date_ ,purchased.purchase_code AS purchase_id, COUNT(purchased.product_id) AS quantity
                                        FROM purchased 
                                        INNER JOIN products on purchased.product_id = products.pro_code
                                        WHERE purchased.customer_id = ? 
                                        GROUP BY  purchased.date,purchased.purchase_code, products.pro_code, products.product_name, products.price
                                        ORDER BY purchased.date ,
                                                purchased.purchase_code 
                                        ");
        
        mysqli_stmt_bind_param($stmt_purchased,"s",$user["user_code"]);
        
        mysqli_stmt_execute($stmt_purchased);
        
        $res_purchases = mysqli_stmt_get_result($stmt_purchased);

        $invoices = [];
        $total_spent=0;
        $rows_html = "";

        while ($item = mysqli_fetch_assoc($res_purchases)) {
            $code = $item["purchase_id"];

            if(!isset($invoices[$code])){
                $invoices[$code]=[
                    "date" => $item["date_"],
                    "purchase_id"   => $code,
                    "invoice_total" => 0,
                    "items"=> []
                ];
            }

            $qty = (int) $item["quantity"];
            $price = (float) $item["price"];
            $subtotal = $qty * $price;
            $invoices[$code]["invoice_total"]+=$subtotal;
            $total_spent += $subtotal;

            $invoices[$code]["items"][]=[
                "product_name"=>$item["product_name"],
                "quantity"=> $qty,
                "price"=> $price,
                "subtotal" => $subtotal
            ];
        }

        $grid_style = "display: grid; grid-template-columns: 2.5fr 1fr 1fr 1fr; align-items: center; gap: 12px;";
        
        echo "<div style='background: linear-gradient(135deg, #49deef, #00b1f2); padding: 16px; border-radius: 12px; color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.25); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);'>";
        echo "<h4 style='margin-top: 0; text-align:center;'>Purchases for: " . htmlspecialchars($user["username"]) . " (" . htmlspecialchars($user["email"]) . ")</h4>";
        
        if(empty($invoices)){
            echo "<p style='text-align: center; margin: 10px 0;'>No purchases found for this user.</p>";
        }
        else{
            foreach($invoices as $invoice){
                $invoice_date = $invoice["date"];
                $invoice_id   = $invoice["purchase_id"];
                $invoice_card_bg = "rgba(141, 24, 224, 0.4)";
                echo "<div style='background: {$invoice_card_bg}; padding: 12px; border-radius: 10px; margin-bottom: 14px; border: 1px solid rgba(226, 12, 12, 0.15);'>";
                echo "
                    <div style='display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; padding-bottom: 6px; border-bottom: 1px solid rgba(255,255,255,0.2); font-weight: 700;'>
                        <span>Date: {$invoice_date}</span>
                        <span>Purchase ID: #{$invoice_id}</span>
                    </div>
                ";
                echo "
                    <div style='{$grid_style} font-weight: 700; padding: 8px 14px; background: #dbeafe; color: #1e3a8a; border-radius: 8px; margin-bottom: 8px;'>
                        <p style='margin: 0;'>Product Name</p>
                        <p style='margin: 0;'>Quantity</p>
                        <p style='margin: 0;'>Unit Price</p>
                        <p style='margin: 0;'>Subtotal</p>
                    </div>
                ";
                foreach($invoice["items"] as $product){
                    echo "
                        <div style='{$grid_style} background: #ffffff; color: #1e293b; padding: 10px 14px; border-radius: 8px; margin-bottom: 6px;'>
                            <p style='margin: 0;'>" . htmlspecialchars($product["product_name"], ENT_QUOTES, 'UTF-8') . "</p>
                            <p style='margin: 0;'>" . $product["quantity"] . "</p>
                            <p style='margin: 0;'>" . number_format($product["price"], 2) . " $</p>
                            <p style='margin: 0; font-weight: 700; text-align:center;'>" . number_format($product["subtotal"], 2) . " $</p>
                        </div>
                    ";
                }
                echo "
                    <div style='text-align: center; font-weight: 700; margin-top: 8px; font-size: 14px;'>
                        Invoice Total: " . number_format($invoice["invoice_total"], 2) . " $
                    </div>
                ";
                echo "</div>";
            }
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