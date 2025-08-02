<?php

ini_set('display_errors',1);
ini_set('display_startup_errors',1);
error_reporting(E_ALL);
session_start();
require_once 'db.php';
date_default_timezone_set("Asia/Yangon");//ensure correct and consistent time between PHP and Mysql
$lock_duration = 60;
$errorMessage="";

if(isset($_POST['login'])){
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);
    $stmt = $pdo->prepare("select * from users where email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(); //return array format
    if($user){
        $now = time();
        $lock_expire = strtotime($user['last_failed_login'])+$lock_duration; 
        //check if the user is locked
        if($user['failed_attempts']>= 3 && $user['last_failed_login'] && $now<$lock_expire){
            $remaining_seconds = $lock_expire - $now;
            $minutes = floor($remaining_seconds/60);
            $seconds = $remaining_seconds%60;
            $errorMessage = '<div class="alert alert-danger">Account Locked. Try again after'.$minutes.'minutes and '.$seconds.'seconds.</div>';
        } else {
            //lock expired?
            if($user['failed_attempts'] >= 3 && $now >= $lock_expire){
                $stmt=$pdo->prepare("update users set failed_attempts=0 , last_failed_login=NULL where user_id=?");
                $stmt->execute([$user['user_id']]);
            }

            //validate password
            if(password_verify($password,$user['password'])){
                //
                $stmt=$pdo->prepare("update users set failed_attempts=0 , last_failed_login=NULL where user_id=?");
                $stmt->execute([$user['user_id']]);
                $_SESSION['user'] = $user['first_name'];
                header("Location:dashboard.php");
                exit;
            } else {
                $stmt=$pdo->prepare("update users set failed_attempts=failed_attempts+1, last_failed_login=NOW() where user_id=?");
                $stmt->execute([$user['user_id']]);
                $errorMessage = '<div class = "alert alert-danger"> Invalid Credential. Please try again.</div>';
            }

        }

    } else {
        $errorMessage='<div class="alert alert-danger">User is not found.</div>';
    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-8 offset-2">
                <div class="card">
                    <div class="card-body">
                        <h3 class="text-center">Login</h3>
                        <form action="login.php" method="post">
                            <?php echo $errorMessage;?>
                            <input type="email" name="email" placeholder="Email" class="form-control my-2">
                            <input type="password" name="password" placeholder="Password" class="form-control my-2">
                            <input type="submit" name="login" class="btn btn-success w-100" value="Login">
                            <p class="text-center mt-3">No account?<a href="register2.php">Register Here!</a></p>
                        </form>
                    </div>           
                </div>
            </div>
        </div>
    </div>

    <!-- bootstrap js -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>