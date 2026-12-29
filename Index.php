<?php

declare(strict_types=1);

require __DIR__ . '/StudentRecord.php';

header('Content-Type: text/plain');

function show(string $action, bool $added): void
{
    echo $action . ': ' . ($added ? 'added' : 'rejected') . PHP_EOL;
}

$record = new StudentRecord('10987654', '  Ama Mensah  ');
echo "Record for {$record->getName()} ({$record->studentId})" . PHP_EOL;

show('DCIT 201, score 85', $record->addScore('DCIT 201', 85));
show('DCIT 203, score 72.5', $record->addScore('DCIT 203', 72.5));
show('MATH 223, score 64', $record->addScore('MATH 223', 64));
show('DCIT 205, score 105 (above 100)', $record->addScore('DCIT 205', 105));
show('DCIT 201 again (duplicate)', $record->addScore('DCIT 201', 90));
show('dcit201 (bad format)', $record->addScore('dcit201', 70));

echo "Courses: {$record->getCourseCount()}" . PHP_EOL;
echo "Average: {$record->getAverage()}" . PHP_EOL;

foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 111'] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}" . PHP_EOL;
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Empty name: ' . $e->getMessage() . PHP_EOL;
}

try {
    $record->scores['DCIT 201'] = 100;
} catch (Error $e) {
    echo 'Access to $scores: ' . $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo 'Change $studentId: ' . $e->getMessage() . PHP_EOL;
}