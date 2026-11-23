<?php
include("database.php");
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <style>
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background: #ffffff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
        }

        hr {
            border: none;
            height: 2px;
            background: #eee;
            margin-bottom: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
            text-align: left;
        }

        form, label {
            font-size: 14px;
            color: #555;
            font-weight: 600;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px 12px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #667eea;
            outline: none;
        }

        input[type="submit"] {
            background: #667eea;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 10px;
        }

        input[type="submit"]:hover {
            background: #5a6fd6;
        }

        
        .msg-error {
            text-align: center;
            color: #e74c3c;
            background: #fde8e8;
            padding: 10px;
            border-radius: 6px;
            margin-top: 15px;
            font-size: 13px;
        }

        .msg-success {
            text-align: center;
            color: #27ae60;
            background: #eafaf1;
            padding: 10px;
            border-radius: 6px;
            margin-top: 15px;
            font-size: 14px;
            font-weight: bold;
        }
    .container > p:last-of-type {
        text-align: center;
        margin-top: 20px;
        font-size: 13px;
        color: #666;
    }

    
    .container > p:last-of-type button {
        background-color: transparent;
        color: #667eea;
        border: 2px solid #667eea;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-left: 5px;
    }

    
    .container > p:last-of-type button:hover {
        background-color: #667eea;
        color: white;
    }
    </style>
</head>
<body>

    <div class="container">
        <h2>Login Page</h2>
        <hr>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post">
            Email:
            <input type="text" name="email" required>
            
            Password:
            <input type="password" name="password" required>
            
            <input type="submit" name="login" value="Login">
        </form>

<?php
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        if(isset($_POST["login"])){
            $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
            $password = isset($_POST["password"]) ? $_POST["password"] : "";
            
            if(empty($email) || empty($password)){
                echo '<p class="msg-error">Missing data, try again</p>';
            }
            else{
                $sql_emp = "SELECT * FROM employees WHERE email = '$email'";
                $result_emp = mysqli_query($connection, $sql_emp);

                if(mysqli_num_rows($result_emp) > 0){
                    $row = mysqli_fetch_assoc($result_emp);
                    $hashed_pass = $row['password'];

                    if(password_verify($password, $hashed_pass)){
                        $_SESSION["emp_username"] = $row["username"];
                        $_SESSION["emp_role"] = $row["role"];
                        $_SESSION["emp_email"] = $row["email"];
                        echo '<p class="msg-success">Welcome ' . $_SESSION["emp_role"] . ": " . $_SESSION["emp_username"] . '</p>';
                        if(isset($_SESSION["emp_role"]) && ($_SESSION["emp_role"]==="Manager")){
                            echo '<meta http-equiv="refresh" content="2; url=manager_page.php?action=View_Products">';
                            exit();
                        }
                        elseif(isset($_SESSION["emp_role"]) && $_SESSION["emp_role"]==="Admin"){
                            echo '<meta http-equiv="refresh" content="2; url=manager_page.php?action=Summary">';
                            exit();
                        }
                        else{
                            echo '<meta http-equiv="refresh" content="2; url=manager_page.php?action=View_Products">';
                            exit();
                        }
                        

                        
                    }
                    else{
                        echo '<p class="msg-error">Incorrect Password, please try again.</p>';
                    }
                }
                else{
                    $sql_user = "SELECT * FROM users WHERE email = '$email'";
                    $result_user = mysqli_query($connection, $sql_user);

                    if(mysqli_num_rows($result_user) > 0){
                        $row_user = mysqli_fetch_assoc($result_user);
                        $hashed_pass_user = $row_user["password"];

                        if(password_verify($password, $hashed_pass_user)){
                            $_SESSION["user_username"] = $row_user["username"];
                            $_SESSION["user_code"] = $row_user["user_code"];
                            $_SESSION["user_email"] = $row_user["email"];
                            $_SESSION["user_phone"] = $row_user["phone_number"];
                            echo '<p class="msg-success">Welcome ' . $_SESSION["user_username"] . '</p>';
                            echo '<meta http-equiv="refresh" content="2; url=user_page.php">';
                            exit();
                        }
                        else{
                            echo '<p class="msg-error">Incorrect Password, please try again.</p>';
                        }
                    }
                    else{
                        echo '<p class="msg-error">Email does not exist, please try a different email, or contact admin for more info.</p>';
                    }       
                }
            }
        }
    }
    mysqli_close($connection);
?>
    <p>Don't have an account? <a href="signup_user.php"><button >sign up</button></a></p>
    </div>
    
</body>
</html>