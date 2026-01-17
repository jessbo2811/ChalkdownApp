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

$lName = $_POST['lName'];
$paymentTime = $_POST['paymentTime'] ?? '';

$sql = "SELECT CONCAT(fName, ' ', lName) AS memberName, paymentDate, paymentType, referenceNo, amount, sortCode, accountNumber FROM tPayment p
        INNER JOIN tTenancy t
        ON p.tenancyID = t.tenancyID
        INNER JOIN tMember m
        ON m.memberID = t.memberID
        WHERE 1";

if ($lName !== '') {
    $sql .= " AND lName LIKE '$lName'";
}

if ($paymentTime === 'Month') {
    $sql .= " AND paymentDate >= DATE_SUB(CURDATE(), INTERVAL 31 DAY)";
}

if ($paymentTime === 'Year') {
    $sql .= " AND paymentDate >= DATE_SUB(CURDATE(), INTERVAL 365 DAY)";
}

$result = $mysqli->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Payments:</h2>";
    echo "<table border='1'>";
    echo "<th>Member Name</th><th>Payment Date</th><th>Payment Type</th><th>Reference No</th><th>Amount</th><th>Sort Code</th><th>Account Number</th>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['memberName']}</td>
                <td>{$row['paymentDate']}</td>
                <td>{$row['paymentType']}</td>
                <td>{$row['referenceNo']}</td>
                <td>{$row['amount']}</td>
                <td>{$row['sortCode']}</td>
                <td>{$row['accountNumber']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<h2>No payments found.</h2>";
}

$mysqli->close();
?>