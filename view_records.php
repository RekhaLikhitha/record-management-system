<?php
include 'database.php';

echo "<h2>All Records</h2>";
$result = $conn->query("SELECT * FROM records");

if ($result->num_rows > 0) {
    echo "<table border='1'><tr><th>ID</th><th>Name</th><th>Email</th><th>Department</th><th>Action</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row["id"]."</td>
                <td>".$row["name"]."</td>
                <td>".$row["email"]."</td>
                <td>".$row["department"]."</td>
                <td>
                    <a href='update_record.php?id=".$row["id"]."'>Edit</a> |
                    <a href='delete_record.php?id=".$row["id"]."'>Delete</a>
                </td>
            </tr>";
    }
    echo "</table>";
} else {
    echo "No records found.";
}
$conn->close();
?>
<br>
<a href="add_record.php">Add New Record</a>
