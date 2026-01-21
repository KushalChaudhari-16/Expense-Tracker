<?php 
require 'dbconnect.php';
require 'tracksession.php';


  ?>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Tracker</title>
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

        .recent-expense {
            border-radius: 10px;
            border: 2px solid rgb(97 17 219);
            position:relative;

        }
        .examount{
            position: absolute;
            right:10px;
            margin:5px;
            color:red;
            /* font-weight:bold; */
        }
        .icon-container *{
            height:40px;
            padding:5px;
        }
        .boxes{
            background-color:#cbdafb;

        }
    </style>

</head>

<body>

    <?php include "sidebar.php"; ?>
    <div class="container p-5 " style="border:none; border-bottom:2px solid purple">
        <h2 class="text-center">Total Expense : <span class="Expense-value "
                style="color: rgb(232, 18, 125);"><?php  echo "-".getTotalExpense(1);  ?></span></h2>
    </div>
    <div class="d-flex gap-5 justify-content-center pt-3">
        <div class="card col-sm-4 col-12 p-4 p-sm-0   " style="background-color:#74f7e7">

            <form class="form-row" action="Add.php" method="post">
                <div class="form-group col-md-8">
                    <label for="inputEmail4">Expense</label>
                    <input type="text" name="expense_name" class="form-control" id="inputEmail4" placeholder="Email">
                </div>
                <div class="form-group col-md-8">
                    <label for="inputState">Category</label>
                    <select id="inputState" class="form-control" name="expense_category">
                        <option selected>Choose...</option>
                        <option value="Groccery">Groccery</option>
                        <option value="Finance">Finance</option>
                        <option value="Clothes">clothing</option>
                        <option value="Medical">Medical</option>
                        <option value="Education">Education</option>
                        <option value="Insurance">Insurance</option>
                        <option value="Entertainment">Entertainment</option>
                        <option value="Utilities">utilities</option>
                        <option value="Others">Other</option>
                        

                    </select>
                </div>
                <div class="form-group col-md-8">
                    <label for="inputAddress">Amount</label>
                    <input type="text" class="form-control " id="inputAddress" placeholder="0000" name="expense_amount">
                </div>
                <div class="form-group col-md-8">
                    <label for="inputAddress2">Expense Date</label>
                    <input type="date" class="form-control" id="inputAddress2"  name="expense_date" value="<?php echo $date ;?>">
                </div>

                <div class="form-group col-md-8">
                    <label for="inputCity">Description</label>
                    <textarea name="expense_description" class="form-control" id="exdescription" cols="10" rows="5" value="" 
                        style="resize: none;"></textarea>
                </div>

                <div class="form-group col-md-8">
                    <button type="submit col-12" class="btn btn-primary" name="addexpense"
                        style="background-color: rgb(232, 18, 125); width:100%;"><i class="fa-solid fa-square-plus"></i>
                        Add Expense</button>
                </div>
            </form>
        </div>
        <div class="col-sm-6 col-12   d-flex flex-column  align-items-center boxes">
            <h2>Recent Expenses</h2>
           <?php
            $sql = "select * from expense where userid=$userid ORDER by AddTime DESC LIMIT 4";
$result = $conn->query($sql);

// Check if the query was successful
if ($result) {
    if($result->num_rows>0){

    
    // Fetch each row from the result set
    while ($row = $result->fetch_assoc()) {
    
      
       echo '<div class="card  col-10 recent-expense mt-2  ">
 
        <div class="card-header d-flex flex-row">
        <div class="icon-container" style="width:20%;">
            '.geticon($row['Category']).'
        </div>
        <div class="expense-data ">
            <h5 class="card-title">'.$row['Expense_name'].'</h5>
            <p class="card-text">'.$row['Expense_Description'].'</p>
        </div>
        
        <h2 class="card-title examount  ">-'.$row['Expense_Amount'].'</h2>
       
        </div>
</div>';
        // Display the value
 
    }
echo '<button type="button" class="btn btn-outline-success mt-2 mb-2 " style="position: relative;
    right: -13vw;" onclick="location.href=`Expense_History.php`" >More...</button>';
    // Free the result set
    $result->free();
}
else{

    //if Data not present 
    echo '<div class="card  col-11 recent mt-2  ">
 
    <div class="card-header d-flex flex-row">
   
    <div class="expense-data ">
   <h5 class="card-title">No Recent Expense Yet</h5>
   
    </div>
   </div>
    </div>';
}
} 
?>

        </div>
    </div>
    </main>
</body>

</html>
