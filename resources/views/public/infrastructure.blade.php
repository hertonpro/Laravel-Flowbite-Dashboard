<x-layouts.public
	metaTitle="Infrastructures IT robustes et scalables – Herton.pro"
	metaDesc="Déploiement de serveurs, câblage réseau, virtualisation et haute disponibilité. Herton.pro construit des fondations IT solides pour votre organisation."
	metaImage="{{ asset('build/assets/images/infrar.jpg') }}"
>

	<!-- Hero Section (CONSERVÉE) -->
	<section class="relative flex min-h-[520px] items-center overflow-hidden md:h-[600px]">
		<div class="absolute inset-0 z-0">
			<img src="{{ asset("build/assets/images/infrar.jpg") }}"
				alt="Infrastructure Background" class="h-full w-full object-cover" referrerpolicy="no-referrer" />
			<div class="absolute inset-0 bg-black/60"></div>
		</div>
		<div class="relative z-10 mx-auto max-w-[1440px] px-6 text-white">
			<div class="max-w-xl translate-x-0 opacity-100">
				<h2 class="mb-4 text-[32px] font-bold leading-tight md:text-[40px]">Infrastructures IT Robustes et Scalables</h2>
				<p class="mb-10 text-[18px] text-white/70">Fondations solides pour votre transformation digitale</p>
				<div class="mb-12 flex items-center gap-8">
					<div class="text-2xl font-bold tracking-tighter">HERTON<span class="text-brand-orange">.PRO</span></div>
					<div class="h-8 w-px bg-white/20"></div>
					<div class="text-sm font-bold uppercase tracking-widest opacity-50">Solutions IT</div>
				</div>
				<button
					class="bg-brand-orange hover:text-brand-black flex items-center gap-3 rounded-[4px] px-6 py-3 text-[14px] font-bold transition-all hover:bg-white">
					<div
						class="ml-1 h-0 w-0 border-b-[6px] border-l-[10px] border-t-[6px] border-b-transparent border-l-white border-t-transparent">
					</div>
					Voir nos réalisations
				</button>
			</div>
		</div>
	</section>

	<!-- Section Mindmap Raffinée -->
	<section class="overflow-hidden py-24" x-data="{
    active: null,
    modalOpen: false,
    modalTitle: '',
    modalDescription: '',
    modalTech: [],
    openModal(payload) {
        this.modalTitle = payload.title;
        this.modalDescription = payload.description;
        this.modalTech = payload.tech;
        this.modalOpen = true;
    }
}" @keydown.escape.window="modalOpen = false">
		<div class="mx-auto max-w-[1200px] px-6">

			<div class="mb-20 text-center">
				<h2 class="text-brand-orange mb-4 text-sm font-bold uppercase tracking-[0.3em]">Parcours Expert</h2>
				<h3 class="text-3xl font-light text-slate-800 md:text-4xl">Le cycle de vie de votre <span class="font-bold">Système
						d'Information</span></h3>
			</div>

			<div class="relative">
				<!-- SVG Connections (Hidden on Mobile) -->
				<svg class="absolute left-0 top-0 hidden h-full w-full lg:block" style="z-index: 0; pointer-events: none;">
					<defs>
						<marker id="step-arrow" viewBox="0 0 10 10" refX="9" refY="5" markerWidth="8" markerHeight="8"
							orient="auto-start-reverse">
							<path d="M 0 0 L 10 5 L 0 10 z" fill="#fdba74" />
						</marker>
					</defs>
					<path class="flow-line" d="M 180,90 C 360,40 560,40 760,90" fill="none" stroke="#fed7aa" stroke-width="2.5"
						marker-end="url(#step-arrow)" />
					<path class="flow-line" d="M 760,90 C 850,170 850,290 760,360" fill="none" stroke="#fed7aa" stroke-width="2.5"
						marker-end="url(#step-arrow)" />
					<path class="flow-line" d="M 760,360 C 560,430 360,430 180,500" fill="none" stroke="#fed7aa" stroke-width="2.5"
						marker-end="url(#step-arrow)" />
					<path class="flow-line" d="M 180,500 C 260,610 560,610 760,690" fill="none" stroke="#fed7aa" stroke-width="2.5"
						marker-end="url(#step-arrow)" />
				</svg>

				<div class="relative z-10 grid grid-cols-1 gap-x-8 gap-y-12 md:grid-cols-2 lg:grid-cols-3">

					<!-- 1. Hardware -->
					<div class="group" @mouseenter="active = 1" @mouseleave="active = null" data-aos="fade-up">
						<div
							class="relative rounded-2xl border border-slate-100 bg-white p-8 transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl">
							<button type="button"
								class="hover:border-brand-orange hover:text-brand-orange absolute right-4 top-4 z-20 inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white/95 text-slate-600 opacity-0 shadow-sm transition-all duration-300 hover:scale-110 focus:opacity-100 group-hover:opacity-100"
								@click="openModal({ title: 'Hardware', description: 'Nous concevons la couche matérielle de votre SI avec des équipements fiables et évolutifs pour supporter vos charges critiques.', tech: ['Serveurs rack et tour', 'Stockage SSD/NAS/SAN', 'Dell, HP, Lenovo'] })"
								aria-label="Voir plus sur Hardware">
								<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
									<path fill-rule="evenodd"
										d="M10 18a8 8 0 100-16 8 8 0 000 16zm.75-11a.75.75 0 10-1.5 0v2.25H7a.75.75 0 000 1.5h2.25V13a.75.75 0 001.5 0v-2.25H13a.75.75 0 000-1.5h-2.25V7z"
										clip-rule="evenodd" />
								</svg>
							</button>
							<span
								class="text-brand-orange group-hover:text-brand-black/10 absolute -left-2 -top-6 text-6xl font-black text-slate-50 opacity-50 transition-colors">01</span>
							<h4 class="mb-3 text-xl font-bold text-slate-800">Hardware</h4>
							<p class="mb-4 text-sm leading-relaxed text-slate-500">
								La base physique de votre puissance de calcul. Nous sélectionnons des
								<abbr title="Unité Centrale de Traitement">CPU</abbr> et stockage haute densité.
							</p>
							<div x-show="active === 1" x-cloak x-collapse x-transition:enter="transition ease-out duration-300"
								x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
								x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0"
								x-transition:leave-end="opacity-0 -translate-y-2" class="hover-panel">
								<div class="flex flex-wrap gap-2 border-t border-slate-50 pt-4">
									<span class="rounded-full bg-slate-100 px-3 py-1 text-[10px] font-bold">DELL</span>
									<span class="rounded-full bg-slate-100 px-3 py-1 text-[10px] font-bold">HP</span>
								</div>
							</div>
						</div>
					</div>

					<!-- 2. Réseau -->
					<div class="group lg:mt-24" @mouseenter="active = 2" @mouseleave="active = null" data-aos="fade-up"
						data-aos-delay="100">
						<div
							class="relative rounded-2xl border border-slate-100 bg-white p-8 shadow-sm transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl">
							<button type="button"
								class="hover:border-brand-orange hover:text-brand-orange absolute right-4 top-4 z-20 inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white/95 text-slate-600 opacity-0 shadow-sm transition-all duration-300 hover:scale-110 focus:opacity-100 group-hover:opacity-100"
								@click="openModal({ title: 'Réseau', description: 'Nous structurons votre réseau pour une connectivité stable, segmentée et performante entre vos sites et vos services métiers.', tech: ['VLAN et QoS', 'Switching et routage', 'Cisco, Fortinet, Ubiquiti'] })"
								aria-label="Voir plus sur Réseau">
								<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
									<path fill-rule="evenodd"
										d="M10 18a8 8 0 100-16 8 8 0 000 16zm.75-11a.75.75 0 10-1.5 0v2.25H7a.75.75 0 000 1.5h2.25V13a.75.75 0 001.5 0v-2.25H13a.75.75 0 000-1.5h-2.25V7z"
										clip-rule="evenodd" />
								</svg>
							</button>
							<span
								class="text-brand-orange group-hover:text-brand-orange/10 absolute -left-2 -top-6 text-6xl font-black text-slate-50 opacity-50">02</span>
							<h4 class="mb-3 text-xl font-bold text-slate-800">Réseau</h4>
							<p class="mb-4 text-sm leading-relaxed text-slate-500">
								Connectivité sans faille. Optimisation des protocoles
								<abbr title="Virtual Local Area Network" class="cursor-help">VLAN</abbr> pour segmenter vos flux.
							</p>
							<div x-show="active === 2" x-cloak x-collapse x-transition:enter="transition ease-out duration-300"
								x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
								x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0"
								x-transition:leave-end="opacity-0 -translate-y-2" class="hover-panel">
								<div class="flex flex-wrap gap-2 border-t border-slate-50 pt-4 text-[10px] font-bold italic">
									Cisco, Fortinet, Ubiquiti
								</div>
							</div>
						</div>
					</div>

					<!-- 3. OS -->
					<div class="group" @mouseenter="active = 3" @mouseleave="active = null" data-aos="fade-up"
						data-aos-delay="200">
						<div
							class="relative rounded-2xl border border-slate-100 bg-white p-8 shadow-sm transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl">
							<button type="button"
								class="hover:border-brand-orange hover:text-brand-orange absolute right-4 top-4 z-20 inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white/95 text-slate-600 opacity-0 shadow-sm transition-all duration-300 hover:scale-110 focus:opacity-100 group-hover:opacity-100"
								@click="openModal({ title: 'Systèmes', description: 'Nous installons et durcissons vos systèmes pour assurer stabilité, sécurité et performances dans la durée.', tech: ['Linux', 'Windows Server', 'Hardening et patching'] })"
								aria-label="Voir plus sur Systèmes">
								<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
									<path fill-rule="evenodd"
										d="M10 18a8 8 0 100-16 8 8 0 000 16zm.75-11a.75.75 0 10-1.5 0v2.25H7a.75.75 0 000 1.5h2.25V13a.75.75 0 001.5 0v-2.25H13a.75.75 0 000-1.5h-2.25V7z"
										clip-rule="evenodd" />
								</svg>
							</button>
							<span
								class="text-brand-orange group-hover:text-brand-orange/10 absolute -left-2 -top-6 text-6xl font-black text-slate-50 opacity-50">03</span>
							<h4 class="mb-3 text-xl font-bold text-slate-800">Systèmes</h4>
							<p class="mb-4 text-sm leading-relaxed text-slate-500">
								L'intelligence logicielle. Installation de
								<abbr title="Operating System" class="cursor-help">OS</abbr> durcis pour une stabilité maximale.
							</p>
							<div x-show="active === 3" x-cloak x-collapse x-transition:enter="transition ease-out duration-300"
								x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
								x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0"
								x-transition:leave-end="opacity-0 -translate-y-2" class="hover-panel">
								<p class="text-brand-orange text-[11px] font-bold uppercase italic tracking-wider">Linux & Windows Server</p>
							</div>
						</div>
					</div>

					<!-- 4. Virtualisation -->
					<div class="group lg:-mt-12" @mouseenter="active = 4" @mouseleave="active = null" data-aos="fade-up">
						<div
							class="relative rounded-2xl border border-slate-100 bg-white p-8 shadow-sm transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl">
							<button type="button"
								class="hover:border-brand-orange hover:text-brand-orange absolute right-4 top-4 z-20 inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white/95 text-slate-600 opacity-0 shadow-sm transition-all duration-300 hover:scale-110 focus:opacity-100 group-hover:opacity-100"
								@click="openModal({ title: 'Virtualisation', description: 'Nous mutualisons vos ressources pour gagner en agilité, en continuité et en maîtrise des coûts IT.', tech: ['Proxmox', 'VMware', 'Hyper-V'] })"
								aria-label="Voir plus sur Virtualisation">
								<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
									<path fill-rule="evenodd"
										d="M10 18a8 8 0 100-16 8 8 0 000 16zm.75-11a.75.75 0 10-1.5 0v2.25H7a.75.75 0 000 1.5h2.25V13a.75.75 0 001.5 0v-2.25H13a.75.75 0 000-1.5h-2.25V7z"
										clip-rule="evenodd" />
								</svg>
							</button>
							<span
								class="text-brand-orange group-hover:text-brand-orange/10 absolute -left-2 -top-6 text-6xl font-black text-slate-50 opacity-50">04</span>
							<h4 class="mb-3 text-xl font-bold text-slate-800">Virtualisation</h4>
							<p class="mb-4 text-sm leading-relaxed text-slate-500">
								Abstraction des ressources via
								<abbr title="Hyperviseur de type 1" class="cursor-help">Hyperviseurs</abbr> pour une agilité totale.
							</p>
							<div x-show="active === 4" x-cloak x-collapse x-transition:enter="transition ease-out duration-300"
								x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
								x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0"
								x-transition:leave-end="opacity-0 -translate-y-2" class="hover-panel">
								<p class="text-[11px] text-slate-400">Proxmox, VMware, Hyper-V</p>
							</div>
						</div>
					</div>

					<!-- 5. Sécurité -->
					<div class="group lg:mt-12" @mouseenter="active = 5" @mouseleave="active = null" data-aos="fade-up"
						data-aos-delay="100">
						<div
							class="border-brand-orange/20 relative rounded-2xl border bg-slate-900 p-8 text-white shadow-xl transition-all duration-500 hover:scale-105">
							<button type="button"
								class="hover:border-brand-orange hover:text-brand-orange absolute right-4 top-4 z-20 inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-700 bg-slate-800/90 text-slate-200 opacity-0 shadow-sm transition-all duration-300 hover:scale-110 focus:opacity-100 group-hover:opacity-100"
								@click="openModal({ title: 'Sécurité', description: 'Nous sécurisons votre SI avec une approche multicouche contre les menaces internes et externes.', tech: ['Firewall', 'Antivirus managé', 'EDR et politiques de sécurité'] })"
								aria-label="Voir plus sur Sécurité">
								<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
									<path fill-rule="evenodd"
										d="M10 18a8 8 0 100-16 8 8 0 000 16zm.75-11a.75.75 0 10-1.5 0v2.25H7a.75.75 0 000 1.5h2.25V13a.75.75 0 001.5 0v-2.25H13a.75.75 0 000-1.5h-2.25V7z"
										clip-rule="evenodd" />
								</svg>
							</button>
							<span class="text-brand-orange absolute -left-2 -top-6 text-6xl font-black text-white/5">05</span>
							<h4 class="mb-3 text-xl font-bold">Sécurité</h4>
							<p class="mb-4 text-sm leading-relaxed text-slate-300">
								Protection périmétrique. Mise en place de
								<abbr title="Endpoint Detection and Response" class="decoration-brand-orange cursor-help">EDR</abbr> avancés.
							</p>
							<div x-show="active === 5" x-cloak x-collapse x-transition:enter="transition ease-out duration-300"
								x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
								x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0"
								x-transition:leave-end="opacity-0 -translate-y-2" class="hover-panel">
								<p class="text-brand-orange text-[11px] font-semibold uppercase tracking-wider">Antivirus, Firewall, EDR,
									durcissement</p>
							</div>
						</div>
					</div>

					<!-- 6. Monitoring -->
					<div class="group" @mouseenter="active = 6" @mouseleave="active = null" data-aos="fade-up"
						data-aos-delay="200">
						<div
							class="relative rounded-2xl border border-slate-100 bg-white p-8 shadow-sm transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl">
							<button type="button"
								class="hover:border-brand-orange hover:text-brand-orange absolute right-4 top-4 z-20 inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white/95 text-slate-600 opacity-0 shadow-sm transition-all duration-300 hover:scale-110 focus:opacity-100 group-hover:opacity-100"
								@click="openModal({ title: 'Monitoring', description: 'Nous supervisons en continu vos équipements pour détecter, alerter et corriger avant la panne.', tech: ['SNMP', 'Alerting en temps réel', 'Tableaux de bord de supervision'] })"
								aria-label="Voir plus sur Monitoring">
								<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
									<path fill-rule="evenodd"
										d="M10 18a8 8 0 100-16 8 8 0 000 16zm.75-11a.75.75 0 10-1.5 0v2.25H7a.75.75 0 000 1.5h2.25V13a.75.75 0 001.5 0v-2.25H13a.75.75 0 000-1.5h-2.25V7z"
										clip-rule="evenodd" />
								</svg>
							</button>
							<span
								class="text-brand-orange group-hover:text-brand-orange/10 absolute -left-2 -top-6 text-6xl font-black text-slate-50 opacity-50">06</span>
							<h4 class="mb-3 text-xl font-bold text-slate-800">Monitoring</h4>
							<p class="mb-4 text-sm leading-relaxed text-slate-500">
								Surveillance via <abbr title="Simple Network Management Protocol" class="cursor-help">SNMP</abbr> pour
								anticiper chaque panne.
							</p>
							<div x-show="active === 6" x-cloak x-collapse x-transition:enter="transition ease-out duration-300"
								x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
								x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0"
								x-transition:leave-end="opacity-0 -translate-y-2" class="hover-panel">
								<p class="text-[11px] text-slate-400">Alertes temps réel et seuils intelligents</p>
							</div>
						</div>
					</div>

					<!-- 7. High Availability -->
					<div class="group lg:ml-20" @mouseenter="active = 7" @mouseleave="active = null" data-aos="fade-up">
						<div
							class="relative rounded-2xl border border-slate-100 bg-white p-8 shadow-sm transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl">
							<button type="button"
								class="hover:border-brand-orange hover:text-brand-orange absolute right-4 top-4 z-20 inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white/95 text-slate-600 opacity-0 shadow-sm transition-all duration-300 hover:scale-110 focus:opacity-100 group-hover:opacity-100"
								@click="openModal({ title: 'High Availability', description: 'Nous concevons une architecture hautement disponible pour maintenir vos services critiques accessibles en continu.', tech: ['Cluster actif-passif/actif-actif', 'Load Balancing', 'Failover automatisé et réplication'] })"
								aria-label="Voir plus sur High Availability">
								<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
									<path fill-rule="evenodd"
										d="M10 18a8 8 0 100-16 8 8 0 000 16zm.75-11a.75.75 0 10-1.5 0v2.25H7a.75.75 0 000 1.5h2.25V13a.75.75 0 001.5 0v-2.25H13a.75.75 0 000-1.5h-2.25V7z"
										clip-rule="evenodd" />
								</svg>
							</button>
							<span
								class="text-brand-orange group-hover:text-brand-orange/10 absolute -left-2 -top-6 text-6xl font-black text-slate-50 opacity-50">07</span>
							<h4 class="mb-3 text-xl font-bold text-slate-800">High Availability</h4>
							<p class="mb-4 text-sm leading-relaxed text-slate-500">
								Architecture redondante et basculement automatique pour assurer la continuité de vos services sans interruption.
							</p>
							<div x-show="active === 7" x-cloak x-collapse x-transition:enter="transition ease-out duration-300"
								x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
								x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0"
								x-transition:leave-end="opacity-0 -translate-y-2" class="hover-panel">
								<p class="text-[11px] text-slate-400">Cluster, load balancer et failover en temps réel</p>
							</div>
						</div>
					</div>

					<!-- 8. Applications -->
					<div class="group lg:col-start-3 lg:row-start-3" @mouseenter="active = 8" @mouseleave="active = null"
						data-aos="fade-up" data-aos-delay="150">
						<div
							class="border-brand-orange relative rounded-2xl border-2 bg-white p-8 shadow-2xl transition-all duration-500 hover:-translate-y-2">
							<button type="button"
								class="hover:border-brand-orange hover:text-brand-orange absolute right-4 top-4 z-20 inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white/95 text-slate-600 opacity-0 shadow-sm transition-all duration-300 hover:scale-110 focus:opacity-100 group-hover:opacity-100"
								@click="openModal({ title: 'Applications', description: 'Nous déployons vos applications métier et assurons leur intégration fluide avec votre infrastructure existante.', tech: ['ERP', 'CRM', 'SaaS et API d\'intégration'] })"
								aria-label="Voir plus sur Applications">
								<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
									<path fill-rule="evenodd"
										d="M10 18a8 8 0 100-16 8 8 0 000 16zm.75-11a.75.75 0 10-1.5 0v2.25H7a.75.75 0 000 1.5h2.25V13a.75.75 0 001.5 0v-2.25H13a.75.75 0 000-1.5h-2.25V7z"
										clip-rule="evenodd" />
								</svg>
							</button>
							<span class="text-brand-orange/5 absolute -left-2 -top-6 text-6xl font-black">08</span>
							<div class="bg-brand-orange mb-4 h-2 w-12"></div>
							<h4 class="mb-3 text-xl font-bold text-slate-800">Applications</h4>
							<p class="mb-4 text-sm leading-relaxed text-slate-500">
								Déploiement final de vos outils métier
								<abbr title="Enterprise Resource Planning" class="cursor-help">ERP</abbr> ou solutions SaaS.
							</p>
							<div x-show="active === 8" x-cloak x-collapse x-transition:enter="transition ease-out duration-300"
								x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
								x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0"
								x-transition:leave-end="opacity-0 -translate-y-2" class="hover-panel">
								<p class="text-[11px] text-slate-500">Intégration ERP, CRM et applications métier</p>
							</div>
						</div>
					</div>

				</div>

				<!-- Modal Voir Plus -->
				<div x-show="modalOpen" x-cloak x-transition.opacity class="fixed inset-0 z-[90]">
					<div class="absolute inset-0 bg-slate-950/70 backdrop-blur-[2px]" @click="modalOpen = false"></div>
					<div class="relative z-10 flex min-h-full items-center justify-center p-4 md:p-8">
						<div x-show="modalOpen" x-transition:enter="transition ease-out duration-300"
							x-transition:enter-start="opacity-0 translate-y-6 scale-95"
							x-transition:enter-end="opacity-100 translate-y-0 scale-100"
							x-transition:leave="transition ease-in duration-200"
							x-transition:leave-start="opacity-100 translate-y-0 scale-100"
							x-transition:leave-end="opacity-0 translate-y-4 scale-95"
							class="w-full max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl md:p-8">
							<div class="mb-4 flex items-start justify-between gap-4">
								<div>
									<h4 class="text-2xl font-bold text-slate-800" x-text="modalTitle"></h4>
								</div>
								<button type="button"
									class="rounded-full p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
									@click="modalOpen = false" aria-label="Fermer le modal">
									<svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
										<path fill-rule="evenodd"
											d="M4.22 4.22a.75.75 0 011.06 0L10 8.94l4.72-4.72a.75.75 0 111.06 1.06L11.06 10l4.72 4.72a.75.75 0 11-1.06 1.06L10 11.06l-4.72 4.72a.75.75 0 01-1.06-1.06L8.94 10 4.22 5.28a.75.75 0 010-1.06z"
											clip-rule="evenodd" />
									</svg>
								</button>
							</div>
							<p class="mb-6 text-sm leading-relaxed text-slate-600" x-text="modalDescription"></p>
							<div>
								<h5 class="mb-3 text-sm font-semibold text-slate-800">Technologies proposées</h5>
								<div class="flex flex-wrap gap-2">
									<template x-for="tech in modalTech" :key="tech">
										<span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-700"
											x-text="tech"></span>
									</template>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Section Équipements Visuels -->
	<section class="bg-slate-50 py-24">
		<div class="mx-auto max-w-[1200px] px-6">
			<div class="mb-12 flex items-end justify-between gap-6">
				<div>
					<p class="text-brand-orange mb-3 text-sm font-bold uppercase tracking-[0.25em]">Infrastructures Terrain</p>
					<h3 class="text-3xl font-light text-slate-800 md:text-4xl">Équipements que nous déployons</h3>
				</div>
				<p class="max-w-xl text-sm leading-relaxed text-slate-500">Des architectures fiables basées sur des équipements
					professionnels pour la performance, la couverture réseau et la continuité de service.</p>
			</div>

			<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
				<article
					class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition-all duration-500 hover:-translate-y-1 hover:shadow-xl">
					<img src="{{ asset('build/assets/images/network-servers-set (Moyen).png') }}" alt="Serveurs en baie"
						class="h-56 w-full object-cover transition duration-700 group-hover:scale-110" referrerpolicy="no-referrer" />
					<div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/20 to-transparent"></div>
					<div class="absolute inset-x-4 bottom-4 rounded-xl border border-white/20 bg-white/10 p-3 backdrop-blur-sm">
						<p class="text-brand-orange text-[11px] font-semibold uppercase tracking-[0.2em]">Serveurs</p>
						<p class="text-sm font-medium text-white">Serveurs rack et tour pour charges critiques</p>
					</div>
				</article>

				<article
					class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition-all duration-500 hover:-translate-y-1 hover:shadow-xl">
					<img src="{{ asset('build/assets/images/routers.png') }}" alt="Routeurs réseau entreprise"
						class="h-56 w-full object-cover transition duration-700 group-hover:scale-110" referrerpolicy="no-referrer" />
					<div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/20 to-transparent"></div>
					<div class="absolute inset-x-4 bottom-4 rounded-xl border border-white/20 bg-white/10 p-3 backdrop-blur-sm">
						<p class="text-brand-orange text-[11px] font-semibold uppercase tracking-[0.2em]">Routeurs</p>
						<p class="text-sm font-medium text-white">Routage sécurisé et connectivité multisites</p>
					</div>
				</article>

				<article
					class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition-all duration-500 hover:-translate-y-1 hover:shadow-xl">
					<img src="{{ asset('build/assets/images/switch.png') }}" alt="Commutateurs switch en armoire"
						class="h-56 w-full object-cover transition duration-700 group-hover:scale-110" referrerpolicy="no-referrer" />
					<div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/20 to-transparent"></div>
					<div class="absolute inset-x-4 bottom-4 rounded-xl border border-white/20 bg-white/10 p-3 backdrop-blur-sm">
						<p class="text-brand-orange text-[11px] font-semibold uppercase tracking-[0.2em]">Switchs</p>
						<p class="text-sm font-medium text-white">Segmentation VLAN et performance du LAN</p>
					</div>
				</article>

				<article
					class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition-all duration-500 hover:-translate-y-1 hover:shadow-xl">
					<img src="{{ asset('build/assets/images/hero.jpg') }}" alt="Antennes de communication"
						class="h-56 w-full object-cover transition duration-700 group-hover:scale-110" referrerpolicy="no-referrer" />
					<div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/20 to-transparent"></div>
					<div class="absolute inset-x-4 bottom-4 rounded-xl border border-white/20 bg-white/10 p-3 backdrop-blur-sm">
						<p class="text-brand-orange text-[11px] font-semibold uppercase tracking-[0.2em]">Antennes</p>
						<p class="text-sm font-medium text-white">Couverture radio et liaisons sans fil stables</p>
					</div>
				</article>
			</div>
		</div>
	</section>

	<!-- Section Logos Technologies -->
	<section class="py-24">
		<div class="mx-auto max-w-[1200px] px-6">
			<div class="mb-12 text-center">
				<p class="text-brand-orange mb-3 text-sm font-bold uppercase tracking-[0.25em]">Technologies Maîtrisées</p>
				<h3 class="text-3xl font-light text-slate-800 md:text-4xl">Les plateformes et solutions que nous maîtrisons</h3>
			</div>

			<div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
				<div class="tech-logo-card">
					<img src="https://cdn.simpleicons.org/cisco/1e293b" alt="Logo Cisco" class="tech-logo-img" loading="lazy" />
					<span>Cisco</span>
				</div>
				<div class="tech-logo-card">
					<img src="https://cdn.simpleicons.org/fortinet/1e293b" alt="Logo Fortinet" class="tech-logo-img"
						loading="lazy" />
					<span>Fortinet</span>
				</div>
				<div class="tech-logo-card">
					<img src="https://cdn.simpleicons.org/ubiquiti/1e293b" alt="Logo Ubiquiti" class="tech-logo-img"
						loading="lazy" />
					<span>Ubiquiti</span>
				</div>
				<div class="tech-logo-card">
					<img src="https://cdn.simpleicons.org/vmware/1e293b" alt="Logo VMware" class="tech-logo-img" loading="lazy" />
					<span>VMware</span>
				</div>
				<div class="tech-logo-card">
					<img src="https://cdn.simpleicons.org/proxmox/1e293b" alt="Logo Proxmox" class="tech-logo-img"
						loading="lazy" />
					<span>Proxmox</span>
				</div>
				<div class="tech-logo-card">
					<img src="https://cdn.simpleicons.org/dell/1e293b" alt="Logo Microsoft" class="tech-logo-img"
						loading="lazy" />
					<span>Windows Server</span>
				</div>
				<div class="tech-logo-card">
					<img src="https://cdn.simpleicons.org/linux/1e293b" alt="Logo Linux" class="tech-logo-img" loading="lazy" />
					<span>Linux</span>
				</div>
				<div class="tech-logo-card">
					<img src="https://cdn.simpleicons.org/docker/1e293b" alt="Logo Docker" class="tech-logo-img" loading="lazy" />
					<span>Docker</span>
				</div>
				<div class="tech-logo-card">
					<img src="https://cdn.simpleicons.org/kubernetes/1e293b" alt="Logo Kubernetes" class="tech-logo-img"
						loading="lazy" />
					<span>Kubernetes</span>
				</div>
				<div class="tech-logo-card">
					<img src="https://cdn.simpleicons.org/nginx/1e293b" alt="Logo NGINX" class="tech-logo-img" loading="lazy" />
					<span>NGINX</span>
				</div>
				<div class="tech-logo-card">
					<img src="https://cdn.simpleicons.org/mysql/1e293b" alt="Logo MySQL" class="tech-logo-img" loading="lazy" />
					<span>MySQL</span>
				</div>
				<div class="tech-logo-card">
					<img src="https://cdn.simpleicons.org/laravel/1e293b" alt="Logo Laravel" class="tech-logo-img"
						loading="lazy" />
					<span>Laravel</span>
				</div>
			</div>
		</div>
	</section>

	<!-- Scripts pour l'animation au scroll (Léger) -->
	<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
	<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
	<script>
		AOS.init({
			duration: 1000,
			once: true,
			offset: 100
		});
	</script>

	<style>
		[x-cloak] {
			display: none !important;
		}

		.flow-line {
			stroke-dasharray: 8 10;
			animation: flowDash 10s linear infinite;
			opacity: 0.9;
		}

		.hover-panel {
			transform-origin: top;
			will-change: transform, opacity;
		}

		@keyframes flowDash {
			to {
				stroke-dashoffset: -320;
			}
		}

		/* Animation subtile pour l'abbr */
		abbr {
			text-decoration: none;
			position: relative;
			font-weight: 600;
			color: #1e293b;
			cursor: help;
		}

		abbr::after {
			content: '';
			position: absolute;
			bottom: -2px;
			left: 0;
			width: 100%;
			height: 1px;
			background: #ff6b00;
			transform: scaleX(0.3);
			transform-origin: left;
			transition: transform 0.3s ease;
		}

		abbr:hover::after {
			transform: scaleX(1);
		}

		/* Custom Colors if not defined in Tailwind config */
		.text-brand-orange {
			color: #ff6b00;
		}

		.bg-brand-orange {
			background-color: #ff6b00;
		}

		.border-brand-orange {
			border-color: #ff6b00;
		}

		.tech-logo-card {
			display: flex;
			min-height: 110px;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			gap: 10px;
			border-radius: 16px;
			border: 1px solid #e2e8f0;
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			padding: 14px;
			font-size: 12px;
			font-weight: 700;
			color: #334155;
			transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
		}

		.tech-logo-card:hover {
			transform: translateY(-4px);
			border-color: #fdba74;
			box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
		}

		.tech-logo-img {
			height: 34px;
			width: 34px;
			object-fit: contain;
			filter: grayscale(0.12);
		}
	</style>

</x-layouts.public>
