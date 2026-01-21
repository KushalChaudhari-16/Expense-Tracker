

<?php
require 'dbconnect.php';
require 'tracksession.php';

$column;
$colors=array("#f16dff","#6dfff8","#6dff92","#f9bf8a","#b68af9");
// print_r($_POST);
if($_SERVER['REQUEST_METHOD']=="POST" and isset($_POST["whichHistory"])){
    show($_POST['whichHistory']);
}
if($_SERVER['REQUEST_METHOD']=="POST" and isset($_POST["income"])){

    show($_POST['whichHistory']);
}


function show($table_name){

    global $conn,$column,$colors;
$query=getQueries($_POST["HistoryFilter"],$table_name);
// echo $query;
$result=$conn->query($query);
if($result->num_rows>0){
// print_r($result);
while($row=$result->fetch_assoc()){
    // print_r($row);
    
    echo '<div class="col-sm-3 col-12 card" style="background-color:'.$colors[rand(0,4)].';height:150px;">
    <div class="card-header h4">

    '.$row[$column."_name"].'
    </div>
    <div class="card-title">
        <small>'.$row[$column."_Description"].'
           </small>
    </div>
    <div class="expense-amount">
    
    </div>
    <small  class="category-name">'.$row["Category"].'</small>
    <div class="am_date-detail d-flex flex-column">
        <h3>'.$row[$column."_Amount"].'</h3>
        <p><i class="fa-solid fa-calendar-days"></i><small class="ml-1">'.$row[$column."_Date"].'</small></p>
    </div>
</div>';
}
}
else{
    echo '<div class="col-sm-3 col-12 card" style="background-color:'.$colors[rand(0,4)].';height:150px;">
   
    <div class="card-title">
     No '.$column.' History Yet..
    </div>
   
    </div>';
}
}
// echo $column;

function IncomeHistory()
{

}

function getQueries($W_history,$table){
    
    global $userid,$column;
    $column =ucwords($table);
    // echo $column;
    $query;
    switch($W_history) {
    
    case 'Income(A)':
        
        $query="select * from $table where userid=$userid order by ".$column."_Amount ";
        
        return $query;
        break;
    case 'Income(D)':
        $query="select * from $table where userid=$userid order by ".$column."_Amount desc ";
        return $query;
        break;
    case 'Date':
        $query="select * from $table where userid=$userid order by ".$column."_Date desc";
        return $query;
        break;
    case 'Category':
        $query="select * from $table where userid=$userid order by Category";
        return $query;
        break;

    default:
    $query="select * from $table where userid=$userid order by ".$column."_Date desc";
    return $query;
        break;
}


}

?>

</body>
</html>