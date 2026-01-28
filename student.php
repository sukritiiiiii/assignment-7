<?php
abstract class Person {
    protected $name;
    protected $email;
    protected $phone;

    public function __construct($name, $email, $phone) {
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
    }

    abstract public function getRole();
}
class Student extends Person {
    private $studentId;
    private $course;
    private $semester;
    private $marks = [];

    public function __construct($name, $email, $phone, $studentId, $course, $semester) {
        parent::__construct($name, $email, $phone);
        $this->studentId = $studentId;
        $this->course = $course;
        $this->semester = $semester;
    }

    public function addMarks($mark) {
        $this->marks[] = $mark;
    }

    public function calculateGPA() {
        if (count($this->marks) == 0) return 0;
        $average = array_sum($this->marks) / count($this->marks);
        return round($average / 20, 2);
    }

    public function getRole() {
        return "Student";
    }

    public function getDetails() {
        return [
            $this->studentId,
            $this->name,
            $this->course,
            $this->semester,
            $this->calculateGPA()
        ];
    }
}