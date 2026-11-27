{{--
	Courbe temporelle (1 à 2 séries de même unité, un seul axe).
	Props :
	  points : [['label' => '01 nov', 'long' => 'samedi 01 novembre', 'k1' => 3, 'k2' => 8], …]
	  series : [['key' => 'visitors', 'name' => 'Visiteurs', 'var' => '--series-1'], …]
	Survol : réticule vertical + infobulle. Données aussi disponibles en tableau (accessibilité).
--}}
@props(["points", "series", "id" => "chart-" . Str::random(6), "height" => 260])

@php
	$W = 800;
	$H = $height;
	$padL = 44;
	$padR = 64; // place pour les étiquettes directes en fin de courbe
	$padT = 16;
	$padB = 30;
	$n = max(count($points), 1);
	$innerW = $W - $padL - $padR;
	$innerH = $H - $padT - $padB;

	$max = 0;
	foreach ($points as $p) {
	    foreach ($series as $s) {
	        $max = max($max, $p[$s["key"]]);
	    }
	}
	// Échelle « ronde » : 4 graduations
	$niceStep = function ($raw) {
	    if ($raw <= 0) {
	        return 1;
	    }
	    $pow = 10 ** floor(log10($raw));
	    foreach ([1, 2, 2.5, 5, 10] as $m) {
	        if ($raw <= $m * $pow) {
	            return $m * $pow;
	        }
	    }
	    return 10 * $pow;
	};
	$step = $niceStep(max($max, 4) / 4);
	$yMax = $step * 4;

	$x = fn($i) => $padL + ($n > 1 ? ($i * $innerW) / ($n - 1) : $innerW / 2);
	$y = fn($v) => $padT + $innerH - ($v / $yMax) * $innerH;

	$paths = [];
	foreach ($series as $s) {
	    $d = "";
	    foreach ($points as $i => $p) {
	        $d .= ($i ? " L" : "M") . round($x($i), 1) . " " . round($y($p[$s["key"]]), 1);
	    }
	    $paths[$s["key"]] = $d;
	}

	// ~6 étiquettes de dates réparties
	$labelEvery = max(1, (int) ceil($n / 6));
	$last = $n - 1;

	// Étiquettes directes en fin de courbe, écartées si elles se chevauchent
	$endLabels = [];
	foreach ($series as $s) {
	    $endLabels[$s["key"]] = $y($points[$last][$s["key"]] ?? 0);
	}
	if (count($endLabels) === 2) {
	    [$a, $b] = array_keys($endLabels);
	    if (abs($endLabels[$a] - $endLabels[$b]) < 14) {
	        $mid = ($endLabels[$a] + $endLabels[$b]) / 2;
	        $up = $endLabels[$a] <= $endLabels[$b] ? $a : $b;
	        $down = $up === $a ? $b : $a;
	        $endLabels[$up] = $mid - 7;
	        $endLabels[$down] = $mid + 7;
	    }
	}
@endphp

