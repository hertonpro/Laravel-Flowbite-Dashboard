<x-layouts.public metaTitle="Blog – Herton.pro"
	metaDesc="Actualités, conseils et retours d'expérience de Herton.pro : réseaux, sécurité, cloud, téléphonie et développement.">

	<section class="overflow-hidden pb-16 pt-32">
		<div class="mx-auto max-w-[1440px] px-6 text-center">
			<p class="text-brand-orange mb-4 text-sm font-bold uppercase tracking-[0.25em]">Blog</p>
			<h1 class="mx-auto mb-6 max-w-4xl text-[30px] font-light leading-[1.1] tracking-tight md:text-[50px]">
				Actualités & conseils
			</h1>
			<p class="mx-auto max-w-2xl text-lg text-gray-600">
				Nos retours d'expérience, nos conseils techniques et l'actualité de Herton.pro.
			</p>
		</div>
	</section>

	<section class="bg-gray-50 py-20">
		<div class="mx-auto max-w-[1440px] px-6">
			@if ($posts->count())
				<div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
					@foreach ($posts as $post)
						<article class="group flex flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white transition-all hover:shadow-xl">
							<a href="{{ route("blog.show", $post->slug) }}" class="block overflow-hidden" tabindex="-1" aria-hidden="true">
								@if ($post->featured_image_url)
									<img src="{{ $post->featured_image_url }}" alt="" loading="lazy" width="640" height="360"
										class="aspect-[16/9] w-full object-cover transition-transform duration-300 group-hover:scale-105">
								@else
									<div class="from-brand-black flex aspect-[16/9] w-full items-end bg-gradient-to-br to-gray-700 p-5">
										<span class="text-brand-orange text-sm font-bold uppercase tracking-widest">Herton.pro</span>
									</div>
								@endif
							</a>
							<div class="flex flex-1 flex-col p-6 md:p-8">
								<p class="mb-3 text-xs font-medium uppercase tracking-wider text-gray-400">
									<time datetime="{{ $post->display_date->toDateString() }}">{{ $post->display_date->translatedFormat("d F Y") }}</time>
									· {{ $post->reading_time }} min de lecture
								</p>
								<h2 class="mb-3 text-lg font-bold leading-snug">
									<a href="{{ route("blog.show", $post->slug) }}" class="hover:text-brand-orange transition-colors">{{ $post->title }}</a>
								</h2>
								<p class="mb-6 text-sm leading-relaxed text-gray-500">{{ $post->summary }}</p>
								<a href="{{ route("blog.show", $post->slug) }}"
									class="text-brand-orange mt-auto inline-flex items-center gap-2 text-sm font-medium hover:underline">
									Lire l'article <span aria-hidden="true">→</span>
								</a>
							</div>
						</article>
					@endforeach
				</div>

				@if ($posts->hasPages())
					<div class="mt-12">{{ $posts->links() }}</div>
				@endif
			@else
				<div class="mx-auto max-w-lg py-16 text-center">
					<p class="mb-2 text-lg font-semibold text-gray-700">Aucun article pour le moment</p>
					<p class="text-gray-500">Nos premiers articles arrivent bientôt. Revenez nous voir !</p>
				</div>
			@endif
		</div>
	</section>
</x-layouts.public>
