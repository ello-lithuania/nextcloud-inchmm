<?php

declare(strict_types=1);

// SPDX-FileCopyrightText: 2026 Justas Arbatauskis
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace OCA\InchMm\Search;

use OCA\InchMm\AppInfo\Application;
use OCA\InchMm\Service\Size;
use OCA\InchMm\Service\SizeText;
use OCP\IL10N;
use OCP\IURLGenerator;
use OCP\IUser;
use OCP\Search\IProvider;
use OCP\Search\ISearchQuery;
use OCP\Search\SearchResult;
use OCP\Search\SearchResultEntry;

/** Answers searches such as "3/8 in" or "13 mm" and stays silent for everything else. */
class SizeSearchProvider implements IProvider {
	public function __construct(
		private IL10N $l,
		private IURLGenerator $url,
		private SizeText $text,
	) {
	}

	public function getId(): string {
		return Application::APP_ID;
	}

	public function getName(): string {
		return $this->l->t('Inch and Millimetre');
	}

	public function getOrder(string $route, array $routeParameters): ?int {
		return str_starts_with($route, Application::APP_ID . '.') ? -1 : 60;
	}

	public function search(IUser $user, ISearchQuery $query): SearchResult {
		$size = Size::parse($query->getTerm());
		$entries = $size === null ? [] : [
			new SearchResultEntry(
				$this->url->getAbsoluteURL($this->url->imagePath(Application::APP_ID, 'item.svg')),
				$this->text->result($size),
				$this->text->nearest($size),
				$this->url->linkToRouteAbsolute('inchmm.page.index', ['size' => $query->getTerm()]),
			),
		];
		return SearchResult::complete($this->getName(), $entries);
	}
}
