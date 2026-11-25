<?php
    session_start();
    include('database.php');
    
    

    $hide_header = (isset($_GET["action"]) && $_GET["action"]==="Add_product") ;   
    $hide_all = (isset($_SESSION["emp_role"]) && ($_SESSION["emp_role"] !=="Manager" && $_SESSION["emp_role"]  !=="Admin" ));

    $current_user = $_SESSION["emp_email"];

    $sql_check = "SELECT * FROM employees WHERE email = '$current_user'";
    $result_check = mysqli_query($connection, $sql_check);

    if (!$result_check || mysqli_num_rows($result_check) == 0) {
        session_unset();
        session_destroy();
        header("Location: login.php");
        exit();
    }

    if(isset($_POST["save_update"]) && !$hide_all){
        $update_id = $_POST['save_update'];
        $new_name = filter_input(INPUT_POST,"new_name",FILTER_SANITIZE_SPECIAL_CHARS) ;
        $new_price = filter_input(INPUT_POST, "new_price",FILTER_SANITIZE_NUMBER_FLOAT,FILTER_FLAG_ALLOW_FRACTION);
        $new_buing_price= filter_input(INPUT_POST,"new_buing_price",FILTER_SANITIZE_NUMBER_FLOAT,FILTER_FLAG_ALLOW_FRACTION) ;
        $new_stock = filter_input(INPUT_POST, "new_stock", FILTER_SANITIZE_NUMBER_INT);
        $new_desc = filter_input(INPUT_POST, "new_discreption", FILTER_SANITIZE_SPECIAL_CHARS);

        if(
        !empty($update_id) &&
        $new_name !== "" &&
        $new_desc !== "" &&
        is_numeric($new_price) && $new_price >= 0 &&
        is_numeric($new_buing_price) && $new_buing_price >= 0 &&
        is_numeric($new_stock) && $new_stock >= 0
        ){
            $sql_updated = "UPDATE products SET 
                                product_name = '$new_name',
                                price = '$new_price',
                                buing_price = '$new_buing_price',
                                stock = '$new_stock',
                                discreption = '$new_desc'
                                WHERE pr_id = '$update_id'
                                ";
                $query_update = mysqli_query($connection,$sql_updated) ;
                if($query_update){
                    header("Location:manager_page.php?action=View_Products");
                    exit();
                }
                else{
                    echo "SQL Error: " . mysqli_error($connection);
                }
        }
    }
    if(isset($_POST["cancel"])){
        header("Location:manager_page.php?action=View_Products");
            exit();
    }
    if(isset($_GET["delete_id"])){
        if(!$hide_all){
            $deleted_product = $_GET["delete_id"];
            $sql_delete= "DELETE FROM products
                        WHERE pr_id = '$deleted_product'" ;
            $query_del = mysqli_query($connection,$sql_delete);
            if($query_del){
                header("Location:manager_page.php?action=View_Products");
                exit();
            }
        }
        
    }

    if(isset($_POST["save_update_emp"])&& !$hide_all){
        $update_emp = $_POST["save_update_emp"];
        $new_emp_username = filter_input(INPUT_POST,"new_username",FILTER_SANITIZE_SPECIAL_CHARS);
        $new_emp_email = filter_input(INPUT_POST,"new_email",FILTER_SANITIZE_EMAIL);
        $new_emp_phone = filter_input(INPUT_POST,"new_phone",FILTER_SANITIZE_NUMBER_INT);
        $new_role = filter_input(INPUT_POST,"new_role",FILTER_SANITIZE_SPECIAL_CHARS);

        if(!empty($update_emp) && $new_emp_username !=='' && $new_emp_email !=='' && $new_role!=='' && is_numeric($new_emp_phone) && strlen($new_emp_phone) ==10 ){
            $sql_update_emp = "UPDATE employees SET 
                                username = '$new_emp_username', 
                                email = '$new_emp_email',
                                phone_number = '$new_emp_phone',
                                role = '$new_role'
                                WHERE id = '$update_emp'
                                ";
            $query_update_emp = mysqli_query($connection,$sql_update_emp);
            if($query_update_emp){
                header("Location:manager_page.php?action=view_employees");
                exit();
            }
            else{
                echo "SQL Error: " . mysqli_error($connection);
            }
        }
    }
    if(isset($_POST["cancel_emp"])){
        header("Location:manager_page.php?action=view_employees");
        exit();
    }
    if(isset($_GET["delete_emp"])){
        if(!$hide_all){
            $deleted_emp = $_GET["delete_emp"];
            $sql_delete_emp = "DELETE FROM employees
                                WHERE id = '$deleted_emp'";
            $query_delete_emp = mysqli_query($connection,$sql_delete_emp);
            if($query_delete_emp){
                header("Location:manager_page.php?action=view_employees");
                exit();
            }
        }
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
    <title>Manager DashBoard</title>
    <style>
            
        header {
            max-width: 900px;
            margin: 0 auto 30px auto;
            display: flex;
            flex-direction: column; 
            gap: 15px; 
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(8px);
            padding: 20px 25px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(118, 75, 162, 0.15);
        }


        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }

        header h2 {
            margin: 0;
            color: #2c3e50;
            font-size: 20px;
        }

        
        header form.search {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 50%;
        }

        header form.search input[type="text"] {
            width: 60%; 
            padding: 9px 12px;
            margin: 0;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s;
            background: #fff;
        }

        header form.search input[type="text"]:focus {
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.2);
        }

        header form.search input[type="submit"] {
            background: #667eea;
            color: white;
            border: none;
            padding: 9px 20px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
            margin: 0;
        }

        header form.search input[type="submit"]:hover {
            background: #5563c1;
        }
        .user_container_header {
        display: flex;
        justify-content: space-between;
        background: #cce3fa;
        padding: 12px 20px;
        border-radius: 8px;
        margin-bottom: 15px;
        font-weight: bold;
        color: #2c3e50;
        position: sticky;
        top: 20px;
        z-index: 100;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .user_container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start; 
            background: #ffffff;
            padding: 15px 20px;
            margin-bottom: 10px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            transition: transform 0.2s ease;
        }

        .user_container:hover {
            transform: translateY(-2px);
        }

        .user_container p, .user_container_header p {
            flex: 1; 
            margin: 0 10px;
            word-wrap: break-word;
            word-break: break-word;
            font-size: 14px;
            color: #555;
        }

        .user_title {
            color: #ffffff;
            font-size: 22px;
            font-weight: 700;
            text-align: left;
            margin: 20px 0 15px 5px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
            letter-spacing: 0.5px;
        }
            header {
        max-width: 900px;
        margin: 0 auto 30px auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(8px);
        padding: 15px 25px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(118, 75, 162, 0.15);
        }

        header h2 {
            margin: 0;
            color: #2c3e50;
            font-size: 20px;
            text-align: left !important;
        }

        .add-pro-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(118, 75, 162, 0.3);
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .add-pro-btn:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #5563c1, #653b92);
            box-shadow: 0 6px 15px rgba(118, 75, 162, 0.4);
        }

        .products_container {
            display: flex;
            justify-content: space-between;
            align-items: center; 
            background: #ffffff;
            padding: 15px 20px;
            margin-bottom: 10px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }


        .product_container_header {
            display: flex;
            justify-content: space-between;
            background: #cce3fa;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-weight: bold;
            color: #2c3e50;
            position: sticky;
            top: 20px; 
            z-index: 100; 
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }


        .products_container p, .product_container_header p {
            flex: 1; 
            margin: 0 10px;
            word-wrap: break-word;
            word-break: break-word;
            font-size: 14px;
            color: #555;
        }


        .products_container input[type="text"],
        .products_container input[type="number"] {
            flex: 1;
            margin: 0 10px;
            padding: 6px 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            box-sizing: border-box;
        }
            
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333;
            margin: 0;
            padding: 30px;
            background-attachment: fixed;
        }

        
        .nav-container {
            display: flex;
            justify-content: flex-start;
            gap: 15px;
            margin-bottom: 30px;
        }

        .nav-container button {
            background-color: #ffffff;
            color: #667eea;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .nav-container button:hover {
            background-color: #667eea;
            color: white;
            transform: translateY(-2px);
        }


        .main-container {
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            margin: 0 auto;
        }


        h2, h3 {
            color: #ffffff;
            text-align: center;
        }
        
        .pro_title {
        color: #ffffff;
        font-size: 22px;
        font-weight: 700;
        text-align: left;
        margin: 20px 0 15px 5px;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
        letter-spacing: 0.5px;
        display: flex;
        justify-content: center;
        }   

        
        .products-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 14px;
        }

        .products-table th, .products-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .products-table th {
            background-color: #f8f9fa;
            color: #2c3e50;
            font-weight: bold;
        }

        .products-table tr:hover {
            background-color: #f1f2f6;
        }

        
        .desc-cell {
            max-width: 250px;
            word-wrap: break-word;
            word-break: break-word;
        }

        
        .main-container form {
            display: flex;
            flex-direction: column;
            width: 100%;
        }

        .main-container form label, .main-container form {
            font-size: 14px;
            font-weight: 600;
            color: #555;
        }

        .main-container input[type="text"], 
        .main-container input[type="number"], 
        .main-container input[type="file"] {
            width: 100%;
            padding: 10px 12px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
            transition: border-color 0.3s;
            background: #fff;
        }

        .main-container input[type="text"]:focus,
        .main-container input[type="number"]:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.2);
        }

        .main-container input[type="submit"] {
            background-color: #2ecc71;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
            width: 100%;
            box-sizing: border-box;
            margin-top: 5px;
        }

        .main-container input[type="submit"]:hover {
            background-color: #27ae60;
        }

        
        p {
            font-size: 14px;
            margin-top: 10px;
            text-align: center;
        }

        .no-products-box {
            background: #ffffff;
            padding: 40px 20px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 500px;
            margin: 40px auto;
        }

        .no-products-box p {
            font-size: 16px;
            color: #555;
            margin: 8px 0;
        }

        .no-products-box p:first-child {
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
        }

    </style>
