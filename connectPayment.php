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

$startDate = $_POST['startDate'];
$building = $_POST['building'];
$room = $_POST['room'];
$paymentType = $_POST['paymentType'];
$referenceNo = $_POST['referenceNo'];
$amount = $_POST['amount'];
$sortCode = $_POST['sortCode'];
$accountNumber = $_POST['accountNumber'];

$sql = "INSERT INTO tPayment (tenancyID, paymentDate, paymentType, referenceNo, amount, sortCode, accountNumber) VALUES (
            (SELECT tenancyID FROM tTenancy t
            INNER JOIN tAccom a ON t.accomID = a.accomID
            WHERE startDate = '$startDate' AND building = '$building' AND room = '$room'),
            CURDATE(),
            '$paymentType',
            '$referenceNo',
            '$amount',
            '$sortCode',
            '$accountNumber');";

if ($mysqli->query($sql) === TRUE) {
    echo "<h2>Insert successful!</h2>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$mysqli->close();
?>