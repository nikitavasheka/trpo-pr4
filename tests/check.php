<?php
require_once __DIR__ . '/../src/functions.php';
$cases = json_decode(file_get_contents(__DIR__ . '/../data/form_cases.json'), true, 512, JSON_THROW_ON_ERROR);
$failed = 0;
foreach ($cases as $case) {
    $values = ['name' => inputValue($case, 'name'), 'experience' => inputValue($case, 'experience'), 'email' => 'ivan@example.test', 'department' => 'Разработка'];
    $valid = !validateInput($values);
    $ok = $valid === $case['valid'];
    echo $case['case'] . ': ' . ($ok ? 'OK' : 'FAIL') . PHP_EOL;
    if (!$ok) $failed++;
}
exit($failed ? 1 : 0);
