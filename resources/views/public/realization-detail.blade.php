<x-layouts.public metaTitle="{{ $realization->title }} – Herton.pro" metaDesc="{{ $realization->summary }}"
	:metaImage="$realization->image_url">
	<section class="overflow-hidden pb-20 pt-32">
		<div class="mx-auto max-w-[1440px] px-6">
			<div class="mb-8">
				<a href="{{ route("realizations") }}" class="text-brand-orange text-sm font-medium hover:underline">
					← Retour aux réalisations
				</a>
			</div>
			<div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-2">
				<div>
					@if (count($realization->category_list))
						<div class="mb-5 flex flex-wrap gap-2">
							@foreach ($realization->category_list as $category)
								<span class="bg-brand-orange/10 text-brand-orange rounded-full px-3 py-1 text-xs font-medium">{{ $category }}</span>
							@endforeach
						</div>
					@endif
					<h1 class="mb-6 text-[32px] font-bold leading-tight md:text-[40px]">{{ $realization->title }}</h1>
					<p class="mb-8 text-lg text-gray-600">{{ $realization->summary }}</p>

					<dl class="grid grid-cols-2 gap-6">
						@foreach (["Client" => $realization->client, "Durée" => $realization->duration, "Équipe" => $realization->team_size, "Livré en" => $realization->completed_at?->translatedFormat("F Y")] as $label => $value)
							@if ($value)
								<div>
									<dt class="mb-2 text-sm font-bold uppercase tracking-wider text-gray-500">{{ $label }}</dt>
									<dd class="text-lg font-semibold">{{ $value }}</dd>
								</div>
							@endif
						@endforeach
					</dl>
				</div>
				<div class="flex items-center justify-center">
					@if ($realization->image_url)
						<img src="{{ $realization->image_url }}" alt="{{ $realization->title }}"
							class="w-full rounded-2xl object-cover shadow-xl">
					@else
						<div class="from-brand-black flex aspect-[16/10] w-full items-end rounded-2xl bg-gradient-to-br to-gray-700 p-8 shadow-xl">
							<span class="text-brand-orange text-lg font-bold uppercase tracking-widest">{{ $realization->category_list[0] ?? "Projet" }}</span>
						</div>
					@endif
				</div>
			</div>
		</div>
	</section>

	<section class="bg-gray-50 py-24">
		<div class="mx-auto max-w-[1440px] px-6">
			<div class="grid grid-cols-1 gap-12 lg:grid-cols-3">
				<div class="lg:col-span-2">
					<h2 class="mb-8 text-[28px] font-bold">À propos du projet</h2>
					<div class="space-y-6">
						@foreach ($realization->paragraphs as $paragraph)
							<p class="leading-relaxed text-gray-700">{{ $paragraph }}</p>
						@endforeach
					</div>
				</div>
				<div class="space-y-6">
					@if (count($realization->service_list))
						<div class="rounded-2xl border border-gray-100 bg-white p-8">
							<h3 class="mb-6 text-lg font-bold">Services fournis</h3>
							<ul class="space-y-3">
								@foreach ($realization->service_list as $service)
									<li class="flex items-start gap-3">
										<div class="bg-brand-orange mt-1.5 h-2 w-2 flex-shrink-0 rounded-full"></div>
										<span class="text-sm text-gray-600">{{ $service }}</span>
									</li>
								@endforeach
							</ul>
						</div>
					@endif

					@if (count($realization->technology_list))
						<div class="rounded-2xl border border-gray-100 bg-white p-8">
							<h3 class="mb-6 text-lg font-bold">Technologies utilisées</h3>
							<div class="flex flex-wrap gap-2">
								@foreach ($realization->technology_list as $tech)
									<span class="bg-brand-orange/10 text-brand-orange rounded-full px-3 py-1 text-xs font-medium">{{ $tech }}</span>
								@endforeach
							</div>
						</div>
					@endif
				</div>
			</div>
		</div>
	</section>

	@if ($others->count())
		<section class="py-24">
			<div class="mx-auto max-w-[1440px] px-6">
				<h2 class="mb-10 text-center text-[28px] font-bold">Autres réalisations</h2>
				<div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
					@foreach ($others as $other)
						<x-realization-card :realization="$other" />
					@endforeach
				</div>
			</div>
		</section>
	@endif

	<section class="bg-gray-50 py-24">
		<div class="mx-auto max-w-[1440px] px-6 text-center">
			<h2 class="mb-8 text-[32px] font-bold">Intéressé par un projet similaire ?</h2>
			<p class="mb-12 text-lg text-gray-600">
				Contactez-nous pour discuter de vos besoins et découvrir comment nous pouvons vous aider.
			</p>
			<a href="{{ route("contact") }}"
				class="bg-brand-orange hover:bg-brand-black inline-flex items-center gap-3 rounded-[4px] px-6 py-3 text-[14px] font-bold text-white transition-all">
				Contactez-nous
			</a>
		</div>
	</section>
</x-layouts.public>
