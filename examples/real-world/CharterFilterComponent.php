<?php declare(strict_types=1);

namespace Htmx\Component;

use Totoglu\Htmx\Component;

/**
 * Aegean Voyages — Stateful Fleet Filter Component (site/components/CharterFilterComponent.php).
 *
 * Demonstrates HKDF-HMAC signed hx__state, read-only query* actions (GET/QUERY),
 * CSRF-protected mutating actions (POST), and <hx-partial> counter updates.
 */
final class CharterFilterComponent extends Component
{
	public string $marina = 'gocek';
	public int $minCabins = 4;
	public int $shortlistCount = 0;

	public function authorize(): bool
	{
		return true;
	}

	public function authorizeAction(string $action): bool
	{
		return in_array($action, ['queryFilter', 'toggleShortlist'], true);
	}

	public function queryFilter(): void
	{
		$req = $this->wire()->htmx->request;
		$this->marina = (string) ($req->input('marina') ?: $this->marina);
		$this->minCabins = max(1, (int) ($req->input('minCabins') ?: $this->minCabins));
	}

	public function toggleShortlist(): void
	{
		$this->shortlistCount++;
		$this->wire()->htmx->fragment->addPartial(
			'#shortlist-badge',
			'<span id="shortlist-badge">' . $this->shortlistCount . '</span>',
			'outerMorph'
		);
		$this->wire()->htmx->response->triggerAfterSwap('aegean:shortlist-updated', [
			'count' => $this->shortlistCount,
		]);
	}
}
