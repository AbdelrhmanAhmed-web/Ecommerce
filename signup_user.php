<?php
    include("database.php");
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
    <title>Sign up</title>
<style>
    
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #333;
        margin: 0;
        padding: 50px 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        
        height: 100%;
        background-attachment: fixed;
    }

    
    h2 {
        
        margin-bottom: 5px;
        text-align: center;
    }

    hr {
        border: 0;
        height: 3px;
        background: #3498db;
        width: 100px;
        margin: 0 auto 20px auto;
        border-radius: 2px;
    }

    
    form {
        background: #ffffff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        width: 100%;
        max-width: 400px;
        margin-bottom: 15px;
    }

    
    form {
        font-size: 14px;
        font-weight: 600;
        color: #555;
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
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    input[type="text"]:focus,
    input[type="password"]:focus {
        border-color: #3498db;
        box-shadow: 0 0 5px rgba(52, 152, 219, 0.3);
        outline: none;
    }

    
    input[type="submit"] {
        width: 100%;
        background-color: #3498db;
        color: white;
        padding: 12px;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    input[type="submit"]:hover {
        background-color: #2980b9;
    }

    
    form:nth-of-type(2) {
        background: transparent;
        box-shadow: none;
        padding: 0;
        max-width: 400px;
        text-align: center;
    }

    form:nth-of-type(2) input[type="submit"] {
        background-color: #2ecc71;
    }

    form:nth-of-type(2) input[type="submit"]:hover {
        background-color: #27ae60;
    }

    
    p {
        font-size: 14px;
        margin-top: 10px;
    }
    .login_container {
        width: 100% !important;
        box-sizing: border-box !important;
        padding: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
    }

    .login_container div {
        width: 100% !important;
        box-sizing: border-box !important;
    }

    .login_container span {
        font-size: 14px;
        color: #555;
    }

    .login_container input[type="submit"] {
        width: auto !important;
        padding: 6px 15px !important;
        font-size: 13px !important;
        background-color: #2ecc71 !important;
        margin: 0 !important;
    }
    
    .success-msg {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
        padding: 15px;
        border-radius: 8px;
        text-align: center;
        font-weight: bold;
        margin: 20px auto;
        max-width: 400px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    
    .error-msg {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
        padding: 15px;
        border-radius: 8px;
        text-align: center;
        font-weight: 600;
        margin: 20px auto;
        max-width: 400px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
</style>
</head>
<body>
    <h2>Sign up</h2> <hr>
    
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post"> 
            <div>
                Username: <br>
                <input type="text" name="username" ><br>
                
                Password: <br>
                <input type="password" name="password" ><br>
                
                Email: <br>
                <input type="text" name="email" ><br>
                
                Phone: <br>
                <input type="text" name="phone" ><br>

                <input type="submit" name="submit" value="Register"><br><br>
        </form>
            <form class="login_container" action="login.php" method="post">
                <div class="">
                    <span>Have an account?</span>
                    <input type="submit" name="login1" value="Login">
                </div>
            </form>
        </div>
    
    
    
    
    <?php
        if($_SERVER["REQUEST_METHOD"]=="POST"){
            if(isset($_POST["login1"])){
                    header("Location:login.php");
                    exit();
            }
            elseif(isset($_POST["submit"])){

                $username = filter_input(INPUT_POST,"username",FILTER_SANITIZE_SPECIAL_CHARS);
                $password = $_POST["password"];
                $email = filter_input(INPUT_POST,"email",FILTER_SANITIZE_EMAIL);
                $phone = filter_input(INPUT_POST,"phone",FILTER_SANITIZE_NUMBER_INT);

                if(empty($username) || empty($password) || empty($email) || empty($phone) ){
                    echo "<p style = 'text-align:center;'>Missing data, please try again</p>";
                }
                elseif(strlen($password)<6 || strlen($password)>30){
                    echo "<p style = 'text-align:center;'>Password length sholud be between 6 and 30 char/digits </p>";
                }
                elseif(!ctype_digit($phone) || strlen($phone) !=10){
                    echo "<p style = 'text-align:center;'>Phone number not in the correct format  </p>";
                }
                else{
                    $check_email = "SELECT email FROM employees WHERE email = '$email' UNION 
                                    SELECT email FROM users WHERE email = '$email' ";

                    $query_chk = mysqli_query($connection,$check_email);

                    $check_phone = "SELECT phone_number FROM employees WHERE phone_number = '$phone' UNION 
                                    SELECT phone_number FROM users WHERE phone_number = '$phone' ";
                    
                    $query_chk_phone = mysqli_query($connection,$check_phone);

                    if(mysqli_num_rows($query_chk)>0){
                        echo "<p style = 'text-align:center;'>This Email already registerd, please Login or use diffrent Email. </p>"; 
                    }
                    elseif(mysqli_num_rows($query_chk_phone)>0){
                        echo "<p style = 'text-align:center;'>This Phone NUmber already registerd, please use diffrent Phone Number. </p>";
                    }
                    else{
                        $hash = password_hash($password,PASSWORD_DEFAULT) ;
                        $uuid =  generateUUID();

                        $sql_user = "INSERT INTO users (username,password,email,phone_number,user_code)
                                    VALUES('$username','$hash','$email','$phone','$uuid')" ;
                        try{
                            $query_user_input = mysqli_query($connection,$sql_user) ;
                            if($query_user_input){
                                echo "<div class='success-msg'>Signed Successfully, please head back to Login page to Login.</div>";
                            }
                        }
                        catch(Exception $e){
                            "<div class='error-msg'>Failed to sign, please check again, and make sure there are no missing values, and Email/phone number not registered in the system.</div>";
                        }
                    }
                }
            }
            
        }
        
    ?>
</body>
</html>


<?php 
mysqli_close($connection);
?>