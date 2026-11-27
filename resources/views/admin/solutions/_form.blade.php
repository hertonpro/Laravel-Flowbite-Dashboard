{{-- Formulaire partagé création / modification. Variables : $solution, $action, $method ('POST'|'PUT'), $submit --}}
@php
	$input =
	    "block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400";
	$label = "mb-2 block text-sm font-medium text-gray-900 dark:text-white";
	$help = "mt-1 text-sm text-gray-500 dark:text-gray-400";
	$error = "mt-2 text-sm text-red-600 dark:text-red-500";
@endphp

@if ($errors->any())
	<div class="mb-6 rounded-lg bg-red-50 p-4 text-sm text-red-800 dark:bg-gray-800 dark:text-red-400" role="alert">
		Le formulaire contient des erreurs, vérifie les champs en rouge.
	</div>
@endif

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="space-y-6">
	@csrf
	@if ($method !== "POST")
		@method($method)
	@endif

	<div class="grid gap-6 md:grid-cols-2">
		<div>
			<label for="name" class="{{ $label }}">Nom *</label>
			<input type="text" name="name" id="name" class="{{ $input }}" maxlength="100" required
				value="{{ old("name", $solution->name) }}" placeholder="Ex. : Tigmma">
			<p class="{{ $help }}">Court : affiché sur le bouton de l'onglet.</p>
			@error("name")
				<p class="{{ $error }}">{{ $message }}</p>
			@enderror
		</div>

		<div>
			<label for="position" class="{{ $label }}">Ordre d'affichage</label>
			<input type="number" name="position" id="position" class="{{ $input }}" min="0" max="9999"
				value="{{ old("position", $solution->position) }}">
			<p class="{{ $help }}">Les plus petits numéros s'affichent en premier.</p>
			@error("position")
				<p class="{{ $error }}">{{ $message }}</p>
			@enderror
		</div>
	</div>

	<div>
		<label for="title" class="{{ $label }}">Titre *</label>
		<input type="text" name="title" id="title" class="{{ $input }}" maxlength="255" required
			value="{{ old("title", $solution->title) }}" placeholder="Ex. : Simplifie vos opérations et votre gestion">
		@error("title")
			<p class="{{ $error }}">{{ $message }}</p>
		@enderror
	</div>

	<div>
		<label for="description" class="{{ $label }}">Description *</label>
		<textarea name="description" id="description" rows="7" class="{{ $input }}" maxlength="5000" required
		 placeholder="Un point fort par ligne…">{{ old("description", $solution->description) }}</textarea>
		<p class="{{ $help }}">Écris <strong>un paragraphe par ligne</strong> : chaque ligne devient un point de la liste.</p>
		@error("description")
			<p class="{{ $error }}">{{ $message }}</p>
		@enderror
	</div>

	<div>
		<label for="image" class="{{ $label }}">Photo {{ $solution->exists ? "" : "*" }}</label>
		@if ($solution->image_url)
			<div class="mb-3 flex items-center gap-4">
				<img src="{{ $solution->image_url }}" alt="Photo actuelle"
					class="h-24 w-40 rounded-lg border border-gray-200 bg-gray-50 object-contain">
				<span class="text-sm text-gray-500 dark:text-gray-400">Photo actuelle. Choisis un fichier pour la remplacer.</span>
			</div>
		@endif
		<input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp" @required(!$solution->exists)
			class="block w-full cursor-pointer rounded-lg border border-gray-300 bg-gray-50 text-sm text-gray-900 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-gray-400">
		<p class="{{ $help }}">JPG, PNG ou WebP, 4 Mo maximum. Format conseillé : paysage (environ 1600 × 1000 px).</p>
		@error("image")
			<p class="{{ $error }}">{{ $message }}</p>
		@enderror
	</div>

	<div>
		<label for="link" class="{{ $label }}">Lien</label>
		<input type="text" name="link" id="link" class="{{ $input }}" maxlength="255"
			value="{{ old("link", $solution->link) }}" placeholder="https://tigmma.com  ou  /solutions/smart-mining">
		<p class="{{ $help }}">Facultatif. Ajoute un bouton « En savoir plus ». URL d'un autre site (https://…) ou page de ce
			site (/…).</p>
		@error("link")
			<p class="{{ $error }}">{{ $message }}</p>
		@enderror
	</div>

	<div class="flex items-center">
		<input type="hidden" name="is_active" value="0">
		<input type="checkbox" name="is_active" id="is_active" value="1" @checked(old("is_active", $solution->is_active))
			class="h-4 w-4 rounded border-gray-300 bg-gray-100 text-blue-600 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700">
		<label for="is_active" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">Visible sur le site</label>
	</div>

	<div class="flex gap-3">
		<button type="submit"
			class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700 focus:ring-4 focus:ring-blue-300">
			{{ $submit }}
		</button>
		<a href="{{ route("admin.solutions.index") }}"
			class="rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-900 hover:bg-gray-100 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:hover:bg-gray-700">
			{{ __("Cancel") }}
		</a>
	</div>
</form>
