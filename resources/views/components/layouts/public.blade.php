<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}" x-data="darkMode" :class="{ 'dark': darkMode }">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />

	@php
		$metaTitle = $metaTitle ?? "Herton.pro – Transformation digitale & infrastructures IT";
		$metaDesc =
		    $metaDesc ??
		    "Herton.pro accompagne les entreprises dans leur transformation digitale : réseaux, infrastructures IT, téléphonie, sécurité physique, cloud et développement logiciel sur mesure.";
		$metaImage = $metaImage ?? url("/icon.svg");
		$metaUrl = $metaUrl ?? url()->current();
		$ogLocale = ["fr" => "fr_FR", "en" => "en_US"][app()->getLocale()] ?? "fr_FR";
	@endphp

	<title>{{ $metaTitle }}</title>
	<meta name="description" content="{{ $metaDesc }}" />
	<link rel="canonical" href="{{ $metaUrl }}" />

	{{-- Open Graph (Facebook, LinkedIn, WhatsApp…) --}}
	<meta property="og:type" content="website" />
	<meta property="og:url" content="{{ $metaUrl }}" />
	<meta property="og:title" content="{{ $metaTitle }}" />
	<meta property="og:description" content="{{ $metaDesc }}" />
	<meta property="og:image" content="{{ $metaImage }}" />
	<meta property="og:site_name" content="Herton.pro" />
	<meta property="og:locale" content="{{ $ogLocale }}" />

	{{-- Twitter / X Card --}}
	<meta name="twitter:card" content="summary_large_image" />
	<meta name="twitter:title" content="{{ $metaTitle }}" />
	<meta name="twitter:description" content="{{ $metaDesc }}" />
	<meta name="twitter:image" content="{{ $metaImage }}" />

	@include("partials.favicon")
	@vite(["resources/css/style.css", "resources/js/script.js"])
	@livewireStyles
</head>

