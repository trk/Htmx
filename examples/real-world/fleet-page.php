<?php declare(strict_types=1);

namespace ProcessWire;

use Htmx\Component\CharterFilterComponent;
use Htmx\Ui\YachtCardUi;

/**
 * Aegean Voyages — Fleet Template Rendering HTMX Components & Stateless UI.
 */
$htmx = $wire->htmx;
$htmx->use(['hx-preload', 'hx-pending'], hyperscript: false);

echo $htmx->renderComponent(CharterFilterComponent::class, [
	'marina' => 'gocek',
	'minCabins' => 4,
]);

echo YachtCardUi::make([
	'variant' => 'featured',
	'title' => 'Gulet Blue Horizon',
	'marina' => 'Gocek Marina',
	'rate' => 'EUR 14,700 / week',
])->memo(true)->renderIfHasValue();
