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
$workCode = $_POST['workCode'] ?? '';
$shiftTime = $_POST['shiftTime'] ?? '';

$sql = "SELECT CONCAT(m.fName, ' ', m.lName) AS memberName, shiftDate, w.workName, shiftLength, workDesc FROM tShift s
    INNER JOIN tMember m
    ON m.memberID = s.memberID
    INNER JOIN tWorkType w
    ON w.workCode = s.workCode
    WHERE 1";

if ($lName !== '') {
    $sql .= " AND lName LIKE '$lName';";
}

if ($workCode !== '') {
    $sql .= " AND workCode LIKE '$workCode';";
}

if ($shiftTime === 'Month') {
    $sql .= " AND shiftDate >= DATE_SUB(CURDATE(), INTERVAL 31 DAY)";
}

if ($shiftTime === 'Year') {
    $sql .= " AND shiftDate >= DATE_SUB(CURDATE(), INTERVAL 365 DAY)";
}

$result = $mysqli->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Shifts:</h2>";
    echo "<table border='1'>";
    echo "<th>Member Name</th><th>Shift Date</th><th>Work Type</th><th>Shift Length</th><th>Work Desc.</th>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['memberName']}</td>
                <td>{$row['shiftDate']}</td>
                <td>{$row['workName']}</td>
                <td>{$row['shiftLength']}</td>
                <td>{$row['workDesc']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<h2>No shifts found.</h2>";
}


$mysqli->close();
?>