<?php
$conn = new mysqli("localhost","root","","care");
if($conn->connect_error){
    die("Connect Fail");
}

?>