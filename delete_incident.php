<?php
require('db_connect.php');

$id = $_GET['id'];

$conn->query("DELETE FROM incidents WHERE incident_id='$id'");

header("Location: view_incidents.php");
?>