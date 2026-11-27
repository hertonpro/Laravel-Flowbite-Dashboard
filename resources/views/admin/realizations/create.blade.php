<x-layouts.dashboard>
	<div class="m-4 border-b border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800 lg:mt-1.5">
		@include("admin.partials.page-header", ["section" => "Réalisations", "sectionRoute" => "admin.realizations.index", "title" => "Nouvelle réalisation", "crumb" => "Ajouter"])
	</div>
	<div class="m-4 max-w-4xl">
		@include("admin.realizations._form", ["action" => route("admin.realizations.store"), "method" => "POST", "submit" => "Créer la réalisation"])
	</div>
</x-layouts.dashboard>
