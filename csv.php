<?php
include "db.php";
header("Content-type:text/csv");
header("Content-Dislocation:attachment;filename=php.csv");
$Output=fopen("php://output",'w');
fputcsv($Output, array("name,email,id"));
$result=$conn->query("select * from menu");
while($row=$result->fetch_assoc()){
    fputcsv($Output,$row);
}
?>