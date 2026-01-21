<?php
// require 'dbconnect.php';
 $category=array("Groccery","Finance","Clothes","Medical","Education","Insurance","Entertainment","Utilities","Others");
 $categoryvalues=array(
	"Groccery"=>0,
	"Finance"=>0,
	"Clothes"=>0,
	"Medical"=>0,
	"Education"=>0,
	"Insurance"=>0,
	"Entertainment"=>0,
	"Utilities"=>0,
	"Others"=>0
);

	
function getchart($info){


	global $conn,$category,$categoryvalues,$userid;
	$query;
	$year=date('Y');


	$todayDate = date("Y-m-d");

	for ($i=0; $i <count($category) ; $i++) { 
	$categoryval=$category[$i];

	// $query="select sum(Expense_Amount) from expense where Category ='$categoryval' and userid=1";
		switch($info){
			case "Today":
				$query="select sum(Expense_Amount) from expense where Category ='$categoryval' and userid=$userid and Expense_Date='$todayDate'";
				break;
			case "Yesterday":
				$query="select sum(Expense_Amount) from expense where Category ='$categoryval' and userid=$userid and 	Expense_Date = DATE_SUB('$todayDate' , INTERVAL 1 DAY)";
				break;
			case "7Days":
				$query="select sum(Expense_Amount) from expense where Category ='$categoryval' and userid=$userid and Expense_Date between DATE_SUB('$todayDate' , INTERVAL 7 DAY) and '$todayDate' ";
				break;
			case "Year":
				$query="select sum(Expense_Amount) from expense where Category ='$categoryval' and userid=$userid and Expense_Date like '%$year%'";
				break;
			case "Month":
				$query="select sum(Expense_Amount) from expense where Category ='$categoryval' and userid=$userid and Expense_Date between DATE_SUB('$todayDate' , INTERVAL 1 MONTH) and '$todayDate' ";
				break;
			default:
			$query="";
			

		}
		// echo $query;
		// echo "<br>";
		$result=$conn->query($query);
		if($result)
		{
			$row=$result->fetch_assoc();
			
			if($row['sum(Expense_Amount)']!=null )
				{
					$categoryvalues[$category[$i]]=$row['sum(Expense_Amount)'];
				}
			else{
			$categoryvalues[$category[$i]]=0;
				}
	
		}


	}
	// print_r($categoryvalues);


	$dataPoints = array(

	array("label"=>"Groccery", "y"=>$categoryvalues["Groccery"]),
	array("label"=> "Finance", "y"=>$categoryvalues['Finance']),
	array("label"=> "Clothes", "y"=> $categoryvalues['Clothes']),
	array("label"=> "Medical", "y"=> $categoryvalues['Medical']),
	array("label"=> "Education", "y"=>$categoryvalues['Education']),
	array("label"=> "Insurance", "y"=>$categoryvalues['Insurance']),
	array("label"=> "Entertainment", "y"=> $categoryvalues['Entertainment']),
	array("label"=> "Utilities", "y"=> $categoryvalues['Utilities']),
	array("label"=> "Others", "y"=>$categoryvalues['Others'])
	
	);
	return $dataPoints;
}
	
?>
