<?php
$servername = "brighton";
$username = "jmb181_appuser";
$password = "appuserpassword!";
$db = "jmb181_housingco-opassessment";

$mysqli = new mysqli($servername, $username, $password, $db);

if ($mysqli->connect_errno) {
    printf("Connection failed: %s\n", $mysqli->connect_error);
    exit();
}

$fName = $_POST['fName'] ?? '';
$contact = $_POST['contact'] ?? '';
$email = $_POST['email'] ?? '';
$memberType = $_POST['memberType'] ?? '';
$lName = $_POST['lName'] ?? '';

$sql = "INSERT INTO tMember (fName, lName, contact, email, memberType)
        VALUES ('$fName', '$lName', '$contact', '$email', UPPER('$memberType'))";

if ($mysqli->query($sql) === TRUE) {
    echo "<h2>Insert successful!</h2>";
} else {
    echo "Error: " . $sql . "<br>" . $mysqli->error;
}

$result = $mysqli->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Members:</h2>";
    echo "<table border='1'>";
    echo "<tr><th>Member ID</th><th>First Name</th><th>Last Name</th><th>Contact</th><th>Email</th><th>Member Type</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['memberID']}</td>
                <td>{$row['fName']}</td>
                <td>{$row['lName']}</td>
                <td>{$row['contact']}</td>
                <td>{$row['email']}</td>
                <td>{$row['memberType']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<h2>No members found.</h2>";
}

$mysqli->close();
?>

