<?php
session_start();

 if($_SERVER["REQUEST_METHOD"] == "POST" and isset($_POST["Expense"]))
 {

 $_SESSION["ChartType"]="expense";
 header('location:ExpenseStatistic.php');

 }
 if($_SERVER["REQUEST_METHOD"] == "POST" and isset($_POST["Income"]))
 {

 $_SESSION["ChartType"]="income";

 header('location:ExpenseStatistic.php');

 }

?>