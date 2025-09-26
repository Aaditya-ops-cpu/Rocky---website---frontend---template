<?php
$servername = "localhost";
$username = "root";
$password ="";
$dbname = "rocky";
$conn=mysqli_connect( $servername, $username, $password, $dbname);

if ($_SERVER['REQUEST_METHOD']=='POST'){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $merge = "INSERT INTO rocky1 (`username`,`password`,`mobile`,`email`) VALUES('$username','$password','$mobile','$email')";
    $var = mysqli_query($conn,$merge);
    echo $var;
}
echo "connection was successful";
?>