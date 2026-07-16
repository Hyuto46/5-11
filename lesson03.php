<?php

class Student
{
    private string $name;
    private string $studentId;

    public function __construct(string $name, string $studentId)
    {
        $this->name = $name;
        $this->studentId = $studentId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getStudentId(): string
    {
        return $this->studentId;
    }
}

class Course
{
    private string $name;
    private array $students = [];

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function addStudent(Student $student): void
    {
        $this->students[] = $student;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getStudents(): array
    {
        return $this->students;
    }
}

class Grade
{
    private Student $student;
    private Course $course;
    private int $grade;

    public function __construct(
        Student $student,
        Course $course,
        int $grade
    ) {
        $this->student = $student;
        $this->course = $course;
        $this->grade = $grade;
    }

    public function getGrade(): int
    {
        return $this->grade;
    }

    public function getGradeDetails(): string
    {
        return "学生名：" . $this->student->getName() . PHP_EOL
            . "学籍番号：" . $this->student->getStudentId() . PHP_EOL
            . "コース名：" . $this->course->getName() . PHP_EOL
            . "成績：" . $this->grade . "点" . PHP_EOL;
    }
}

$student1 = new Student("畑井", "S001");
$student2 = new Student("佐藤", "S002");

$course = new Course("PHP基礎");
$course2 = new Course("PHP基礎2");
$course->addStudent($student1);
$course2->addStudent($student2);

$grade1 = new Grade($student1, $course, 100);
$grade2 = new Grade($student2, $course2, 92);

echo $grade1->getGradeDetails();
echo PHP_EOL;
echo $grade2->getGradeDetails();