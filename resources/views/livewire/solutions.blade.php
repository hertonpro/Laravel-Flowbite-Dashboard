<div x-data="{
    current: 0,
    slides: @js($slides),
    next() { this.current = (this.current + 1) % this.slides.length },
    setSlide(index) { this.current = index }
}" x-init="// Précharger toutes les images pour éviter rechargement
slides.forEach(s => {
    const img = new Image();
    img.src = '{{ asset("build/assets/images/solutions/") }}/' + s.image;
});

setInterval(() => next(), 30000);" class="mb-16 bg-white p-6 md:p-10">

	<!-- Boutons de navigation -->
	<div class="mb-8 text-center">
		<h2 class="mb-4 text-[32px] font-bold">Nos Solutions et Produits</h2>
		<div class="flex flex-wrap justify-center gap-2">
			<template x-for="(slide,index) in slides" :key="index">
				<button @click="setSlide(index)"
					:class="current === index ? 'border-brand-orange text-brand-orange bg-brand-orange/5' :
					    'border border-gray-200 text-gray-400 hover:border-gray-300'"
					class="rounded-full border px-6 py-2 text-[12px] font-medium transition-all" x-text="slide.title">
				</button>
			</template>
			<button
				class="rounded-full border border-gray-200 px-6 py-2 text-[12px] font-medium text-gray-400 hover:border-gray-300">
				Autre ...
			</button>
		</div>
	</div>

	<!-- Contenu slider -->
	<div class="flex flex-col items-start gap-16 rounded-[32px] md:p-10 lg:flex-row">

		<!-- Texte -->
		<div class="w-full lg:w-1/3">
			<template x-for="(slide,index) in slides" :key="'desc-' + index">
				<div x-show="current===index" class="transition-opacity duration-700">
					<h3 class="text-[28px] font-bold" x-text="slide.description"></h3>
					<div class="mt-2" x-html="slide.text"></div>
				</div>
			</template>
		</div>

		<!-- Images -->
		<div class="relative w-full lg:w-2/3">
			<template x-for="(slide,index) in slides" :key="'img-' + index">
				<img :src="'{{ asset("build/assets/images/solutions/") }}/' + slide.image" alt="Solution Image"
					class="absolute left-0 top-0 w-full object-cover transition-opacity duration-700"
					:class="current === index ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none'" loading="lazy"
					referrerpolicy="no-referrer" />
			</template>
		</div>

	</div>
</div>
