<?php
declare(strict_types=1);

// Name: Benjamin Bennin
// Student ID: 22484744
// Question 1: Encapsulation

require_once "StudentRecord.php";

echo "STUDENT ACADEMIC RECORD\n\n";

$student = new StudentRecord("22484744", "Benjamin Bennin");

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

echo "ADDING COURSE SCORES\n";

var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("MATH 223", 76));
var_dump($student->addScore("DCIT 203", 68));

echo "\nTESTING INVALID SCORES\n";

var_dump($student->addScore("MATH 220", 120));
var_dump($student->addScore("DCIT 201", 90));
var_dump($student->addScore("dcit201", 80));

echo "\nACADEMIC RESULTS\n";

echo "Number of Courses: " . $student->getCourseCount() . "\n";
echo "DCIT 201 Score: " . $student->getScore("DCIT 201") . "\n";
echo "Average Score: " . $student->getAverage() . "\n";

echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "\n";
echo "MATH 223 Grade: " . $student->getGrade("MATH 223") . "\n";
echo "DCIT 203 Grade: " . $student->getGrade("DCIT 203") . "\n";
echo "Unknown Course Grade: " . $student->getGrade("DCIT 202") . "\n";

echo "\nTESTING EMPTY NAME\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\nTESTING PRIVATE PROPERTY\n";

try {
    var_dump($student->scores);
} catch (Error $e) {
    echo "Error: Cannot access private scores.\n";
}

echo "\nTESTING READONLY PROPERTY\n";

try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Error: Student ID cannot be changed.\n";
}
