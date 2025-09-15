<form action="" method="post">
    <input type="text" name="username" placeholder="enter Username">
    <br><br>
    <input type="text" name="name" placeholder="enter name">
    <br><br>
    <input type="text" name="email" placeholder="enter email">
    <br><br>
    <input type="text" name="course" placeholder="enter course">
    <br><br>
    <button name="submit">Add Data</button>
</form>

<?php

include 'config.php';

if (isset ($_POST['username']) && isset($_POST['name']) && isset($_POST['email']) && isset($_POST['course'])) {
    $username = $_POST['username'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    echo "<br>";
    $student = $conn->prepare("
    INSERT INTO `students` (`username`, `name`, `email`, `course`)
    VALUES (?, ?, ?, ?)");
    $result = $student->execute([$username, $name, $email, $course]);

    echo $username;
    echo "<br>";
    if ($result) {
        echo "New record created successfully";
    } else {
        echo "operation failed";
    }
}
     


?>