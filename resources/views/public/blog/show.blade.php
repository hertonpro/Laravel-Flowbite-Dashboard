<x-layouts.public metaTitle="{{ $post->title }} – Blog Herton.pro" metaDesc="{{ $post->summary }}"
	:metaImage="$post->featured_image_url">

	<article>
		<header class="pb-12 pt-32">
			<div class="mx-auto max-w-3xl px-6">
				<a href="{{ route("blog.index") }}" class="text-brand-orange text-sm font-medium hover:underline">← Tous les articles</a>
				<h1 class="mb-6 mt-6 text-[30px] font-bold leading-tight md:text-[44px]">{{ $post->title }}</h1>
				<p class="text-sm text-gray-500">
					@if ($post->user)
						Par <span class="font-medium text-gray-700">{{ $post->user->name }}</span> ·
					@endif
					<time datetime="{{ $post->display_date->toDateString() }}">{{ $post->display_date->translatedFormat("d F Y") }}</time>
					· {{ $post->reading_time }} min de lecture
				</p>
			</div>
		</header>

		@if ($post->featured_image_url)
			<div class="mx-auto mb-12 max-w-5xl px-6">
				<img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" class="w-full rounded-2xl object-cover shadow-lg">
			</div>
		@endif

		<div class="mx-auto max-w-3xl px-6 pb-20">
			{{-- Contenu HTML rédigé dans l'éditeur de l'admin (accès réservé à l'équipe) --}}
			<div class="blog-content">{!! $post->content !!}</div>

			<div class="mt-16 rounded-2xl border border-gray-100 bg-gray-50 p-8 text-center">
				<p class="mb-4 text-lg font-semibold">Un projet en tête ?</p>
				<a href="{{ route("contact") }}"
					class="bg-brand-orange hover:bg-brand-black inline-flex items-center rounded-lg px-6 py-3 text-sm font-bold text-white transition-colors">
					Parler à un expert
				</a>
			</div>
		</div>
	</article>

	@if ($recent->count())
		<section class="border-t border-gray-100 bg-gray-50 py-20">
			<div class="mx-auto max-w-[1440px] px-6">
				<h2 class="mb-10 text-center text-[26px] font-bold">À lire aussi</h2>
				<div class="grid grid-cols-1 gap-8 md:grid-cols-3">
					@foreach ($recent as $item)
						<a href="{{ route("blog.show", $item->slug) }}"
							class="group rounded-2xl border border-gray-100 bg-white p-6 transition-all hover:shadow-lg">
							<p class="mb-2 text-xs uppercase tracking-wider text-gray-400">{{ $item->display_date->translatedFormat("d F Y") }}</p>
							<h3 class="group-hover:text-brand-orange mb-2 font-bold transition-colors">{{ $item->title }}</h3>
							<p class="text-sm text-gray-500">{{ Str::limit($item->summary, 110) }}</p>
						</a>
					@endforeach
				</div>
			</div>
		</section>
	@endif
</x-layouts.public>
