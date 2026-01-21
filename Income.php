<?php 
require 'dbconnect.php'; 
require 'tracksession.php';
?>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <link rel="stylesheet" href="css/bootstrap.min.css">

    <style>
        body * {
            margin: 0;
            padding: 0;
        }

        body {
            background: #8ef4ff;
        }

        .form-control {
            border: 1px solid rgb(232, 18, 125);

        }

        .form-group {
            padding: 5px;
        }

        .d-flex * {
            border-radius: 2%;

        }

        .recent-income {
            border-radius: 10px;
            border: 2px solid rgb(97 17 219);
            position:relative;

        }
        .inamount{
            position: absolute;
            right:10px;
            margin:5px;
            color:green;
            /* font-weight:bold; */
        }
        .icon-container *{
            height:40px;
            padding:5px;
            color:#ef04b3;
        }
        .boxes{
            background-color:#1ee8b240;

        }
        .text-des{
            text-overflow: ellipsis;
        }
        .card-text
        {
            height: 30px;
            overflow:scroll;
 
        }
        .card-text::-webkit-scrollbar {
            display: none;
        }

        /* Hide scrollbar for IE, Edge and Firefox */
        .card-text {
            -ms-overflow-style: none;
            /* IE and Edge */
            scrollbar-width: none;
            /* Firefox */
        }
    </style>

</head>

<body>
    <?php include "sidebar.php"; ?>
    <div class="container p-5 " style="border:none; border-bottom:2px solid purple">
        <h2 class="text-center">Total Income : <span class="Income-value"
                style="color: rgb(232, 18, 125);"><?php 
                
                echo getTotalIncome(1);  ?></span></h2>
    </div>
    <div class="d-flex gap-5 justify-content-center flex-wrap pt-3">
        <div class="card col-sm-4 col-12 p-4 p-sm-0  " style="background-color:#e2d6eb;">

            <form class="form-row" action="Add.php" method="post">
                <div class="form-group col-md-8">
                    <label for="inputEmail4">Income</label>
                    <input type="text" name="income_name" class="form-control" id="inputEmail4" placeholder="Email">
                </div>
                <div class="form-group col-md-8">
                    <label for="inputState">Category</label>
                    <select id="inputState" class="form-control" name="income_category">
                        <option selected>Choose...</option>
                        <option value="Salary">Salary</option>
                        <option value="Groccery">Groccery</option>
                        <option value="Finance">Finance</option>
                        <option value="Clothes">clothing</option>
                        <option value="Medical">Medical</option>
                        <option value="Insurance">Insurance</option>
                        <option value="Entertainment">Entertainment</option>
                        <option value="Utilities">utilities</option>
                        <option value="Others">Other</option>
                        

                    </select>
                </div>
                <div class="form-group col-md-8">
                    <label for="inputAddress">Amount</label>
                    <input type="text" class="form-control " id="inputAddress" placeholder="0000" name="income_amount">
                </div>
                <div class="form-group col-md-8">
                    <label for="inputAddress2">Income Date</label>
                    <input type="date" class="form-control" id="inputAddress2"  name="income_date" value="<?php echo $date ;?>">
                </div>

                <div class="form-group col-md-8">
                    <label for="inputCity">Description</label>
                    <textarea name="income_description" class="form-control" id="exdescription" cols="10" rows="5" value="" 
                        style="resize: none;"></textarea>
                </div>

                <div class="form-group col-md-8">
                    <button type="submit col-12" class="btn btn-primary" name="addincome"
                        style="background-color: rgb(232, 18, 125); width:100%;"><i class="fa-solid fa-square-plus"></i>
                        Add Income</button>
                </div>
            </form>
        </div>
        <div class="col-sm-6 col-12   d-flex flex-column  align-items-center boxes">
            <h2>Recent Incomes</h2>
            <?php
            $sql = "select * from income where userid=$userid ORDER by AddTime DESC LIMIT 4";
$result = $conn->query($sql);

// Check if the query was successful
if ($result) {
    if($result->num_rows>0)
    {
    // Fetching the Data
    while ($row = $result->fetch_assoc()) {
    
      
       echo '<div class="card  col-10 recent-income mt-2  ">
 
        <div class="card-header d-flex flex-row">
        <div class="icon-container" style="width:20%;">
            '.geticon($row['Category']).'
        </div>
        <div class="expense-data ">
            <h5 class="card-title">'.$row['Income_name'].'</h5>
            <p class="card-text text-des">'.$row['Income_Description'].'</p>
        </div>
        
        <h2 class="card-title inamount  ">+'.$row['Income_Amount'].'</h2>
       
        </div>
</div>';
        // Display the value
 
    }
    echo '<button type="button" class="btn btn-outline-success mt-2 mb-2 " style="position: relative;
    right: -13vw;" onclick="location.href=`Expense_History.php`" >More...</button>';
    }
    else{
        echo '<div class="card  col-11 recent mt-2  ">
 
    <div class="card-header d-flex flex-row">
   
    <div class="expense-data ">
   <h5 class="card-title">No Recent Income Yet</h5>
   
    </div>
   </div>
    </div>';
    }
    // Free the result set
    $result->free();
    
} 
else{
  header("location:error.php?error=$conn->error");
}
        ?> 
        </div>
    </div>
    </main>
</body>

</html>
