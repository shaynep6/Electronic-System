<?php
require('db_connect.php');

$id = $_GET['id'];

if(isset($_POST['update'])){

    $technician = $_POST['technician'];
    $incident_type = $_POST['incident_type'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    $sql = "UPDATE incidents SET 
            technician='$technician',
            incident_type='$incident_type',
            description='$description',
            status='$status'
            WHERE incident_id='$id'";

    $conn->query($sql);

    header("Location: view_incidents.php");
}

$result = $conn->query("SELECT * FROM incidents WHERE incident_id='$id'");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Incident</title>
    <style>
        body {
            font-family: Arial;
            background:#f4f6f9;
            margin:0;
            padding:0;
        }

        .container {
            width:400px;
            margin:60px auto;
            background:white;
            padding:30px;
            border-radius:8px;
            box-shadow:0 4px 12px rgba(0,0,0,0.1);
        }

        h2 {
            text-align:center;
            margin-bottom:20px;
        }

        label {
            font-weight:bold;
            display:block;
            margin-top:10px;
        }

        input, textarea {
            width:100%;
            padding:8px;
            margin-top:5px;
            border:1px solid #ccc;
            border-radius:4px;
        }

        textarea {
            resize:none;
        }

        button {
            margin-top:15px;
            width:100%;
            padding:10px;
            background:#007bff;
            border:none;
            color:white;
            border-radius:4px;
            cursor:pointer;
        }

        button:hover {
            background:#0056b3;
        }

        .back {
            display:block;
            text-align:center;
            margin-top:15px;
            text-decoration:none;
            color:#007bff;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Incident</h2>

    <form method="POST">

        <label>Technician</label>
        <input type="text" name="technician" value="<?= $row['technician']; ?>">

        <label>Incident Type</label>
        <input type="text" name="incident_type" value="<?= $row['incident_type']; ?>">

        <label>Description</label>
        <textarea name="description"><?= $row['description']; ?></textarea>

        <label>Status</label>
        <input type="text" name="status" value="<?= $row['status']; ?>">

        <button type="submit" name="update">Update</button>

    </form>

    <a class="back" href="view_incidents.php">← Back to List</a>

</div>

</body>
</html>