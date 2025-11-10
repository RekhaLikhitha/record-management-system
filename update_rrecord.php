<?php
include 'database.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM records WHERE id=$id");
$row = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $department = $_POST['department'];

    $sql = "UPDATE records SET name='$name', email='$email', department='$department' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "Record updated successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>

<form method="POST">
    <h2>Update Record</h2>
    Name: <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br><br>
    Email: <input type="email" name="email" value="<?php echo $row['email']; ?>" required><br><br>
    Department: <input type="text" name="department" value="<?php echo $row['department']; ?>" required><br><br>
    <input type="submit" value="Update">
</form>
