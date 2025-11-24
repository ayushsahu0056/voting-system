<?php 
 $connect = mysqli_connect("localhost","root","","voting") or("connection failed!");
if(!$connect){
    die("connection failed".mysqli_connect_error());
}
echo"connected successfully";

?>