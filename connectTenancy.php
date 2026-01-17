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

$fName = $_POST['fName'] ?? '';
$lName = $_POST['lName'];
$building = $_POST['building'] ?? '';
$startDate = $_POST['startDate'] ?? null;
$room = $_POST['room'] ?? '';

$sql = "INSERT INTO tTenancy (memberID, startDate, accomID) VALUES (
            (SELECT memberID FROM tMember WHERE fName = '$fName' AND lName = '$lName'), 
            '$startDate',
            (SELECT accomID FROM tAccom WHERE building = '$building' AND room = '$room'));";

if ($mysqli->query($sql) === TRUE) {
    echo "<h2>Insert successful!</h2>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$mysqli->close();
?>