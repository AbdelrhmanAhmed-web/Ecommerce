<?php
    session_start();
    include("database.php");
    $hide_all = (isset($_SESSION["emp_role"]) && ($_SESSION["emp_role"] !=="Manager" &&  $_SESSION["emp_role"] !=="Admin") ) ;
    $action_style=(!empty($hide_all)?'display:none;':'') ;
    $query = isset($_POST["query"]) ? trim($_POST["query"]) : "";

    if (mb_strlen($query) < 3) {
        exit();
    }

    $search_term = "%" . $query . "%";
    $sql = "SELECT * FROM products WHERE product_name LIKE ? OR pro_code LIKE ?";
    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $search_term, $search_term);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {

        $admin_profit_header = (isset($_SESSION["emp_role"]) && $_SESSION["emp_role"] === "Admin" && !isset($_GET["edit_id"]))
                    ? "<p><strong>Profit Per Unit</strong></p>"
                    : "";

        echo '<h3 class="pro_title">Search Results:</h3>';
        echo '
            <div class="product_container_header">
                <p><strong>ID</strong></p>
                <p><strong>Product Name</strong></p>
                <p><strong>Price</strong></p>
                <p><strong>Buing Price</strong></p>
                <p><strong>Stock</strong></p>
                '.$admin_profit_header.'
                <p><strong>Discription</strong></p>
                <p style='.$action_style.'><strong>Action</strong></p>
            </div>
        ';

        while ($row = mysqli_fetch_assoc($result)) {
            $id    = htmlspecialchars($row["pr_id"], ENT_QUOTES, 'UTF-8');
            $name  = htmlspecialchars($row["product_name"], ENT_QUOTES, 'UTF-8');
            $price = htmlspecialchars($row["price"], ENT_QUOTES, 'UTF-8');
            $buing_price = htmlspecialchars($row["buing_price"], ENT_QUOTES, 'UTF-8');
            $stock = htmlspecialchars($row["stock"], ENT_QUOTES, 'UTF-8');
            $desc  = htmlspecialchars($row["discreption"], ENT_QUOTES, 'UTF-8');
            $profit_per_unit = $row["price"] - $row["buing_price"];
            $action_style=(!empty($hide_all)?'display:none;':'') ;
            $p_style = $hide_all
                    ? "display: none;"
                    : "display: flex; gap: 3px; align-items: center; justify-content: center;";

            echo '<div class="products_container">';
                echo '<p>' . $id . '</p>';
                echo '<p>' . $name . '</p>';
                echo '<p>' . $price . ' $</p>';
                echo '<p>' . $buing_price . ' $</p>';
                echo '<p>' . $stock . '</p>';
                echo '<p>' .$profit_per_unit.'</p>';
                echo '<p>' . $desc . '</p>';
                echo '<p style="'.$p_style.'">';
                    echo '<a href="manager_page.php?action=View_Products&edit_id=' . $id . '"><button type="button">✏️</button></a>';
                    echo '<a href="manager_page.php?action=View_Products&delete_id=' . $id . '"><button type="button">❌</button></a>';
                echo '</p>';
            echo '</div>';
        }
    } else {
        echo '<div class="no-products-box"><p>No matching products found.</p></div>';
    }

    mysqli_stmt_close($stmt);
    mysqli_close($connection);
?>