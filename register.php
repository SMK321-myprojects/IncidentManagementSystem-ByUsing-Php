<?php

include 'connect.php';
 if(isset($_POST['signup'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=$_POST['passworsd'];
    $password=md5($password);

      $checkEmail="SELECT*From users where email='$email'";
      $result=$conn->query($checkEmail);
      if($result->num_rows>0){
        echo "Email Address Already exists!";
      }
      else{
        $insertQuery="INSERT INTO users(name,email,password)
                     VALUES('$name','$email','p$password')";
            if($conn->query($insertQuery)==TRUE){
                header("location:signup.php");
            }
            else{
                echo "Error".$conn->error;
            }
            
      }
 }

if(isset($_POST['login'])){
    $email=$_POST['email'];
    $password=$_POST['password'];
    $password=md5($password);

    $sql="SELECT*FROM users WHERE email='$email' and password='$password'";
    $result=$conn->query($sql);
    if($result->num_rows>0){
        session_start();
        $row=$result->fetch_assoc();
        $_SESSION['email']=$row['email'];
        header("Location:usershomepage.php");
        exit();
    }
    else{
        echo "Not Found,Incorrect Email or Password";
    }

}
?>