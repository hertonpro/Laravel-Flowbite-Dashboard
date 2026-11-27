{{-- Formulaire création / modification d'une réalisation. Variables : $realization, $action, $method, $submit --}}
@php
	$input =
	    "block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400";
	$label = "mb-2 block text-sm font-medium text-gray-900 dark:text-white";
	$help = "mt-1 text-sm text-gray-500 dark:text-gray-400";
	$error = "mt-2 text-sm text-red-600 dark:text-red-500";
	$fieldset = "space-y-6 rounded-lg border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800";
	$legend = "px-1 text-sm font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400";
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

	<fieldset class="{{ $fieldset }}">
		<legend class="{{ $legend }}">Présentation</legend>

		<div class="grid gap-6 md:grid-cols-2">
			<div>
				<label for="title" class="{{ $label }}">Titre du projet *</label>
				<input type="text" name="title" id="title" class="{{ $input }}" maxlength="255" required
					value="{{ old("title", $realization->title) }}" placeholder="Ex. : Infrastructure réseau d'entreprise">
				@error("title") <p class="{{ $error }}">{{ $message }}</p> @enderror
			</div>
			<div>
				<label for="client" class="{{ $label }}">Client</label>
				<input type="text" name="client" id="client" class="{{ $input }}" maxlength="255"
					value="{{ old("client", $realization->client) }}" placeholder="Facultatif">
				@error("client") <p class="{{ $error }}">{{ $message }}</p> @enderror
			</div>
		</div>

		<div>
			<label for="summary" class="{{ $label }}">Résumé *</label>
			<textarea name="summary" id="summary" rows="2" class="{{ $input }}" maxlength="500" required
			 placeholder="Une ou deux phrases, affichées sur la carte du projet">{{ old("summary", $realization->summary) }}</textarea>
			@error("summary") <p class="{{ $error }}">{{ $message }}</p> @enderror
		</div>

		<div>
			<label for="content" class="{{ $label }}">Description détaillée *</label>
			<textarea name="content" id="content" rows="7" class="{{ $input }}" maxlength="10000" required
			 placeholder="Contexte, travaux réalisés, résultats…">{{ old("content", $realization->content) }}</textarea>
			<p class="{{ $help }}">Va à la ligne pour créer un nouveau paragraphe.</p>
			@error("content") <p class="{{ $error }}">{{ $message }}</p> @enderror
		</div>

		<div>
			<label for="image" class="{{ $label }}">Photo</label>
			@if ($realization->image_url)
				<div class="mb-3 flex items-center gap-4">
					<img src="{{ $realization->image_url }}" alt="Photo actuelle" class="h-24 w-40 rounded-lg border border-gray-200 object-cover">
					@if ($realization->hasUploadedImage())
						<label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
							<input type="checkbox" name="remove_image" value="1" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
							Retirer la photo
						</label>
					@endif
				</div>
			@endif
			<input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp"
				class="block w-full cursor-pointer rounded-lg border border-gray-300 bg-gray-50 text-sm text-gray-900 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-gray-400">
			<p class="{{ $help }}">JPG, PNG ou WebP, 4 Mo maximum, format paysage. Sans photo, un visuel aux couleurs de la marque est affiché.</p>
			@error("image") <p class="{{ $error }}">{{ $message }}</p> @enderror
		</div>
	</fieldset>

	<fieldset class="{{ $fieldset }}">
		<legend class="{{ $legend }}">Détails du projet</legend>

		<div>
			<label for="categories" class="{{ $label }}">Catégories</label>
			<input type="text" name="categories" id="categories" class="{{ $input }}" maxlength="255"
				value="{{ old("categories", $realization->categories) }}" placeholder="Réseaux, Sécurité">
			<p class="{{ $help }}">Séparées par des virgules. Affichées en étiquettes orange.</p>
			@error("categories") <p class="{{ $error }}">{{ $message }}</p> @enderror
		</div>

		<div class="grid gap-6 md:grid-cols-2">
			<div>
				<label for="services" class="{{ $label }}">Services fournis</label>
				<textarea name="services" id="services" rows="5" class="{{ $input }}" maxlength="3000"
				 placeholder="Un service par ligne">{{ old("services", $realization->services) }}</textarea>
				@error("services") <p class="{{ $error }}">{{ $message }}</p> @enderror
			</div>
			<div>
				<label for="technologies" class="{{ $label }}">Technologies utilisées</label>
				<textarea name="technologies" id="technologies" rows="5" class="{{ $input }}" maxlength="255"
				 placeholder="Cisco, Ubiquiti, Fortinet">{{ old("technologies", $realization->technologies) }}</textarea>
				<p class="{{ $help }}">Séparées par des virgules.</p>
				@error("technologies") <p class="{{ $error }}">{{ $message }}</p> @enderror
			</div>
		</div>

		<div class="grid gap-6 md:grid-cols-3">
			<div>
				<label for="duration" class="{{ $label }}">Durée</label>
				<input type="text" name="duration" id="duration" class="{{ $input }}" maxlength="100"
					value="{{ old("duration", $realization->duration) }}" placeholder="6 mois">
				@error("duration") <p class="{{ $error }}">{{ $message }}</p> @enderror
			</div>
			<div>
				<label for="team_size" class="{{ $label }}">Équipe</label>
				<input type="text" name="team_size" id="team_size" class="{{ $input }}" maxlength="100"
					value="{{ old("team_size", $realization->team_size) }}" placeholder="4 techniciens">
				@error("team_size") <p class="{{ $error }}">{{ $message }}</p> @enderror
			</div>
			<div>
				<label for="completed_at" class="{{ $label }}">Date de livraison</label>
				<input type="date" name="completed_at" id="completed_at" class="{{ $input }}"
					value="{{ old("completed_at", $realization->completed_at?->format("Y-m-d")) }}">
				@error("completed_at") <p class="{{ $error }}">{{ $message }}</p> @enderror
			</div>
		</div>
	</fieldset>

	<fieldset class="{{ $fieldset }}">
		<legend class="{{ $legend }}">Publication</legend>
		<div class="grid items-end gap-6 md:grid-cols-2">
			<div>
				<label for="position" class="{{ $label }}">Ordre d'affichage</label>
				<input type="number" name="position" id="position" class="{{ $input }}" min="0" max="9999"
					value="{{ old("position", $realization->position) }}">
				<p class="{{ $help }}">Les plus petits numéros s'affichent en premier.</p>
				@error("position") <p class="{{ $error }}">{{ $message }}</p> @enderror
			</div>
			<div class="flex items-center pb-7">
				<input type="hidden" name="is_active" value="0">
				<input type="checkbox" name="is_active" id="is_active" value="1" @checked(old("is_active", $realization->is_active))
					class="h-4 w-4 rounded border-gray-300 bg-gray-100 text-blue-600 focus:ring-2 focus:ring-blue-500">
				<label for="is_active" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">Visible sur le site</label>
			</div>
		</div>
	</fieldset>

	<div class="flex gap-3">
		<button type="submit" class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700 focus:ring-4 focus:ring-blue-300">
			{{ $submit }}
		</button>
		<a href="{{ route("admin.realizations.index") }}"
			class="rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-900 hover:bg-gray-100 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
			{{ __("Cancel") }}
		</a>
	</div>
</form>
