

<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD']==="POST") {
    $name=$_POST['name'];
    $email=$_POST['email'];
    $age=$_POST['age'];
    $pass=$_POST['pass'];

    $sql=$conn->prepare('insert into emp(name,email,age,password) values(?,?,?,?)');
    $sql->bind_param("ssis",$name,$email,$age,$pass);

    if ($sql->execute()) {
        header('location:fetchome.php');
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
        <h2>Employee Details</h2>
    Name:
    <input type="text" name="name"><br>
    Email:
    <input type="text" name="email"> <br>
    Age:
    <input type="number" name="age"> <br>
    password:
    <input type="password" name="pass"><br>
    <button type="submit">submit</button>
    </form>
</body>
</html>