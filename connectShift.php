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

$fName = $_POST['fName'];
$lName = $_POST['lName'];
$shiftDate = $_POST['shiftDate'];
$workCode = $_POST['workCode'];
$shiftLength = $_POST['shiftLength'];
$workDesc = $_POST['workDesc'];

$sql = "INSERT INTO tShift (memberID, shiftDate, workCode, shiftLength, workDesc) VALUES (
            (SELECT memberID FROM tMember WHERE fName = '$fName' AND lName = '$lName'), 
            '$shiftDate',
            '$workCode',
            '$shiftLength',
            '$workDesc');";

if ($mysqli->query($sql) === TRUE) {
    echo "<h2>Insert successful!</h2>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$mysqli->close();
?>