<?php
require 'dbconnect.php';
$login=false;
$error=false;
$success=false;
$failed=false;

//check wheather the request is in post or not and second check wheather the user click the submit present  in post
if($_SERVER['REQUEST_METHOD']==="POST" && isset($_POST['username'])){
  

$login=true;
$username=$_POST['username'];
$password=$_POST["pass"];
$email=$_POST['email'];
$insertdata="insert into users(name,password,email) values ('$username','$password','$email')";
$result =$conn->query($insertdata);
if($result){
$checksuccess=true;
sleep(5);
header("Location:login.php");
}
else{
  
  echo "Faild to Registerd ";
  $failed=true;
  header("Location:Error.php?error=".$conn->error."");
  
}
}

?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/fontawesome.min.css" integrity="sha512-d0olNN35C6VLiulAobxYHZiXJmq+vl+BGIgAxQtD5+kqudro/xNMvv2yIHAciGHpExsIbKX3iLg+0B6d0k4+ZA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/fontawesome.min.js" integrity="sha512-C8qHv0HOaf4yoA7ISuuCTrsPX8qjolYTZyoFRKNA9dFKnxgzIHnYTOJhXQIt6zwpIFzCrRzUBuVgtC4e5K1nhA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/solid.min.css" integrity="sha512-pZlKGs7nEqF4zoG0egeK167l6yovsuL8ap30d07kA5AJUq+WysFlQ02DLXAmN3n0+H3JVz5ni8SJZnrOaYXWBA==" crossorigin="anonymous" referrerpolicy="no-referrer" />   
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
         .modal {
            text-align: center;
            padding: 0 !important;
        }

        .modal:before {
            content: '';
            display: inline-block;
            height: 100%;
            vertical-align: middle;
            margin-right: -4px; /* Adjusts for spacing */
        }

        .modal-dialog {
            display: inline-block;
            text-align: left;
            vertical-align: middle;
        }
      </style>
</head>
<body>
        <?php include 'navbar.php' ?>
        <section class="vh-100">
  <div class="container-fluid">
    <div class="row">
    <div class="col-sm-7 px-0 d-none d-sm-block">
        <img src="images/backimg2.jpg"
          alt="Login image" class="w-100 vh-100" style="object-fit: contain; object-position: left;">
      </div>
      <div class="col-sm-5 text-black d-flex flex-column">

        <div class="d-flex  align-items-center h-custom-2 px-5 ms-xl-4 mt-5 pt-5 pt-xl-0 mt-xl-n5">
            <h3 class="fw-bold mb-3 pb-3 text-center" style="letter-spacing: 1px;">Sign Up</h3>
        </div>
     <form class="mx-1 mx-md-4" action="" method="post"> 

<div class="d-flex flex-row align-items-center mb-2">
  
  <div class="form-outline flex-fill mb-0">
  <i class="fas fa-user fa-lg fa-fw"></i><label class="form-label" for="username">Your Name</label>
    <input type="text" id="username" class="form-control"  name="username"/>
    
  </div>
</div>

<div class="d-flex flex-row align-items-center mb-2">
  
  <div class="form-outline flex-fill mb-0">
  <i class="fas fa-envelope fa-lg fa-fw"></i>
  <label class="form-label" for="email">Your Email</label>
    <input type="email" id="email" class="form-control "name ="email" />
    
  </div>
</div>

<div class="d-flex flex-row align-items-center mb-2">

  <div class="form-outline flex-fill mb-2">
  <i class="fas fa-lock fa-lg fa-fw"></i>
  <label class="form-label" for="password">Password</label>
    <input type="password" id="password" class="form-control" name="pass" />

  </div>
</div>

<div class="d-flex flex-row align-items-center">

  <div class="form-outline flex-fill mb-2">
  <i class="fas fa-key fa-lg fa-fw"></i>
  <label class="form-label" for="password2">Repeat your password</label>
    <input type="password" id="password2" class="form-control" name="pass2" />
 
  </div>
</div>

<div class="form-check d-flex justify-content-center mb-5">
  <input class="form-check-input me-2" type="checkbox" value="" id="aggreement" required />
  <label class="form-check-label" for="form2Example3">
    I agree all statements in <a href="#!">Terms of service</a>
  </label>
</div>

<div class="d-flex justify-content-center mx-4 mb-3 mb-lg-4">
  <button type="submit" name="register"class="btn btn-primary btn-lg">Register</button>
</div>

</form>
        </div>

      </div>
     
    </div>
  </div>
</section>   

<?php 

if($login){
  echo '<div class="modal d-flex justify-content-center align-items-center" id="loader">
  <div class="spinner-border" role="status" id="spinner">
    <span class="visually-hidden" >Loading...</span>
  </div>
  
  </div>
';


}


else if($error) {
    echo "you are not registered!!";
}
?>



<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

  </script>
</body>
</html>