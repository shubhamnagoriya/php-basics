<?php

include 'config.php';
echo "<br><br>";

$students = $conn->prepare("select * from students");
$students->execute();
$results = $students->fetchAll();
// echo "<pre>";
// print_r($results);

echo "<table border='1'>";
echo "<thead>
    <tr>
        <th>Username</th>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Action</th>
        <th>Edit</th>
    </tr>
    </thead>";
echo "<tbody>";
foreach($results as $student){
    echo "<tr>
    <td>".$student['username']."</td>
    <td>".$student['name']."</td>
    <td>".$student['email']."</td>
    <td>".$student['course']."</td>
    <td><form method='post'><button name='delete' value='".$student['id']."'>
    Delete</button></form></td>
    <td><a href='update.php?id=".$student['id']."'>edit</a></td>
    </tr>";
}
echo "</tbody>";
echo "</table> <br>";

if(isset($_POST['delete'])) {
    $id = $_POST['delete'];
    $students = $conn->prepare("delete from students where id = '$id'");

if ($students->execute()) {
    echo "Record deleted successfully";
} else {
    echo "error deleting record";
}
}

?>