<?php
session_start();
include 'db.php';
if ($_SERVER['REQUEST_METHOD']==="POST") {
    $name=$_POST['name'];
    $pass=$_POST['pass'];

    $sql=$conn->prepare('select password from emp where name=?');
    $sql->bind_param('s',$name);
    $sql->execute();
    $sql->bind_result($password);
    $sql->fetch();

    if (password_verify($pass,$password)) {
        $_SESSION['name']=$name;
        header('location:fetchome.php');

    }else {
        echo "password wrong";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">

    name:
    <input type="text" name="name"><br>
    password:
    <input type="password" name="pass"><br>
    <button type="submit">login</button>

    </form> 
</body>
</html>