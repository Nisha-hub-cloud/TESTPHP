
<?php
session_start();
include 'db.php';
if (isset($_GET['id'])) {
    $id=$_GET['id'];

     $sql=$conn->prepare('delete from emp where id=?');
    $sql->bind_param("i",$id);
    if ($sql->execute()) {
        header('location:fetchome.php');
        header(location:fetchome.php);

}
}

?>