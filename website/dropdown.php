<?php
include 'config.php';
echo "<br><br>";
$getStudents = $conn-> query("select id, name from students");
$getStudents->execute();
$students = $getStudents->fetchAll();

echo "<select>";
echo "<option>Select Name</option>";
foreach ($students as $student) {
    echo "<option value='".$student['id']."'>".$student['name']."</option>";
}
"</select>";


?>