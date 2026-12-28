<?php
declare(strict_types=1);
// Name: Amponsah Dennis
// Student ID: 22454570
// Question: Q1 - Encapsulation

require_once 'StudentRecord.php';

$student = new StudentRecord('22454570', 'Dennis Amponsah');

echo "Student ID: " . $student->studentId . PHP_EOL;
echo "Name: " . $student->getName() . PHP_EOL . PHP_EOL;

echo "Adding DCIT 201 (85): " . ($student->addScore('DCIT 201', 85) ? 'Accepted' : 'Rejected') . PHP_EOL;
echo "Adding DCIT 203 (76): " . ($student->addScore('DCIT 203', 76) ? 'Accepted' : 'Rejected') . PHP_EOL;
echo "Adding MATH 221 (68): " . ($student->addScore('MATH 221', 68) ? 'Accepted' : 'Rejected') . PHP_EOL;
echo "Adding STAT 223 (42): " . ($student->addScore('STAT 223', 42) ? 'Accepted' : 'Rejected') . PHP_EOL . PHP_EOL;

echo "Adding score above 100 (DCIT 205, 105): " . ($student->addScore('DCIT 205', 105) ? 'Accepted' : 'Rejected') . PHP_EOL;
echo "Adding duplicate course (DCIT 201, 90): " . ($student->addScore('DCIT 201', 90) ? 'Accepted' : 'Rejected') . PHP_EOL;
echo "Adding badly formatted code (dcit201, 70): " . ($student->addScore('dcit201', 70) ? 'Accepted' : 'Rejected') . PHP_EOL . PHP_EOL;

echo "Course Count: " . $student->getCourseCount() . PHP_EOL;
echo "Average: " . $student->getAverage() . PHP_EOL . PHP_EOL;

echo "Grade for DCIT 201: " . $student->getGrade('DCIT 201') . PHP_EOL;
echo "Grade for DCIT 203: " . $student->getGrade('DCIT 203') . PHP_EOL;
echo "Grade for MATH 221: " . $student->getGrade('MATH 221') . PHP_EOL;
echo "Grade for STAT 223: " . $student->getGrade('STAT 223') . PHP_EOL;
echo "Grade for DCIT 299: " . $student->getGrade('DCIT 299') . PHP_EOL . PHP_EOL;

try {
    $student->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name caught: " . $e->getMessage() . PHP_EOL;
}

try {
    $scores = $student->scores;
} catch (Error $e) {
    echo "Private property access caught: " . $e->getMessage() . PHP_EOL;
}

try {
    $student->studentId = '12345678';
} catch (Error $e) {
    echo "Readonly modification caught: " . $e->getMessage() . PHP_EOL;
}