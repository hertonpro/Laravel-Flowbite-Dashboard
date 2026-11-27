<x-layouts.dashboard>
	<div class="m-4 border-b border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800 lg:mt-1.5">
		@include("admin.partials.page-header", ["section" => "Reconnaissances", "sectionRoute" => "admin.awards.index", "title" => "Modifier « " . $award->name . " »", "crumb" => "Modifier"])
	</div>
	<div class="m-4 max-w-3xl">
		@include("admin.awards._form", ["action" => route("admin.awards.update", $award), "method" => "PUT", "submit" => "Enregistrer"])
	</div>
</x-layouts.dashboard>
