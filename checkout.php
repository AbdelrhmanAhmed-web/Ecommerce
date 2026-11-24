<?php
    include("database.php");
    session_start();
    if(isset($_POST["clear-cart"])){
        $_SESSION["cart"]=[];
        $_SESSION["cart_msg"] = "Cart has been cleared, head back to store page in order to add products into the cart";
        header("Location:checkout.php");
        exit();
    }
    if(isset($_SESSION["cart_msg"])){
        echo '
            <div class="cart_clear">
                <span>' . $_SESSION["cart_msg"] . '</span>
                <a href="user_page.php" style="background: linear-gradient(135deg, #764ba2, #667eea); color: #fff; text-decoration: none; padding: 8px 14px; border-radius: 8px; font-size: 14px; font-weight: bold; white-space: nowrap;">Back to Store</a>
            </div>
        ';
        unset($_SESSION["cart_msg"]);
    }

    function generateUUID() {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40); // V4
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80); // Variant
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check out page</title>
    <style>

        .header {
        max-width: 800px;
        margin: 0 auto 20px auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: linear-gradient(135deg, rgba(118, 75, 162, 0.8), rgba(102, 126, 234, 0.8));
        backdrop-filter: blur(8px);
        padding: 15px 25px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(118, 75, 162, 0.15);
        }

        .checkout_header {
            margin: 0;
            color: #2c3e50;
            font-size: 22px;
        }

        .clear-cart-btn {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(231, 76, 60, 0.35);
            transition: all 0.25s ease;
        }

        .clear-cart-btn:hover {
            background-color: #c0392b;
            transform: translateY(-2px);
        }

        .clear-cart-btn:active {
            transform: translateY(0);
        }
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                margin: 0;
                padding: 20px;
                background-image: url(background-img-for-website/background-img-for-website-users.jpg);
                background-size: cover;         
                background-position: center;   
                background-repeat: no-repeat;  
                background-attachment: fixed;
                color: #2c3e50;
            }

            .checkout_header {
                text-align: center;
                color: #fff;
                text-shadow: 0 2px 4px rgba(0,0,0,0.2);
                font-size: 28px;
                margin-bottom: 5px;
            }

            hr {
                border: 0;
                height: 2px;
                background: rgba(255, 255, 255, 0.4);
                max-width: 800px;
                margin: 0 auto 30px auto;
            }

            .pr_card {
                background: rgba(255, 255, 255, 0.85);
                backdrop-filter: blur(8px);
                padding: 20px;
                margin: 15px auto;
                border-radius: 12px;
                box-shadow: 0 8px 20px rgba(118, 75, 162, 0.15);
                max-width: 800px;
                transition: transform 0.2s ease;
            }

            .pr_card:hover {
                transform: translateY(-3px);
            }

            .pr_card h3 {
                margin: 0 0 10px 0;
                color: #2c3e50;
                font-size: 20px;
            }

            .pr_card p {
                margin: 4px 0;
                color: #27ae60;
                font-weight: bold;
                font-size: 16px;
            }

            .pr_card hr {
                margin: 15px 0 0 0;
                background: #eee;
                height: 1px;
            }

            .total-box {
                background: rgba(255, 255, 255, 0.9);
                backdrop-filter: blur(8px);
                padding: 16px 22px;
                margin: 20px auto;
                border-radius: 12px;
                box-shadow: 0 8px 20px rgba(118, 75, 162, 0.15);
                max-width: 800px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                font-size: 18px;
                font-weight: bold;
                color: #2c3e50;
            }

            form {
                max-width: 800px;
                margin: 25px auto;
                text-align: center;
            }

            .checkout_btn {
                background: linear-gradient(135deg, #667eea, #764ba2);
                color: white;
                border: none;
                padding: 12px 35px;
                border-radius: 8px;
                font-size: 18px;
                font-weight: bold;
                cursor: pointer;
                box-shadow: 0 4px 15px rgba(118, 75, 162, 0.3);
                transition: all 0.3s ease;
            }

            .checkout_btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(118, 75, 162, 0.4);
                background: linear-gradient(135deg, #5563c1, #653b92);
            }

            .thank-you-msg {
                color: #fff;
                background: rgba(46, 204, 113, 0.85);
                backdrop-filter: blur(8px);
                padding: 20px;
                border-radius: 12px;
                max-width: 600px;
                margin: 20vh auto;
                box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            }
            .cart_clear {
                max-width: 800px;
                margin: 20px auto;
                padding: 16px 22px;
                background: rgba(255, 255, 255, 0.85);
                backdrop-filter: blur(10px);
                border-left: 5px solid #764ba2;
                border-radius: 12px;
                box-shadow: 0 8px 20px rgba(118, 75, 162, 0.15);
                color: #2c3e50;
                font-size: 16px;
                font-weight: 600;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
            }

        .cart_clear::before {
            content: "🛒";
            font-size: 20px;
        }
    </style>
</head>
<body>
    <?php
        if($_SERVER["REQUEST_METHOD"]=="POST"){
            if(isset($_POST["submit"])){
                if(isset($_SESSION["cart"])&&!empty($_SESSION["cart"])){
                    $user_code=  $_SESSION["user_code"];
                    $uuid = generateUUID();

                    foreach($_SESSION["cart"] as $key => $item){

                        $product_code = $item["code"];
                        $qty = isset($item["qty"]) ? (int)$item["qty"] : 1;

                        for ($i = 0; $i < $qty; $i++) {
                            
                            $sql_purchased = "INSERT INTO purchased (purchase_code,customer_id,product_id) 
                                                VALUES('$uuid','$user_code','$product_code')" ;
                            $query_sql_purchased = mysqli_query($connection,$sql_purchased) ;
                            if (!$query_sql_purchased) {
                                echo '<div style="background:red; color:white; padding:10px; text-align:center;">SQL Error: ' . mysqli_error($connection) . '</div>';
                            }
                        }
                        
                        $sql_update_stk = "UPDATE products SET stock = stock - $qty WHERE pro_code = '$product_code' " ;
                        try{
                            $query_sql_update_stk = mysqli_query($connection,$sql_update_stk) ;
                        }
                        catch(Exception $e){
                            echo'Error';
                        }                        
                    }
                    
                    $_SESSION["cart"]=[];
                    echo '<div class="thank-you-msg"><h2 style="margin:0;">Thank you for your purchase, Redirecting..</h2></div>';
                    echo '<meta http-equiv="refresh" content="2; url=user_page.php">';
                    exit();                    
                }
            }
        }
    ?>

    <?php 
        echo '
            <header class = "header">
            <h2 class = "checkout_header">Check Out Page </h2>
            <form action="checkout.php" method="post" style="margin: 0;">
                <button type="submit" name="clear-cart" value="clear-cart" class="clear-cart-btn" title="Clear Cart">❌</button>
            </form>
            </header>
            <hr>
        ';

        $total_price = 0;

        if(!empty($_SESSION["cart"])){
            foreach($_SESSION["cart"] as $key=>$item){
                $qty = isset($item["qty"]) ? (int)$item["qty"] : 1;
                $subtotal = $item["price"] * $qty;
                $total_price += $subtotal;

                echo'
                    <div class="pr_card">
                        <h3>Product Name: '. $item['name'] .'</h3>                
                        <p>Price: '.$item['price'].' $</p>
                        <p>Quantity: '.$qty.' | Subtotal: '.$subtotal.' $</p>
                        <hr>
                    </div>
                ';
            }

            echo '
                <div class="total-box">
                    <span>Total Amount:</span>
                    <span>'.$total_price.' $</span>
                </div>
            ';
        } else {
            echo '<div class="pr_card"><p style="color:#666; text-align:center;">Your cart is empty.</p></div>';
        }
    ?>

    <br>
    
    <?php if(!empty($_SESSION["cart"])): ?>
        <form action="checkout.php" method="post">
            <input class="checkout_btn" type="submit" name="submit" value="CheckOut 🚀">
        </form>
    <?php endif; ?>
</body>
</html>

<?php
mysqli_close($connection);
?>