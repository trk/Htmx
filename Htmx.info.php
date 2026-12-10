<?php

declare(strict_types=1);

namespace ProcessWire;

return [
	'title' => 'HTMX',
	'version' => 219,
	'summary' => 'HTMX v4 integration: native Request/Response API (HX-Request-Type, HX-Source, HX-Reselect, deferred triggers, <hx-partial>), state-aware Components, OOB swaps, Morph/TextContent swaps, and SSE/WS extensions.',
	'href' => 'https://github.com/trk/Htmx',
	'author' => 'Iskender TOTOGLU @trk @ukyo',
	'requires' => [
		'PHP>=8.4',
		'ProcessWire>=3.0.271'
	],
	'installs' => [],
	'permissions' => [],
	'icon' => 'code',
	'autoload' => true,
	'singular' => true
];
