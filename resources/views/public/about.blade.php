<x-layouts.public>
	<x-slot:metaTitle>À Propos de Herton.pro</x-slot:metaTitle>
	<x-slot:metaDesc>Herton.pro est une entreprise spécialisée en services informatiques à Bukavu et en RDC. Nous
		accompagnons la transformation digitale des entreprises avec des solutions réseaux, cloud, sécurité et support
		IT.</x-slot:metaDesc>

	<!-- Hero Section -->
	<section class="relative flex min-h-[520px] items-center overflow-hidden pl-20 md:h-[620px]">
		<div class="absolute inset-0 z-0">
			<img src="{{ asset("images/telecom-worker-climbing-antenna-tower-with-harness.webp") }}"
				alt="Infrastructure IT et réseaux" class="h-full w-full object-cover" />
			<div class="absolute inset-0 bg-slate-950/65"></div>
		</div>

		<div class="relative z-10 mx-auto w-full max-w-[1440px] px-6 text-white">
			<div class="max-w-2xl">
				<p class="text-brand-orange mb-4 text-sm font-bold uppercase tracking-[0.25em]">À propos</p>
				<h1 class="mb-5 text-4xl font-bold leading-tight md:text-5xl">Herton.pro, expert des solutions IT fiables et adaptées
					en RDC</h1>
				<p class="mb-9 text-lg text-white/80">Nous accompagnons les entreprises, ONG, écoles et industries minières dans la
					conception, le déploiement et le support d’infrastructures réseaux, serveurs, cloud et cybersécurité.</p>
				<a href="#problems"
					class="bg-brand-orange inline-flex items-center gap-3 rounded-md px-6 py-3 text-sm font-bold text-white transition hover:bg-white hover:text-slate-900">Découvrir
					notre approche</a>
			</div>
		</div>
	</section>

	<!-- Problématiques -->
	<section id="problems" class="bg-white py-24">
		<div class="mx-auto max-w-[1200px] px-6">
			<div class="mb-12 text-center">
				<p class="text-brand-orange mb-3 text-sm font-bold uppercase tracking-[0.25em]">Nos défis</p>
				<h2 class="text-3xl font-light text-slate-800 md:text-4xl">Les problèmes que nous résolvons chaque jour</h2>
			</div>

			<div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
				<article
					class="hover:border-brand-orange/40 rounded-[18px] border border-slate-200 bg-white p-6 shadow-[0_8px_24px_rgba(15,23,42,0.04)] transition hover:-translate-y-1 hover:shadow-[0_16px_30px_rgba(15,23,42,0.08)]">
					<h3 class="mb-2 text-lg font-bold text-slate-800">Réseaux peu fiables</h3>
					<p class="text-sm leading-relaxed text-slate-600">Nous renforçons la stabilité avec une architecture redondante et
						une supervision proactive.</p>
				</article>
				<article
					class="hover:border-brand-orange/40 rounded-[18px] border border-slate-200 bg-white p-6 shadow-[0_8px_24px_rgba(15,23,42,0.04)] transition hover:-translate-y-1 hover:shadow-[0_16px_30px_rgba(15,23,42,0.08)]">
					<h3 class="mb-2 text-lg font-bold text-slate-800">Sécurité insuffisante</h3>
					<p class="text-sm leading-relaxed text-slate-600">Firewalls, VPN, segmentation et politiques d’accès sur mesure
						pour protéger vos actifs.</p>
				</article>
				<article
					class="hover:border-brand-orange/40 rounded-[18px] border border-slate-200 bg-white p-6 shadow-[0_8px_24px_rgba(15,23,42,0.04)] transition hover:-translate-y-1 hover:shadow-[0_16px_30px_rgba(15,23,42,0.08)]">
					<h3 class="mb-2 text-lg font-bold text-slate-800">Performance limitée</h3>
					<p class="text-sm leading-relaxed text-slate-600">Optimisation des flux, QoS et architectures évolutives pour des
						services rapides.</p>
				</article>
				<article
					class="hover:border-brand-orange/40 rounded-[18px] border border-slate-200 bg-white p-6 shadow-[0_8px_24px_rgba(15,23,42,0.04)] transition hover:-translate-y-1 hover:shadow-[0_16px_30px_rgba(15,23,42,0.08)]">
					<h3 class="mb-2 text-lg font-bold text-slate-800">Support réactif manquant</h3>
					<p class="text-sm leading-relaxed text-slate-600">Nous assurons une assistance continue et une maintenance
						préventive pour réduire les interruptions.</p>
				</article>
				<article
					class="hover:border-brand-orange/40 rounded-[18px] border border-slate-200 bg-white p-6 shadow-[0_8px_24px_rgba(15,23,42,0.04)] transition hover:-translate-y-1 hover:shadow-[0_16px_30px_rgba(15,23,42,0.08)]">
					<h3 class="mb-2 text-lg font-bold text-slate-800">Croissance non anticipée</h3>
					<p class="text-sm leading-relaxed text-slate-600">Nous concevons des systèmes capables d’accompagner l’augmentation
						des utilisateurs et des sites.</p>
				</article>
				<article
					class="hover:border-brand-orange/40 rounded-[18px] border border-slate-200 bg-white p-6 shadow-[0_8px_24px_rgba(15,23,42,0.04)] transition hover:-translate-y-1 hover:shadow-[0_16px_30px_rgba(15,23,42,0.08)]">
					<h3 class="mb-2 text-lg font-bold text-slate-800">Visibilité insuffisante</h3>
					<p class="text-sm leading-relaxed text-slate-600">Tableaux de bord, alertes et supervision en temps réel pour
						piloter vos services.</p>
				</article>
			</div>
		</div>
	</section>

	<!-- Expertise -->
	<section class="bg-slate-50 py-24">
		<div class="mx-auto max-w-[1200px] px-6">
			<div class="mb-12 text-center">
				<p class="text-brand-orange mb-3 text-sm font-bold uppercase tracking-[0.25em]">Expertise</p>
				<h2 class="text-3xl font-light text-slate-800 md:text-4xl">Ce que nous déployons pour votre entreprise</h2>
			</div>

			<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
				<article class="type-card">
					<span>Réseaux filaires</span>
					<abbr class="type-abbr"
						title="Architecture LAN haut débit, segmentation VLAN, commutation L2/L3 et câblage structuré professionnel.">LAN
						& WAN</abbr>
				</article>
				<article class="type-card">
					<span>Wi-Fi professionnel</span>
					<abbr class="type-abbr"
						title="Étude de couverture, optimisation des canaux, roaming et sécurité Wi-Fi pour sites d’entreprise.">Wi-Fi</abbr>
				</article>
				<article class="type-card">
					<span>Cloud & serveurs</span>
					<abbr class="type-abbr"
						title="Serveurs on-premise, virtualisation, sauvegarde cloud et micro-datacenters pour infrastructures résilientes.">Datacenter</abbr>
				</article>
				<article class="type-card">
					<span>Cybersécurité</span>
					<abbr class="type-abbr"
						title="Protection périmétrique, VPN, contrôle d’accès et audits de sécurité pour protéger vos données.">Sécurité</abbr>
				</article>
				<article class="type-card">
					<span>Communication unifiée</span>
					<abbr class="type-abbr"
						title="Solutions VoIP, IPBX et SIP trunk pour des communications voix performantes et évolutives.">Téléphonie</abbr>
				</article>
				<article class="type-card">
					<span>Support & maintenance</span>
					<abbr class="type-abbr"
						title="Service d’assistance proactif, maintenance MSP et interventions rapides pour maintenir votre IT disponible.">MSP</abbr>
				</article>
				<article class="type-card">
					<span>Développement sur mesure</span>
					<abbr class="type-abbr"
						title="Applications métiers, sites web et outils digitaux conçus pour les besoins spécifiques de votre organisation.">Applications</abbr>
				</article>
				<article class="type-card">
					<span>Conseil stratégique</span>
					<abbr class="type-abbr"
						title="Audit, optimisation des infrastructures et feuille de route digitale pour un pilotage performant de vos projets.">Audit</abbr>
				</article>
			</div>
		</div>
	</section>

	<!-- Mission & Vision -->
	<section class="bg-white py-24">
		<div class="mx-auto max-w-[1200px] px-6">
			<div class="grid gap-16 lg:grid-cols-2">
				<div class="rounded-[28px] border border-slate-200 bg-slate-50 p-10">
					<div
						class="bg-brand-orange/10 text-brand-orange mb-6 inline-flex h-12 w-12 items-center justify-center rounded-xl">
						<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
						</svg>
					</div>
					<h3 class="mb-4 text-2xl font-bold text-slate-900">Notre mission</h3>
					<p class="mb-6 text-slate-600">Simplifier et optimiser l’usage des technologies pour les organisations en Afrique
						en proposant des infrastructures IT fiables, sécurisées et faciles à gérer.</p>
					<ul class="space-y-4 text-slate-600">
						<li class="flex items-start gap-3"><span
								class="bg-brand-orange mt-1 inline-flex h-5 w-5 items-center justify-center rounded-full text-white">✓</span>Augmenter
							la productivité des équipes</li>
						<li class="flex items-start gap-3"><span
								class="bg-brand-orange mt-1 inline-flex h-5 w-5 items-center justify-center rounded-full text-white">✓</span>Sécuriser
							les données et les accès</li>
						<li class="flex items-start gap-3"><span
								class="bg-brand-orange mt-1 inline-flex h-5 w-5 items-center justify-center rounded-full text-white">✓</span>Garantir
							la continuité des activités</li>
					</ul>
				</div>

				<div class="rounded-[28px] border border-slate-200 bg-slate-50 p-10">
					<div
						class="bg-brand-orange/10 text-brand-orange mb-6 inline-flex h-12 w-12 items-center justify-center rounded-xl">
						<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
								d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
						</svg>
					</div>
					<h3 class="mb-4 text-2xl font-bold text-slate-900">Notre vision</h3>
					<p class="mb-6 text-slate-600">Devenir un acteur majeur de la transformation digitale en RDC en apportant des
						solutions réalisables, durables et adaptées aux réalités locales.</p>
					<p class="text-slate-600">Nous voulons connecter les organisations, renforcer les compétences numériques et faire
						de l’IT un levier de croissance pour les entreprises.</p>
				</div>
			</div>
		</div>
	</section>

	<!-- Technologies -->
	<section class="py-24">
		<div class="mx-auto max-w-[1200px] px-6">
			<div class="mb-10 text-center">
				<p class="text-brand-orange mb-3 text-sm font-bold uppercase tracking-[0.25em]">Stack technologique</p>
				<h2 class="text-3xl font-light text-slate-800 md:text-4xl">Technologies que nous maîtrisons</h2>
			</div>

			@php
				$techDir = public_path("images/tech");
				$techFiles = file_exists($techDir)
				    ? array_values(
				        array_filter(
				            scandir($techDir),
				            fn($f) => in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), ["png", "jpg", "jpeg", "webp", "svg"]),
				        ),
				    )
				    : [];
			@endphp
		<div class="flex flex-wrap items-center justify-center gap-8 md:gap-16">
			@foreach ($techFiles as $techFile)
				@php $techName = pathinfo($techFile, PATHINFO_FILENAME); @endphp
				<div class="flex h-32 w-48 items-center justify-center rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md" title="{{ $techName }}" aria-label="{{ $techName }}">
					<img src="{{ asset("images/tech/{$techFile}") }}" alt="{{ $techName }}"
						class="h-full w-full object-contain grayscale transition duration-300 hover:grayscale-0" />
					</div>
				@endforeach
			</div>
		</div>
	</section>

	<!-- Zone d'intervention -->
	<section class="bg-slate-900 py-24 text-white">
		<div class="mx-auto max-w-[1200px] px-6">
			<div class="grid gap-16 lg:grid-cols-2">
				<div>
					<p class="text-brand-orange mb-3 text-sm font-bold uppercase tracking-[0.25em]">Où nous intervenons</p>
					<h2 class="mb-6 text-3xl font-bold">Nous couvrons l'ensemble du Grand Kivu et au-delà</h2>
					<p class="mb-6 text-lg leading-relaxed text-white/80">Herton.pro intervient en RDC, notamment à Bukavu, Goma,
						Uvira, Katanga et dans les zones environnantes. Nos équipes déploient des infrastructures robustes sur site et
						accompagnent les projets de transformation digitale de A à Z.</p>
					<a href="https://wa.me/+243972091010"
						class="bg-brand-orange inline-flex items-center gap-3 rounded-md px-6 py-3 text-sm font-bold text-slate-950 transition hover:bg-white hover:text-slate-900">Contactez-nous</a>
				</div>
				<div class="rounded-[28px] border border-white/10 bg-white/5 p-10">
					<h3 class="mb-6 text-2xl font-bold text-white">Pourquoi choisir Herton.pro</h3>
					<ul class="space-y-4 text-white/80">
						<li>Expertise technique avérée en réseaux, cloud, sécurité et maintenance.</li>
						<li>Solutions sur mesure, conçues pour les réalités locales et les contraintes de terrain.</li>
						<li>Accompagnement continu, support réactif et optimisation des performances IT.</li>
						<li>Orientation résultats : disponibilité, sécurité et évolutivité.</li>
					</ul>
				</div>
			</div>
		</div>
	</section>

	<!-- Reconnaissances et prix -->
	<section id="awards" class="scroll-mt-24 border-t border-slate-200 bg-slate-50 py-24">
		<div class="mx-auto max-w-[1200px] px-6">
			<div class="mx-auto mb-16 max-w-2xl text-center">
				<h2 class="mb-4 text-3xl font-bold text-slate-900">Reconnaissances & Awards</h2>
				<p class="text-slate-600">L'excellence de nos services et notre engagement vers l'innovation ont été reconnus par
					des partenaires et des prix professionnels.</p>
			</div>

			<div class="flex flex-wrap items-center justify-center gap-8 md:gap-16">
				@foreach ($awards ?? [] as $award)
					@php $tag = $award->link ? "a" : "div"; @endphp
					<{{ $tag }} @if ($award->link) href="{{ $award->link }}" target="_blank" rel="noopener" @endif
						title="{{ $award->name }}{{ $award->year ? " (" . $award->year . ")" : "" }}{{ $award->description ? " – " . $award->description : "" }}"
						class="flex h-32 w-48 items-center justify-center rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
						<img src="{{ $award->image_url }}" alt="{{ $award->name }}" loading="lazy"
							class="h-full w-full object-contain grayscale transition duration-300 hover:grayscale-0" />
					</{{ $tag }}>
				@endforeach
			</div>
		</div>
	</section>
</x-layouts.public>
