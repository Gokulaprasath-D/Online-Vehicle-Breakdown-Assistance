<?php
session_start();
$conn = mysqli_connect("localhost","root","","vehicle");
if(isset($_POST["submit"])){
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $text = $_POST["text"];
    $query = "INSERT INTO contactus VALUES('','$name','$email','$phone','$text')";
    $result = mysqli_query($conn, $query);
    if($result){
        echo '<script> alert("Submitted Successfully"); </script>';
    }
    else{
        echo '<script> alert("Submitted Failed. Try Again."); </script>';
    }
}
?>