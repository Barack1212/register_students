<?php
require_once "db.php";
if(isset($_POST['submit'])){
$username = $_POST['username'];
$age = $_POST['age'];
$marks = $_POST['marks'];
$email = $_POST['email'];

$insert = "INSERT INTO students(username, age, marks, email) VALUES (?,?,?,?)";
$stmt = $conn -> prepare($insert);

if($stmt){
    $stmt -> bind_param('ssss', $username, $age, $marks, $email);
    if($stmt -> execute()){
        header("Location:register.php");
        exit();
    }else{
        echo "Connection Error".$stmt -> error;
    }
}else{
    echo "failed to prepare statement".$conn -> error;
}
$conn -> close();
}
?>