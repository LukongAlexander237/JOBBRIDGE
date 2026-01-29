<?php

$employer = $_POST["employer"];
$job = $_POST["job"];
$location = $_POST["location"];
$email = $_POST["email"];
$contact= $_POST["contact"];
$terms = filter_input(INPUT_POST,"terms", FILTER_VALIDATE_BOOL);
if(! $terms){
    die("Terms must be accepted");
} 

$hs= "localhost";
$db= "job_portal";
$user = "root";
$password ="";

$conn =mysqli_connect($hs,$user,$password,$db);
if(mysqli_connect_errno()){
    die("connection error".mysqli_connect_error());
}
$sql = "INSERT INTO job_process(employer_name,job,location,email,contact)
        VALUES (?,?,?,?,?)";

$stmt = mysqli_stmt_init($conn);

if (! mysqli_stmt_prepare( $stmt,"$sql")){

    die(mysqli_error($conn));
}
mysqli_stmt_bind_param($stmt, "ssssi",
$employer_name,
$job,
$location,
$email,
$contact);

mysqli_stmt_execute($stmt);
echo "record saved"
?>