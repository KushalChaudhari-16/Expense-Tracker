<?php


$conn=mysqli_connect("localhost","root","","expense_tracker");
if(!$conn){
    $error="Error.php?error=$conn->error";
   header('location:'.$error.'');
}
$choice="expense";

function geticon($category){
    global $conn;
    // echo $category;
    $iconquery="select category_icon from category where category_name='$category'";
    $result=$conn->query($iconquery);
    $row=$result->fetch_assoc();
    return $row['category_icon'];



}
function getTotalExpense($userid){
    global $conn;
    $query="SELECT sum(Expense_Amount) from expense where userid=$userid";
    $result=$conn->query($query);
    $row=$result->fetch_assoc();
if($row['sum(Expense_Amount)']!=null){
    return $row['sum(Expense_Amount)'];
}
else{
    return 0;
}
   
}


function getTotalIncome($userid){
    global $conn;
    $query="SELECT sum(Income_Amount) from income where userid=$userid";
    $result=$conn->query($query);
    $row=$result->fetch_assoc();
    if($row['sum(Income_Amount)']!=null){
        return $row['sum(Income_Amount)'];
    }
    else{
        
    return 0;
    }
}

function getSalary(){
    global $conn;
    $userid=1;
    $query = "SELECT salary from users where userid =$userid";
    if($result=$conn->query($query)){
        if($row=$result->fetch_assoc()){
            return $row['salary'];
        }
        
    }
    else{
        return 0;
    }


}

?>