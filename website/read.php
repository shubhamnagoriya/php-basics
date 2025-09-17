<?php

include 'config.php';

echo "<br><br>";
$studentdata = $conn->query("SELECT * FROM students");
$studentdata->execute();
$students = $studentdata->fetchAll();
// echo "<pre>";
// print_r($students);
// echo "</pre>";

echo "<h3>Students with their details</h3>";
echo "<table border='1'>";
echo "<thead>
    <tr>
        <th>Username</th>"
        . "<th>Name</th>"
        . "<th>Email</th>"
        . "<th>Course</th>
    </tr>
    </thead>";
    echo "<tbody>";
foreach ($students as $student) {
    echo "<tr>
    <td>" . $student ['username'] . "</td>
    <td>" . $student ['name'] . "</td>
    <td>" . $student ['email'] . "</td>
    <td>" . $student ['course'] . "</td>
    </tr>";
}
echo "</tbody>";
echo "</table>"; 
?>