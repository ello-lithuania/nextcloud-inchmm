<?php

declare(strict_types=1);

// SPDX-FileCopyrightText: 2026 Justas Arbatauskis
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace OCA\InchMm\Service;

/** A size as it was typed: a number of inches or of millimetres. */
final class Size {
	public const MM_PER_INCH = 25.4;
	private const MAX = 1_000_000;

	private const INCH_UNITS = ['in', 'in.', 'inch', 'inches', '"', '″', '”', "''", 'col', 'col.', 'colis', 'coliai', 'colių'];
	private const MM_UNITS = ['mm', 'mm.', 'millimetre', 'millimetres', 'millimeter', 'millimeters'];

	private function __construct(
		public readonly float $value,
		public readonly bool $isInch,
	) {
	}

	/**
	 * Reads "3/8 in", "1 1/2", "1-1/2″", "0.375 inch" or "9,5 mm".
	 * A fraction is taken as inches; a plain number without a unit is not a size.
	 */
	public static function parse(string $text): ?self {
		$pattern = '~^(?:(?<whole>\d{1,7})(?:\s+|\s*-\s*))?(?<top>\d{1,7})\s*/\s*(?<bottom>\d{1,7})\s*(?<unit>\D*)$~u';
		$text = mb_strtolower(trim($text));
		if (preg_match($pattern, $text, $m) === 1) {
			if ((int)$m['bottom'] === 0) {
				return null;
			}
			$value = (int)$m['whole'] + (int)$m['top'] / (int)$m['bottom'];
			$unit = trim($m['unit']) ?: 'in';
		} elseif (preg_match('~^(?<number>\d{1,7}(?:[.,]\d{1,9})?)\s*(?<unit>\D+)$~u', $text, $m) === 1) {
			$value = (float)str_replace(',', '.', $m['number']);
			$unit = trim($m['unit']);
		} else {
			return null;
		}

		$isInch = in_array($unit, self::INCH_UNITS, true);
		if ((!$isInch && !in_array($unit, self::MM_UNITS, true)) || $value > self::MAX) {
			return null;
		}
		return new self($value, $isInch);
	}

	public function inches(): float {
		return $this->isInch ? $this->value : $this->value / self::MM_PER_INCH;
	}

	public function millimetres(): float {
		return $this->isInch ? $this->value * self::MM_PER_INCH : $this->value;
	}
}
