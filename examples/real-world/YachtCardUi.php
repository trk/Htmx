<?php declare(strict_types=1);

namespace Htmx\Ui;

use Totoglu\Htmx\Ui;

/**
 * Aegean Voyages — Stateless Yacht Card UI Element (site/ui/YachtCardUi.php).
 *
 * Uses HtmxCache Shape compilation, Zones/Slots, and Pre-Cache Value Gate.
 */
final class YachtCardUi extends Ui
{
	public array $shapeParams = ['tag', 'variant'];
	public array $slotParams = ['title', 'marina', 'rate'];
	protected array $zones = ['header', 'body', 'footer'];
	protected array $defaultZones = ['badge' => 'header', 'title' => 'body', 'cta' => 'footer'];
	protected array $valueGateKeys = ['title'];

	protected function resolveShape(): array
	{
		return [
			'tag' => (string) ($this->param('tag') ?? 'article'),
			'variant' => (string) ($this->param('variant') ?? 'default'),
		];
	}

	protected function compileTemplate(array $shape): string
	{
		$tag = $shape['tag'] === 'div' ? 'div' : 'article';
		$variantClass = $shape['variant'] === 'featured' ? 'aegean-card--featured' : 'aegean-card';

		return 'static function (array $s, array $attrs, string $children): string {'
			. '$sanitizer = \ProcessWire\wire()->sanitizer;'
			. '$title = $sanitizer->entities((string) ($s["title"] ?? ""));'
			. '$marina = $sanitizer->entities((string) ($s["marina"] ?? ""));'
			. '$rate = $sanitizer->entities((string) ($s["rate"] ?? ""));'
			. 'return "<' . $tag . ' class=\"' . $variantClass . '\"><h3>{$title}</h3><p>{$marina} · {$rate}</p>{$children}</' . $tag . '>";'
			. '};';
	}
}
