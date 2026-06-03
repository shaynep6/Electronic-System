<?php
require('db_connect.php');
$result = $conn->query("SELECT * FROM incidents");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Incident List</title>
    <style>
        body { font-family: Arial; background:#f4f6f9; padding:40px; }
        table { border-collapse: collapse; width:100%; background:white; }
        th, td { padding:10px; border:1px solid #ddd; text-align:center; }
        th { background:#483d8b; color:white; }
        a { text-decoration:none; padding:6px 10px; border-radius:4px; color:white; }
        .edit { background:#cfb53b; }
        .delete { background:#f08080; }
    </style>
</head>
<body>

<h2>Incident Records</h2>

<table>
<tr>
    <th>ID</th>
    <th>Technician</th>
    <th>Type</th>
    <th>Description</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['incident_id']; ?></td>
    <td><?= $row['technician']; ?></td>
    <td><?= $row['incident_type']; ?></td>
    <td><?= $row['description']; ?></td>
    <td><?= $row['status']; ?></td>
    <td>
        <a class="edit" href="edit_incident.php?id=<?= $row['incident_id']; ?>">Edit</a>
        <a class="delete" href="delete_incident.php?id=<?= $row['incident_id']; ?>" 
           onclick="return confirm('Are you sure you want to delete this?')">
           Delete
        </a>
    </td>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>