<?php 
require 'dbconnect.php';
require 'tracksession.php';

?>
<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <style>
        .select-btn {
            border: none;
            height: 40px;
            font-size: 18px;
            margin-right: 1vw;
            background-color: rgb(0, 255, 213);
            border-radius: 8px;
        }

        /* Add your styles here if needed */

        .selectable-btn {
            padding: 10px;
            margin: 5px;
            cursor: pointer;
        }

        .selected {
            background-color: #d810ee;
            /* Change this to your desired selected state */
            color: #fff;
            /* Change this to your desired text color for selected state */
        }

        body {
            height: 100%;
        }

        .box {
            /* height: 100vh; */
            border-radius: 10px;
            /* overflow:scroll; */
        }

        #cmpchart {
            height: 320px;
            width: 320px;
            /* background: #d0d4ff; */
            background: #67eeff;
            border-radius: 15px;

        }

        .canvasjs-chart-canvas {
            border-radius: 10px;
            width: 100%;
        }
    </style>
</head>

<body>
    <?php include 'sidebar.php';?>
    <div class="col-12 d-flex flex-wrap m-2 flex-column box pt-2 px-2" id="box">
        <div class="py-2">
        <h1 >Statistics</h1>
        <small>Following are the Visual Chartwise Representations of your Expense and Income</small>    
        </div>
       
        
        <div class="row  px-2">
            <div class="col-1">
                <form action="setcharttype.php" method="post">
                    <input type="submit" value="Expense" name="Expense" class="select-btn">

                </form>
            </div>
            <div class="col-1">
                <form action="setcharttype.php" method="post">
                    <input type="submit" value="Income" name="Income" class="select-btn">

                </form>
            </div>
        </div>
        <div class="col-12 d-flex flex-wrap  flex-column box pt-2 ">
         
         <hr>
        <?php  include "statisticsCharts.php" ?>

    </div>
    <script>

        let selectedButton = null;
        function selectButton(buttonNumber) {

            // Deselect the currently selected button, if any
            if (selectedButton !== null) {
                selectedButton.classList.remove('selected');
            }

            // Select the clicked button
            const button = document.querySelector(`.select-btn:nth-child(${buttonNumber})`);
            button.classList.add('selected');
            selectedButton = button;
        }
    </script>
    <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>   <!-- Essential to include at the time of display canvas charts -->

</body>

</html>