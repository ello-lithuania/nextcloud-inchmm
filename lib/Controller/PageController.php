<?php

declare(strict_types=1);

// SPDX-FileCopyrightText: 2026 Justas Arbatauskis
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace OCA\InchMm\Controller;

use OCA\InchMm\AppInfo\Application;
use OCA\InchMm\Service\InchFraction;
use OCA\InchMm\Service\NumberFormat;
use OCA\InchMm\Service\Size;
use OCA\InchMm\Service\SizeText;
use OCP\AppFramework\Controller;
use OCP\AppFramework\Http\Attribute\FrontpageRoute;
use OCP\AppFramework\Http\Attribute\NoAdminRequired;
use OCP\AppFramework\Http\Attribute\NoCSRFRequired;
use OCP\AppFramework\Http\Attribute\OpenAPI;
use OCP\AppFramework\Http\TemplateResponse;
use OCP\IRequest;

#[OpenAPI(scope: OpenAPI::SCOPE_IGNORE)]
class PageController extends Controller {
	public function __construct(
		IRequest $request,
		private NumberFormat $number,
		private SizeText $text,
	) {
		parent::__construct(Application::APP_ID, $request);
	}

	#[NoAdminRequired]
	#[NoCSRFRequired]
	#[FrontpageRoute(verb: 'GET', url: '/')]
	public function index(string $size = ''): TemplateResponse {
		$parsed = Size::parse($size);
		$rows = [];
		foreach (InchFraction::table(2) as $fraction) {
			$mm = $fraction->millimetres();
			$rows[] = [
				'inch' => $fraction->text(),
				'mm' => $this->number->format($mm, 3),
				'nearest' => $this->number->format(round($mm)),
				'difference' => $this->text->difference(round($mm) - $mm),
			];
		}
		return new TemplateResponse(Application::APP_ID, 'main', [
			'size' => $size,
			'result' => $parsed === null ? '' : $this->text->result($parsed),
			'nearest' => $parsed === null ? '' : $this->text->nearest($parsed),
			'rows' => $rows,
		]);
	}
}
