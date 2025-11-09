<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Schools CRUD</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #f2f2f2; }
        .btn { background: #007BFF; color: white; padding: 5px 8px; border-radius: 4px; text-decoration: none; }
        .btn-delete { background: red; }
    </style>
</head>
<body>

<h2>Schools Database (CRUD)</h2>
<a href="add.php" class="btn">+ Add New School</a>
<br><br>

<table>
    <tr>
        <th>ID</th>
        <th>Board Name</th>
        <th>School Name</th>
        <th>City</th>
        <th>Province</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Actions</th>
    </tr>

    <?php
    $result = $conn->query("SELECT * FROM schools");
    while ($row = $result->fetch_assoc()):
    ?>
    <tr>
        <td><?= $row['id']; ?></td>
        <td><?= htmlspecialchars($row['Board Name']); ?></td>
        <td><?= htmlspecialchars($row['School Name']); ?></td>
        <td><?= htmlspecialchars($row['City']); ?></td>
        <td><?= htmlspecialchars($row['Province']); ?></td>
        <td><?= htmlspecialchars($row['Email']); ?></td>
        <td><?= htmlspecialchars($row['Phone']); ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id']; ?>" class="btn">Edit</a>
            <a href="delete.php?id=<?= $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Delete this record?');">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
