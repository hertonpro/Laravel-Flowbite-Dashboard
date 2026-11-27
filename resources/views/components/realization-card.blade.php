@props(["realization"])

<article class="group flex flex-col rounded-2xl border border-gray-100 bg-white p-6 transition-all hover:shadow-xl md:p-8">
	<a href="{{ route("realizations.show", $realization->slug) }}" class="mb-6 block overflow-hidden rounded-xl" tabindex="-1"
		aria-hidden="true">
		@if ($realization->image_url)
			<img src="{{ $realization->image_url }}" alt="" loading="lazy" width="640" height="384"
				class="h-48 w-full object-cover transition-transform duration-300 group-hover:scale-105">
		@else
			{{-- Pas encore de photo : visuel neutre aux couleurs de la marque --}}
			<div class="from-brand-black flex h-48 w-full items-end bg-gradient-to-br to-gray-700 p-5">
				<span class="text-brand-orange text-sm font-bold uppercase tracking-widest">
					{{ $realization->category_list[0] ?? "Projet" }}
				</span>
			</div>
		@endif
	</a>

	@if ($realization->client)
		<p class="mb-2 text-xs font-semibold uppercase tracking-wider text-gray-400">{{ $realization->client }}</p>
	@endif
	<h3 class="mb-3 text-lg font-bold">
		<a href="{{ route("realizations.show", $realization->slug) }}" class="hover:text-brand-orange transition-colors">
			{{ $realization->title }}
		</a>
	</h3>
	<p class="mb-4 text-sm leading-relaxed text-gray-500">{{ $realization->summary }}</p>

	@if (count($realization->category_list))
		<div class="mb-4 flex flex-wrap gap-2">
			@foreach ($realization->category_list as $category)
				<span class="bg-brand-orange/10 text-brand-orange rounded-full px-3 py-1 text-xs font-medium">{{ $category }}</span>
			@endforeach
		</div>
	@endif

	<a href="{{ route("realizations.show", $realization->slug) }}"
		class="text-brand-orange mt-auto inline-flex items-center gap-2 text-sm font-medium hover:underline">
		Voir le projet <span aria-hidden="true">→</span>
	</a>
</article>
