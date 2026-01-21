<?php
// session_start();

require 'ChartsData.php';
$type;
if (isset($_SESSION["ChartType"])) {
    $type = $_SESSION["ChartType"];
    
}
 else {
    $type = "expense";
 
    
    // echo $_SESSION["ChartType"];
}

// print_r($_POST);
$column=ucwords($type);
$CategoryChart=getCategoryCMPChart();
echo "<br><br>";
// print_r($CategoryChart);

$amount_Array=getAmountChart();
$cmparr=get_EI_CMP_Chart();
// print_r($cmparr);
$BothData=getEI_Date_Chart();
?>


     
        <div class="row gap-2">

            <div class="amount chart col-8">

                <div id="chartContainer" style="height: 370px; width: 100%;"></div>
              
            </div>
            <div class="cmpchartbox col-2 p-4 ">

                <div id="cmpchart"></div>
               
            </div>

        </div>
<h2>Categories<h2>
        <div class ="row gap-2">
        <div class="Category-chart col-md-6 col-12">

<div id="categorychart" style="height: 370px; width: 100%;"></div>

</div>
<div class="amount chart col-md-4 col-12">
<div id="EAChart"></div>
</div>
        </div>

       
<!-- <body>   -->




<script>
window.onload = function() {
   
   var chart = new CanvasJS.Chart("chartContainer", {
       animationEnabled: true,
       theme:"dark",
    //    backgroundColor: "#ebddf9",
       backgroundColor: "#cafffd",
       title:{
           text: "Recent   <?php echo $type; ?>s",
       },
       axisY: {
           title: "Revenue (in INR)",
           includeZero: true,
           prefix: "Rs",
           suffix:  ""
       },
       data: [{
           type: "bar",
           yValueFormatString: "Rs ,###",
           indexLabel: "{y}", 
           indexLabelPlacement: "inside",
           indexLabelFontWeight: "bolder",
           indexLabelFontColor: "white",
           dataPoints: <?php echo json_encode($amount_Array, JSON_NUMERIC_CHECK); ?>
       }]
   });
   chart.render();
   Show_Category_chart();
showcmpchart();
showEAchart();

}
function showcmpchart(){
    var cmpchart1 = new CanvasJS.Chart("cmpchart", {
        width: 300, 
    height: 300,
            theme: "dark",
            animationEnabled: true,
            // backgroundColor: "#d0d4ff",
            backgroundColor: "#67eeff",
            title: {
                text: "Total Earn & Spend"
            },
            data: [{
                type: "doughnut",
                indexLabel: "{symbol} - {y}",
                yValueFormatString: "#,##0.0\"Rs\"",
                showInLegend: true,
                legendText: "{label} : {y}",
                dataPoints: <?php echo json_encode($cmparr, JSON_NUMERIC_CHECK); ?>
            }]
        });
        cmpchart1.render();
         

}
function Show_Category_chart(){
    var chart2 = new CanvasJS.Chart("categorychart", {
	animationEnabled: true,
    width: 600, 
    height: 300,
    // backgroundColor: "#ebddf9",
    backgroundColor: "#cafffd",
	theme: "dark",
	title:{
		text: "Category wise Total <?php echo $type; ?> "
	},
	axisY: {
		title: "Earn/Spend Amount "
	},
	data: [{
		type: "column",
		yValueFormatString: "#,##0.## Rs",
		dataPoints: <?php echo json_encode($CategoryChart, JSON_NUMERIC_CHECK); ?>
	}]
});
chart2.render();
}
function showEAchart(){
    var chart = new CanvasJS.Chart("EAChart", {
	animationEnabled: true,
	theme: "dark",
    // backgroundColor: "#ebddf9",
    backgroundColor: "#cafffd",
    width: 580, 
    height: 300,
	title:{
		text: "Average Amount Spent on Income and Expens per day.."
	},
	axisY:{
		includeZero: true
	},
	legend:{
		cursor: "pointer",
		verticalAlign: "center",
		horizontalAlign: "right",
		itemclick: toggleDataSeries
	},
	data: [{
		type: "column",
		name: "Expense",
		indexLabel: "{y}",
		yValueFormatString: "$#0.##",
		showInLegend: true,
		dataPoints: <?php echo json_encode($BothData["Expense"], JSON_NUMERIC_CHECK); ?>
	},{
		type: "column",
        name: "Income",
		indexLabel: "{y}",
		yValueFormatString: "$#0.##",
		showInLegend: true,
		dataPoints: <?php echo json_encode($BothData["Income"], JSON_NUMERIC_CHECK); ?>
	}]
});
chart.render();
 
function toggleDataSeries(e){
	if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
		e.dataSeries.visible = false;
	}
	else{
		e.dataSeries.visible = true;
	}
	chart.render();
}
}
   </script>
       <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
</body>