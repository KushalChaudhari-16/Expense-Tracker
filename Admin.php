<?php
 require 'dbconnect.php';
 require 'tracksession.php';

 require 'piechart.php';
 $yearlychart=getchart('Year');
 $SevenDayschart=getchart("7Days");
 $Todayschart=getchart("Today");
 $Yesterdaychart=getchart("Yesterday");
 $Monthlychart=getchart("Month");

?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Tracker</title>
    <!-- <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
     -->
     
     <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/Admin.css">
    
    <style>
   body *{
    background-color:transparent;
   }
        .detail-card{
            background-color: #fcc1ff;
        }
        .recent{
        border-radius: 10px;
            border: 2px solid rgb(97 17 219);
            position:relative;

        }
        .amount{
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
        .edit-symbol{
            height: 24px;
    width: 28px;
    color: #0a600d;
    margin-top: -8px;
        }
        .salary-box{
            background: transparent;
    border: none;
    border-bottom: 1px solid black;
    outline: none;
        }
      
        .text-des
        {
            height: 30px;
            overflow:scroll;
 
        }
        .text-des::-webkit-scrollbar {
            display: none;
        }


        .text-des {
            -ms-overflow-style: none;
            /* IE and Edge */
            scrollbar-width: none;
            /* Firefox */
        }
        .emptybox{
        position: absolute;
    z-index: 1;
    left: 20vw;
        }

    </style>
</head>
<body>

    <?php include "sidebar.php"; ?>
    <select name="graphmode" id="" onchange="RenderChart(this.value)" class="m-2">
        <option value="Monthly">Monthly</option>
        <option value="Today">today</option>
        <option value="Yesterday">Yesterday</option>
        <option value="Yearly">Yearly</option>
        <option value="Weekly">Weekly</option>
    </select>
    <div class="row  d-flex  ">
    <div class="col-md-7 col-12">
        <div class="card  col-12  d-flex justify-content-center" style="border: none;
    background: transparent; ">
<!--Empty chart display box -->
    <div class="emptybox"><p id="emptychart"></p></div>  

        <div id="chartContainer" style="height: 370px; width: 100%;"></div>


        </div>




        <div class="row d-flex justify-content-center col-12 pt-3  gap-5">
            <div class="card col-sm-4 col-10 detail-card" style="border: 2px solid rgba(126, 21, 126, 0.514); ">
                <div class="card-header ">
                    <h5 class="card-title">Total Income</h5>
                    <p class="card-text h2 text-success"><?php echo getTotalIncome($userid); ?></p>

                </div>
            </div>
            <div class="card col-sm-4 col-10  detail-card  " style="border: 2px solid rgba(126, 21, 126, 0.514); ">
                <div class="card-header ">
                    <h5 class="card-title">Total Expense</h5>
                   
                    <p class="card-text text-danger h2"><?php  echo '-'.getTotalExpense($userid); ?></p>

                </div>
            </div>
            <div class="card col-sm-4 col-10   detail-card " style="border: 2px solid rgba(126, 21, 126, 0.514); ">
                <div class="card-header ">
                    <h5 class="card-title">Total Remains</h5>
                    <p class="card-text ">
                        <?php  $remain=getTotalIncome($userid)-getTotalExpense($userid);
                        
                            if($remain>0){
                                echo "<span class='text-success h3'>$remain</span>";
                            }   
                            else{
                                echo "<span class='text-danger h3'>$remain</span>";
                            }                     
                        ?>

                    </p>

                </div>
            </div>
        </div>
    </div>

    <div class="col-md-5 col-12 d-flex flex-column ">

        <h1>Recent Transaction</h1>
        <?php
//Query for Displaying the Recents Transaction......
$query="select Expense_name as name, Expense_Description as description,Expense_Amount as Amount,'Expense' as Type ,AddTime,Category from expense as e where userid=$userid union select Income_name as name, Income_Description as description ,Income_Amount as Amount,'Income' as Type ,AddTime,Category from income as i where userid=$userid order by AddTime desc limit 4;";  

$result=$conn->query($query);
if($result)
{
  if($result->num_rows>0)
  {
     while($row=$result->fetch_assoc())
    {   $resultamount;
        if ($row['Type']=='Expense') {

            $resultamount='<h2 class="card-title amount text-danger">-'.$row['Amount'].'</h2>';
           
           
        }
        else{
            
            $resultamount='<h2 class="card-title amount text-success">+'.$row['Amount'].'</h2>';
        }
        echo '<div class="card  col-11 recent mt-2  ">
 
        <div class="card-header d-flex flex-row">
        <div class="icon-container" style="width:20%;">
        '.geticon($row['Category']).'
        </div>
        <div class="expense-data ">
       <h5 class="card-title">'.$row['name'].'</h5>
        <p class="card-text text-des">'.$row['description'].'</p>
        </div>
        '.$resultamount.'
      

       </div>
        </div>';
    }
  }
  else{
    echo '<div class="card  col-11 recent mt-2  ">
 
    <div class="card-header d-flex flex-row">
   
    <div class="expense-data ">
   <h5 class="card-title">No Recent Data Yet</h5>
   
    </div>
   </div>
    </div>';
  
  }

}



?>

    
 </div>
         


    </div>
</div>
</div>
            </div>
        </div>
     
    </body>
</html>

<?php   $conn->close();  ?>

<script>
  var chart;
		window.onload = function () {
//Pie chart object Creation....
			 chart = new CanvasJS.Chart("chartContainer", {
                backgroundColor:"#ecfffe",
				animationEnabled: true,
				exportEnabled: true,
				title: {
					text: "Average Expense Per Day  in Rupees"
				},
				subtitles: [{
					
				}],
				data: [{
					type: "pie",   //column
 					showInLegend: "true",   
					legendText: "{label}",
					indexLabelFontSize: 16,
					indexLabel: "{label} - #percent%", //remove if using column
					yValueFormatString: "Rs #,##0",
					dataPoints: <?php echo json_encode($Monthlychart, JSON_NUMERIC_CHECK); ?>
	}]
});

checkempty( <?php echo json_encode($Monthlychart, JSON_NUMERIC_CHECK); ?>);
	chart.render();
    
 
}
function salaryEnabled() {

    var select_Box=document.getElementById("salaryBox");
    select_Box.disabled=!select_Box.disabled;

}

	
function RenderChart(W_chart){
   //Rendering rthe Chart data as per user selection
        switch (W_chart) {
            case "Monthly":
                //checking empty..
                checkempty(<?php echo json_encode($Monthlychart, JSON_NUMERIC_CHECK); ?>);
                chart.options.animationEnabled = true;
                chart.options.data[0].dataPoints=<?php echo json_encode($Monthlychart, JSON_NUMERIC_CHECK); ?>;
                chart.options.title.text="Your Monthly Expense";
               
                chart.render();
            
                break;
            case "Today":
              checkempty(<?php echo json_encode($Todayschart, JSON_NUMERIC_CHECK); ?>);
                    chart.options.animationEnabled = true;
                chart.options.data[0].dataPoints=<?php echo json_encode($Todayschart, JSON_NUMERIC_CHECK); ?>;
                chart.options.title.text="Your Today Expense";
  
                chart.render();
               
                break;
            case "Weekly":
                checkempty(<?php echo json_encode($SevenDayschart, JSON_NUMERIC_CHECK); ?>);
                chart.options.animationEnabled = true;
                chart.options.data[0].dataPoints=<?php echo json_encode($SevenDayschart, JSON_NUMERIC_CHECK); ?>;
                chart.options.title.text="Your Weekly Expense";
                chart.render();
                break;
            case "Yesterday":
               
                checkempty(<?php echo json_encode($Yesterdaychart, JSON_NUMERIC_CHECK); ?>);
                chart.options.animationEnabled = true;
                chart.options.data[0].dataPoints=<?php echo json_encode($Yesterdaychart, JSON_NUMERIC_CHECK); ?>;
                chart.options.title.text="Your Yesterday's Expense";
                chart.render(); 
             
            

       
                break;
            case "Yearly":
                checkempty(<?php echo json_encode($yearlychart, JSON_NUMERIC_CHECK); ?>);
                chart.options.animationEnabled = true;
                chart.options.data[0].dataPoints=<?php echo json_encode($yearlychart, JSON_NUMERIC_CHECK); ?>;
                chart.options.title.text="Your Yearly  Expense";
                chart.render();
                break;
            default:
                break;
        }
    }
    function checkempty( dataArray){
        allZero = dataArray.every(item => item.y === 0)
        if(allZero){
            document.getElementById("emptychart").innerHTML = "No data to display.";
        }
        else{
            document.getElementById("emptychart").innerHTML = ""; 
        }
      
    }


</script>
<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
</body>
</html>