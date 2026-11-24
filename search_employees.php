<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    include("database.php");

    $query = isset($_POST["query"]) ? trim($_POST["query"]) : "";

    if (mb_strlen($query) < 3) {
        exit();
    }

    $search_term = "%" . $query . "%";
    $sql = "SELECT id, username, email, phone_number, role
            FROM employees
            WHERE (CAST(id AS CHAR) LIKE ? OR username LIKE ? OR email LIKE ? OR phone_number LIKE ? OR role LIKE ?) AND role!='Admin'
            ORDER BY id ";

    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($stmt, "sssss", $search_term, $search_term, $search_term, $search_term, $search_term);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        $role_session = $_SESSION["emp_role"] ?? "";
        $hide_all = ($role_session !== "Admin");
        $action_style = $hide_all ? "display: none;" : "";
        $p_style = $hide_all
            ? "display: none;"
            : "display: flex; gap: 3px; align-items: center; justify-content: center;";

        echo '<h3 class="pro_title">Search Results:</h3>';
        echo '
            <div class="user_container_header">
                <p><strong>ID</strong></p>
                <p><strong>Username</strong></p>
                <p><strong>Email</strong></p>
                <p><strong>Phone Number</strong></p>
                <p><strong>Role</strong></p>
                <p style="' . $action_style . '"><strong>Action</strong></p>
            </div>
        ';

        while ($row = mysqli_fetch_assoc($result)) {
            $id           = htmlspecialchars((string) $row["id"], ENT_QUOTES, 'UTF-8');
            $username     = htmlspecialchars($row["username"], ENT_QUOTES, 'UTF-8');
            $email        = htmlspecialchars($row["email"], ENT_QUOTES, 'UTF-8');
            $phone_number = htmlspecialchars($row["phone_number"], ENT_QUOTES, 'UTF-8');
            $role         = htmlspecialchars($row["role"], ENT_QUOTES, 'UTF-8');

            echo '<div class="products_container">';
                echo '<p>' . $id . '</p>';
                echo '<p>' . $username . '</p>';
                echo '<p>' . $email . '</p>';
                echo '<p>' . $phone_number . '</p>';
                echo '<p>' . $role . '</p>';
                echo '<p style="' . $p_style . '">';
                    echo '<a href="manager_page.php?action=view_employees&edit_emp=' . urlencode($row["id"]) . '"><button type="button">✏️</button></a>';
                    echo '<a href="manager_page.php?action=view_employees&delete_emp=' . urlencode($row["id"]) . '" onclick="return confirm(\'Are you sure you want to delete ' . $username . '?\');"><button type="button">❌</button></a>';
                echo '</p>';
            echo '</div>';
        }
    } else {
        echo '<div class="no-products-box"><p>No matching employees found.</p></div>';
    }

    mysqli_stmt_close($stmt);
    mysqli_close($connection);
?>