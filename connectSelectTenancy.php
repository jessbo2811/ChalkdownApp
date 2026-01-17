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
$startTime = $_POST['startTime'] ?? '';

$sql = "SELECT t.tenancyID, t.memberID, fName, lName, startDate, endDate, room, building FROM tTenancy t
        INNER JOIN tMember m
        ON m.memberID = t.memberID
        INNER JOIN tAccom a
        ON a.accomID = t.accomID
        WHERE 1";

if ($lName !== '') {
    $sql .= " AND lName LIKE '$lName'";
}

if ($startTime === 'Month') {
    $sql .= " AND startDate >= DATE_SUB(CURDATE(), INTERVAL 31 DAY)";
}

if ($startTime === 'Year') {
    $sql .= " AND startDate >= DATE_SUB(CURDATE(), INTERVAL 365 DAY)";
}

$result = $mysqli->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Tenancies:</h2>";
    echo "<table border='1'>";
    echo "<th>Tenancy ID</th><th>Member ID</th><th>First Name</th><th>Last Name</th><th>Start Date</th><th>End Date</th><th>Room</th><th>Building</th>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['tenancyID']}</td>
                <td>{$row['memberID']}</td>
                <td>{$row['fName']}</td>
                <td>{$row['lName']}</td>
                <td>{$row['startDate']}</td>
                <td>{$row['endDate']}</td>
                <td>{$row['room']}</td>
                <td>{$row['building']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<h2>No tenancies found.</h2>";
}

$mysqli->close();
?>