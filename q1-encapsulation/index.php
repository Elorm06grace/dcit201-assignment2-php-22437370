<?php
// Priscilla Adzoa Yeboah, 22437370, Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function show(string $label, bool $result): void
{
    echo $label . ': ' . ($result ? 'true' : 'false') . PHP_EOL;
}

$student = new StudentRecord('22437370', '  Ama Mensah  ');
echo 'Name: ' . $student->getName() . PHP_EOL;
echo 'Average with no scores: ' . $student->getAverage() . PHP_EOL;

show('Add DCIT 201', $student->addScore('DCIT 201', 85));
show('Add MATH 121', $student->addScore('MATH 121', 72.5));
show('Add CBAS 210', $student->addScore('CBAS 210', 64));
show('Score above 100', $student->addScore('DCIT 203', 105));
show('Score below 0', $student->addScore('DCIT 203', -5));
show('Duplicate course', $student->addScore('DCIT 201', 90));
show('Bad course code', $student->addScore('dcit201', 60));

echo 'Courses: ' . $student->getCourseCount() . PHP_EOL;
echo 'Average: ' . $student->getAverage() . PHP_EOL;
echo 'DCIT 201 score: ' . $student->getScore('DCIT 201') . PHP_EOL;

foreach (['DCIT 201', 'MATH 121', 'CBAS 210', 'DCIT 207'] as $course) {
    echo $course . ' grade: ' . $student->getGrade($course) . PHP_EOL;
}

try {
    $student->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Empty name: ' . $e->getMessage() . PHP_EOL;
}

try {
    new StudentRecord('123', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo 'Bad ID: ' . $e->getMessage() . PHP_EOL;
}

try {
    echo $student->scores['DCIT 201'];
} catch (Error $e) {
    echo 'Outside access: ' . $e->getMessage() . PHP_EOL;
}

try {
    $student->studentId = '11111111';
} catch (Error $e) {
    echo 'Change ID: ' . $e->getMessage() . PHP_EOL;
}
