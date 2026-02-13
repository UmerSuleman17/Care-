<?php
session_start();
require_once ('connect.php');
if(isset($_POST['adduser'])){
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    if($res = $conn->query($sql)){
     while($data = $res->fetch_object()){
        $_SESSION['userId'] = $data->id;
        $_SESSION['userName'] = $data->name;
        $_SESSION['userPic'] = $data->pic;
        header("location:admindashboard.php?msg= 'Login successfully'");
    }    
    }
}
// add city
if(isset($_POST['addCity'])){
    $city = $_POST['city'];
     $sql = "INSERT INTO `cities`(`name`) VALUES ('$city')";
 
    if($conn->query($sql)){
        header("location:add_city.php");
    }else{
        
        header("location:add_city.php");
    } 
}
// add dept
if(isset($_POST['adddept'])){
    $dept = $_POST['dept'];
     $sql = "INSERT INTO `departments`(`name`) VALUES ('$dept')";
 
    if($conn->query($sql)){
        header("location:add_dept.php");
    }else{
        
        header("location:add_dept.php");
    } 
}
// add Doctor
if(isset($_POST['addDoc'])){
   $fname = $_POST['fname'];
   $lname = $_POST['lname'];
   $email = $_POST['email'];
   $password = $_POST['password'];
   $contact = $_POST['contact'];
   $dob = $_POST['dob'];
   $city = $_POST['city'];
   $dept = $_POST['dept'];
   $img_name = $_FILES['image']['name'];
   $tmp_name = $_FILES['image']['tmp_name'];
   $folder = "userImages/" . $img_name;
   move_uploaded_file($tmp_name,$folder);
   $sql = "INSERT INTO `doctors`(`first_name`, `last_name`, `email`, `password`, `contact`, `dob`, `cityid`, `deptid`,`pic`)
    VALUES ('$fname','$lname','$email','$password','$contact','$dob','$city','$dept','$folder')";
    if($conn->query($sql)){
        header("location:add_doctor.php?msg='doctor added successfully'");
    }else{
        
        header("location:add_doctor.php?msg='doctor not added'");
    } 
}
?>