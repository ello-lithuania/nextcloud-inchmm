<?php

declare(strict_types=1);

// SPDX-FileCopyrightText: 2026 Justas Arbatauskis
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace OCA\InchMm\Service;

use OCP\IL10N;

/** Writes a converted size in words. */
class SizeText {
	public function __construct(
		private IL10N $l,
		private NumberFormat $number,
	) {
	}

	/** For example "3/8 in = 9.525 mm". */
	public function result(Size $size): string {
		return $size->isInch
			? $this->l->t('%1$s in = %2$s mm', [$this->inches($size), $this->number->format($size->millimetres(), 3)])
			: $this->l->t('%1$s mm = %2$s in', [$this->number->format($size->value, 3), $this->number->format($size->inches(), 4)]);
	}

	/** Names the closest size in the other system and how far away it is. */
	public function nearest(Size $size): string {
		$mm = $size->millimetres();
		if ($size->isInch) {
			return $this->l->t('Closest whole millimetre: %1$s mm (%2$s)', [
				$this->number->format(round($mm)),
				$this->difference(round($mm) - $mm),
			]);
		}
		$fraction = InchFraction::nearest($mm);
		return $this->l->t('Closest inch fraction: %1$s in (%2$s)', [
			$fraction->text(),
			$this->difference($fraction->millimetres() - $mm),
		]);
	}

	public function difference(float $millimetres): string {
		$text = $this->number->format(abs($millimetres), 3);
		if (round($millimetres, 3) == 0) {
			return $this->l->t('the same size');
		}
		return $millimetres > 0
			? $this->l->t('%s mm larger', [$text])
			: $this->l->t('%s mm smaller', [$text]);
	}

	/** Shows an exact fraction as a fraction and anything else as a decimal number. */
	private function inches(Size $size): string {
		$fraction = InchFraction::nearest($size->millimetres());
		return abs($fraction->millimetres() - $size->millimetres()) < 1e-9
			? $fraction->text()
			: $this->number->format($size->value, 4);
	}
}
