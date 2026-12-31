<?php

declare(strict_types=1);

// SPDX-FileCopyrightText: 2026 Justas Arbatauskis
// SPDX-License-Identifier: AGPL-3.0-or-later

use OCA\InchMm\Service\InchFraction;
use OCA\InchMm\Service\Size;

foreach (['Size', 'InchFraction'] as $class) {
	require __DIR__ . '/../lib/Service/' . $class . '.php';
}

$failed = 0;
$check = static function (string $what, bool $ok) use (&$failed): void {
	echo $ok ? 'ok    ' : 'FAIL  ', $what, PHP_EOL;
	$failed += $ok ? 0 : 1;
};
$mm = static fn (string $text): ?float => ($size = Size::parse($text)) === null ? null : round($size->millimetres(), 6);

$inches = [
	'3/8 in' => 9.525, '3/8' => 9.525, '3/8"' => 9.525, ' 1 1/2 inch ' => 38.1, '1-1/2″' => 38.1,
	'0.375 in' => 9.525, '0,5 in' => 12.7, '2 IN' => 50.8, '3/8 col' => 9.525,
];
foreach ($inches as $text => $expected) {
	$check("$text is $expected mm", $mm((string)$text) === $expected);
}
$check('13 mm stays 13 mm', $mm('13 mm') === 13.0);
$check('9,5mm without a space', $mm('9,5mm') === 9.5);
$check('25.4 mm is one inch', Size::parse('25.4 mm')?->inches() === 1.0);
foreach (['', '13', 'in', '3/0 in', '3/8 kg', '1/2/3', 'report 2026', '10 mmm', '-5 mm', '99999999 mm'] as $text) {
	$check("\"$text\" is not a size", Size::parse($text) === null);
}
$check('13 mm is close to 33/64', InchFraction::nearest(13)->text() === '33/64');
$check('10 mm in sixteenths is 3/8', InchFraction::nearest(10, 16)->text() === '3/8');
$check('38.1 mm is 1 1/2', InchFraction::nearest(38.1)->text() === '1 1/2');
$check('50.8 mm is 2', InchFraction::nearest(50.8)->text() === '2');
$check('a very small size is 0', InchFraction::nearest(0.1)->text() === '0');
$table = InchFraction::table(2);
$check('the table runs from 1/16 to 2 inches', count($table) === 32 && $table[0]->text() === '1/16' && $table[31]->text() === '2');

exit($failed === 0 ? 0 : 1);
