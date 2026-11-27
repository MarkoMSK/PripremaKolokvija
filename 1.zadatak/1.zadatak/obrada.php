<?php

$id = $_GET["id"];
echo "<br>";
$reform_x = sin($id);
echo round($reform_x*1001);
echo ", ";
$reform_y = cos($id)*cos($id);
echo round($reform_y*1000);


?>