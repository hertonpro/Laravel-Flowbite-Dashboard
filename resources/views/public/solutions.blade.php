<x-layouts.public metaTitle="Nos Solutions – Herton.pro"
	metaDesc="Découvrez les solutions et produits Herton.pro : maintenance IT, logiciels de gestion, centres d'appels et plus encore.">

	<section class="overflow-hidden pb-16 pt-32">
		<div class="mx-auto max-w-[1440px] px-6 text-center">
			<p class="text-brand-orange mb-4 text-sm font-bold uppercase tracking-[0.25em]">Solutions & Produits</p>
			<h1 class="mx-auto mb-8 max-w-4xl text-[30px] font-light leading-[1.1] tracking-tight md:text-[50px]">
				Nos solutions
			</h1>
			<p class="mx-auto max-w-2xl text-lg text-gray-600">
				Des solutions concrètes, conçues et déployées par nos équipes pour simplifier vos opérations
				et sécuriser votre activité.
			</p>

			@if ($solutions->count() > 1)
				<nav class="mt-10 flex flex-wrap justify-center gap-2" aria-label="Accès rapide aux solutions">
					@foreach ($solutions as $solution)
						<a href="#{{ $solution->slug }}"
							class="hover:border-brand-orange hover:text-brand-orange rounded-full border border-gray-200 px-5 py-2 text-[13px] font-medium text-gray-600 transition-colors">
							{{ $solution->name }}
						</a>
					@endforeach
				</nav>
			@endif
		</div>
	</section>

	<section class="bg-gray-50 py-20">
		<div class="mx-auto max-w-[1440px] space-y-10 px-6">
			@forelse ($solutions as $solution)
				<article id="{{ $solution->slug }}"
					class="scroll-mt-28 overflow-hidden rounded-[24px] border border-gray-100 bg-white shadow-sm">
					<div class="flex flex-col lg:flex-row lg:items-center {{ $loop->even ? "lg:flex-row-reverse" : "" }}">

						<div class="w-full bg-gray-50 lg:w-1/2">
							@if ($solution->image_url)
								<img src="{{ $solution->image_url }}" alt="{{ $solution->name }}" width="1065" height="660"
									class="h-auto w-full object-contain" @if (!$loop->first) loading="lazy" @endif />
							@endif
						</div>

						<div class="w-full p-8 md:p-12 lg:w-1/2">
							<span
								class="bg-brand-orange/10 text-brand-orange inline-block rounded-full px-4 py-1 text-xs font-bold uppercase tracking-wider">
								{{ $solution->name }}
							</span>
							<h2 class="mt-5 text-[26px] font-bold leading-tight md:text-[32px]">{{ $solution->title }}</h2>

							<ul class="mt-6 space-y-4">
								@foreach ($solution->paragraphs as $paragraph)
									<li class="flex gap-3 text-[15px] leading-relaxed text-gray-600">
										<svg class="text-brand-orange mt-1 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none"
											aria-hidden="true">
											<path d="M5 12l5 5L20 7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
												stroke-linejoin="round" />
										</svg>
										<span>{{ $paragraph }}</span>
									</li>
								@endforeach
							</ul>

							<div class="mt-8 flex flex-wrap gap-3">
								@if ($solution->link)
									<a href="{{ $solution->link }}"
										@if ($solution->is_external_link) target="_blank" rel="noopener" @endif
										class="bg-brand-orange hover:bg-brand-black inline-flex items-center gap-2 rounded-lg px-6 py-3 text-sm font-bold text-white transition-colors">
										En savoir plus <span aria-hidden="true">→</span>
									</a>
								@endif
								<a href="{{ route("contact") }}"
									class="inline-flex items-center rounded-lg border border-gray-200 px-6 py-3 text-sm font-bold text-gray-700 transition-colors hover:bg-gray-50">
									Demander une démo
								</a>
							</div>
						</div>
					</div>
				</article>
			@empty
				<p class="py-20 text-center text-gray-500">Nos solutions seront bientôt présentées ici.</p>
			@endforelse
		</div>
	</section>
</x-layouts.public>