<div class="viz-root relative" id="{{ $id }}">
	{{-- Légende (toujours présente pour ≥ 2 séries) --}}
	@if (count($series) > 1)
		<ul class="mb-3 flex flex-wrap gap-x-5 gap-y-1 text-sm" style="color: var(--text-secondary)">
			@foreach ($series as $s)
				<li class="flex items-center gap-2">
					<span class="inline-block h-[3px] w-4 rounded-full" style="background: var({{ $s["var"] }})"></span>
					{{ $s["name"] }}
				</li>
			@endforeach
		</ul>
	@endif

	<svg viewBox="0 0 {{ $W }} {{ $H }}" class="block h-auto w-full overflow-visible" role="img"
		aria-label="{{ collect($series)->pluck("name")->implode(" et ") }} par jour">
		{{-- Grille horizontale discrète + graduations --}}
		@for ($t = 0; $t <= 4; $t++)
			@php $gy = $y($step * $t); @endphp
			<line x1="{{ $padL }}" x2="{{ $W - $padR }}" y1="{{ $gy }}" y2="{{ $gy }}"
				stroke="var({{ $t === 0 ? "--baseline" : "--grid" }})" stroke-width="1" />
			<text x="{{ $padL - 8 }}" y="{{ $gy + 4 }}" text-anchor="end" font-size="11" fill="var(--text-secondary)"
				style="font-variant-numeric: tabular-nums">{{ number_format($step * $t, 0, ",", " ") }}</text>
		@endfor

		@foreach ($points as $i => $p)
			@if ($i % $labelEvery === 0 || $i === $last)
				@continue($i !== $last && $last - $i < $labelEvery / 2)
				<text x="{{ $x($i) }}" y="{{ $H - 8 }}" text-anchor="middle" font-size="11" fill="var(--text-secondary)">{{ $p["label"] }}</text>
			@endif
		@endforeach

		{{-- Courbes --}}
		@foreach ($series as $s)
			<path d="{{ $paths[$s["key"]] }}" fill="none" stroke="var({{ $s["var"] }})" stroke-width="2" stroke-linejoin="round"
				stroke-linecap="round" />
			<circle cx="{{ $x($last) }}" cy="{{ $y($points[$last][$s["key"]] ?? 0) }}" r="4" fill="var({{ $s["var"] }})"
				stroke="var(--surface-1)" stroke-width="2" />
			<text x="{{ $x($last) + 10 }}" y="{{ $endLabels[$s["key"]] + 4 }}" font-size="12" font-weight="600"
				fill="var(--text-primary)">{{ number_format($points[$last][$s["key"]] ?? 0, 0, ",", " ") }}</text>
		@endforeach

		{{-- Calque de survol (réticule + points), piloté par le script ci-dessous --}}
		<g data-hover style="display:none" pointer-events="none">
			<line data-cross y1="{{ $padT }}" y2="{{ $padT + $innerH }}" stroke="var(--baseline)" stroke-width="1" />
			@foreach ($series as $s)
				<circle data-dot="{{ $s["key"] }}" r="5" fill="var({{ $s["var"] }})" stroke="var(--surface-1)" stroke-width="2" />
			@endforeach
		</g>
		<rect data-hit x="{{ $padL }}" y="{{ $padT }}" width="{{ $innerW }}" height="{{ $innerH }}" fill="transparent" />
	</svg>

	<div data-tooltip role="status"
		class="pointer-events-none absolute z-10 hidden min-w-[160px] rounded-lg border px-3 py-2 text-sm shadow-lg"
		style="background: var(--surface-1); border-color: var(--border); color: var(--text-primary)"></div>

	{{-- Vue tableau --}}
	<details class="mt-3 text-sm" style="color: var(--text-secondary)">
		<summary class="cursor-pointer select-none hover:underline">Voir les données</summary>
		<div class="mt-2 max-h-64 overflow-auto rounded border" style="border-color: var(--border)">
			<table class="w-full text-left" style="font-variant-numeric: tabular-nums">
				<thead class="sticky top-0" style="background: var(--surface-1)">
					<tr>
						<th class="px-3 py-1.5 font-medium">Jour</th>
						@foreach ($series as $s)
							<th class="px-3 py-1.5 text-right font-medium">{{ $s["name"] }}</th>
						@endforeach
					</tr>
				</thead>
				<tbody>
					@foreach (array_reverse($points) as $p)
						<tr class="border-t" style="border-color: var(--grid); color: var(--text-primary)">
							<td class="px-3 py-1">{{ $p["long"] ?? $p["label"] }}</td>
							@foreach ($series as $s)
								<td class="px-3 py-1 text-right">{{ number_format($p[$s["key"]], 0, ",", " ") }}</td>
							@endforeach
						</tr>
					@endforeach
				</tbody>
			</table>
		</div>
	</details>

	<script>
		(() => {
			const root = document.getElementById(@js($id));
			const svg = root.querySelector('svg');
			const hit = root.querySelector('[data-hit]');
			const layer = root.querySelector('[data-hover]');
			const cross = root.querySelector('[data-cross]');
			const tip = root.querySelector('[data-tooltip]');
			const points = @js($points);
			const series = @js($series);
			const W = {{ $W }}, padL = {{ $padL }}, innerW = {{ $innerW }}, padT = {{ $padT }}, innerH = {{ $innerH }}, yMax = {{ $yMax }};
			const n = points.length;
			const xAt = i => padL + (n > 1 ? i * innerW / (n - 1) : innerW / 2);
			const yAt = v => padT + innerH - (v / yMax) * innerH;
			const fmt = v => new Intl.NumberFormat('fr-FR').format(v);

			const show = (evt) => {
				const box = svg.getBoundingClientRect();
				const scale = box.width / W;
				const vx = (evt.clientX - box.left) / scale;
				const i = Math.max(0, Math.min(n - 1, Math.round((vx - padL) / (n > 1 ? innerW / (n - 1) : 1))));
				const p = points[i];
				const cx = xAt(i);

				layer.style.display = '';
				cross.setAttribute('x1', cx);
				cross.setAttribute('x2', cx);
				series.forEach(s => {
					const dot = layer.querySelector(`[data-dot="${s.key}"]`);
					dot.setAttribute('cx', cx);
					dot.setAttribute('cy', yAt(p[s.key]));
				});

				tip.innerHTML = `<div class="mb-1 font-semibold">${p.long ?? p.label}</div>` + series.map(s =>
					`<div class="flex items-center justify-between gap-4"><span class="flex items-center gap-2" style="color:var(--text-secondary)">` +
					`<span class="inline-block h-2.5 w-2.5 rounded-full" style="background:var(${s.var})"></span>${s.name}</span>` +
					`<span class="font-semibold" style="font-variant-numeric:tabular-nums">${fmt(p[s.key])}</span></div>`).join('');
				tip.classList.remove('hidden');

				const rootBox = root.getBoundingClientRect();
				const left = box.left - rootBox.left + cx * scale;
				const flip = left > rootBox.width - 190;
				tip.style.left = (flip ? left - tip.offsetWidth - 12 : left + 12) + 'px';
				tip.style.top = (box.top - rootBox.top + padT * scale) + 'px';
			};
			const hide = () => {
				layer.style.display = 'none';
				tip.classList.add('hidden');
			};

			hit.addEventListener('pointermove', show);
			hit.addEventListener('pointerdown', show);
			hit.addEventListener('pointerleave', hide);
		})();
	</script>
</div>
