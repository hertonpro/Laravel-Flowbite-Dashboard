{{--
	Barres horizontales classées (une seule série, une seule couleur).
	Props : items = [['label' => 'Accueil', 'value' => 36, 'hint' => '/'], …], unit = 'vues', empty = message si vide
--}}
@props(["items", "unit" => "", "empty" => "Pas encore de données sur cette période.", "color" => "--series-1"])

@php
	$max = max(array_column($items, "value") ?: [0]);
	$total = array_sum(array_column($items, "value"));
@endphp

<div class="viz-root">
	@if (!$total)
		<p class="py-6 text-center text-sm" style="color: var(--text-secondary)">{{ $empty }}</p>
	@else
		<ul class="space-y-2.5">
			@foreach ($items as $item)
				@php
					$pct = $max ? ($item["value"] / $max) * 100 : 0;
					$share = $total ? round(($item["value"] / $total) * 100) : 0;
				@endphp
				<li class="group rounded-md px-1 py-0.5 transition-colors hover:bg-gray-50 dark:hover:bg-gray-700/40"
					title="{{ $item["label"] }}{{ isset($item["hint"]) ? " (" . $item["hint"] . ")" : "" }} : {{ number_format($item["value"], 0, ",", " ") }} {{ $unit }} ({{ $share }} %)">
					<div class="mb-1 flex items-baseline justify-between gap-3 text-sm">
						<span class="truncate" style="color: var(--text-primary)">{{ $item["label"] }}</span>
						<span class="shrink-0" style="color: var(--text-secondary); font-variant-numeric: tabular-nums">
							<span class="font-semibold" style="color: var(--text-primary)">{{ number_format($item["value"], 0, ",", " ") }}</span>
							<span class="ml-1 text-xs">{{ $share }} %</span>
						</span>
					</div>
					<div class="h-2 w-full rounded-full" style="background: var(--grid)">
						<div class="h-2 rounded-r-[4px] rounded-l-full transition-[filter] group-hover:brightness-110"
							style="width: {{ max($pct, $item["value"] > 0 ? 2 : 0) }}%; background: var({{ $color }})"></div>
					</div>
				</li>
			@endforeach
		</ul>
	@endif
</div>
