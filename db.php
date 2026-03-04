<?php
$serverName = "SUSMITHAGADDAM\\SQLEXPRESS";

$connectionOptions = array(
    "Database" => "InventoryDB",
    "Uid" => "",
    "PWD" => ""
);

$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}
?>