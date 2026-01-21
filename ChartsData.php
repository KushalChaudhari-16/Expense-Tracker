<?php
$incomedata = array();
$Expensedata = array();
$Categories = array("Groccery", "Finance", "Clothes", "Medical", "Entertainment", "Utilities", "Others", "Insurance", "Education");
// $column=ucwords($type);
function getAmountChart()
{
    global $column, $conn, $type, $userid;

    $query = "select  sum(" . $column . "_Amount) as TotalAmount ," . $column . "_Date as Date from $type where " . $column . "_Date >=CURDATE() - INTERVAL 15 DAY and userid=$userid GROUP BY " . $column . "_Date order by " . $column . "_Date desc limit 7 ";
    $amount_Array = array();
// echo $query;
    $result = $conn->query($query);
    while ($row = $result->fetch_assoc()) {
        array_push($amount_Array, array("label" => '' . $row["Date"], "y" => $row["TotalAmount"]));

    }
// print_r($amount_Array);
    return $amount_Array;

}
function getEiCmpChart()
{
    global $conn, $type, $column, $userid;
    $query = "select (select sum(Expense_Amount)from expense where userid=$userid) as Total_E_Amount ,(select sum(Income_Amount)from income where userid=$userid) as Total_I_Amount ";
    $resultarr = array();
    if ($result = $conn->query($query)) {
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            array_push($resultarr, array("label" => "Income", "y" => $row['Total_I_Amount']));
            array_push($resultarr, array("label" => "Expense", "y" => $row['Total_E_Amount']));

        }

        return $resultarr;
    }
}

function getCategoryCMPChart()
{
    global $conn, $Categories, $column, $type, $userid;
    $catarr;
    $resultarr = array();
    if ($type == "expense") {
        $catarr = $Categories;
    } elseif ($type == "income") {
        $catarr = $Categories;
        array_push($catarr, "Salary");
    }
    for ($i = 0; $i < count($catarr); $i++) {
        $query = "select sum(" . $column . "_Amount) as TotalCategoryAmount from $type where Category='" . $catarr[$i] . "' and userid=$userid";
        // echo $query;
        if ($result = $conn->query($query)) {
            $row = $result->fetch_assoc();
            if ($row["TotalCategoryAmount"] != null) {
                array_push($resultarr, array("label" => $catarr[$i], "y" => $row["TotalCategoryAmount"]));
            } else {
                array_push($resultarr, array("label" => $catarr[$i], "y" => 0));
            }
        }
    }
    // print_r($resultarr);
    return $resultarr;

}

function geteiDateChart()
{
    global $conn, $Categories, $column, $type, $userid;
    $query = "SELECT
    e.Date,
    COALESCE(SUM(e.Amount), 0) AS Expense_Amount,
    COALESCE(SUM(i.Amount), 0) AS Income_Amount
FROM (
    SELECT Expense_Date AS Date, SUM(Expense_Amount) AS Amount
    FROM expense
    where userid=$userid
    GROUP BY Expense_Date
) e
LEFT JOIN (
    SELECT Income_Date AS Date, SUM(Income_Amount) AS Amount
    FROM income
    where userid=$userid
    GROUP BY Income_Date
) i ON e.Date = i.Date
GROUP BY e.Date
ORDER BY e.Date DESC limit 7";
    $data = array("Income" => array(), "Expense" => array());
    if ($result = $conn->query($query)) {
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                array_push($data['Expense'], array("label" => $row['Date'], "y" => $row["Expense_Amount"]));
                array_push($data['Income'], array("label" => $row['Date'], "y" => $row["Income_Amount"]));

            }
        }
    }
// print_r($data);
    return $data;
}
