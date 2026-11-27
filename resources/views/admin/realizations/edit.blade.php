<x-layouts.dashboard>
	<div class="m-4 border-b border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800 lg:mt-1.5">
		@include("admin.partials.page-header", ["section" => "Réalisations", "sectionRoute" => "admin.realizations.index", "title" => "Modifier « " . $realization->title . " »", "crumb" => "Modifier"])
	</div>
	<div class="m-4 max-w-4xl">
		@include("admin.realizations._form", ["action" => route("admin.realizations.update", $realization), "method" => "PUT", "submit" => "Enregistrer"])
	</div>
</x-layouts.dashboard>
