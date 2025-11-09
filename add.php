<?php include 'db.php'; ?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    $sql = "INSERT INTO schools (name, address, city, phone, email)
            VALUES ('$name', '$address', '$city', '$phone', '$email')";
    $conn->query($sql);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add School</title>
</head>
<body>
<h2>Add New School</h2>
<form method="POST">
    <label>Name:</label><br><input type="text" name="name" required><br><br>
    <label>Address:</label><br><input type="text" name="address"><br><br>
    <label>City:</label><br><input type="text" name="city"><br><br>
    <label>Phone:</label><br><input type="text" name="phone"><br><br>
    <label>Email:</label><br><input type="email" name="email"><br><br>
    <input type="submit" value="Save">
</form>
</body>
</html>
