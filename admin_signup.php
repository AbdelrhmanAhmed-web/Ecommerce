<?php
    include("database.php");

    include("enum_roles.php");

    $manager_role = roles::manager ;
    $production_manager_role = roles::production_manager;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up Employee</title>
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

        label, form {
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

        .role-group {
            margin: 10px 0 20px 0;
            display: flex;
            gap: 20px;
            align-items: center;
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
    </style>
</head>
<body>

    <div class="container">
        <h2>Add Employee</h2>
        <hr>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post"> 
            
            Username:
            <input type="text" name="username" required>
            
            Password:
            <input type="password" name="password" required>
            
            Email:
            <input type="text" name="email" required>
            
            Phone:
            <input type="text" name="phone" required>

            Role:
            <div class="role-group">
                <select name="role" required>
                    <option value="" disabled selected>Select Role</option>
                    <option value="<?php echo $manager_role->value; ?>"><?php echo $manager_role->value; ?></option>
                    <!-- <option value="Store_Keeper">Store Keeper</option> -->
                    <option value="<?php echo $production_manager_role->value; ?>"><?php echo $production_manager_role->value; ?></option>
                    <!-- <option value="File handler">File handler</option> -->
                    <!-- <option value="Sales Nanager">Sales Nanager</option> -->
                </select>
            </div>

            <input type="submit" name="submit" value="Register">

        </form>

<?php
    if(isset($_POST["submit"])){

        if(isset($_POST["role"])){
            $role = $_POST["role"];
            $username = filter_input(INPUT_POST,"username",FILTER_SANITIZE_SPECIAL_CHARS);
            $password = $_POST["password"];
            $email = filter_input(INPUT_POST,"email",FILTER_SANITIZE_EMAIL);
            $phone = filter_input(INPUT_POST,"phone",FILTER_SANITIZE_NUMBER_INT);

            
                if(!empty($username) && !empty($password) && !empty($email) && !empty($phone) ){

                    if(strlen($password)<6 || strlen($password)>30){
                        echo '<p class="msg-error">Password length should be between 6-30 digits/chars, please try again.</p>';
                    }
                    elseif (!ctype_digit($phone) || strlen($phone)!=10) {
                        echo '<p class="msg-error" style="color: #dc2626; background-color: #fef2f2; border: 1px solid #fecaca; padding: 10px 14px; border-radius: 8px; font-size: 14px; font-weight: 500; margin: 10px 0;">Phone Number Not Correct, <span style="font-weight: 700; text-decoration: underline;">(must be 10 digits)</span> please try again.</p>';
                    }
                    else{
                        $check_email = "SELECT email FROM employees WHERE email='$email' union SELECT email FROM users WHERE email = '$email'";
                        $query_check = mysqli_query($connection,$check_email);
                        if(mysqli_num_rows($query_check)>0){
                            echo '<p class="msg-error">This email already in the system, please try again.</p>';
                        }
                        else{
                            $hash = password_hash($password,PASSWORD_DEFAULT);

                            $sql_emp = "INSERT INTO employees(username,password,email,phone_number,role)
                                        VALUES('$username','$hash','$email','$phone','$role')";
                            
                            try{
                                $query_emp = mysqli_query($connection,$sql_emp);
                                if($query_emp){
                                    echo '<p class="msg-success">Employee signed successfully!</p>';
                                }
                            }
                            catch(mysqli_sql_exception $e){
                                if($e->getCode() == 1062){
                                    echo '<p class="msg-error">This email/phone number is already registered. Please use another one.</p>';
                                }
                                else{
                                    echo '<p class="msg-error">Employee couldn\'t be signed: ' . $e->getMessage() . '</p>';
                                }
                            }
                        }   
                    }
                }
                else{
                    echo '<p class="msg-error">Invalid Entry, please try again</p>';
                }
            }
        
        mysqli_close($connection);
    }
?>
    </div>
</body>
</html>