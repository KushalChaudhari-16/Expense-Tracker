
<?php
require 'dbconnect.php';
require 'tracksession.php';

if($_SERVER['REQUEST_METHOD']=="POST" and isset($_POST["addexpense"])){
AddExpense();
}
if($_SERVER['REQUEST_METHOD']=="POST" and isset($_POST["addincome"])){
    AddIncome();
}




function AddExpense(){
    global $conn,$userid;
    $amount=(int)$_POST['expense_amount'];
$Addexpense = $conn->prepare("INSERT INTO expense (userid, Expense_name, Category, Expense_Amount, Expense_Description, Expense_Date,AddTime) VALUES (?, ?, ?, ?, ?, ?,?)");
$time=time();
$Addexpense->bind_param("ississi", $userid, $_POST['expense_name'], $_POST['expense_category'], $amount, $_POST['expense_description'], $_POST['expense_date'],$time);
    if($Addexpense->execute()){
        header('location:Expense.php');
    }
    else{
        header('location:Error.php');
    }
}




function AddIncome(){
    global $conn,$userid;
    $amount=(int)$_POST['income_amount'];
$Addincome = $conn->prepare("INSERT INTO income (userid, Income_name, Category, Income_Amount, Income_Description, Income_Date,AddTime) VALUES (?, ?, ?, ?, ?, ?,?)");
$time=time();
$Addincome->bind_param("ississi", $userid, $_POST['income_name'], $_POST['income_category'], $amount, $_POST['income_description'], $_POST['income_date'],$time);
    if($Addincome->execute()){
        header('location:income.php');
    }
    else{
        header('location:Error.php');
    }
}



?>