<body>
	<div class="selection:bg-brand-orange text-brand-black font-sans selection:text-white">
		<nav class="fixed left-0 right-0 top-0 z-50 border-b border-gray-100 bg-white py-3">
			<div class="mx-auto flex max-w-[1440px] items-center justify-between px-6">
				<div class="flex items-center gap-8">
					<a href="{{ route("home") }}" class="flex items-center gap-2">
						<img src="/icon.svg" alt="Herton.pro" class="h-7 w-auto" />
						<span class="text-xl font-bold tracking-tight">Herton<span class="text-brand-orange">.pro</span></span>
					</a>

					<div class="relative hidden items-center gap-6 text-[13px] font-medium text-gray-500 lg:flex">
						<button id="servicesToggle" type="button"
							class="hover:text-brand-black mr-5 flex items-center gap-1 border-r border-gray-100 transition-colors focus:outline-none"
							aria-expanded="false" aria-controls="servicesDropdown">
							Services
							<svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
							</svg>
						</button>

						<a href="{{ route("infra") }}" @class([
							"transition-colors",
							"text-brand-orange font-semibold" => request()->routeIs("infra"),
							"hover:text-brand-black" => !request()->routeIs("infra"),
						])>Infrastructures</a>
						<a href="{{ route("networks") }}" @class([
							"transition-colors",
							"text-brand-orange font-semibold" => request()->routeIs("networks"),
							"hover:text-brand-black" => !request()->routeIs("networks"),
						])>Réseaux</a>
						<a href="{{ route("phone") }}" @class([
							"transition-colors",
							"text-brand-orange font-semibold" => request()->routeIs("phone"),
							"hover:text-brand-black" => !request()->routeIs("phone"),
						])>Téléphonie</a>
						<a href="{{ route("security") }}" @class([
							"transition-colors",
							"text-brand-orange font-semibold" => request()->routeIs("security"),
							"hover:text-brand-black" => !request()->routeIs("security"),
						])>Smart security</a>
						<a href="{{ route("cloud") }}" @class([
							"transition-colors",
							"text-brand-orange font-semibold" => request()->routeIs("cloud"),
							"hover:text-brand-black" => !request()->routeIs("cloud"),
						])>Cloud</a>
						<a href="{{ route("development") }}" @class([
							"transition-colors",
							"text-brand-orange font-semibold" => request()->routeIs("development"),
							"hover:text-brand-black" => !request()->routeIs("development"),
						])>Développement</a>

						<div id="servicesDropdown"
							class="absolute left-0 top-full mt-2 hidden w-[280px] rounded-xl border border-gray-200 bg-white p-4 text-sm text-gray-600 shadow-lg">
							<div class="mb-3 flex items-center justify-between">
								<p class="font-bold text-gray-800">Services Herton.pro</p>
								<button id="servicesClose" type="button" class="text-gray-400 hover:text-gray-600">
									✕
								</button>
							</div>
							<ul class="space-y-2">
								<li>
									<a href="{{ route("infra") }}" class="block rounded-md px-2 py-2 hover:bg-gray-50">Infrastructures IT</a>
								</li>
								<li>
									<a href="{{ route("networks") }}" class="block rounded-md px-2 py-2 hover:bg-gray-50">Réseaux &
										Connectivité</a>
								</li>
								<li>
									<a href="{{ route("phone") }}" class="block rounded-md px-2 py-2 hover:bg-gray-50">Téléphonie sur IP</a>
								</li>
								<li>
									<a href="{{ route("security") }}" class="block rounded-md px-2 py-2 hover:bg-gray-50">Smart Security</a>
								</li>
								<li>
									<a href="{{ route("cloud") }}" class="block rounded-md px-2 py-2 hover:bg-gray-50">Solutions Cloud</a>
								</li>
								<li>
									<a href="{{ route("development") }}" class="block rounded-md px-2 py-2 hover:bg-gray-50">Développement
										Systemes</a>
								</li>
							</ul>
						</div>
					</div>
				</div>

				<div class="flex items-center gap-5 text-[13px] font-medium text-gray-500">
					<div class="hidden items-center gap-5 lg:flex">
						<a href="{{ route("about") }}" @class([
							"transition-colors",
							"text-brand-orange font-semibold" => request()->routeIs("about"),
							"hover:text-brand-black" => !request()->routeIs("about"),
						])>À Propos</a>
						<a href="{{ route("solutions.index") }}" @class([
							"transition-colors",
							"text-brand-orange font-semibold" => request()->routeIs("solutions.*"),
							"hover:text-brand-black" => !request()->routeIs("solutions.*"),
						])>Nos solutions</a>
						<a href="{{ route("community") }}" @class([
							"transition-colors",
							"text-brand-orange font-semibold" => request()->routeIs("community"),
							"hover:text-brand-black" => !request()->routeIs("community"),
						])>Communauté</a>
						<a href="{{ route("blog.index") }}" @class([
							"transition-colors",
							"text-brand-orange font-semibold" => request()->routeIs("blog.*"),
							"hover:text-brand-black" => !request()->routeIs("blog.*"),
						])>Blog</a>
						<a href="{{ route("contact") }}"
							class="bg-brand-orange hover:bg-brand-black rounded-[4px] px-4 py-1.5 text-[12px] font-bold text-white transition-colors">
							Contact
						</a>
						<div class="flex items-center gap-3 border-l border-gray-200 pl-5">
							<svg class="hover:text-brand-black h-4 w-4 cursor-pointer" viewBox="0 0 24 24" fill="none"
								xmlns="http://www.w3.org/2000/svg">
								<path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20z" stroke="currentColor" stroke-width="2" />
								<path d="M2 12h20" stroke="currentColor" stroke-width="2" />
								<path d="M12 2a15.3 15.3 0 0 1 0 20" stroke="currentColor" stroke-width="2" />
							</svg>
						</div>
					</div>

					<button id="mobileMenuButton" type="button"
						class="hover:text-brand-black focus:ring-brand-orange flex items-center justify-center rounded-md p-2 text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 lg:hidden"
						aria-controls="mobileMenu" aria-expanded="false">
						<span class="sr-only">Ouvrir le menu</span>
						<svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M4 6h16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
							<path d="M4 12h16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
							<path d="M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
						</svg>
					</button>
				</div>
			</div>

			<div id="mobileMenu" class="hidden border-t border-gray-100 bg-white lg:hidden">
				<div class="space-y-3 px-6 py-4">
					<a href="#" class="hover:text-brand-black block text-sm font-medium text-gray-600">Services</a>
					<a href="{{ route("infra") }}" @class([
						"block text-sm font-medium",
						"text-brand-orange font-semibold" => request()->routeIs("infra"),
						"text-gray-600 hover:text-brand-black" => !request()->routeIs("infra"),
					])>Infrastructures</a>
					<a href="{{ route("networks") }}" @class([
						"block text-sm font-medium",
						"text-brand-orange font-semibold" => request()->routeIs("networks"),
						"text-gray-600 hover:text-brand-black" => !request()->routeIs("networks"),
					])>Réseaux</a>
					<a href="{{ route("security") }}" @class([
						"block text-sm font-medium",
						"text-brand-orange font-semibold" => request()->routeIs("security"),
						"text-gray-600 hover:text-brand-black" => !request()->routeIs("security"),
					])>Sécurité</a>
					<a href="{{ route("cloud") }}" @class([
						"block text-sm font-medium",
						"text-brand-orange font-semibold" => request()->routeIs("cloud"),
						"text-gray-600 hover:text-brand-black" => !request()->routeIs("cloud"),
					])>Cloud</a>
					<a href="{{ route("development") }}" @class([
						"block text-sm font-medium",
						"text-brand-orange font-semibold" => request()->routeIs("development"),
						"text-gray-600 hover:text-brand-black" => !request()->routeIs(
							"development"),
					])>Développement</a>
					<div class="border-t border-gray-100 pt-4">
						<a href="{{ route("about") }}" @class([
							"block text-sm font-medium",
							"text-brand-orange font-semibold" => request()->routeIs("about"),
							"text-gray-600 hover:text-brand-black" => !request()->routeIs("about"),
						])>À Propos</a>
						<a href="{{ route("solutions.index") }}" @class([
							"block text-sm font-medium",
							"text-brand-orange font-semibold" => request()->routeIs("solutions.*"),
							"text-gray-600 hover:text-brand-black" => !request()->routeIs("solutions.*"),
						])>Nos solutions</a>
						<a href="{{ route("realizations") }}" @class([
							"block text-sm font-medium",
							"text-brand-orange font-semibold" => request()->routeIs("realizations*"),
							"text-gray-600 hover:text-brand-black" => !request()->routeIs("realizations*"),
						])>Réalisations</a>
						<a href="{{ route("community") }}" @class([
							"block text-sm font-medium",
							"text-brand-orange font-semibold" => request()->routeIs("community"),
							"text-gray-600 hover:text-brand-black" => !request()->routeIs("community"),
						])>Communauté</a>
						<a href="{{ route("blog.index") }}" @class([
							"block text-sm font-medium",
							"text-brand-orange font-semibold" => request()->routeIs("blog.*"),
							"text-gray-600 hover:text-brand-black" => !request()->routeIs("blog.*"),
						])>Blog</a>
						<a href="{{ route("contact") }}"
							class="bg-brand-orange hover:bg-brand-black mt-3 block w-full rounded-[4px] px-4 py-2 text-left text-[12px] font-bold text-white transition-colors">
							Contact
						</a>
					</div>
				</div>
			</div>
		</nav>
		<main>
			{{ $slot }}
		</main>

	</div>
	<x-clients-logos />

	<section class="bg-brand-black relative overflow-hidden py-32 text-white">
		<div class="bg-brand-orange/5 absolute right-0 top-0 h-full w-1/2 translate-x-1/4 -skew-x-12"></div>
		<div class="relative z-10 mx-auto max-w-[1440px] px-6">
			<div class="ml-10 max-w-2xl">
				<h2 class="mb-8 text-[32px] font-bold leading-tight md:text-[48px]">
					Prêt à transformer <br />
					votre entreprise ?
				</h2>
				<p class="mb-12 text-lg text-white/60">
					Contactez nos experts pour une consultation gratuite et
					découvrez comment Herton.pro peut propulser votre croissance.
				</p>
				<div class="flex flex-col gap-4 sm:flex-row">
					<a href="Https://wa.me/+243972091010"
						class="bg-brand-orange hover:text-brand-black flex items-center justify-center gap-2 rounded-lg px-8 py-4 font-bold text-white transition-all hover:bg-white">
						<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
							<path d="M12 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
						</svg>
						Démarrer un projet
					</a>
					<a href="Https://wa.me/+243972091010"
						class="rounded-lg border border-white/20 px-8 py-4 font-bold transition-all hover:bg-white/10">
						Parler à un expert
					</a>
				</div>
			</div>
		</div>
	</section>

	<footer class="bg-white pb-12 pt-24">
		<div class="mx-auto max-w-[1440px] px-6">
			<div class="mb-20 grid grid-cols-2 gap-12 md:grid-cols-4">
				<div>
					<h4 class="mb-6 text-[12px] font-bold uppercase tracking-wider text-gray-400">
						Entreprise
					</h4>
					<ul class="space-y-3 text-[13px] text-gray-600">
						<li><a href="{{ route("blog.index") }}" class="hover:text-brand-orange">Blog</a></li>
						<li>
							<a href="{{ route("realizations") }}" class="hover:text-brand-orange">Études de Cas</a>
						</li>
						<li>
							<a href="{{ route("solutions.index") }}" class="hover:text-brand-orange">Nos solutions</a>
						</li>
						<li>
							<a href="{{ route("about") }}" class="hover:text-brand-orange">À propos</a>
						</li>
						<li>
							<a href="{{ route("community") }}" class="hover:text-brand-orange">Communauté</a>
						</li>
						<li>
							<a href="{{ route("contact") }}" class="hover:text-brand-orange">Contactez-nous</a>
						</li>
					</ul>
				</div>
				{{-- Colonnes « Formation » (Cours, Calendrier, Formateurs) et « Outils » (WiFiman, UISP, Design IT)
				     retirées tant que ces pages n'existent pas : des liens « # » nuisent au SEO. --}}
				<div>
					<h4 class="mb-6 text-[12px] font-bold uppercase tracking-wider text-gray-400">
						Services
					</h4>
					<ul class="space-y-3 text-[13px] text-gray-600">
						<li>
							<a href="{{ route("infra") }}" class="hover:text-brand-orange">Infrastructures IT</a>
						</li>
						<li>
							<a href="{{ route("networks") }}" class="hover:text-brand-orange">Réseaux & Connectivité</a>
						</li>
						<li>
							<a href="{{ route("phone") }}" class="hover:text-brand-orange">Téléphonie sur IP</a>
						</li>
						<li>
							<a href="{{ route("security") }}" class="hover:text-brand-orange">Smart Security</a>
						</li>
						<li>
							<a href="{{ route("cloud") }}" class="hover:text-brand-orange">Solutions Cloud</a>
						</li>
						<li>
							<a href="{{ route("development") }}" class="hover:text-brand-orange">Développement</a>
						</li>
					</ul>
				</div>
				<div>
					<h4 class="mb-6 text-[12px] font-bold uppercase tracking-wider text-gray-400">
						Solutions
					</h4>
					<ul class="space-y-3 text-[13px] text-gray-600">
						<li>
							<a href="{{ route("solutions.smart-mining") }}" class="hover:text-brand-orange">Smart Mining</a>
						</li>
						<li>
							<a href="{{ route("realizations") }}" class="hover:text-brand-orange">Réalisations</a>
						</li>
						<li>
							<a href="{{ route("contact") }}" class="hover:text-brand-orange">Demander un audit</a>
						</li>
					</ul>
				</div>
				<div>
					<h4 class="mb-6 text-[12px] font-bold uppercase tracking-wider text-gray-400">
						Restez Connecté
					</h4>
					<div class="mb-6 flex gap-2">
						<input type="email" placeholder="Email"
							class="focus:border-brand-orange w-full rounded-[4px] border border-gray-200 bg-gray-50 px-3 py-2 text-[13px] focus:outline-none" />
						<button
							class="bg-brand-orange hover:bg-brand-black rounded-[4px] px-4 py-2 text-[12px] font-bold text-white transition-colors">
							S'abonner
						</button>
					</div>
					<div class="flex gap-4 text-gray-400">
						<svg class="h-4 w-4 cursor-pointer hover:text-black" viewBox="0 0 24 24" fill="none"
							xmlns="http://www.w3.org/2000/svg">
							<path d="M18 2h-3a4 4 0 0 0-4 4v3H8v4h3v8h4v-8h3l1-4h-4V6a1 1 0 0 1 1-1h3V2z" fill="currentColor" />
						</svg>
						<svg class="h-4 w-4 cursor-pointer hover:text-black" viewBox="0 0 24 24" fill="none"
							xmlns="http://www.w3.org/2000/svg">
							<path
								d="M23 3a10.9 10.9 0 0 1-3.14 1.53A4.48 4.48 0 0 0 22.43 1a9.06 9.06 0 0 1-2.88 1.1A4.52 4.52 0 0 0 16.11 0c-2.5 0-4.51 2.04-4.51 4.56 0 .36.04.71.12 1.05A12.9 12.9 0 0 1 1.64 1.14a4.48 4.48 0 0 0-.61 2.29c0 1.58.8 2.98 2.02 3.8A4.49 4.49 0 0 1 1 6.1v.06c0 2.2 1.56 4.04 3.62 4.46a4.5 4.5 0 0 1-2.04.08c.58 1.8 2.26 3.1 4.25 3.14A9.05 9.05 0 0 1 0 19.54a12.8 12.8 0 0 0 6.92 2.03c8.3 0 12.84-6.88 12.84-12.84 0-.2 0-.39-.01-.59A9.1 9.1 0 0 0 23 3z"
								fill="currentColor" />
						</svg>
						<svg class="h-4 w-4 cursor-pointer hover:text-black" viewBox="0 0 24 24" fill="none"
							xmlns="http://www.w3.org/2000/svg">
							<path
								d="M22.54 6.42a2.77 2.77 0 0 0-1.95-1.95C18.88 4 12 4 12 4s-6.88 0-8.59.47a2.77 2.77 0 0 0-1.95 1.95C1 8.14 1 12 1 12s0 3.86.46 5.58a2.77 2.77 0 0 0 1.95 1.95c1.71.47 8.59.47 8.59.47s6.88 0 8.59-.47a2.77 2.77 0 0 0 1.95-1.95C23 15.86 23 12 23 12s0-3.86-.46-5.58z"
								stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
							<path d="M9 15l6-3-6-3v6z" stroke="currentColor" stroke-width="2" stroke-linecap="round"
								stroke-linejoin="round" />
						</svg>
						<svg class="h-4 w-4 cursor-pointer hover:text-black" viewBox="0 0 24 24" fill="none"
							xmlns="http://www.w3.org/2000/svg">
							<path d="M16 3H8a5 5 0 0 0-5 5v8a5 5 0 0 0 5 5h8a5 5 0 0 0 5-5V8a5 5 0 0 0-5-5z" stroke="currentColor"
								stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
							<path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" stroke="currentColor" stroke-width="2" stroke-linecap="round"
								stroke-linejoin="round" />
							<path d="M17.5 6.5h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"
								stroke-linejoin="round" />
						</svg>
					</div>
				</div>
			</div>
			<div
				class="flex flex-col items-center justify-between gap-6 border-t border-gray-100 pt-8 text-[11px] text-gray-400 md:flex-row">
				{{-- À réactiver quand les pages existeront : Conditions d'utilisation, Politique de confidentialité,
				     Mentions légales, Cookies. --}}
				<div class="flex gap-6">
					<a href="{{ route("contact") }}" class="hover:text-brand-orange">Contact</a>
				</div>
				<p>© 2026 Herton.pro. Tous droits réservés.</p>
			</div>
		</div>
	</footer>
	@livewireScripts
</body>

</html>
