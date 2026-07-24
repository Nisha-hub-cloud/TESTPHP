<?php

session_start();
include 'db.php';
if (isset($_GET['id'])) {

$id=$_GET['id'];

$sql=$conn->prepare('select * from emp where id=?');
    $sql->bind_param("i",$id);
    $sql->execute();
    $user=$sql->get_result()->fetch_assoc();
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
        
    <h2>Update employee Details</h2>
    Name:
    <input type="text" name="name" value="<?php echo $user ['name'];?>"><br>
    Email:
    <input type="text" name="email" value="<?php echo $user ['email'];?>"><br>
    Age:
    <input type="number" name="age" value="<?php echo $user ['age'];?>"><br>
    password:
    <input type="password" name="pass" value="<?php echo $user ['password'];?>"><br>
    <button type="submit"> submit</button>
    </form>

</body>
</html>


<?php
if ($_SERVER['REQUEST_METHOD']==="POST") {
    $name=$_POST['name'];
    $email=$_POST['email'];
    $age=$_POST['age'];
    $pass=$_POST['pass'];

    $sql=$conn->prepare('update emp set name=?, email=?, age=?, password=? where id=?');
    $sql->bind_param("ssisi",$name,$email,$age,$pass,$id);

    if ($sql->execute()) {
        header('location:home.php');
    }
}
?>
