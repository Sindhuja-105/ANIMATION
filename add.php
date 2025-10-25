<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="add.php" method="post" names="form1">
        <table width="25%" border="0">
          <tr>
            <td>NAME</td>
            <td><input type="text" name="name"></td>
          </tr>
          <tr>
            <td>EMAIL</td>
            <td><input type="text" name="email"></td>
          </tr>
          <tr>
            <td>MOBILE</td>
            <td><input type="text" name="mobile"></td>
          </tr>
          <tr>
            <td></td>
            <td><input type="Submit" name="Submit" value="add"></td>
          </tr>
        </table>
    </form>
    <?php
       if(isset($_POST['Submit'])){
        $name=$_POST['name'];
        $email=$_POST['email'];
        $mobile=$_POST['mobile'];
       

       $databaseHost = 'localhost';
       $databaseName = 'rajiv';
       $databaseUsername = 'root';
       $databasePassword = '';

       $mysqli = mysqli_connect($databaseHost, $databaseUsername, $databasePassword, $databaseName);

       $result = mysqli_query($mysqli, "INSERT INTO ece(name,email,mobile) VALUES('$name','$email','$mobile')");
       echo "User added successfully. <a href='./index.php'>View Users</a>";
       }
    ?>
</body>
</html>