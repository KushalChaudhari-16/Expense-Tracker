</head>
        <meta charset="utf-8" />
        <meta content="width=device-width, initial-scale=1" name="viewport" />
       
        <title>Simple Sidebar - Start Bootstrap Template</title>
        <?php
        include 'allbootstrap.html';
        ?>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="assets/css/styles.css" rel="stylesheet" />
           <!-- Bootstrap core JS-->
           <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
           <!-- Core theme JS-->
           <script src="assets/js/ToggleAction.js"></script>
        <style>
          .logo{
            width: 100%;
    height: 70px;
          }
        
        </style>
    </head>
    <body>
        <div class="d-flex" id="wrapper">
            <!-- Sidebar-->
            <div class="border-end bg-white" id="sidebar-wrapper">
                <div class="sidebar-heading border-bottom bg-light"><img src="Images/Logo.jpg"  class="logo" alt="Expense Tracker"></div>
                <div class="list-group list-group-flush">
                    <a class="list-group-item list-group-item-action list-group-item-light p-3" href="Admin.php" style="<?php  echo ((basename($_SERVER['PHP_SELF']))=="Admin.php" )?  "background-color:aqua":"";?>"><i class="fas fa-tachometer-alt fa-fw me-3"></i><span>Dashboard</span></a>
                    <a class="list-group-item list-group-item-action list-group-item-light p-3" href="Expense.php"style="<?php  echo ((basename($_SERVER['PHP_SELF']))=="Expense.php" )?  "background-color:aqua":"";?>"> <i class="fa-solid fa-money-check me-3"></i><span>Expense</span></a>
                    <a class="list-group-item list-group-item-action list-group-item-light p-3" href="Income.php" style="<?php  echo ((basename($_SERVER['PHP_SELF']))=="Income.php" )?  "background-color:aqua":"";?>"><i
                      class="fa-solid fa-money-bill-1-wave me-3"></i><span>Income</span</a>
                    <a class="list-group-item list-group-item-action list-group-item-light p-3" href="Expense_History.php"style="<?php  echo ((basename($_SERVER['PHP_SELF']))=="Expense_History.php" )?  "background-color:aqua":"";?>"><i
                      class="fa-solid fa-receipt me-3"></i><span>Expense History</span></a>
                    <a class="list-group-item list-group-item-action list-group-item-light p-3" href="ExpenseStatistic.php" style="<?php  echo ((basename($_SERVER['PHP_SELF']))=="ExpenseStatistic.php" )?  "background-color:aqua":"";?>"><i
                      class="fa-solid fa-money-bill-1-wave me-3"></i><span>Statistic</span></a>
                    <a class="list-group-item list-group-item-action list-group-item-light p-3" href="LogOut.php"><i class="fa-solid fa-arrow-right-from-bracket me-3"></i>Logout<span></a>
                </div>
            </div>
            <!-- Page content wrapper-->
            <div id="page-content-wrapper" style="background-color:#e9fdff;">
                <!-- Top navigation-->
                <nav class="navbar navbar-expand-lg  togglebuttonbox navbar-light bg-light border-bottom">
                   
                        <div class="container-fluid">
                        <button class="btn btn-primary" id="sidebarToggle">Toggle Menu</button>
                     
                    </div>
                </nav>
                <!-- Page content-->
                <div class="container-fluid page-content "style="background-color:#e9fdff">
                <?php
              
               
               
                 ?>