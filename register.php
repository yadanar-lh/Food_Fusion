<?php
require_once "db.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<body>
     <div class="contain mt-5 text-center">
        <h2>Join Our Community</h2>
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#joinusModal">
            Join Us
        </button>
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


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>

</html>