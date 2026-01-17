<?php
$servername = "brighton";
$username = "jmb181_appuser";
$password = "appuserpassword!";
$db = "jmb181_housingco-opassessment";

$mysqli = new mysqli($servername,$username,$password,$db);

if ($mysqli->connect_errno) {
    printf("Connection failed: %s\n", $mysqli->connect_error);
    exit();
}

$lName = $_POST['lName'] ?? '';
$memberType = $_POST['memberType'] ?? '';
$sql = "SELECT CONCAT(m.fName, ' ', m.lName) AS memberName, contact, email, memberType FROM tMember m
    WHERE 1";

if ($lName !== '') {
    $sql .= " AND lName LIKE '$lName'";
}

if ($memberType !== '') {
    $sql .= " AND memberType LIKE '$memberType";
}

$result = $mysqli->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Members:</h2>";
    echo "<table border='1'>";
    echo "<th>Member Name</th><th>Contact</th><th>Email</th><th>Member Type</th>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['memberName']}</td>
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