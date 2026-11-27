<div>
	@if (count($slides))
		<div x-data="{
		    current: 0,
		    slides: @js($slides),
		    next() { this.current = (this.current + 1) % this.slides.length },
		    setSlide(index) { this.current = index }
		}" x-init="setInterval(() => next(), 30000)" class="mb-16 bg-white p-6 md:p-10">

			<!-- Boutons de navigation -->
			<div class="mb-8 text-center">
				<h2 class="mb-4 text-[32px] font-bold">Nos Solutions et Produits</h2>
				<div class="flex flex-wrap justify-center gap-2">
					<template x-for="(slide, index) in slides" :key="index">
						<button type="button" @click="setSlide(index)"
							:class="current === index ? 'border-brand-orange text-brand-orange bg-brand-orange/5' :
							    'border border-gray-200 text-gray-500 hover:border-gray-300'"
							class="rounded-full border px-6 py-2 text-[12px] font-medium transition-all" x-text="slide.name">
						</button>
					</template>
					<a href="{{ route("solutions.index") }}"
						class="rounded-full border border-gray-200 px-6 py-2 text-[12px] font-medium text-gray-500 transition-all hover:border-gray-300 hover:text-gray-700">
						Toutes nos solutions →
					</a>
				</div>
			</div>

			<!-- Contenu slider -->
			<div
				class="mx-auto flex max-w-[1440px] flex-col items-start gap-10 rounded-[32px] md:p-10 lg:flex-row lg:items-center lg:gap-16">

				<!-- Texte -->
				<div class="w-full lg:w-1/3 lg:shrink-0">
					<template x-for="(slide, index) in slides" :key="'desc-' + index">
						<div x-show="current === index" class="transition-opacity duration-700">
							<h3 class="text-[28px] font-bold" x-text="slide.title"></h3>
							<div class="mt-6 space-y-6">
								<template x-for="(paragraph, p) in slide.paragraphs" :key="p">
									<p class="text-[15px] font-medium leading-relaxed text-gray-600" x-text="paragraph"></p>
								</template>
							</div>
							<template x-if="slide.link">
								<a :href="slide.link" :target="slide.external ? '_blank' : null"
									:rel="slide.external ? 'noopener' : null"
									class="bg-brand-orange hover:bg-brand-black mt-8 inline-flex items-center gap-2 rounded-lg px-6 py-3 text-sm font-bold text-white transition-colors">
									En savoir plus
									<span aria-hidden="true">→</span>
								</a>
							</template>
						</div>
					</template>
				</div>

				{{-- Images empilées dans la même cellule de grille : le bloc prend la hauteur de l'image --}}
				<div class="grid w-full min-w-0 lg:flex-1">
					<template x-for="(slide, index) in slides" :key="'img-' + index">
						<img x-show="slide.image" :src="slide.image" :alt="slide.name" width="1065" height="660"
							class="col-start-1 row-start-1 h-auto w-full object-contain transition-opacity duration-700"
							:class="current === index ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none'" loading="lazy" />
					</template>
				</div>

			</div>
		</div>
	@endif
</div>
