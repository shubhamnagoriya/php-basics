<?php

include 'config.php';
echo "<br><br>";

//echo "User id is: ".$_GET['id'];

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $student = $conn->prepare("select * from students where id = '$id'");
    $student->execute();
    $result = $student->fetch();
    $username=$result['username'];
    $name=$result['name'];
    $email=$result['email'];
    $course=$result['course'];
}
?>

<form action="" method="post">
    <input type="text" name="username" value="<?php echo $username;?>">
    <br><br>
    <input type="text" name="name" value="<?php echo $name;?>">
    <br><br>
    <input type="text" name="email" value="<?php echo $email;?>">
    <br><br>
    <input type="text" name="course" value="<?php echo $course;?>">
    <br><br>
    <button name="update" value="<?php echo $id; ?>">Update Now</button>
</form>

<?php
if(isset($_POST['update'])){
    $id = $_POST['update'];
    $username = $_POST['username'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $updateStudent = $conn->prepare("update students set 
    username='$username', name='$name', email='$email', course='$course' 
    where id='$id'");
    echo $updateStudent->execute();
}

?>