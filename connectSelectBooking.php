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

$sql = "SELECT CONCAT(m.fName, ' ', m.lName) AS memberName, meetingRoomNo, bookingDateTime, bookingEndDateTime, comments FROM tBookings b
    INNER JOIN tMember m
    ON m.memberID = b.memberID
    WHERE 1";

if ($lName !== '') {
    $sql .= " AND lName LIKE '$lName'";
}


$result = $mysqli->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Bookings:</h2>";
    echo "<table border='1'>";
    echo "<th>Member Name</th><th>Meeting Room</th><th>Booking Date</th><th>Booking End Date</th><th>Comments</th>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['memberName']}</td>
                <td>{$row['meetingRoomNo']}</td>
                <td>{$row['bookingDateTime']}</td>
                <td>{$row['bookingEndDateTime']}</td>
                <td>{$row['comments']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<h2>No bookings found.</h2>";
}

$mysqli->close();
?>