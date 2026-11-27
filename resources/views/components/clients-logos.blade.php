@php
	$clientsDir = public_path("images/clients");
	$clientLogos = [];

	if (is_dir($clientsDir)) {
	    foreach (scandir($clientsDir) as $file) {
	        if (in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ["png", "jpg", "jpeg", "webp", "svg"])) {
	            $clientLogos[] = $file;
	        }
	    }
	    natcasesort($clientLogos);
	}
@endphp

@if (count($clientLogos))
	<section class="border-t border-gray-100 bg-white py-20" aria-labelledby="clients-title">
		<div class="mx-auto max-w-[1440px] px-6">
			<div class="mb-12 text-center">
				<p class="text-brand-orange mb-3 text-sm font-bold uppercase tracking-[0.25em]">Références</p>
				<h2 id="clients-title" class="text-[28px] font-bold md:text-[36px]">Ils nous font confiance</h2>
			</div>

			<ul class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6">
				@foreach ($clientLogos as $logo)
					@php
						$name = pathinfo($logo, PATHINFO_FILENAME);
						$alt = ctype_digit($name) ? "Logo client Herton.pro" : "Logo " . $name;
					@endphp
					<li
						class="flex h-28 items-center justify-center rounded-xl border border-gray-100 bg-white p-4 transition-all duration-300 hover:-translate-y-1 hover:border-orange-200 hover:shadow-lg">
						<img src="{{ asset("images/clients/" . rawurlencode($logo)) }}" alt="{{ $alt }}" loading="lazy"
							decoding="async"
							class="h-full w-full object-contain opacity-80 grayscale transition duration-300 hover:opacity-100 hover:grayscale-0" />
					</li>
				@endforeach
			</ul>
		</div>
	</section>
@endif
