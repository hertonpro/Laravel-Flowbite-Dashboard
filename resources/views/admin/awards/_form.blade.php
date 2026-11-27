{{-- Formulaire création / modification d'une reconnaissance. Variables : $award, $action, $method, $submit --}}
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

	<div class="grid gap-6 md:grid-cols-3">
		<div class="md:col-span-2">
			<label for="name" class="{{ $label }}">Nom *</label>
			<input type="text" name="name" id="name" class="{{ $input }}" maxlength="150" required
				value="{{ old("name", $award->name) }}" placeholder="Ex. : Tony Elumelu Foundation">
			<p class="{{ $help }}">Sert de texte alternatif au logo (référencement, accessibilité).</p>
			@error("name") <p class="{{ $error }}">{{ $message }}</p> @enderror
		</div>
		<div>
			<label for="year" class="{{ $label }}">Année</label>
			<input type="number" name="year" id="year" class="{{ $input }}" min="1990" max="{{ now()->year + 1 }}"
				value="{{ old("year", $award->year) }}" placeholder="{{ now()->year }}">
			@error("year") <p class="{{ $error }}">{{ $message }}</p> @enderror
		</div>
	</div>

	<div>
		<label for="description" class="{{ $label }}">Description</label>
		<input type="text" name="description" id="description" class="{{ $input }}" maxlength="255"
			value="{{ old("description", $award->description) }}" placeholder="Ex. : Lauréat du programme entrepreneurial">
		<p class="{{ $help }}">Facultatif. Affichée au survol du logo.</p>
		@error("description") <p class="{{ $error }}">{{ $message }}</p> @enderror
	</div>

	<div>
		<label for="image" class="{{ $label }}">Logo {{ $award->exists ? "" : "*" }}</label>
		@if ($award->image_url)
			<div class="mb-3 flex items-center gap-4">
				<img src="{{ $award->image_url }}" alt="Logo actuel" class="h-20 w-36 rounded-lg border border-gray-200 bg-gray-50 object-contain p-2">
				<span class="text-sm text-gray-500 dark:text-gray-400">Logo actuel. Choisis un fichier pour le remplacer.</span>
			</div>
		@endif
		<input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp" @required(!$award->exists)
			class="block w-full cursor-pointer rounded-lg border border-gray-300 bg-gray-50 text-sm text-gray-900 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-gray-400">
		<p class="{{ $help }}">PNG (fond transparent conseillé), JPG ou WebP, 2 Mo maximum.</p>
		@error("image") <p class="{{ $error }}">{{ $message }}</p> @enderror
	</div>

	<div>
		<label for="link" class="{{ $label }}">Lien</label>
		<input type="url" name="link" id="link" class="{{ $input }}" maxlength="255"
			value="{{ old("link", $award->link) }}" placeholder="https://…">
		<p class="{{ $help }}">Facultatif. Le logo devient cliquable (page du prix, de l'organisme…).</p>
		@error("link") <p class="{{ $error }}">{{ $message }}</p> @enderror
	</div>

	<div class="grid items-end gap-6 md:grid-cols-2">
		<div>
			<label for="position" class="{{ $label }}">Ordre d'affichage</label>
			<input type="number" name="position" id="position" class="{{ $input }}" min="0" max="9999"
				value="{{ old("position", $award->position) }}">
			@error("position") <p class="{{ $error }}">{{ $message }}</p> @enderror
		</div>
		<div class="flex items-center pb-3">
			<input type="hidden" name="is_active" value="0">
			<input type="checkbox" name="is_active" id="is_active" value="1" @checked(old("is_active", $award->is_active))
				class="h-4 w-4 rounded border-gray-300 bg-gray-100 text-blue-600 focus:ring-2 focus:ring-blue-500">
			<label for="is_active" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">Visible sur le site</label>
		</div>
	</div>

	<div class="flex gap-3">
		<button type="submit" class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700 focus:ring-4 focus:ring-blue-300">
			{{ $submit }}
		</button>
		<a href="{{ route("admin.awards.index") }}"
			class="rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-900 hover:bg-gray-100 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
			{{ __("Cancel") }}
		</a>
	</div>
</form>
