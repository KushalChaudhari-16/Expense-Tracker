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
        .History {
            height: 100%;
            border-radius: 10px;

        }

        .select-btn {
            border: none;
            height: 40px;
            font-size: 18px;
            margin-right: 1vw;
            background-color: rgb(0, 255, 213);
            border-radius: 8px;
        }



        .selectable-btn {
            padding: 10px;
            margin: 5px;
            cursor: pointer;
        }

        .selected {
            background-color: #d810ee;

            color: #fff;

        }

        #filters {
            cursor: pointer;
        }

        .card {
            background-color: #d810ee;
            height: 150px;
            position: relative;
        }

        .category-name {
            position: absolute;
            bottom: 5px;
            margin: 0;

            background-color: orange;
            display: inline;
            border-radius: 3px;
            padding: 2px;
        }

        .am_date-detail {

            position: absolute;
            bottom: 5px;
            right: 2px;
        }

        .am_date-detail * {
            margin: 0;
        }

        .card-title {
            height: 40px;
            overflow: scroll;
        }

        .card-title::-webkit-scrollbar {
            display: none;
        }


        .card-title {
            -ms-overflow-style: none;
      
            scrollbar-width: none;

        }
    </style>
</head>

<body>
    <?php include 'sidebar.php'; ?>
    <div class="col-12 d-flex flex-wrap m-2 flex-column history ">
        <div class="History col-12 d-flex flex-column p-3 ">
            <div class="row">
                <div class="col-md-9 ">
                    <h1>History</h1>
                    <p>See your Expense and Income History here..</p>
                </div>
                <div class="col-md-3 ">

                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle" type="button" id="dropdownMenuButton"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fa-solid fa-filter"></i>Filter
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">

                            <div onclick="filter(1)" id="filters">Date</div>
                            <div class="dropdown-divider"></div>
                            <div onclick="filter(2)" id="filters">Income(A)</div>
                            <div class="dropdown-divider"></div>
                            <div onclick="filter(3)" id="filters">Income(D)</div>
                            <div class="dropdown-divider"></div>
                            <div onclick="filter(4)" id="filters">Category</div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="">
                <button class="select-btn" onclick="selectButton(1)">Expense</button>
                <button class="select-btn" onclick="selectButton(2)">Income</button>
            </div>

            <hr>
            <div class="d-flex gap-2 flex-wrap  " id="HistoryData">



             


            </div>

        </div>




    </div>

    <script>
        let Which = null;
        var xhr = new XMLHttpRequest();
        
        document.addEventListener("DOMContentLoaded", showdata);
        function showdata(category='Date') {

            xhr.open('POST', "AddHistory.php", "true");
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        
            let sendingdata;
            if (Which === null) {

            //    Creating data url for the first visible data  which is of the expense...
                sendingdata = "whichHistory=" + encodeURIComponent("expense") + "&HistoryFilter=" + encodeURIComponent(category);
                
            }
            else {
            //   Creating the data url according to user selection....
                sendingdata = "whichHistory=" + encodeURIComponent(Which) + "&HistoryFilter=" + encodeURIComponent(category);
            }



            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
// Storing the response to the div element
                    document.getElementById("HistoryData").innerHTML = xhr.responseText;

                }
            }
            //Requesting the data
            xhr.send(sendingdata);
        }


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
            if (button.innerHTML == 'Expense') {
                Which = "expense";
               // alert(Which);
                showdata();
            }
            else if (button.innerHTML == "Income") {
              
                Which = "income";

                // alert("The value of which"+Which);
                  showdata();
            }
        }
        let filterarr = ["", "Date", "Income(A)", "Income(D)", "Category"];

        function filter($val) {
            //alert(filterarr[$val]);
            showdata(filterarr[$val]);

        }
    </script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"
        integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.min.js"
        integrity="sha384-w1Q4orYjBQndcko6MimVbzY0tgp4pWB4lZ7lr30WKz0vr/aWKhXdBNmNb5D92v7s"
        crossorigin="anonymous"></script>
</body>

</html>