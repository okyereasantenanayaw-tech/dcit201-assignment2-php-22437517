<?php
// Nana Yaw Okyere-Asante, 22437517 - Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function tryAdd(StudentRecord $record, string $code, float $score): void
{
    $result = $record->addScore($code, $score) ? 'added' : 'rejected';
    echo "addScore('$code', $score): $result\n";
}

$record = new StudentRecord('22437517', '  Nana Yaw Okyere-Asante  ');
echo "Student: {$record->getName()} ({$record->studentId})\n";
echo "Average with no scores: {$record->getAverage()}\n\n";

echo "Valid scores\n";
tryAdd($record, 'DCIT 201', 85);
tryAdd($record, 'DCIT 203', 72.5);
tryAdd($record, 'MATH 223', 64);
tryAdd($record, 'UGBS 303', 78);

echo "\nInvalid scores\n";
tryAdd($record, 'DCIT 205', 105);
tryAdd($record, 'DCIT 207', -1);
tryAdd($record, 'DCIT 201', 90);
tryAdd($record, 'dcit201', 70);

echo "\nCourses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
echo "Score for DCIT 201: {$record->getScore('DCIT 201')}\n\n";

foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'UGBS 303', 'DCIT 205'] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}\n";
}

echo "\nCases that should fail\n";

try {
    new StudentRecord('1234', 'Ama Mensah');
} catch (InvalidArgumentException $e) {
    echo "Bad ID: {$e->getMessage()}\n";
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}

try {
    var_dump($record->scores);
} catch (Error $e) {
    echo "Private access: {$e->getMessage()}\n";
}

try {
    $record->studentId = '99999999';
} catch (Error $e) {
    echo "Readonly change: {$e->getMessage()}\n";
}
