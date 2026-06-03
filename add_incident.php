<?php
require('db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $incident_id = $_POST['incident_id'];
    $technician = $_POST['technician'];
    $incident_type = $_POST['incident_type'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    $sql = "INSERT INTO incidents (incident_id, technician, incident_type, description, status)
            VALUES ('$incident_id', '$technician', '$incident_type', '$description', '$status')";

    if ($conn->query($sql) === TRUE) {
        echo "Incident saved successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>