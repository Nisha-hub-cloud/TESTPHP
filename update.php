<?php
if ($_SERVER['REQUEST_METHOD']==="POST") {
    $name=$_POST['name'];
    $email=$_POST['email'];
    $age=$_POST['age'];
    $pass=$_POST['pass'];
    
    $sql=$conn->prepare('update emp set name=?, email=?, age=?, password=? where id=?');
    $sql->bind_param("ssisi",$name,$email,$age,$pass,$id);

    if ($sql->execute()) {
        header('location:fetchome.php');
    }
}
?>