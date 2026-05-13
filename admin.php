<?php
$conn = new mysqli("localhost","root","","dogra_heritage_dogri",3307);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM feedback";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin - Feedback</title>
</head>
<body>

<h2>Feedback List</h2>

<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Message</th>
</tr>

<?php
if ($result->num_rows > 0) {
  while($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>".$row["id"]."</td>";
    echo "<td>".$row["name"]."</td>";
    echo "<td>".$row["email"]."</td>";
    echo "<td>".$row["message"]."</td>";
    echo "</tr>";
  }
} else {
  echo "<tr><td colspan='4'>No feedback</td></tr>";
}
?>

</table>

</body>
</html>