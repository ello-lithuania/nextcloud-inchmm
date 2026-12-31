<?php

declare(strict_types=1);

// SPDX-FileCopyrightText: 2026 Justas Arbatauskis
// SPDX-License-Identifier: AGPL-3.0-or-later

use OCP\IURLGenerator;
use OCP\Server;
use OCP\Util;

/** @var array $_ */
/** @var \OCP\IL10N $l */

Util::addStyle('inchmm', 'main');
?>
<div id="app-content" class="inchmm">
	<header class="inchmm__header">
		<h2><?php p($l->t('Inch and Millimetre')) ?></h2>
		<p><?php p($l->t('Type a size with its unit. You can also type it in the search at the top of any page.')) ?></p>
	</header>

	<form method="get" action="<?php p(Server::get(IURLGenerator::class)->linkToRoute('inchmm.page.index')) ?>" class="inchmm__form">
		<label for="inchmm-size"><?php p($l->t('Size')) ?></label>
		<input id="inchmm-size" name="size" type="text" maxlength="40" required placeholder="3/8 in, 1 1/2 in, 13 mm" value="<?php p($_['size']) ?>">
		<button type="submit" class="primary"><?php p($l->t('Convert')) ?></button>
	</form>

	<div role="status">
		<?php if ($_['result'] !== '') { ?>
		<p class="inchmm__result"><?php p($_['result']) ?></p>
		<p><?php p($_['nearest']) ?></p>
		<?php } elseif ($_['size'] !== '') { ?>
		<p><?php p($l->t('This is not a size. Write it like 3/8 in or 13 mm.')) ?></p>
		<?php } ?>
	</div>

	<table class="inchmm__table">
		<caption><?php p($l->t('Inch sizes and the closest metric tool')) ?></caption>
		<thead>
			<tr>
				<th scope="col"><?php p($l->t('Inch')) ?></th>
				<th scope="col"><?php p($l->t('Exact size, mm')) ?></th>
				<th scope="col"><?php p($l->t('Closest whole size, mm')) ?></th>
				<th scope="col"><?php p($l->t('The metric size is')) ?></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($_['rows'] as $row) { ?>
			<tr>
				<th scope="row"><?php p($row['inch']) ?></th>
				<td><?php p($row['mm']) ?></td>
				<td><?php p($row['nearest']) ?></td>
				<td><?php p($row['difference']) ?></td>
			</tr>
			<?php } ?>
		</tbody>
	</table>
	<p class="inchmm__note"><?php p($l->t('A spanner that is too large slips and rounds off the nut. Use the exact size when the difference is more than a few tenths of a millimetre.')) ?></p>
</div>
