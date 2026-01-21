
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css"> 
    <style>
   
        
        .background-image {
            background: url('images/backimg3.jpg') left/contain no-repeat;
           
            height:100vh; /* Set a fixed height or adjust as needed */
            position: relative;
            display: flex;
            align-items: center;
            flex-wrap: wrap-reverse;
            justify-content: center;
            color: black; /* Text color */
            text-align: center;
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(3, 196, 241,0.4); /* Adjust the alpha value for the desired darkness */
        }
       .title{
        color:black;
       }
       .start{
 font-size: 30px !important;
 width: 280px;
 border-radius: 20px;
 height: 60px;
       }
       .start:hover {
        background-color:rgb(244, 69, 244) !important;
        box-shadow: 1px 1px 10px 5px cyan;
        

       }
       .start:hover a{
        color: white !important;
       }
    </style>
</head>
<body>
<?php include 'navbar.php';?> 
    
<div class="container-fluid">
        <div class="background-image ">
      
            <div class="col-md-6 col-12">

                <p>
                </p>
                <button class="btn btn-info  m-2 start"><a href="login.php">Get Started</a></button>
            </div>
            <div class="col-md-6 col-12">
                <h1 class="title">Expense Tracker</h1>
                <h4>"Empower Your Finances, Track Every Expense."</h4>
               <p> Welcome to Expense Tracker – your go-to solution for seamless financial management. Experience the simplicity of tracking expenses, managing income, and gaining valuable insights into your financial habits. With a user-friendly interface and robust security features, Expense Tracker empowers you to take control of your finances, making every step of your financial journey effortless and efficient. Set budgets, analyze spending patterns, and achieve your financial goals with ease. Your financial wellness starts here – with Expense Tracker, managing your money has never been more intuitive and secure.
            </p>
            </div>

        </div>
    </div>
 

<body>

   






</html>
