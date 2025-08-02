<?php
ini_set('display_errors',1);
ini_set('display_startup_errors',1);
error_reporting(E_ALL);
require_once "db.php";

$firstnameErr=$lastnameErr=$emailErr=$passwordErr=$confirm_passwordErr=$success=$error="";
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['joinus'])){
    $firstname=htmlspecialchars(trim($_POST['firstname']));
    $lastname=htmlspecialchars(trim($_POST['lastname']));
    $email=htmlspecialchars(trim($_POST['email']));
    $password=$_POST['password'];
    $confirm_password=$_POST['com_password'];

    //validation 
    if(empty($firstname)) $firstnameErr = "First name is required";
    if(empty($lastname)) $lastnameErr = "Last name is required";
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)) $emailErr = "Invalid Email Address/";
    if($password != $confirm_password) $confirm_passwordErr = "Password do not match";
    //password validation
    if((!preg_match('@[A-Z]@', $password))||
      (!preg_match('@[a-z]@', $password))||
      (!preg_match('@[0-9]@', $password))||
      (!preg_match('@[^\w]@', $password))||  //means any character that is not a word character
      
    strlen($password)<8){
        $passwordErr = "Password must include upppercase, lowercase, number, special character, and be at least 8 characters long.";
    }
    if(!$firstnameErr && !$lastnameErr && !$emailErr && !$passwordErr){
        //check email exists 
        $stmt = $pdo->prepare("select * from users where email=?");
        $stmt->execute([$email]);
        if($stmt->rowCount()>0){
            $emailErr = "Email already exists.";
        } else {
            //secure password
            $hashedpassword = password_hash($password,PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("insert into users (first_name,last_name,email,password) values (?,?,?,?)");
            if($stmt->execute([$firstname,$lastname,$email,$hashedpassword])){
                $success = "Registration is successful.";
            } else {
                $error = "Something went wrong. Try again.";
            }
        }
    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Document</title>
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr"
    crossorigin="anonymous" />
  <link rel="stylesheet" href="./utility_class.css" />
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
    crossorigin="anonymous"></script>
</head>

<body>
  <!-- nav -->

  <nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid bg-orange body-text">
      <a class="navbar-brand" href="#">Navbar</a>
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent"
        aria-expanded="false"
        aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0 ">
          <li class="nav-item">
            <a class="nav-link active " aria-current="page" href="#">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">About Us</a>
          </li>
          <li class="nav-item dropdown">
            <a
              class="nav-link dropdown-toggle"
              href="#"
              role="button"
              data-bs-toggle="dropdown"
              aria-expanded="false">
              Recipe Collection
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="#">Action</a></li>
              <li><a class="dropdown-item" href="#">Another action</a></li>
              <li>
                <hr class="dropdown-divider" />
              </li>
              <li>
                <a class="dropdown-item" href="#">Something else here</a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Community Cookbook</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Contact Us</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Curlinary Resources</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Educational Resources</a>
          </li>
        </ul>
        <form class="d-flex" role="search">
          <input
            class="form-control me-2"
            type="search"
            placeholder="Search"
            aria-label="Search" />
          <button class="btn btn-outline-success" type="submit">
            Search
          </button>
        </form>
      </div>
    </div>
  </nav>

  <!-- mission\ -->
  <div class="position-relative" style="height: 100vh;">
    <img src="./images/mission_bg1.jpg" class="img-fluid w-100 h-100 object-fit-cover" alt="Background" />

    <div class="mission-card position-absolute top-50 start-50 translate-middle p-4 rounded shadow">
      <h2 class="text-white heading mb-4">Our Mission</h2>
      <p class="text-white small text-center subheading">
        We inspire culinary passion by offering delicious recipes, a shared community cookbook, and expert cooking resources. Our goal is to empower home cooks with knowledge, creativity, and connection, making every meal an enjoyable adventure.
      </p>
      <!-- Button Trigger modal -->
       <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#joinusModal">
            Join Us
        </button>

    
    </div>
  </div>

   <!-- Modal -->
        <div class="modal fade" id="joinusModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">

                    <form action="" method="post">

                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Join Us</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">

                        
                        <?php if($success):?> 
                            <div class="alt alt-success"><?=$success?><a href="login.php">Login Here.</a></div>
                        <?php elseif($error):?>
                            <div class="alt alt-danger"><?=$error?></div>
                        <?php endif;?>


                            <div class="mb-3">
                                <input type="text" name = "firstname" class="form-control" placeholder="First Name" >
                                <?php if($firstnameErr): ?> <small class="text-danger"><?=$firstnameErr?></small><?php endif; ?>
                            </div>
                            <div class="mb-3">
                                <input type="text" name = "lastname" class="form-control" placeholder="Last Name" >
                                <?php if($lastnameErr): ?> <small class="text-danger"><?=$lastnameErr?></small><?php endif; ?>

                            </div>
                            <div class="mb-3">
                                <input type="email" name = "email" class="form-control" placeholder="Email" >
                                <?php if($emailErr): ?> <small class="text-danger"><?=$emailErr?></small><?php endif; ?>

                            </div>
                            <div class="mb-3">
                                <input type="password" name = "password" class="form-control" placeholder="Password" >
                                <?php if($passwordErr): ?> <small class="text-danger"><?=$passwordErr?></small><?php endif; ?>

                            </div>
                            <div class="mb-3">
                                <input type="password" name = "com_password" class="form-control" placeholder="Confirm Password" >
                                <?php if($confirm_passwordErr): ?> <small class="text-danger"><?=$confirm_passwordErr?></small><?php endif; ?>

                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" name="joinus" class="btn btn-primary">Join</button>
                        </div>

                    </form>    
                </div>
            </div>
        </div>

        <!-- bootstrap js -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>

<!-- Auto-reopen modal if error occurs -->


    <?php if($_SERVER['REQUEST_METHOD']=='POST' && ($firstnameErr || $lastnameErr || $emailErr || $passwordErr || $success || $error)):?>

        <script>
            var modal = new bootstrap.Modal(document.getElementById('joinusModal'));
            modal.show();
        </script>
    <?php endif; ?>

</body>

</html>