<x-layouts.dashboard>
	<div class="m-4 border-b border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800 lg:mt-1.5">
		@include("admin.partials.page-header", ["section" => "Solutions", "sectionRoute" => "admin.solutions.index", "title" => "Modifier « " . $solution->name . " »", "crumb" => "Modifier"])
	</div>

	<div class="m-4 max-w-4xl">
		@include("admin.solutions._form", [
		    "action" => route("admin.solutions.update", $solution),
		    "method" => "PUT",
		    "submit" => "Enregistrer",
		])
	</div>
</x-layouts.dashboard>
