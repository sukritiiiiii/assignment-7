<?php
class Teacher extends Person {
    private $teacherId;
    private $department;
    private $subjects = [];

    public function __construct($name, $email, $phone, $teacherId, $department) {
        parent::__construct($name, $email, $phone);
        $this->teacherId = $teacherId;
        $this->department = $department;
    }

    public function addSubject($subject) {
        $this->subjects[] = $subject;
    }

    public function getRole() {
        return "Teacher";
    }

    public function getDetails() {
        return [
            $this->teacherId,
            $this->name,
            $this->department,
            implode(", ", $this->subjects)
        ];
    }
}
Display.php
<?php
$students = [];
$teachers = [];

/* Students */
$s1 = new Student("Kabita Shrestha", "kabita@gmail.com", "9800000000", "ST01", "BCSIT", "3rd");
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