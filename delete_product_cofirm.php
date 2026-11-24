<?php
    if(session_status()===PHP_SESSION_NONE){
        session_start();
    }
    if(!isset($_SESSION["emp_email"]) || !isset($_SESSION["emp_role"])){
        exit();
    }
    if(!empty($hide_all)){
        exit();
    }
    if(isset($_GET["confirm_delete_id"]) && $_GET["confirm_delete_id"] !== ""){
        $target_id = mysqli_real_escape_string($connection, $_GET["confirm_delete_id"]);
        $sql_product = "SELECT pr_id, product_name, price, stock FROM products WHERE pr_id = '$target_id' LIMIT 1";
        $res_product = mysqli_query($connection, $sql_product);

        if ($res_product && mysqli_num_rows($res_product) > 0) {
        $product = mysqli_fetch_assoc($res_product);
            $prod_name = htmlspecialchars($product["product_name"], ENT_QUOTES, 'UTF-8');
            $prod_id = htmlspecialchars($product["pr_id"], ENT_QUOTES, 'UTF-8');
            $prod_price = htmlspecialchars($product["price"], ENT_QUOTES, 'UTF-8');
            $prod_stock = htmlspecialchars($product["stock"], ENT_QUOTES, 'UTF-8');
        
        echo '       
            <div class="delete_model">
                <div class="delete_model_box">
                    <div class = "delete_model_icon">⚠️</div>
                    <h3 class="delete_model_title">Confirm Product Deletion</h3>
                    <p class="delete_model_text">Are You Sure You Want To Permenanrly Delete This Product?</p>
                    <div class="delete_model_details">
                        <p><strong>Poduct:</strong>'.$prod_name.'</p>
                        <p><strong>Price:</strong>'.$prod_price.'$</p>
                        <p><strong>Stock:</strong>'.$prod_stock.'</p>
                    </div>
                    <div class="delete_model_actions">
                        <a href="manager_page.php?action=View_Products" class="btn-cancel-delete">Cancel</a>
                        <a href="manager_page.php?action=View_Products&delete_id=' . urlencode($product["pr_id"]) . '" class="btn-confirm-delete">Yes, Delete 🗑️</a>
                    </div>
                </div>
            </div>
        ';       
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .delete_model {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(5px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 999999;
            padding: 16px;
        }

        .delete_model_box {
            background: #ffffff;
            color: #1e293b;
            max-width: 430px;
            width: 100%;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.35);
            text-align: center;
            border-top: 5px solid #ef4444;
            animation: deletePopIn 0.2s ease-out;
        }

        @keyframes deletePopIn {
            from {
                transform: scale(0.92);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .delete_model_icon {
            font-size: 38px;
            margin-bottom: 10px;
        }

        .delete_model_title {
            margin: 0 0 8px 0;
            font-size: 20px;
            font-weight: 800;
            color: #991b1b;
        }

        .delete_model_text {
            margin: 0 0 16px 0;
            font-size: 14px;
            color: #475569;
            line-height: 1.5;
        }

        .delete_model_details {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: left;
        }

        .delete_model_details p {
            margin: 5px 0;
            color: #1e293b;
        }

        .delete_model_actions {
            display: flex;
            gap: 12px;
            justify-content: center;
        }

        .btn-cancel-delete {
            text-decoration: none;
            background: #e2e8f0;
            color: #1e293b;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            transition: background 0.2s ease;
        }

        .btn-cancel-delete:hover {
            background: #cbd5e1;
        }

        .btn-confirm-delete {
            text-decoration: none;
            background: #dc2626;
            color: #ffffff;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            transition: background 0.2s ease;
        }

        .btn-confirm-delete:hover {
            background: #b91c1c;
        }
    </style>
</head>
<body>
</body>
</html>