<?php
    session_start();
    include("database.php");

    $query = isset($_POST["query"]) ? trim($_POST["query"]) : "";

    if (mb_strlen($query) < 3) {
        exit();
    }

    $search_term = "%" . $query . "%";
    $sql = "SELECT users.id, users.user_code, users.username, users.email, users.phone_number, COALESCE(SUM(products.price), 0) AS total_spent
            FROM users
            LEFT JOIN purchased ON users.user_code = purchased.customer_id
            LEFT JOIN products ON products.pro_code = purchased.product_id
            WHERE users.username LIKE ? OR users.email LIKE ? OR users.phone_number LIKE ? OR users.user_code LIKE ?
            GROUP BY users.id, users.user_code, users.username, users.email, users.phone_number";
    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($stmt, "ssss", $search_term, $search_term, $search_term, $search_term);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        $isAdmin = (isset($_SESSION['emp_role']) && $_SESSION['emp_role'] === 'Admin');

        echo '<h3 class="pro_title">Search Results:</h3>';
        echo '
            <div class="user_container_header">
                <p><strong>Name</strong></p>
                <p><strong>Email</strong></p>
                <p><strong>Phone Number</strong></p>
                <p><strong>Total amount spent</strong></p>
            </div>
        ';

        while ($row = mysqli_fetch_assoc($result)) {
            $username     = htmlspecialchars($row["username"], ENT_QUOTES, 'UTF-8');
            $email        = htmlspecialchars($row["email"], ENT_QUOTES, 'UTF-8');
            $phone_number = htmlspecialchars($row["phone_number"], ENT_QUOTES, 'UTF-8');
            $total_spent  = ((float) $row["total_spent"] == 0) ? "No purchases." : htmlspecialchars($row["total_spent"], ENT_QUOTES, 'UTF-8') . "$";

            $cursorStyle = $isAdmin ? 'cursor: pointer;' : 'cursor: default;';
            $emailAttr   = $isAdmin ? "data-email='" . htmlspecialchars($row["email"], ENT_QUOTES, 'UTF-8') . "'" : "";
            $onClickAttr = $isAdmin ? "onclick=\"window.open('get_user_details.php?email=" . urlencode($row["email"]) . "', '_blank')\"" : "";

            echo "<div class='user_container' " . $emailAttr . " style='" . $cursorStyle . "' " . $onClickAttr . ">";
                echo "<p>" . $username . "</p>";
                echo "<p>" . $email . "</p>";
                echo "<p>" . $phone_number . "</p>";
                echo "<p>" . $total_spent . "</p>";
            echo "</div>";
        }
    } else {
        echo '<div class="no-products-box"><p>No matching users found.</p></div>';
    }

    mysqli_stmt_close($stmt);
    mysqli_close($connection);
?>