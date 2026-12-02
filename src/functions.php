<?php
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function employeeRow($headers, $row) {
    return count($headers) === count($row) ? array_combine($headers, $row) : null;
}
function loadEmployees($path) {
    $file = fopen($path, 'r');
    $first = fgets($file);
    if ($first === false) { fclose($file); return [[], []]; }
    $delimiter = substr_count($first, ';') > substr_count($first, ',') ? ';' : ',';
    rewind($file);
    $headers = fgetcsv($file, 0, $delimiter, '"', '');
    $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);
    $rows = [];
    while (($row = fgetcsv($file, 0, $delimiter, '"', '')) !== false) {
        $employee = employeeRow($headers, $row);
        if ($employee !== null) $rows[] = $employee;
    }
    fclose($file);
    return [$headers, $rows];
}
function inputValue($source, $key) {
    $value = $source[$key] ?? '';
    return is_scalar($value) ? trim((string)$value) : '';
}
function validateInput($values) {
    $errors = [];
    if ($values['name'] === '') $errors['name'] = 'Введите ФИО';
    elseif (preg_match_all('/./us', $values['name']) > 100) $errors['name'] = 'Не более 100 символов';
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Введите корректный email';
    if ($values['department'] === '') $errors['department'] = 'Укажите отдел';
    elseif (preg_match_all('/./us', $values['department']) > 100) $errors['department'] = 'Не более 100 символов';
    if (filter_var($values['experience'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 50]]) === false) $errors['experience'] = 'Введите целое число от 0 до 50';
    return $errors;
}
