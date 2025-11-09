<?php include 'db.php'; ?>

<?php
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM schools WHERE id=$id");
$row = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    $conn->query("UPDATE schools 
                  SET name='$name', address='$address', city='$city', phone='$phone', email='$email'
                  WHERE id=$id");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit School</title>
</head>
<body>
<h2>Edit School</h2>
<form method="POST">
    <label>Name:</label><br><input type="text" name="name" value="<?= $row['name'] ?>"><br><br>
    <label>Address:</label><br><input type="text" name="address" value="<?= $row['address'] ?>"><br><br>
    <label>City:</label><br><input type="text" name="city" value="<?= $row['city'] ?>"><br><br>
    <label>Phone:</label><br><input type="text" name="phone" value="<?= $row['phone'] ?>"><br><br>
    <label>Email:</label><br><input type="email" name="email" value="<?= $row['email'] ?>"><br><br>
    <input type="submit" value="Update">
</form>
</body>
</html>
