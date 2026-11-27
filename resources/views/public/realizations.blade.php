<x-layouts.public metaTitle="Nos Réalisations – Herton.pro"
	metaDesc="Découvrez nos projets et réalisations en réseaux, sécurité, cloud et développement logiciel.">
	<section class="overflow-hidden pb-20 pt-32">
		<div class="mx-auto max-w-[1440px] px-6 text-center">
			<h1 class="mx-auto mb-8 max-w-4xl text-[30px] font-light leading-[1.1] tracking-tight md:text-[50px]">
				Nos Réalisations
			</h1>
			<p class="mx-auto mb-12 max-w-2xl text-lg text-gray-600">
				Découvrez nos projets réussis et comment nous avons aidé nos clients à atteindre leurs objectifs.
			</p>
		</div>
	</section>

	<section class="bg-gray-50 py-24">
		<div class="mx-auto max-w-[1440px] px-6">
			<div class="mb-16 text-center">
				<h2 class="mb-4 text-[32px] font-bold">Projets Réalisés</h2>
				<p class="text-lg text-gray-600">Une sélection de nos meilleures réalisations</p>
			</div>

			<div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
				@forelse ($realizations as $realization)
					<x-realization-card :realization="$realization" />
				@empty
					<p class="col-span-full py-12 text-center text-gray-500">Nos réalisations seront bientôt présentées ici.</p>
				@endforelse
			</div>
		</div>
	</section>

	<section class="py-24">
		<div class="mx-auto max-w-[1440px] px-6 text-center">
			<h2 class="mb-8 text-[32px] font-bold">Prêt à réaliser votre projet ?</h2>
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
