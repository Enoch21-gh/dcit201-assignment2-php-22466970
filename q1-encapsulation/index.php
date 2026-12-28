<?php
declare(strict_types=1);
// Enoch Owusu Bekoe - 22466970 - Question 1

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord("22466970", "Enoch Owusu Bekoe");
echo "Student: {$record->getName()} ({$record->studentId})\n\n";

// Valid scores
var_dump($record->addScore("DCIT 201", 85)); // true
var_dump($record->addScore("DCIT 203", 72)); // true
var_dump($record->addScore("MATH 101", 58)); // true

// Should be rejected
var_dump($record->addScore("DCIT 205", 105));   // false, above 100
var_dump($record->addScore("DCIT 201", 90));    // false, duplicate
var_dump($record->addScore("dcit201", 90));     // false, bad format

echo "\nCourses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
echo "DCIT 201 score: {$record->getScore('DCIT 201')}, grade: {$record->getGrade('DCIT 201')}\n";
echo "DCIT 203 grade: {$record->getGrade('DCIT 203')}\n";
echo "MATH 101 grade: {$record->getGrade('MATH 101')}\n";
echo "DCIT 999 grade: {$record->getGrade('DCIT 999')}\n\n";

// Empty name should fail
try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: {$e->getMessage()}\n";
}

// Private property should fail
try {
    echo $record->scores;
} catch (Error $e) {
    echo "Private access blocked: {$e->getMessage()}\n";
}

// Readonly property should fail
try {
    $record->studentId = "12345678";
} catch (Error $e) {
    echo "Readonly change blocked: {$e->getMessage()}\n";
}