<x-layouts.dashboard>
	@php
		$k = $m["kpis"];
		$periodLabel = $m["days"] . " derniers jours";
		$prevLabel = "vs " . $m["days"] . " j précédents";
	@endphp

	{{-- Couleurs des graphiques (palette validée : contrôles daltonisme et contraste, clair et sombre) --}}
	<style>
		.viz-root {
			--surface-1: #ffffff;
			--text-primary: #191919;
			--text-secondary: #666666;
			--grid: #e7e7e7;
			--baseline: #c2c2c2;
			--border: rgba(11, 11, 11, .10);
			--series-1: #257de0;
			--series-2: #f47230;
			--good: #006c10;
			--bad: #c62828;
		}

		.dark .viz-root {
			--surface-1: #1f2937;
			--text-primary: #efefef;
			--text-secondary: #9ca3af;
			--grid: #374151;
			--baseline: #4b5563;
			--border: rgba(255, 255, 255, .10);
			--series-1: #338ced;
			--series-2: #e76624;
			--good: #53c556;
			--bad: #eb6263;
		}
	</style>

	<div class="px-4 pb-8 pt-6">
		{{-- En-tête + filtre de période (une seule ligne au-dessus des graphiques) --}}
		<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
			<div>
				<h1 class="text-xl font-semibold text-gray-900 dark:text-white sm:text-2xl">Tableau de bord</h1>
				<p class="text-sm text-gray-500 dark:text-gray-400">
					Audience du site public ({{ $m["start"]->translatedFormat("d M") }} – {{ $m["end"]->translatedFormat("d M Y") }}),
					hors admin et robots.
				</p>
			</div>
			<nav class="inline-flex rounded-lg border border-gray-200 bg-white p-1 dark:border-gray-700 dark:bg-gray-800" aria-label="Période">
				@foreach ($periods as $p)
					<a href="{{ route("admin.dashboard", ["period" => $p]) }}" @class([
						"rounded-md px-3 py-1.5 text-sm font-medium transition-colors",
						"bg-gray-900 text-white dark:bg-white dark:text-gray-900" => $m["days"] === $p,
						"text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700" => $m["days"] !== $p,
					]) @if ($m["days"] === $p) aria-current="page" @endif>{{ $p }} jours</a>
				@endforeach
			</nav>
		</div>

		{{-- Indicateurs clés --}}
		<div class="viz-root mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
			@php
				$tiles = [
				    ["label" => "Visiteurs uniques", "value" => $k["visitors"]["value"], "delta" => $k["visitors"]["delta"], "hint" => $periodLabel],
				    ["label" => "Pages vues", "value" => $k["views"]["value"], "delta" => $k["views"]["delta"], "hint" => $periodLabel],
				    ["label" => "Pages par visiteur", "value" => $k["pages_per_visitor"]["value"], "delta" => null, "hint" => "Intérêt pour le contenu", "decimals" => 1],
				    ["label" => "Demandes de contact", "value" => $k["contacts"]["value"], "delta" => $k["contacts"]["delta"], "hint" => $periodLabel],
				];
			@endphp
			@foreach ($tiles as $tile)
				<div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
					<p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $tile["label"] }}</p>
					<p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
						{{ number_format($tile["value"], $tile["decimals"] ?? 0, ",", " ") }}
					</p>
					<p class="mt-2 flex items-center gap-1.5 text-sm">
						@if (!is_null($tile["delta"]) && $tile["delta"] != 0)
							@php $up = $tile["delta"] > 0; @endphp
							<span class="inline-flex items-center gap-0.5 font-semibold" style="color: var({{ $up ? "--good" : "--bad" }})">
								<svg class="h-3.5 w-3.5 {{ $up ? "" : "rotate-180" }}" viewBox="0 0 12 12" fill="currentColor" aria-hidden="true">
									<path d="M6 2l4 5H7v3H5V7H2z" />
								</svg>
								{{ $up ? "+" : "" }}{{ number_format($tile["delta"], 1, ",", " ") }} %
							</span>
							<span class="text-gray-500 dark:text-gray-400">{{ $prevLabel }}</span>
						@elseif (!is_null($tile["delta"]))
							<span class="text-gray-500 dark:text-gray-400">Stable {{ $prevLabel }}</span>
						@else
							<span class="text-gray-500 dark:text-gray-400">{{ $tile["hint"] }}</span>
						@endif
					</p>
					@if ($tile["label"] === "Demandes de contact" && $k["contacts"]["unread"] > 0)
						<a href="{{ route("admin.contacts.index") }}"
							class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-orange-50 px-2.5 py-1 text-xs font-semibold text-orange-800 hover:bg-orange-100 dark:bg-orange-900/40 dark:text-orange-200">
							<span class="h-1.5 w-1.5 rounded-full bg-orange-500" aria-hidden="true"></span>
							{{ $k["contacts"]["unread"] }} non lu(s) → répondre
						</a>
					@endif
				</div>
			@endforeach
		</div>

		{{-- Évolution de l'audience --}}
		<div class="mb-6 rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
			<div class="mb-4">
				<h2 class="text-lg font-semibold text-gray-900 dark:text-white">Évolution de l'audience</h2>
				<p class="text-sm text-gray-500 dark:text-gray-400">Visiteurs uniques et pages vues par jour. Survole la courbe pour le détail.</p>
			</div>
			<x-admin.line-chart id="audience" :points="$m['daily']" :series="[
			    ['key' => 'views', 'name' => 'Pages vues', 'var' => '--series-2'],
			    ['key' => 'visitors', 'name' => 'Visiteurs uniques', 'var' => '--series-1'],
			]" />
		</div>

		<div class="mb-6 grid grid-cols-1 gap-6 xl:grid-cols-3">
			<div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800 xl:col-span-2">
				<h2 class="text-lg font-semibold text-gray-900 dark:text-white">Pages les plus consultées</h2>
				<p class="mb-4 text-sm text-gray-500 dark:text-gray-400">Pages vues, {{ $periodLabel }}</p>
				<x-admin.bar-list :items="collect($m['top_pages'])->map(fn($p) => ['label' => $p['label'], 'value' => $p['value'], 'hint' => $p['path']])->all()" unit="vues" />
			</div>

			<div class="space-y-6">
				<div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
					<h2 class="text-lg font-semibold text-gray-900 dark:text-white">Sources de trafic</h2>
					<p class="mb-4 text-sm text-gray-500 dark:text-gray-400">D'où viennent les visiteurs</p>
					<x-admin.bar-list :items="$m['sources']" unit="visiteurs" />
				</div>
				<div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
					<h2 class="text-lg font-semibold text-gray-900 dark:text-white">Appareils</h2>
					<p class="mb-4 text-sm text-gray-500 dark:text-gray-400">Visiteurs uniques par type d'appareil</p>
					<x-admin.bar-list :items="$m['devices']" unit="visiteurs" />
				</div>
			</div>
		</div>

		<div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
			{{-- Derniers messages --}}
			<div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800 xl:col-span-2">
				<div class="mb-4 flex items-center justify-between">
					<h2 class="text-lg font-semibold text-gray-900 dark:text-white">Derniers messages reçus</h2>
					<a href="{{ route("admin.contacts.index") }}" class="text-sm font-medium text-blue-600 hover:underline dark:text-blue-400">Tout voir</a>
				</div>
				<ul class="divide-y divide-gray-100 dark:divide-gray-700">
					@forelse ($m["recent_contacts"] as $contact)
						<li>
							<a href="{{ route("admin.contacts.show", $contact) }}" class="flex items-start gap-3 py-3 hover:bg-gray-50 dark:hover:bg-gray-700/40">
								<span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gray-100 text-sm font-semibold text-gray-700 dark:bg-gray-700 dark:text-gray-200">
									{{ Str::upper(Str::substr($contact->name, 0, 1)) }}
								</span>
								<span class="min-w-0 flex-1">
									<span class="flex items-center gap-2">
										<span class="truncate font-medium text-gray-900 dark:text-white">{{ $contact->name }}</span>
										@if ($contact->status === "new")
											<span class="inline-flex items-center gap-1 rounded-full bg-orange-50 px-2 py-0.5 text-xs font-semibold text-orange-800 dark:bg-orange-900/40 dark:text-orange-200">
												<span class="h-1.5 w-1.5 rounded-full bg-orange-500" aria-hidden="true"></span>Nouveau
											</span>
										@endif
									</span>
									<span class="block truncate text-sm text-gray-500 dark:text-gray-400">{{ $contact->subject ?: Str::limit($contact->message, 80) }}</span>
								</span>
								<span class="shrink-0 text-xs text-gray-400">{{ $contact->created_at->diffForHumans() }}</span>
							</a>
						</li>
					@empty
						<li class="py-6 text-center text-sm text-gray-500 dark:text-gray-400">Aucun message pour le moment.</li>
					@endforelse
				</ul>
			</div>

			<div class="space-y-6">
				{{-- État du contenu --}}
				<div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
					<h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Contenu du site</h2>
					<dl class="divide-y divide-gray-100 dark:divide-gray-700">
						@foreach ($m["content"] as $item)
							<div class="flex items-center justify-between py-2.5">
								<dt class="text-sm text-gray-600 dark:text-gray-300">
									@if ($item["route"] && (!$item["can"] || auth()->user()->can($item["can"])))
										<a href="{{ route($item["route"]) }}" class="hover:text-blue-600 hover:underline">{{ $item["label"] }}</a>
									@else
										{{ $item["label"] }}
									@endif
									@if ($item["extra"] && !Str::startsWith($item["extra"], "0 "))
										<span class="block text-xs text-gray-400">{{ $item["extra"] }}</span>
									@endif
								</dt>
								<dd class="text-lg font-semibold text-gray-900 dark:text-white">{{ $item["value"] }}</dd>
							</div>
						@endforeach
					</dl>
				</div>

				{{-- Articles les plus lus --}}
				<div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
					<h2 class="text-lg font-semibold text-gray-900 dark:text-white">Articles les plus lus</h2>
					<p class="mb-4 text-sm text-gray-500 dark:text-gray-400">Lectures sur le blog, {{ $periodLabel }}</p>
					<x-admin.bar-list :items="$m['top_posts']" unit="lectures" color="--series-2"
						empty="Aucune lecture d'article sur cette période." />
				</div>
			</div>
		</div>
	</div>
</x-layouts.dashboard>
