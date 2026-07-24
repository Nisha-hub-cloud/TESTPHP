<?php
session_start();
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>employee table</title>
</head>
<body>
    <h1>Hello <?php  echo $_SESSION['name']; ?>....</h1>

    <a href="insert.php">Add</a>

    <a href="logout.php">Logout</a>
    <hr>
    <h2>employee table</h2>
  <?php
  $result=$conn->query("select * from emp"); 
  
?>
<table border="2"  style=background-color:red,pink>
    <tr>
    <th>ID</th>
    <th>NAME</th>
    <th>EMAIL</th>
    <th>AGE</th>
    <th>Edit</th>
    <th>Delete</th>
</tr>
<?php
while ($row=$result->fetch_assoc()) {
    ?>
    <tr>
        <td><?php echo $row['id'];    ?></td>
        <td><?php echo $row['name'];   ?></td>
        <td><?php echo $row['email'];    ?></td>
        <td><?php echo $row['age'];     ?> </td>

        <td>
            <a href="edit.php?id=<?php echo $row['id'];?>">Edit</a>

        </td>

        <td>
            <a href="delete.php?id=<?php echo $row ['id'];   ?>">Delete</a>
        </td>
    </tr>
    <?php  } ?>
</table>
</body>
</html>