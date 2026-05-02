<x-layouts.public metaTitle="Solutions Réseaux – LAN, WAN, WiFi & Fibre – Herton.pro"
	metaDesc="Conception et déploiement de réseaux d'entreprise performants : LAN/WAN, WiFi, VLAN, VPN et interconnexion multi-sites par Herton.pro."
	metaImage="{{ asset('build/assets/images/infrar.jpg') }}">

	<!-- Hero Section -->
	<section class="relative flex min-h-[520px] items-center overflow-hidden pl-20 md:h-[620px]">
		<div class="absolute inset-0 z-0">
			<img src="{{ asset("build/assets/images/telecom-worker-climbing-antenna-tower-with-harness.jpg") }}"
				alt="Réseaux et télécom" class="h-full w-full object-cover" />
			<div class="absolute inset-0 bg-slate-950/65"></div>
		</div>

		<div class="relative z-10 mx-auto w-full max-w-[1440px] px-6 text-white">
			<div class="max-w-2xl">
				<p class="text-brand-orange mb-4 text-sm font-bold uppercase tracking-[0.25em]">Solutions Réseaux</p>
				<h1 class="mb-5 text-4xl font-bold leading-tight md:text-5xl">Concevoir un réseau fiable, rapide et prêt à évoluer
				</h1>
				<p class="mb-9 text-lg text-white/80">Nous accompagnons vos projets LAN, WAN, WiFi, fibre et télécom avec une
					approche orientée performance, sécurité et haute disponibilité.</p>
				<a href="#types-reseaux"
					class="bg-brand-orange inline-flex items-center gap-3 rounded-md px-6 py-3 text-sm font-bold text-white transition hover:bg-white hover:text-slate-900">
					Voir les types de réseaux
				</a>
			</div>
		</div>
	</section>

	<!-- Problématiques -->
	<section class="bg-white py-24">
		<div class="mx-auto max-w-[1200px] px-6">
			<div class="mb-12 text-center">
				<p class="text-brand-orange mb-3 text-sm font-bold uppercase tracking-[0.25em]">Problématiques Réseau</p>
				<h2 class="text-3xl font-light text-slate-800 md:text-4xl">Les défis que nous résolvons au quotidien</h2>
			</div>

			<div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
				<article class="net-card">
					<h3 class="mb-2 text-lg font-bold text-slate-800">Instabilité et coupures</h3>
					<p class="text-sm leading-relaxed text-slate-600">Nous éliminons les interruptions grâce à une architecture
						redondante et une supervision proactive.</p>
				</article>
				<article class="net-card">
					<h3 class="mb-2 text-lg font-bold text-slate-800">Faible couverture WiFi</h3>
					<p class="text-sm leading-relaxed text-slate-600">Étude radio, placement d'antennes et réglage des canaux pour une
						couverture homogène.</p>
				</article>
				<article class="net-card">
					<h3 class="mb-2 text-lg font-bold text-slate-800">Latence et lenteurs</h3>
					<p class="text-sm leading-relaxed text-slate-600">Optimisation des flux, segmentation VLAN, QoS et priorisation des
						services critiques.</p>
				</article>
				<article class="net-card">
					<h3 class="mb-2 text-lg font-bold text-slate-800">Sécurité insuffisante</h3>
					<p class="text-sm leading-relaxed text-slate-600">Renforcement périmétrique avec firewall, VPN et politiques
						d'accès adaptées à vos usages.</p>
				</article>
				<article class="net-card">
					<h3 class="mb-2 text-lg font-bold text-slate-800">Croissance non anticipée</h3>
					<p class="text-sm leading-relaxed text-slate-600">Conception évolutive pour intégrer de nouveaux sites,
						utilisateurs et applications sans rupture.</p>
				</article>
				<article class="net-card">
					<h3 class="mb-2 text-lg font-bold text-slate-800">Manque de visibilité</h3>
					<p class="text-sm leading-relaxed text-slate-600">Tableaux de bord et alertes en temps réel pour piloter la qualité
						de service en continu.</p>
				</article>
			</div>
		</div>
	</section>

	<!-- Types de reseaux -->
	<section id="types-reseaux" class="bg-slate-50 py-24">
		<div class="mx-auto max-w-[1200px] px-6">
			<div class="mb-12 text-center">
				<p class="text-brand-orange mb-3 text-sm font-bold uppercase tracking-[0.25em]">Déploiements</p>
				<h2 class="text-3xl font-light text-slate-800 md:text-4xl">Types de réseaux que nous pouvons déployer</h2>
			</div>

			<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
				<article class="type-card">
					<span>WiFi</span>
					<abbr class="type-abbr"
						title="Technologie de reseau local sans fil basee sur la norme IEEE 802.11 (Wi-Fi 5, Wi-Fi 6, Wi-Fi 6E), permettant la mobilite des utilisateurs, le roaming entre points d'acces et une couverture optimisee des zones de travail.">IEEE
						802.11 (WLAN)</abbr>
				</article>
				<article class="type-card">
					<span>Ethernet</span>
					<abbr class="type-abbr"
						title="Infrastructure filaire haute stabilite pour le reseau local, avec commutation L2/L3, segmentation VLAN et debits de 1G a 10G selon les besoins de performance et de disponibilite des services metier.">LAN
						cuivre cat6/cat6a</abbr>
				</article>
				<article class="type-card">
					<span>Fibre optique</span>
					<abbr class="type-abbr"
						title="Transport de donnees tres haut debit sur fibre monomode ou multimode, ideal pour les longues distances, les backbone d'entreprise, l'interconnexion de batiments et les liaisons critiques a faible latence.">Backbone
						FO (SM/MM)</abbr>
				</article>
				<article class="type-card">
					<span>Reseau etendu (WAN)</span>
					<abbr class="type-abbr"
						title="Interconnexion securisee de plusieurs sites geographiques via MPLS, VPN IPsec, SD-WAN ou liens operateurs dedies, afin de garantir continuite de service, priorisation des flux et supervision centralisee.">MPLS
						/ SD-WAN / VPN</abbr>
				</article>
				<article class="type-card">
					<span>Hotspot</span>
					<abbr class="type-abbr"
						title="Service d'acces internet captive portal pour clients, visiteurs ou usagers, avec authentification, gestion de bande passante, journalisation des connexions et separation stricte entre reseau invite et reseau interne.">Captive
						Portal securise</abbr>
				</article>
				<article class="type-card">
					<span>Reseau telecom</span>
					<abbr class="type-abbr"
						title="Architecture de communication pour voix et donnees integrant SIP trunk, IPBX et infrastructures radio, afin d'assurer disponibilite des appels, qualite de service voix et continuite operationnelle multisites.">VoIP
						/ SIP / IPBX</abbr>
				</article>
				<article class="type-card">
					<span>Reseau LoRaWAN</span>
					<abbr class="type-abbr"
						title="Reseau LPWAN longue portee et basse consommation pour capteurs distants, telemetrie et releves periodiques, adapte aux environnements industriels, agricoles et smart city avec autonomie batterie et couverture etendue.">LPWAN
						longue portee</abbr>
				</article>
				<article class="type-card">
					<span>Reseau IoT</span>
					<abbr class="type-abbr"
						title="Infrastructure de connectivite pour objets connectes combinant protocole applicatif, securisation des endpoints, collecte de donnees et supervision en temps reel, avec capacite d'evoluer vers des milliers d'equipements.">IoT
						industriel et metier</abbr>
				</article>
			</div>
		</div>
	</section>

	<!-- Icônes technologies sans noms visibles -->
	<section class="py-24">
		<div class="mx-auto max-w-[1200px] px-6">
			<div class="mb-10 text-center">
				<p class="text-brand-orange mb-3 text-sm font-bold uppercase tracking-[0.25em]">Stack Technologie</p>
				<h2 class="text-3xl font-light text-slate-800 md:text-4xl">Technologies que nous maîtrisons</h2>
			</div>

			@php
				$techDir = public_path("build/assets/images/tech");
				$techFiles = file_exists($techDir)
				    ? array_values(
				        array_filter(
				            scandir($techDir),
				            fn($f) => in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), ["png", "jpg", "jpeg", "webp", "svg"]),
				        ),
				    )
				    : [];
			@endphp
			<div class="grid grid-cols-4 gap-4 sm:grid-cols-5 lg:grid-cols-7">
				@foreach ($techFiles as $techFile)
					@php $techName = pathinfo($techFile, PATHINFO_FILENAME); @endphp
					<div class="tech-orb" title="{{ $techName }}" aria-label="{{ $techName }}">
						<img src="{{ asset("build/assets/images/tech/{$techFile}") }}" alt="{{ $techName }}"
							class="h-10 w-10 object-contain">
					</div>
				@endforeach
			</div>
		</div>
	</section>

	<style>
		.text-brand-orange {
			color: #ff6b00;
		}

		.bg-brand-orange {
			background-color: #ff6b00;
		}

		.net-card {
			border: 1px solid #e2e8f0;
			background: #ffffff;
			border-radius: 16px;
			padding: 1.25rem;
			box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
			transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
		}

		.net-card:hover {
			transform: translateY(-4px);
			border-color: #fdba74;
			box-shadow: 0 16px 30px rgba(15, 23, 42, 0.08);
		}

		.type-card {
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			min-height: 120px;
			border-radius: 18px;
			border: 1px solid #e2e8f0;
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
			font-size: 1rem;
			font-weight: 700;
			color: #1e293b;
			text-align: center;
			padding: 1rem;
			gap: .55rem;
			transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
		}

		.type-abbr {
			border-bottom: 1px dashed #94a3b8;
			text-decoration: none;
			font-size: .72rem;
			font-weight: 700;
			letter-spacing: .06em;
			text-transform: uppercase;
			color: #64748b;
			cursor: help;
		}

		.type-card:hover {
			transform: translateY(-4px);
			border-color: #fdba74;
			box-shadow: 0 16px 30px rgba(15, 23, 42, 0.08);
		}

		.tech-orb {
			display: flex;
			align-items: center;
			justify-content: center;
			height: 86px;
			width: 100%;
			border-radius: 16px;
			border: 1px solid #e2e8f0;
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			color: #334155;
			box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
			transition: transform .25s ease, color .25s ease, border-color .25s ease, box-shadow .25s ease;
		}

		.tech-orb:hover {
			transform: translateY(-4px);
			color: #ff6b00;
			border-color: #fdba74;
			box-shadow: 0 14px 28px rgba(15, 23, 42, 0.08);
		}
	</style>

</x-layouts.public>
