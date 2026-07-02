<?php 

include 'connect.php';

if(isset($_POST['signUp'])){
    extract($_POST);
    

     $checkEmail="SELECT * From users where email='$email'";
     $result=$conn->query($checkEmail);
     if($result->num_rows>0){
        echo "Email Address Already Exists !";
        
     }
     else{
        $insertQuery="INSERT INTO users(firstName,lastName,email,password)
                       VALUES ('$Firstname','$Lastname','$email','$password')";
        $result=mysqli_query($conn,$insertQuery);    
            if($result){
                echo "<script> alert('Register Successfully!!');  <script>";
               header("location:login.html");
            }
            else{
                echo "Error:".$conn->error;
            }
     }
   

}


?>