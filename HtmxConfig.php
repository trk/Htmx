<?php

declare(strict_types=1);

namespace ProcessWire;

/**
 * Module configuration for `Htmx` (`Modules > Configure > Htmx`).
 */
class HtmxConfig extends ModuleConfig
{
	/**
	 * @return array<string, mixed>
	 */
	public function getDefaults(): array
	{
		return [
			'loadFrontendAssets' => true,
			'loadHyperscript' => false,
			'endpointUrl' => '/hx/req',
			'componentsPath' => 'components/',
			'uiPath' => 'ui/',
			'autoFlashMessages' => true,
			'autoExtractTargets' => false,
			'allowComponentPaths' => false,
			'extensions' => [],
			'tracySupport' => true,
			'cacheEnabled' => true,
			'cacheMaxShapesPerClass' => 64,
		];
	}

	public function getInputfields(): InputfieldWrapper
	{
		$inputfields = $this->wire(new InputfieldWrapper());
		$modules = $this->wire()->modules;
		$data = array_merge($this->getDefaults(), $this->getArray());
		$htmx = $modules->get('Htmx');

		/** @var InputfieldText $f */
		$f = $modules->get('InputfieldText');
		$f->attr('name', 'endpointUrl');
		$f->label = $this->_('HTMX Component Endpoint URL');
		$f->description = $this->_('The dedicated stateless path where HTMX Component POST/QUERY actions are dispatched to (e.g. `hx/req`). Must be a valid URI path.');
		$f->value = (string) ($data['endpointUrl'] ?? '/hx/req');
		$f->columnWidth = 100;
		$inputfields->add($f);

		/** @var InputfieldText $f */
		$f = $modules->get('InputfieldText');
		$f->attr('name', 'componentsPath');
		$f->label = $this->_('Components Directory Path');
		$f->description = $this->_('The directory relative to your `site/` folder where HTMX components are stored. Default is `components/`. If this directory exists, classes inside it will be registered under the `Htmx\Component` namespace.');
		$f->value = (string) ($data['componentsPath'] ?? 'components/');
		$f->columnWidth = 50;
		$inputfields->add($f);

		/** @var InputfieldText $f */
		$f = $modules->get('InputfieldText');
		$f->attr('name', 'uiPath');
		$f->label = $this->_('UI Directory Path');
		$f->description = $this->_('The directory relative to your `site/` folder where UI elements are stored. Default is `ui/`. If this directory exists, classes inside it will be registered under the `Htmx\Ui` namespace.');
		$f->value = (string) ($data['uiPath'] ?? 'ui/');
		$f->columnWidth = 50;
		$inputfields->add($f);

		/** @var InputfieldCheckbox $f */
		$f = $modules->get('InputfieldCheckbox');
		$f->attr('name', 'allowComponentPaths');
		$f->label = $this->_('Allow Component Paths in File Render');
		$f->description = $this->_('When enabled, the configured components and UI directories will be automatically added to `allowedPaths` in `$files->render()`.');
		$f->attr('checked', !empty($data['allowComponentPaths']) ? 'checked' : '');
		$f->columnWidth = 100;
		$inputfields->add($f);

		/** @var InputfieldCheckbox $f */
		$f = $modules->get('InputfieldCheckbox');
		$f->attr('name', 'loadFrontendAssets');
		$f->label = $this->_('Load Frontend Assets');
		$f->description = $this->_('Check to inject HTMX scripts into `<head>` dynamically on frontend pages.');
		$f->attr('checked', !empty($data['loadFrontendAssets']) ? 'checked' : '');
		$f->columnWidth = 50;
		$inputfields->add($f);

		/** @var InputfieldCheckbox $f */
		$f = $modules->get('InputfieldCheckbox');
		$f->attr('name', 'loadHyperscript');
		$f->label = $this->_('Load _hyperscript');
		$f->description = $this->_('Check to inject the `_hyperscript` library alongside HTMX on frontend pages (Always active in Admin).');
		$f->attr('checked', !empty($data['loadHyperscript']) ? 'checked' : '');
		$f->columnWidth = 50;
		$inputfields->add($f);

		/** @var InputfieldCheckbox $f */
		$f = $modules->get('InputfieldCheckbox');
		$f->attr('name', 'autoFlashMessages');
		$f->label = $this->_('Auto Flash Messages to HTMX');
		$f->description = $this->_('When enabled, ProcessWire notices will be transformed into deferred `pw-messages` HTMX client events (dispatched after swap).');
		$f->attr('checked', !empty($data['autoFlashMessages']) ? 'checked' : '');
		$f->columnWidth = 50;
		$inputfields->add($f);

		/** @var InputfieldCheckbox $f */
		$f = $modules->get('InputfieldCheckbox');
		$f->attr('name', 'autoExtractTargets');
		$f->label = $this->_('Auto Target Extraction (Partial Rendering)');
		$f->description = $this->_('When enabled, the module will try to auto-extract the HTML matching `HX-Target` from the final full page render if it is a standard HTMX request.');
		$f->attr('checked', !empty($data['autoExtractTargets']) ? 'checked' : '');
		$f->columnWidth = 50;
		$inputfields->add($f);

		/** @var InputfieldCheckbox $f */
		$f = $modules->get('InputfieldCheckbox');
		$f->attr('name', 'tracySupport');
		$f->label = $this->_('Tracy Debug Bar Support (Debug Only)');
		$f->description = $this->_('When enabled and ProcessWire debug mode is on, adds an HTMX Tracy panel and emits debug response headers.');
		$f->attr('checked', !empty($data['tracySupport']) ? 'checked' : '');
		$f->columnWidth = 100;
		$inputfields->add($f);

		/** @var InputfieldCheckboxes $f */
		$f = $modules->get('InputfieldCheckboxes');
		$f->attr('name', 'extensions');
		$f->label = $this->_('Enable HTMX v4 Extensions');
		$f->description = $this->_('Check which HTMX v4 extensions you want injected locally. Only extensions currently bundled with this module are listed.');

		$extDir = __DIR__ . '/resources/htmx/ext/';
		$extLabels = [
			'hx-ws'                => $this->_('WebSockets — Bi-directional server communication.'),
			'hx-sse'               => $this->_('Server-Sent Events — Uni-directional streams.'),
			'hx-head'              => $this->_('Head Merge — Merge <head> tags during swaps.'),
			'hx-preload'           => $this->_('Preload — Background link preloading.'),
			'hx-targets'           => $this->_('Response Targets — Swap to multiple targets at once.'),
			'hx-prompt'            => $this->_('Prompt — Interactive prompt dialog support.'),
			'hx-csp'               => $this->_('CSP — Nonce-based Content Security Policy support.'),
			'hx-alpine-compat'     => $this->_('Alpine Compat — Alpine.js interop helper.'),
			'hx-multipart'         => $this->_('Multipart — Robust file upload encoding helper.'),
			'hx-history-cache'     => $this->_('History Cache — Aggressive bfcache-style history restore.'),
			'hx-live'              => $this->_('Live — Declarative live region/polling helpers.'),
			'hx-browser-indicator' => $this->_('Browser Indicator — Native favicon/title busy indicators.'),
			'hx-download'          => $this->_('Download — Trigger file downloads from responses.'),
			'hx-pending'           => $this->_('Pending — Declarative busy-state class management.'),
			'hx-ptag'              => $this->_('P-Tag — Wrap inline text nodes in paragraphs.'),
			'hx-upsert'            => $this->_('Upsert — Insert OR update rows by selector.'),
		];

		$availableExts = [];
		if (is_dir($extDir)) {
			foreach (glob($extDir . '*.js') ?: [] as $file) {
				$base = basename($file, '.js');
				if (str_ends_with($base, '.min') || str_ends_with($base, '.map')) {
					continue;
				}
				$availableExts[$base] = true;
			}
			foreach (glob($extDir . '*.min.js') ?: [] as $file) {
				$base = basename($file, '.min.js');
				$availableExts[$base] = true;
			}
		}
		ksort($availableExts);

		foreach (array_keys($availableExts) as $ext) {
			$label = $extLabels[$ext] ?? ucfirst(str_replace(['hx-', '-'], ['', ' '], $ext));
			$f->addOption($ext, "{$ext} — {$label}");
		}

		$selectedExts = $htmx instanceof Htmx
			? $htmx->getNormalizedExtensions()
			: (is_array($data['extensions'] ?? null) ? array_values(array_filter($data['extensions'], 'is_string')) : []);
		$f->value = $selectedExts;
		$inputfields->add($f);

		$user = $this->wire()->user;
		if (
			$htmx instanceof Htmx
			&& isset($htmx->request)
			&& !$htmx->request->isDemoMode()
			&& $htmx->request->isPost()
			&& $user->isSuperuser()
			&& $htmx->request->validateCsrf(false)
		) {
			$cacheAction = $htmx->request->post('_htmx_cache_action', ['clear', 'prune'], '');
			if ($cacheAction === 'clear') {
				$removed = $htmx->cache->clear();
				$this->message(sprintf($this->_('HtmxCache cleared (%d compiled cache files removed).'), $removed));
			} elseif ($cacheAction === 'prune') {
				$pruned = $htmx->cache->prune();
				$this->message(sprintf($this->_('HtmxCache pruned (%d stale cache files removed).'), $pruned));
			}
		}

		/** @var InputfieldFieldset $cacheFs */
		$cacheFs = $modules->get('InputfieldFieldset');
		$cacheFs->label = $this->_('HtmxCache — UI & Component Compilation Cache');
		$cacheFs->icon = 'bolt';

		/** @var InputfieldCheckbox $f */
		$f = $modules->get('InputfieldCheckbox');
		$f->attr('name', 'cacheEnabled');
		$f->label = $this->_('Enable HtmxCache Compilation');
		$f->description = $this->_('Compiles UI element shapes, zone layouts, and Component reflection schemas into OPcache-backed PHP files under `site/assets/cache/Htmx/`.');
		$f->attr('checked', !empty($data['cacheEnabled']) ? 'checked' : '');
		$f->columnWidth = 50;
		$cacheFs->add($f);

		/** @var InputfieldInteger $f */
		$f = $modules->get('InputfieldInteger');
		$f->attr('name', 'cacheMaxShapesPerClass');
		$f->label = $this->_('Max Compiled Shapes per UI Class (LRU Cap)');
		$f->description = $this->_('Maximum number of compiled `.php` shape variants retained per UI class before older unused shapes are automatically evicted.');
		$f->value = max(4, (int) ($data['cacheMaxShapesPerClass'] ?: 64));
		$f->columnWidth = 50;
		$cacheFs->add($f);

		if ($htmx instanceof Htmx) {
			$stats = $htmx->cache->stats();
			$kb = number_format($stats['totalBytes'] / 1024, 2);
			/** @var InputfieldRadios $f */
			$f = $modules->get('InputfieldRadios');
			$f->attr('name', '_htmx_cache_action');
			$f->label = $this->_('Cache Maintenance');
			$f->description = sprintf(
				$this->_('Active cache directory: `%1$s` — UI shape files: %2$d, Component cache files: %3$d, Total size: %4$s KB.'),
				$stats['path'],
				$stats['uiFiles'],
				$stats['componentFiles'],
				$kb
			);
			$f->addOption('', $this->_('No action'));
			$f->addOption('prune', $this->_('Prune stale cache files'));
			$f->addOption('clear', $this->_('Clear all compiled cache files'));
			$f->attr('value', '');
			if ($htmx->request->isDemoMode()) {
				$f->attr('disabled', 'disabled');
				$f->collapsed = Inputfield::collapsedNoLocked;
			}
			$cacheFs->add($f);
		}

		$inputfields->add($cacheFs);

		return $inputfields;
	}
}
