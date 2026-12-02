<?php
require_once __DIR__ . '/../src/functions.php';
$version = '1.0';
$date = date('d.m.Y');
[$headers, $employees] = loadEmployees(__DIR__ . '/../data/employees.csv');
$total = count($employees);
$filter = inputValue($_GET, 'search');
$filtered = array_filter($employees, function ($row) use ($filter) {
    return $filter === '' || stripos(implode(' ', $row), $filter) !== false || (function_exists('mb_stripos') && mb_stripos(implode(' ', $row), $filter) !== false);
});
$fields = ['name' => 'ФИО', 'email' => 'Email', 'department' => 'Отдел', 'experience' => 'Стаж (лет)'];
$values = [];
foreach ($fields as $key => $label) $values[$key] = inputValue($_POST, $key);
$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';
$errors = $submitted ? validateInput($values) : [];
$success = $submitted && !$errors;
?>
<!DOCTYPE html>
<html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Заявки сотрудников</title><link rel="stylesheet" href="style.css"></head>
<body><header><strong>Практическая работа №4</strong><span>PHP · <?= e($version) ?> · <?= e($date) ?></span></header>
<main><section><h1>Заявки сотрудников</h1><p>Всего сотрудников: <?= e($total) ?></p><a href="#employees">К списку сотрудников</a></section>
<section><h2>Заявка сотрудника</h2>
<?php if ($errors): ?><div class="error" role="alert"><strong>Исправьте ошибки:</strong><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<?php if ($success): ?><div class="success"><strong>Заявка успешно обработана</strong><p><?= e($values['name']) ?> — <?= e($values['experience']) ?> лет</p><p><?= e($values['email']) ?> · <?= e($values['department']) ?></p></div><?php endif; ?>
<form method="post" novalidate><?php foreach ($fields as $key => $label): ?><label for="<?= e($key) ?>"><?= e($label) ?></label><input id="<?= e($key) ?>" name="<?= e($key) ?>" value="<?= e($values[$key]) ?>" <?= $key === 'experience' ? 'inputmode="numeric"' : '' ?>><?php if (isset($errors[$key])): ?><small class="error-text"><?= e($errors[$key]) ?></small><?php endif; ?><?php endforeach; ?><button>Отправить заявку</button></form></section>
<section id="employees"><h2>Сотрудники</h2><form method="get" class="search"><label for="search">Поиск по таблице</label><input id="search" name="search" value="<?= e($filter) ?>"><button>Найти</button><a href="/">Сбросить</a></form><p>Найдено: <?= e(count($filtered)) ?></p><div class="table-wrap"><table><thead><tr><?php foreach ($headers as $heading): ?><th><?= e($heading) ?></th><?php endforeach; ?></tr></thead><tbody><?php foreach ($filtered as $row): ?><tr><?php foreach ($row as $value): ?><td><?= e($value) ?></td><?php endforeach; ?></tr><?php endforeach; ?><?php if (!$filtered): ?><tr><td colspan="<?= max(1, count($headers)) ?>">Записи не найдены</td></tr><?php endif; ?></tbody></table></div></section></main></body></html>
