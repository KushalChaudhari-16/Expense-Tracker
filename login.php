<?php
 require 'dbconnect.php';
$newemail=false;
$logincheck=false;
$loginfailed=false;
if($_SERVER["REQUEST_METHOD"] =="POST" && isset($_POST['login'])){
 
 
    $emailid=$_POST["email"];
    $pass=$_POST["pass"];
  $check_query="select * from users where email='$emailid' and password='$pass'";
$result=$conn->query($check_query); 

if($result->num_rows==1){
$getdata=$result->fetch_assoc();
$logincheck=true;
session_start();
$_SESSION["E_T_name"]=$getdata['name'];
$_SESSION['E_T_email']=$getdata['email'];
$_SESSION["E_T_userlogged"]=true;



sleep(2);
header("Location:Admin.php");


}
else{
  $loginfailed=true;
}
}
 


?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
  </script>
    <?php include 'allbootstrap.html' ?>
</head>
<body>
    <?php include 'navbar.php' ?>
<section class="vh-100">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-5 text-black">

       

        <div class="d-flex align-items-center h-custom-2 px-5 ms-xl-4 mt-5 pt-5 pt-xl-0 mt-xl-n5">

          <form style="width: 23rem;" action="" method="post">

            <h3 class="fw-bold mb-3 pb-3 text-center" style="letter-spacing: 1px;">Log in</h3>

            <div class="form-outline mb-4">
            <label class="form-label" for="email">Email Id</label>
              <input type="text" id="email"  name="email" class="form-control form-control-lg" />
              
            </div>

            <div class="form-outline mb-4">
            <label class="form-label" for="password">Password</label>
              <input type="password" id="password" name="pass" class="form-control form-control-lg" />
           
            </div>

            <div class="pt-1 mb-4">
              <button class="btn btn-info btn-lg btn-block" type="submit" name="login">Login</button>
            </div>

            <p class="small mb-5 pb-lg-2"><a class="text-muted" href="#!">Forgot password?</a></p>
            <p>Don't have an account? <a href="Signup.php" class="link-info">Register here</a></p>

          </form>

        </div>

      </div>
      <div class="col-sm-7 px-0 d-none d-sm-block">
        <img src="images/backimg1.jpg"
          alt="Login image" class="w-100 vh-100" style="object-fit: contain; object-position: left;">
      </div>
    </div>
  </div>
</section>
<?php 
if($loginfailed)
{
  include 'errorbox.html';
}
?>
  <script>
    
 $(document).ready(
 
    function(){
        
        $("#closebut").click(function(){

            $('.modal').hide();
        })
        $("#closebut2").click(function(){
         
            $('.modal').hide();
        })

 
        });
   
</script>


</body>
</html>