<x-layouts.public metaTitle="Développement logiciel & Tigmma PEM – Herton.pro"
	metaDesc="Applications web sur mesure, APIs, automatisation et Tigmma — notre solution SaaS propriétaire de gestion des Petits Équipements et Matériels (PEM)."
	>

	{{-- ===== HERO SOMBRE ===== --}}
	<section class="relative overflow-hidden bg-slate-950 py-24 text-white md:py-32">
		<div class="absolute inset-0">
			<div class="absolute inset-0 bg-[url('/build/assets/images/clavier.jpg')] bg-cover bg-center opacity-70"></div>
			<div class="absolute inset-0 bg-slate-950/70"></div>
			<div class="absolute inset-0 opacity-30">
				<div class="bg-brand-orange absolute -left-24 top-16 h-72 w-72 rounded-full blur-3xl"></div>
				<div class="absolute right-0 top-0 h-80 w-80 rounded-full bg-cyan-500 blur-3xl"></div>
			</div>
		</div>
		<div class="relative mx-auto grid max-w-[1200px] grid-cols-1 gap-10 px-6 lg:grid-cols-2 lg:items-center">
			<div>
				<p class="text-brand-orange mb-3 text-sm font-bold uppercase tracking-[0.3em]">Software Engineering</p>
				<h1 class="mb-5 text-4xl font-bold leading-tight md:text-5xl">Construisons des applications métier qui
					simplifient vos opérations</h1>
				<p class="mb-8 text-base leading-relaxed text-slate-300">Applications web, plateformes de gestion, APIs et
					automatisations. Chaque produit est conçu pour la performance, la maintenabilité et l'évolution.</p>
				<div class="flex flex-wrap gap-3 text-xs font-semibold uppercase tracking-wider text-slate-200">
					<span class="rounded-full border border-slate-700 px-4 py-2">Laravel</span>
					<span class="rounded-full border border-slate-700 px-4 py-2">React</span>
					<span class="rounded-full border border-slate-700 px-4 py-2">API REST</span>
					<span class="rounded-full border border-slate-700 px-4 py-2">DevOps</span>
				</div>
			</div>
			<div class="rounded-2xl border border-white/10 bg-slate-900/70 p-6 shadow-2xl backdrop-blur">
				<h2 class="mb-6 text-xl font-bold">En chiffres</h2>
				<div class="grid grid-cols-2 gap-4">
					<div class="rounded-xl bg-slate-800 p-4">
						<p class="text-brand-orange text-2xl font-bold">+50</p>
						<p class="text-sm text-slate-300">Projets livrés</p>
					</div>
					<div class="rounded-xl bg-slate-800 p-4">
						<p class="text-brand-orange text-2xl font-bold">Agile</p>
						<p class="text-sm text-slate-300">Méthode de travail</p>
					</div>
					<div class="rounded-xl bg-slate-800 p-4">
						<p class="text-brand-orange text-2xl font-bold">24/7</p>
						<p class="text-sm text-slate-300">Monitoring</p>
					</div>
					<div class="rounded-xl bg-slate-800 p-4">
						<p class="text-brand-orange text-2xl font-bold">100%</p>
						<p class="text-sm text-slate-300">Sur mesure</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	{{-- ===== MÉTHODE PRODUIT (4 étapes en grille) ===== --}}
	<section class="bg-white py-24">
		<div class="mx-auto max-w-[1200px] px-6">
			<div class="mb-10 text-center">
				<p class="text-brand-orange mb-3 text-sm font-bold uppercase tracking-[0.25em]">Processus</p>
				<h2 class="text-3xl font-light text-slate-800 md:text-4xl">Notre méthode produit</h2>
			</div>
			<div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
				<article class="dev-step-card">
					<span class="dev-step-num">01</span>
					<h3>Discovery</h3>
					<p>Ateliers de cadrage pour clarifier besoins, utilisateurs et priorités métier.</p>
				</article>
				<article class="dev-step-card">
					<span class="dev-step-num">02</span>
					<h3>Design UX/UI</h3>
					<p>Interfaces claires, parcours optimisés et maquettes validables rapidement.</p>
				</article>
				<article class="dev-step-card">
					<span class="dev-step-num">03</span>
					<h3>Développement Agile</h3>
					<p>Sprints courts, livraisons fréquentes et qualité logicielle sous contrôle.</p>
				</article>
				<article class="dev-step-card">
					<span class="dev-step-num">04</span>
					<h3>Déploiement & Support</h3>
					<p>Mise en production, supervision, maintenance et évolution continue.</p>
				</article>
			</div>
		</div>
	</section>

	{{-- ===== SPLIT : DÉVELOPPEMENT AGILE ===== --}}
	<section class="bg-slate-50 py-24">
		<div class="mx-auto max-w-[1200px] px-6">
			<div class="flex flex-col items-center gap-12 lg:flex-row">
				<div class="dev-img-wrap w-full lg:w-1/2">
					<img
						src="/build/assets/images/cheerful-data-center-experts.jpg"
						alt="Équipe de développement collaborant sur un projet"
						class="h-[420px] w-full rounded-3xl object-cover shadow-2xl">
				</div>
				<div class="w-full lg:w-1/2">
					<p class="text-brand-orange mb-3 text-sm font-bold uppercase tracking-[0.25em]">Développement Agile</p>
					<h2 class="mb-5 text-3xl font-bold leading-tight text-slate-900 md:text-4xl">
						Des livraisons rapides,<br>un code qui dure.
					</h2>
					<p class="mb-6 text-base leading-relaxed text-slate-600">
						Nous adoptons une approche itérative : chaque sprint produit une version fonctionnelle et testée.
						Vous gardez la visibilité à chaque étape, ajustez les priorités et validez le résultat avant le
						déploiement final.
					</p>
					<ul class="space-y-3">
						<li class="dev-check">Sprints de 2 semaines avec démonstration à la fin de chaque cycle</li>
						<li class="dev-check">Tests automatisés et revues de code systématiques</li>
						<li class="dev-check">Documentation technique incluse à chaque livraison</li>
					</ul>
				</div>
			</div>
		</div>
	</section>

	{{-- ===== CAPACITÉS (3 feature cards) ===== --}}
	<section class="bg-white py-20">
		<div class="mx-auto max-w-[1200px] px-6">
			<div class="mb-12 text-center">
				<p class="text-brand-orange mb-2 text-sm font-bold uppercase tracking-[0.25em]">Capacités</p>
				<h2 class="text-3xl font-bold text-slate-900 md:text-4xl">Ce que nous développons</h2>
			</div>
			<div class="grid grid-cols-1 gap-8 md:grid-cols-3">

				<div class="dev-feature-card">
					<div class="dev-icon-wrap">
						<svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"
							stroke-width="1.8">
							<path stroke-linecap="round" stroke-linejoin="round"
								d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
						</svg>
					</div>
					<h3>Applications Web</h3>
					<p>Portails clients, back-offices et outils de pilotage métier conçus pour vos équipes et vos clients.</p>
				</div>

				<div class="dev-feature-card">
					<div class="dev-icon-wrap">
						<svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"
							stroke-width="1.8">
							<path stroke-linecap="round" stroke-linejoin="round"
								d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
						</svg>
					</div>
					<h3>APIs & Intégrations</h3>
					<p>Connexion entre vos outils, ERP, CRM et services externes. Données fluides, processus synchronisés.</p>
				</div>

				<div class="dev-feature-card">
					<div class="dev-icon-wrap">
						<svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"
							stroke-width="1.8">
							<path stroke-linecap="round" stroke-linejoin="round"
								d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
						</svg>
					</div>
					<h3>Automatisation</h3>
					<p>Workflows métier, notifications intelligentes et élimination des tâches répétitives à fort volume.</p>
				</div>

			</div>
		</div>
	</section>

	{{-- ===== SPLIT INVERSE : Cloud & DevOps ===== --}}
	<section class="bg-slate-50 py-24">
		<div class="mx-auto max-w-[1200px] px-6">
			<div class="flex flex-col items-center gap-12 lg:flex-row-reverse">
				<div class="w-full lg:w-1/2">
					<img src="/build/assets/images/cloud-computing-server-digital-data-storage-network-infrastructure%20(Moyen).png"
						alt="Infrastructure cloud et serveurs" class="h-[380px] w-full rounded-3xl object-cover shadow-xl">
				</div>
				<div class="w-full lg:w-1/2">
					<p class="text-brand-orange mb-3 text-sm font-bold uppercase tracking-[0.25em]">Déploiement & DevOps</p>
					<h2 class="mb-5 text-3xl font-bold leading-tight text-slate-900">
						Infrastructure solide,<br>déploiements sans stress.
					</h2>
					<p class="mb-6 text-base leading-relaxed text-slate-600">
						CI/CD, conteneurs, monitoring et scalabilité : nous prenons en charge l'ensemble de la chaîne de
						déploiement. Votre application reste disponible, performante et sécurisée à chaque mise à jour.
					</p>
					<div class="grid grid-cols-2 gap-4">
						<div class="dev-stat-box">
							<p class="text-brand-orange text-2xl font-bold">CI/CD</p>
							<p class="text-sm text-slate-600">Pipelines automatisés</p>
						</div>
						<div class="dev-stat-box">
							<p class="text-brand-orange text-2xl font-bold">99.9%</p>
							<p class="text-sm text-slate-600">Disponibilité visée</p>
						</div>
						<div class="dev-stat-box">
							<p class="text-brand-orange text-2xl font-bold">&#10003;</p>
							<p class="text-sm text-slate-600">Tests automatisés</p>
						</div>
						<div class="dev-stat-box">
							<p class="text-brand-orange text-2xl font-bold">&#10003;</p>
							<p class="text-sm text-slate-600">Monitoring 24/7</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	{{-- ===== TIGMMA – PROJET PROPRIÉTAIRE ===== --}}
	<section class="bg-white py-24">
		<div class="mx-auto max-w-[1200px] px-6">
			<div class="flex flex-col items-center gap-12 lg:flex-row">
				<div class="dev-img-wrap w-full lg:w-1/2">
					<img src="/build/assets/images/finance-interface.png" alt="Supervision de systèmes automatisés"
						class="h-[420px] w-full rounded-3xl object-cover shadow-2xl">
				</div>
				<div class="w-full lg:w-1/2">
					<div
						class="tigmma-badge mb-4 inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-bold uppercase tracking-widest">
						<span class="h-2 w-2 animate-pulse rounded-full bg-orange-400"></span>
						Projet propriétaire
					</div>
					<p class="text-brand-orange mb-1 text-sm font-bold uppercase tracking-[0.25em]">Tigmma</p>
					<h2 class="mb-5 text-3xl font-bold leading-tight text-slate-900 md:text-4xl">
						La plateforme de gestion<br>de PEM pensée pour le terrain.
					</h2>
					<p class="mb-6 text-base leading-relaxed text-slate-600">
						Tigmma est une solution SaaS développée par Herton.pro, dédiée à la gestion des Petits Équipements
						et Matériels (PEM). Conçue pour les organisations opérant avec des équipements répartis sur plusieurs
						sites, elle permet de centraliser, suivre et optimiser l'ensemble du cycle de vie des équipements.
						Accessible sur tous les appareils, Tigmma offre une interface intuitive adaptée aux réalités du terrain.
					</p>
					<ul class="mb-8 space-y-3">
						<li class="dev-check">Gestion d'inventaire en temps réel avec identification des équipements</li>
						<li class="dev-check">Planification et suivi des maintenances préventives et correctives</li>
						<li class="dev-check">Historique complet par équipement, site et intervenant</li>
						<li class="dev-check">Alertes et notifications configurables — pannes, maintenance, anomalies</li>
						<li class="dev-check">Tableaux de bord analytiques pour un pilotage efficace</li>
					</ul>
					<a href="https://site.tigmma.com/"
						class="inline-flex items-center gap-2 rounded-xl bg-orange-500 px-6 py-3 text-sm font-bold text-white shadow-lg transition hover:bg-orange-600 hover:shadow-orange-200">
						Demander une démo
						<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
							stroke="currentColor" stroke-width="2.2">
							<path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
						</svg>
					</a>
				</div>
			</div>
		</div>
	</section>

	{{-- ===== ENCART IA / INNOVATION ===== --}}
	<section class="dev-ai-banner py-20">
		<div class="mx-auto max-w-[1200px] px-6">
			<div class="flex flex-col items-center gap-8 text-center lg:flex-row lg:text-left">
				<div class="dev-ai-badge flex-shrink-0">
					<svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24"
						stroke="currentColor" stroke-width="1.5">
						<path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
					</svg>
				</div>
				<div>
					<p class="mb-2 text-xs font-bold uppercase tracking-[0.25em] text-orange-300">Tech & Innovation</p>
					<h3 class="mb-3 text-2xl font-bold text-white md:text-3xl">
						IA générative intégrée dans vos applications métier.
					</h3>
					<p class="max-w-2xl text-slate-300">
						Nous intégrons des modèles d'intelligence artificielle directement dans vos outils : génération de
						contenu, analyse de données, assistance à la décision et automatisation intelligente.
						<span class="ml-1 font-semibold text-orange-300">Disponible dès maintenant sur devis.</span>
					</p>
				</div>
			</div>
		</div>
	</section>

	<style>
		.text-brand-orange {
			color: #ff6b00;
		}

		/* --- Step cards (méthode produit) --- */
		.dev-step-card {
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 1.5rem;
			background: linear-gradient(180deg, #fff 0%, #f8fafc 100%);
			transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
		}

		.dev-step-card:hover {
			transform: translateY(-4px);
			border-color: #fdba74;
			box-shadow: 0 18px 30px rgba(15, 23, 42, .08);
		}

		.dev-step-num {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			width: 2.8rem;
			height: 2.8rem;
			border-radius: 12px;
			background: #fff7ed;
			color: #ff6b00;
			font-size: 1rem;
			font-weight: 800;
			margin-bottom: 1rem;
		}

		.dev-step-card h3 {
			margin-bottom: .45rem;
			font-size: 1.05rem;
			font-weight: 700;
			color: #0f172a;
		}

		.dev-step-card p {
			font-size: .9rem;
			color: #475569;
			line-height: 1.6;
		}

		/* --- Image wrap hover zoom --- */
		.dev-img-wrap img {
			transition: transform .4s ease;
		}

		.dev-img-wrap:hover img {
			transform: scale(1.03);
		}

		/* --- Check list --- */
		.dev-check {
			display: flex;
			align-items: flex-start;
			gap: .6rem;
			font-size: .95rem;
			color: #334155;
			line-height: 1.6;
		}

		.dev-check::before {
			content: '';
			flex-shrink: 0;
			width: 1.1rem;
			height: 1.1rem;
			margin-top: .2rem;
			border-radius: 50%;
			background: #ff6b00;
			background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='white'%3E%3Cpath fill-rule='evenodd' d='M16.707 5.293a1 1 0 00-1.414 0L8 12.586 4.707 9.293a1 1 0 00-1.414 1.414l4 4a1 1 0 001.414 0l8-8a1 1 0 000-1.414z' clip-rule='evenodd'/%3E%3C/svg%3E");
			background-size: 70%;
			background-position: center;
			background-repeat: no-repeat;
		}

		/* --- Feature cards --- */
		.dev-feature-card {
			border-radius: 20px;
			padding: 2rem 1.5rem;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			transition: transform .25s ease, box-shadow .25s ease;
		}

		.dev-feature-card:hover {
			transform: translateY(-5px);
			box-shadow: 0 20px 40px rgba(15, 23, 42, .10);
		}

		.dev-feature-card h3 {
			margin: 1rem 0 .6rem;
			font-size: 1.1rem;
			font-weight: 700;
			color: #0f172a;
		}

		.dev-feature-card p {
			font-size: .92rem;
			line-height: 1.7;
			color: #475569;
		}

		.dev-icon-wrap {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			width: 3rem;
			height: 3rem;
			border-radius: 12px;
			background: #fff3e8;
			color: #ff6b00;
		}

		/* --- Stat boxes --- */
		.dev-stat-box {
			border-radius: 14px;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			padding: 1rem;
			text-align: center;
		}

		/* --- Tigmma badge --- */
		.tigmma-badge {
			background: #fff7ed;
			border: 1px solid rgba(255, 107, 0, .3);
			color: #ff6b00;
		}

		/* --- Tigmma module cards --- */
		.tigmma-module-card {
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 1.5rem;
			background: #ffffff;
			transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
		}

		.tigmma-module-card:hover {
			transform: translateY(-4px);
			border-color: #fdba74;
			box-shadow: 0 18px 30px rgba(15, 23, 42, .08);
		}

		.tigmma-module-card h3 {
			margin-bottom: .45rem;
			font-size: 1rem;
			font-weight: 700;
			color: #0f172a;
		}

		.tigmma-module-card p {
			font-size: .88rem;
			color: #475569;
			line-height: 1.65;
		}

		/* --- AI Banner --- */
		.dev-ai-banner {
			background: linear-gradient(135deg, #0f172a 0%, #1e293b 60%, #1a1a2e 100%);
			position: relative;
			overflow: hidden;
		}

		.dev-ai-banner::before {
			content: '';
			position: absolute;
			inset: 0;
			background: radial-gradient(ellipse at 20% 50%, rgba(255, 107, 0, .18) 0%, transparent 60%),
				radial-gradient(ellipse at 80% 30%, rgba(6, 182, 212, .15) 0%, transparent 55%);
			pointer-events: none;
		}

		.dev-ai-badge {
			background: rgba(255, 107, 0, .15);
			border: 1px solid rgba(255, 107, 0, .3);
			border-radius: 16px;
			padding: 1rem;
			color: #ff6b00;
		}
	</style>

</x-layouts.public>
