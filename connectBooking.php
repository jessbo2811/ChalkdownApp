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
$fName = $_POST['fName'];
$meetingRoomNo = $_POST['meetingRoomNo'];
$bookingDateTime = $_POST['bookingDateTime'];
$bookingEndDateTime = $_POST['bookingEndDateTime'];
$comments = $_POST['comments' ?? ''];

$bookingDateTime = str_replace("T", " ", $bookingDateTime) . ":00";
$bookingEndDateTime = str_replace("T", " ", $bookingEndDateTime) . ":00";

$sql = "INSERT INTO tBookings VALUES (
            (SELECT memberID FROM tMember m
            WHERE fName = '$fName' AND lName = '$lName'),
            '$meetingRoomNo',
            '$bookingDateTime',
            '$bookingEndDateTime',
            '$comments');";

if ($mysqli->query($sql) === TRUE) {
    echo "<h2>Insert successful!</h2>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$mysqli->close();
?>