</head>
<body>
    <header id="header" style="<?php echo $hide_header ? 'display:none;':''; ?>">
        <div class="header-top">
            <?php echo '<h2>Welcome '.$_SESSION["emp_username"].'</h2>'; ?>
            <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 8px;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <a href="manager_page.php?action=Add_product" id = "add-pro-btn" class="add-pro-btn" style="<?php echo $hide_all? 'display:none;' :'' ; ?>">➕ Add Product</a>
                    <div id="admin-btn-container"></div>
                </div>

                <?php
                    $role = $_SESSION["emp_role"] ?? '';
                    $isAdminRole = ($role === "Admin");

                    $roleStyle = $isAdminRole
                        ? "margin: 0; padding: 5px 14px; border-radius: 999px; font-size: 16px; font-weight: 700; color: #ffffff; background: linear-gradient(135deg, #f59e0b, #ef4444); box-shadow: 0 4px 12px rgba(239, 68, 68, 0.35); letter-spacing: 0.4px;"
                        : "margin: 0; padding: 5px 25px; border-radius: 10px; font-size: 16px; font-weight: 600; color: #1e293b; background: rgba(255, 255, 255, 0.55);";

                    $roleLabel = $isAdminRole
                        ? "👑 Role : " . htmlspecialchars($role, ENT_QUOTES)
                        : "Role : " . htmlspecialchars($role, ENT_QUOTES);

                    echo '<div style="' . $roleStyle . '">' . $roleLabel . '</div>';
                ?>
            </div>
        </div>
        <form class="search" onsubmit="return false;">
            <input type="text" id="live-search" name="search_bar"  autocomplete="off">
        </form>
    </header>
    <div class="nav-container">
        <a href="manager_page.php?action=View_Products"><button>Products</button></a>
        <a href="manager_page.php?action=view_users" style="<?php echo $hide_all? 'display:none;':'' ; ?>"><button>Users</button></a>
        <?php if(isset($_SESSION["emp_role"]) && $_SESSION["emp_role"]==="Admin") 
            echo '<a href="manager_page.php?action=view_employees" id="view_employees" ><button>Employees</button></a>';
        ?>

        <?php if(isset($_SESSION["emp_role"]) && $_SESSION["emp_role"]==="Admin") 
            echo '<a href="manager_page.php?action=Summary" id="summary-btn" ><button>Summary</button></a>';
        ?>
    </div>
    <hr>
    <div id="summary-container"></div>
    <div id="search-results"></div>
        
    <?php
            
        include('enum_roles.php');
        $manager_role = roles::manager ;
        $production_manager_role = roles::production_manager;
        
        if(isset($_GET["action"]) && $_GET["action"]=="View_Products"){
                echo '<div id = "all-products-list">';
                $sql = "SELECT * FROM products";
                $result = mysqli_query($connection,$sql);

                if(mysqli_num_rows($result)>0){

                    echo '<h3 class = "pro_title" > Products List: </h3>';

                    $price_sort = (isset($_GET['sort']) && $_GET['sort'] == 'price_asc') ? 'price_desc' : 'price_asc';
                    
                    $stock_sort_val = (isset($_GET['sort']) && $_GET['sort'] == 'stock_asc') ? 'stock_desc' : 'stock_asc';
                    $order_by = "";
                    if (isset($_GET['sort'])) {
                        if ($_GET['sort'] == 'price_asc') {
                            $order_by = " ORDER BY price ASC";
                        } elseif ($_GET['sort'] == 'price_desc') {
                            $order_by = " ORDER BY price DESC";
                        } elseif ($_GET['sort'] == 'stock_asc') {
                            $order_by = " ORDER BY stock ASC";
                        } elseif ($_GET['sort'] == 'stock_desc') {
                            $order_by = " ORDER BY stock DESC";
                        }
                    }
                    $sql = "SELECT * FROM products" . $order_by;
                    $result = mysqli_query($connection, $sql);
                    $admin_profit_header = (isset($_SESSION["emp_role"]) && $_SESSION["emp_role"] === "Admin" && !isset($_GET["edit_id"]))
                    ? "<p><strong>Profit Per Unit</strong></p>"
                    : "";
                    $action_style= (!empty($hide_all)?'display:none;':'') ;
                    echo '
                        <div class="product_container_header">
                            <p><strong>ID</strong></p>
                            <p><strong> Product Name </strong> </p>
                            <p><strong> Price <br><a href="manager_page.php?action=View_Products&sort='.$price_sort.'"><button type="button">⇵</button></a> </strong></p>
                            <p><strong> Buing Price:</strong></p>
                            <p><strong> Stock <br> <a href="manager_page.php?action=View_Products&sort='.$stock_sort_val.'"><button type="button">⇵</button></a> </strong></p>
                            '.$admin_profit_header.'
                            <p><strong> Discription </strong></p>
                            <p style='. $action_style .'><strong> Action </strong></p>
                        </div>
                    ';
                    
                    while($row = mysqli_fetch_assoc($result)){
                        $profit_per_unit = (float)$row["price"] - (float)$row["buing_price"];
                        if(isset($_GET["edit_id"]) && $_GET["edit_id"]==$row['pr_id']){
                            echo "<form method='post' action='manager_page.php?action=View_Products'>" ;
                                echo "<div class='products_container'>" ;
                                    echo "<p>".$row["pr_id"]."</p>";
                                    echo "<input type ='text' name='new_name' value='".$row["product_name"]."'>";
                                    echo "<input type='number' step='0.01' name = 'new_price' value='".$row["price"]."'>";
                                    echo "<input type='number' step='0.01' name = 'new_buing_price' value='".$row["buing_price"]."'>";
                                    echo "<input type='number' name = 'new_stock' value='".$row["stock"]."'>";
                                    echo"<input type = 'text' name='new_discreption' value ='".$row["discreption"]."'>";
                                    echo "<p style='display: flex; gap: 5px; align-items: center; justify-content: center; margin: 0; flex: 1;'>";
                                        echo "<button type='submit' name='save_update' value='".$row["pr_id"]." '>💾</button>";
                                        echo "<button type='submit' name='cancel' value='".$row["pr_id"]."'>🔙</button>";
                                    echo "</p>";
                                echo "</div>";
                            echo"</form>";

                        }
                        else{
                            $action_style= (!empty($hide_all)?'display:none;':'') ;
                            $p_style = $hide_all
                                    ? "display: none;"
                                    : "display: flex; gap: 3px; align-items: center; justify-content: center;";

                            echo "<div class='products_container'>";
                                echo "<p>".$row["pr_id"]."</p>";
                                echo "<p>".$row["product_name"]."</p>";
                                echo"<p>".$row["price"]." $ </p>";
                                echo "<p>".$row["buing_price"]." $</p>"  ;
                                echo "<p>".$row["stock"]."</p>" ;
                                if (isset($_SESSION["emp_role"]) && $_SESSION["emp_role"] === "Admin"){echo'<p>'. number_format($profit_per_unit, 2).' $</p>';}
                                echo "<p>".$row["discreption"]."</p>";
                                echo "<p style='" . $p_style . "'>";
                                    echo "<a href='manager_page.php?action=View_Products&edit_id=".$row["pr_id"]."'><button style='".$action_style."' >✏️</button></a>";
                                    echo "<a href='manager_page.php?action=View_Products&confirm_delete_id=".$row["pr_id"]."'><button type='button' style='".$action_style."' >❌</button></a>";
                                echo "</p>" ;
                            echo "</div>" ;
                        }    
                    }
                    
                }
                else{
                    echo "<div class='no-products-box'>" ;
                        echo "<p style='text-align:center'> 😢📦No Products Avalable Now.</p>";
                        echo "<p style='text-align:center'>Add products by pressing on the Add Products Button</p>";
                    echo "</div>";
                }
                echo '</div>';
                include("delete_product_cofirm.php");
        }

        elseif(isset($_GET["action"]) && $_GET["action"] =="Summary"){
            include("get_summary.php");
        }
            
        elseif(isset($_GET["action"]) && $_GET["action"]=="Add_product"){
                    
                    ?>
                        <div id="main-container-add-product" class="main-container">
                            <h3 class="pro_title" style="color: #1e3a8a;" >Add New Product</h3>
                            <form method = "post" enctype="multipart/form-data">
                                <br>
                                Product Name: <br>
                                <input type="text" name="name"> 
                                Price: <br>
                                <input type="number" step="0.01" name="price"> 
                                Buing Price: <br>
                                <input type="number" step="0.01" name="buing_price">
                                In Stock : <br>
                                <input type="number" name="stock"> 
                                Discreption: <br>
                                <input type="text" name="discreption"> 
                                Image: <br>
                                <input type="file" name="image"><br>
                                <input type="submit" name="submit_product" value="Save"> <br>

                            </form>                    
                    </div>
                    <?php
                    if(isset($_POST["submit_product"])){
                        $name = filter_input(INPUT_POST,"name",FILTER_SANITIZE_SPECIAL_CHARS);
                        $price = floatval($_POST['price']);
                        $buing_price = floatval($_POST['buing_price']);
                        $stock = filter_input(INPUT_POST,"stock",FILTER_SANITIZE_NUMBER_INT);
                        $discreption = filter_input(INPUT_POST,"discreption",FILTER_SANITIZE_SPECIAL_CHARS);
                        $image_name = $_FILES["image"]["name"];
                        $image_tmp = $_FILES["image"]["tmp_name"];
                        $upload_folder = "uploads/" . $image_name;

                        if(empty($name) || empty($price) || empty($buing_price) || empty($stock) || empty($discreption) || empty($image_name)){
                            echo'<p style = "text-align:center">Missing Values,please try again</p>';
                        }
                        elseif(!is_numeric($price) || $price<0){
                            echo '<p style = "text-align:center"> Price Not Accurate </p>';
                        }
                        elseif(!ctype_digit($stock) || $stock < 0){
                            echo '<p style = "text-align:center"> Stock Not Accurate </p>';
                        }
                        else{
                            if(move_uploaded_file($image_tmp, $upload_folder)){

                                $uuid = generateUUID();
                                $sql_product = "INSERT INTO products (pro_code,product_name,price,buing_price,stock,image,discreption)
                                                VALUES('$uuid','$name','$price','$buing_price','$stock','$upload_folder','$discreption') ";
                                $query_product = mysqli_query($connection,$sql_product);

                                if($query_product){
                                    echo '<div style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 12px 20px; border-radius: 6px; text-align: center; font-weight: bold; margin: 15px auto; max-width: 500px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">✅ Product Added Successfully</div><br>';
                                }
                                else{
                                    echo'<p style= "text-align:center">Error!! Product Not Added.</p> <br>';
                                }
                            }
                            else{

                            }
                        }

                    }
        }

        elseif(isset($_GET["action"]) && $_GET["action"]=="view_users"){
                echo '<div id = "all-users-list">';

                $sql_users = "SELECT users.username, users.email, users.phone_number,SUM(products.price) AS total_spent
                                FROM users
                                LEFT JOIN purchased ON users.user_code = purchased.customer_id
                                LEFT JOIN products ON products.pro_code = purchased.product_id
                                GROUP BY users.user_code
                                ";
                $result_users = mysqli_query($connection, $sql_users);

                if(mysqli_num_rows($result_users) > 0){
                    $user_sort = (isset($_GET['sort']) && $_GET['sort'] == 'user_asc') ? 'user_desc' : 'user_asc';
                    $order_by = "";
                    if (isset($_GET['sort'])) {
                        if ($_GET['sort'] == 'user_asc') {
                            $order_by = " ORDER BY total_spent ASC";
                        } elseif ($_GET['sort'] == 'user_desc') {
                            $order_by = " ORDER BY total_spent DESC";
                        }
                    }

                    $sql_users = "SELECT users.username, users.email, users.phone_number,SUM(products.price) AS total_spent
                            FROM users
                            LEFT JOIN purchased ON users.user_code = purchased.customer_id
                            LEFT JOIN products ON products.pro_code = purchased.product_id
                            GROUP BY users.user_code
                            ".$order_by;
                    $result_users = mysqli_query($connection, $sql_users);

                    echo '<h3 class="pro_title">Users List:</h3>';
                    echo '
                        <div class="user_container_header">
                            <p><strong>Name</strong></p>
                            <p><strong>Email</strong></p>
                            <p><strong>Phone Number</strong></p>
                            <p><strong>Total amount spent<br> <a href="manager_page.php?action=view_users&sort='.$user_sort.'"><button type="button">⇵</button></a></strong></p>
                        </div>
                    ';
                        
                    while($row = mysqli_fetch_assoc($result_users)){
                        if($row["total_spent"] ==0){
                            $row["total_spent"] = "No purchases." ;
                        }
                        else{
                            $row["total_spent"] = $row["total_spent"] . "$";
                        }

                        $isAdmin = (isset($_SESSION['emp_role']) && $_SESSION['emp_role'] === 'Admin');
                        $cursorStyle = $isAdmin ? 'cursor: pointer;' : 'cursor: default;';
                        $emailAttr = $isAdmin ? "data-email='" . htmlspecialchars($row["email"], ENT_QUOTES) . "'" : "";
                        $onClickAttr = $isAdmin ? "onclick=\"window.open('get_user_details.php?email=" . urlencode($row["email"]) . "', '_blank')\"" : "";

                        echo "<div class='user_container' " . $emailAttr . " style='" . $cursorStyle . "' " . $onClickAttr . ">";
                            echo "<p>".$row["username"]."</p>";
                            echo "<p>".$row["email"]."</p>";
                            echo "<p>".$row["phone_number"]."</p>";
                            echo "<p>".$row["total_spent"]."</p>";
                            
                        echo "</div>";
                        echo "<div class='user-details-box' style='margin-top: 8px; margin-bottom: 16px;'></div>";
                        
                    }
                    
                        
                }
                else {
                    echo "<div class='no-products-box'>";
                        echo "<p style='text-align:center'>😢 No Users Available Now.</p>";
                    echo "</div>";
                }
                echo '</div>';
        }

        elseif(isset($_GET["action"]) && $_GET["action"]=="view_employees"){
            echo '<div id="all-employees-list">' ;
            $sql_employees = "SELECT * FROM employees
                                WHERE role !='Admin'";

            $result_employees = mysqli_query($connection,$sql_employees);

            if(mysqli_num_rows($result_employees)>0){
                echo '<h3 class = "pro_title" > Emoloyees: </h3>';
                echo '
                        <div class="product_container_header">
                            <p><strong>ID</strong></p>
                            <p><strong> Employee Name </strong> </p>
                            <p><strong> Employee Email </strong> </p>
                            <p><strong> Employee Phone Number </strong> </p>
                            <p><strong> Employee Role </strong> </p>
                            <p><strong> Action </strong> </p>
                        </div>
                    ';

                while($row=mysqli_fetch_assoc($result_employees)){
                    if(isset($_GET["edit_emp"]) && $_GET["edit_emp"]==$row["id"]){
                        echo'
                        <form method="post" action="manager_page.php?action=view_employees">
                            <div class="products_container">
                                <p>'.$row["id"].'</p>
                                <input type="text" name="new_username" value="'.$row["username"].'">
                                <input type="text" name="new_email" value="'.$row["email"].'">
                                <input type="number" name="new_phone" value="'.$row["phone_number"].'">
                                <select name="new_role">
                                    <option value="'. $manager_role->value .'">'.$manager_role->value.'</option>
                                    <option value="'.$production_manager_role->value.'">'.$production_manager_role->value.'</option>
                                </select>
                                <p style="display: flex; gap: 5px; align-items: center; justify-content: center; margin: 0; flex: 1;">
                                        <button type="submit" name="save_update_emp" value="'.$row["id"].'">💾</button>
                                        <button type="submit" name="cancel_emp" value="'.$row["id"].'">🔙</button>
                                </p>
                            </div>
                        </form>
                        ';
                    }
                    else{
                        echo'
                            <div class="products_container">
                                <p>'.$row["id"].'</p>
                                <p>'.$row["username"].'</p>
                                <p>'.$row["email"].'</p>
                                <p>'.$row["phone_number"].'</p>
                                <p>'.$row["role"].'</p>   
                                <p style="display: flex; gap: 3px; align-items: center; justify-content: center;">
                                    <a href="manager_page.php?action=view_employees&edit_emp='.$row["id"].'"><button type = "button" >✏️</button></a>
                                    <a href="manager_page.php?action=view_employees&delete_emp=' . $row["id"] . '" onclick="return confirm(\'Are you sure you want to delete ' . htmlspecialchars($row["username"], ENT_QUOTES) . '?\');"><button type="button">❌</button></a>
                                </p>
                            </div>
                            ';
                    }
                    

                }
            }
            echo '</div>' ;
        }
    ?>

    <a href="login.php" style="display: inline-block ; position:fixed; bottom: 20px; left: 20px; align-content:flex-end; background-color: #ffffff; color: #764ba2; border: 2px solid #764ba2; padding: 9px 20px; border-radius: 6px; text-decoration: none; font-weight: bold; font-family: sans-serif; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">🚪 Logout</a>

    <script>
        const searchInput = document.getElementById("live-search");
        const resultsBox = document.getElementById("search-results");
        const allProductsList = document.getElementById("all-products-list");
        const allUsersList = document.getElementById("all-users-list");
        const allEmployeesList = document.getElementById("all-employees-list");
        const addProductBtn = document.getElementById("add-pro-btn");
        const addProductForm = document.getElementById("main-container-add-product");
        const currentAction = "<?php echo $_GET["action"] ?? ''; ?>";
        const summary_btn = document.getElementById('summary-btn');
        const summary_container = document.getElementById('summary-container');

        if (searchInput) {
            if(currentAction==="view_users"){
                searchInput.placeholder = "Search Users..";
            }
            else if(currentAction==="view_employees"){
                searchInput.placeholder = "Search Employees..";
            }
            else{
                searchInput.placeholder = "Search Products..";
            }

            searchInput.addEventListener("input", function () {
                const query = this.value.trim();
                const isUsersMode = (currentAction === "view_users");
                const isEmployeeMode = (currentAction==="view_employees");
                const targetList = isUsersMode ? allUsersList :isEmployeeMode ? allEmployeesList :  allProductsList;
                const targetUrl = isUsersMode ? "search_users.php" :isEmployeeMode ? "search_employees.php" :  "search_products.php";

                if (query.length < 3) {
                    resultsBox.innerHTML = "";
                    if (targetList) {
                        targetList.style.display = "block";
                        if (summary_container) summary_container.style.display = "";
                    }
                    return;
                }

                if (targetList) {
                    targetList.style.display = "none";
                }
                if (summary_container) {
                    summary_container.style.display = "none";
                }
                

                const formData = new URLSearchParams();
                formData.append("query", query);

                fetch(targetUrl, {
                    method: "POST",
                    headers: { "Content-Type": "application/x-www-form-urlencoded" },
                    body: formData.toString()
                })
                .then(res => res.text())
                .then(html => {
                    resultsBox.innerHTML = html;
                });
            });
        }
        //--------------------------------------------------------------
        const admin_btn_container = document.getElementById("admin-btn-container");
        if(admin_btn_container){
            fetch("check_admin_btn_add_employee.php")
            .then(response => response.text())
            .then(html=>{
                admin_btn_container.innerHTML=html;
            })
            .catch(error=>{console.log("AJAX Error:",error);})
        }
        //-------------------------------------------
        

        if (summary_btn && summary_container) {
            summary_btn.addEventListener('click', function () {
                if (summary_container.innerHTML.trim() !== "") {
                    if (allProductsList) allProductsList.style.display = "block";
                    if (allUsersList) allUsersList.style.display = "block";
                    if (addProductForm) addProductForm.style.display = "block";
                    
                    summary_container.innerHTML = "";
                    return;
                }
                if (allProductsList) allProductsList.style.display = "none";
                if (allUsersList) allUsersList.style.display = "none";
                if (addProductForm) addProductForm.style.display = "none";

                fetch("get_summary.php")
                    .then(response => response.text())
                    .then(html => {
                        summary_container.innerHTML = html;
                    })
                    .catch(error => console.log("AJAX Error:", error));
            });
        }
        //-----------------------------------------
        // document.addEventListener("click", function (e) {
        //     const row = e.target.closest(".user_container");
        //     if (!row) {
        //         return;
        //     }

        //     const detailsBox = row.nextElementSibling;
        //     const email = row.dataset.email;

        //     if (!detailsBox || !detailsBox.classList.contains("user-details-box") || !email) {
        //         return;
        //     }

        //     if (detailsBox.dataset.activeEmail === email && detailsBox.innerHTML.trim() !== "") {
        //         detailsBox.innerHTML = "";
        //         detailsBox.dataset.activeEmail = "";
        //         return;
        //     }

        //     document.querySelectorAll(".user-details-box").forEach(box => {
        //         box.innerHTML = "";
        //         box.dataset.activeEmail = "";
        //     });

        //     fetch("get_user_details.php?email=" + encodeURIComponent(email))
        //         .then(response => response.text())
        //         .then(html => {
        //             detailsBox.innerHTML = html;
        //             detailsBox.dataset.activeEmail = email;
        //         })
        //         .catch(error => {
        //             console.log("AJAX Error:", error);
        //         });
        // });

    </script>
</body>
</html>
<?php
    mysqli_close($connection);
?>