<?php

declare(strict_types=1);

// SPDX-FileCopyrightText: 2026 Justas Arbatauskis
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace OCA\InchMm\Service;

/** Inch sizes the way they are written on tools, such as 3/8 or 1 1/2. */
final class InchFraction {
	private function __construct(
		private int $steps,
		private int $denominator,
	) {
	}

	/** The fraction closest to a size in millimetres. */
	public static function nearest(float $millimetres, int $denominator = 64): self {
		return new self((int)round($millimetres / Size::MM_PER_INCH * $denominator), $denominator);
	}

	/** @return list<self> from 1/16 to $maxInches in steps of 1/16 */
	public static function table(int $maxInches): array {
		return array_map(static fn (int $steps): self => new self($steps, 16), range(1, 16 * $maxInches));
	}

	public function millimetres(): float {
		return $this->steps * Size::MM_PER_INCH / $this->denominator;
	}

	public function text(): string {
		$whole = intdiv($this->steps, $this->denominator);
		$rest = $this->steps % $this->denominator;
		if ($rest === 0) {
			return (string)$whole;
		}
		$divisor = self::commonDivisor($rest, $this->denominator);
		$fraction = intdiv($rest, $divisor) . '/' . intdiv($this->denominator, $divisor);
		return $whole === 0 ? $fraction : $whole . ' ' . $fraction;
	}

	private static function commonDivisor(int $a, int $b): int {
		return $b === 0 ? $a : self::commonDivisor($b, $a % $b);
	}
}
