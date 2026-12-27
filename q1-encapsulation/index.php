<?php
// Name: Hafiz Abdul Rahman | Student ID: 22478400 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22478400', '  Hafiz Abdul Rahman  ');
echo "Record: {$record->studentId} - {$record->getName()}\n";
echo "Average with no scores: {$record->getAverage()}\n";

$tests = [['DCIT 201', 85], ['MATH 121', 72.5], ['CBAS 210', 64],
          ['STAT 111', 105], ['DCIT 201', 90], ['dcit201', 50]];
foreach ($tests as [$code, $score]) {
    $result = $record->addScore($code, $score) ? 'added' : 'rejected';
    echo "addScore($code, $score): $result\n";
}

echo "Courses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
echo "DCIT 201 score: {$record->getScore('DCIT 201')}\n";
foreach (['DCIT 201', 'MATH 121', 'CBAS 210', 'UGRC 110'] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}\n";
}

try {
    new StudentRecord('123', 'Ama');
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}
try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}
try {
    $record->scores['DCIT 201'] = 100;
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
