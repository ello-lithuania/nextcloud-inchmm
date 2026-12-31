<?php

declare(strict_types=1);

// SPDX-FileCopyrightText: 2026 Justas Arbatauskis
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace OCA\InchMm\Service;

use NumberFormatter;
use OCP\IL10N;

class NumberFormat {
	public function __construct(
		private IL10N $l,
	) {
	}

	/** Writes a number the way it is written in the user's region. */
	public function format(float $value, int $decimals = 0): string {
		return $this->write($value, $decimals, $decimals);
	}

	/** Writes a number without zeros at the end: 3 instead of 3.00. */
	public function short(float $value, int $decimals): string {
		return $this->write($value, 0, $decimals);
	}

	private function write(float $value, int $least, int $most): string {
		if (!class_exists(NumberFormatter::class)) {
			$text = number_format($value, $most);
			return $least < $most ? rtrim(rtrim($text, '0'), '.') : $text;
		}
		$formatter = new NumberFormatter($this->l->getLocaleCode(), NumberFormatter::DECIMAL);
		$formatter->setAttribute(NumberFormatter::MIN_FRACTION_DIGITS, $least);
		$formatter->setAttribute(NumberFormatter::MAX_FRACTION_DIGITS, $most);
		return (string)$formatter->format($value);
	}
}
