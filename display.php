<?php
require_once "Student.php";
require_once "Teacher.php";

$students = [];
$teachers = [];

/* Students */
$s1 = new Student("Sukriti", "suriti@gmail.com", "9800000000", "STU01", "BCSIT", "3rd");
$s1->addMarks(85);
$s1->addMarks(90);
$s1->addMarks(88);
$students[] = $s1;

/* Teachers */
$t1 = new Teacher("Ram Sharma", "ram@gmail.com", "9811111111", "T01", "Computer Science");
$t1->addSubject("PHP");
$t1->addSubject("Java");
$teachers[] = $t1;

/* Display Students */
echo "<h3>Students</h3>";
echo "<table border='1'>
<tr><th>ID</th><th>Name</th><th>Course</th><th>Semester</th><th>GPA</th></tr>";

foreach ($students as $student) {
    echo "<tr>";
    foreach ($student->getDetails() as $data) {
        echo "<td>$data</td>";
    }
    echo "</tr>";
}
echo "</table>";

/* Display Teachers */
echo "<h3>Teachers</h3>";
echo "<table border='1'>
<tr><th>ID</th><th>Name</th><th>Department</th><th>Subjects</th></tr>";

foreach ($teachers as $teacher) {
    echo "<tr>";
    foreach ($teacher->getDetails() as $data) {
        echo "<td>$data</td>";
    }
    echo "</tr>";
}
echo "</table>";
?>
