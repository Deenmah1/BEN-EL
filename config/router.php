<?php
require 'db.php';

$REQUEST_URI = $_SERVER['REQUEST_URI'];
$QUERY_STRING = $_SERVER['QUERY_STRING'];
$route = str_replace("?$QUERY_STRING", "", str_replace("/" . explode('/', $REQUEST_URI)[1] . "/", '', $REQUEST_URI));

$query = $conn->query("SELECT * FROM `pages` WHERE `route` = '$route'");
$result = $query->fetch_object();

if ($result) {
    include_once "../{$result->action}.php";
} else {
    if ($route === '') {
        include_once '../index.php';
    } else {
        include_once '../404.php';
    }
}
exit();
?>