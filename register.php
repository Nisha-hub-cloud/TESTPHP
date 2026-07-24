

<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD']==="POST") {
    $name=$_POST['name'];
    $email=$_POST['email'];
    $age=$_POST['age'];
    $pass=password_hash($_POST['pass'],PASSWORD_DEFAULT);

    $sql=$conn->prepare('insert into emp(name,email,age,password) values(?,?,?,?)');
    $sql->bind_param('ssis',$name,$email,$age,$pass);

    if ($sql->execute()) {
        header('Location: login.php');
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register with us</title>
</head>
<body>
    <form action="" method="POST">

    <h2>Register with us!</h2>
        name:
        <input type="text" name="name"><br>
        email:
        <input type="email" name="email"> <br>
        age:
        <input type="number" name="age"><br>
        password:
        <input type="password" name="pass"><br>
        <button type="submit">submit</button>
    </form>
</body>
</html>