<x-layouts.dashboard>
	<div class="m-4 border-b border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800 sm:flex sm:items-end sm:justify-between lg:mt-1.5">
		<div>
			@include("admin.partials.page-header", ["section" => "Réalisations", "sectionRoute" => "admin.realizations.index", "title" => "Réalisations"])
			<p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
				Projets affichés sur la page
				<a href="{{ route("realizations") }}" target="_blank" class="text-blue-600 hover:underline">Réalisations</a>.
			</p>
		</div>
		@can("create realizations")
			<a href="{{ route("admin.realizations.create") }}"
				class="mt-4 inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 sm:mt-0">
				+ Ajouter une réalisation
			</a>
		@endcan
	</div>

	@if (session("success"))
		<div class="m-4 rounded-lg bg-green-50 p-4 text-sm text-green-800 dark:bg-gray-800 dark:text-green-400" role="alert">
			{{ session("success") }}
		</div>
	@endif

	<div class="m-4 overflow-x-auto shadow">
		<table class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
			<thead class="bg-gray-100 dark:bg-gray-700">
				<tr>
					@foreach (["Photo", "Projet", "Catégories", "Ordre", "Statut", "Actions"] as $col)
						<th scope="col" class="p-4 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">{{ $col }}</th>
					@endforeach
				</tr>
			</thead>
			<tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
				@forelse ($realizations as $realization)
					<tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
						<td class="p-4">
							@if ($realization->image_url)
								<img src="{{ $realization->image_url }}" alt="" class="h-14 w-24 rounded border border-gray-200 object-cover">
							@else
								<div class="flex h-14 w-24 items-center justify-center rounded border border-dashed border-gray-300 text-xs text-gray-400">Sans photo</div>
							@endif
						</td>
						<td class="max-w-md p-4">
							<div class="text-base font-semibold text-gray-900 dark:text-white">{{ $realization->title }}</div>
							<div class="text-sm text-gray-500 dark:text-gray-400">{{ $realization->client ?: Str::limit($realization->summary, 70) }}</div>
						</td>
						<td class="p-4 text-sm text-gray-500 dark:text-gray-400">{{ implode(", ", $realization->category_list) ?: "—" }}</td>
						<td class="p-4 text-sm text-gray-500 dark:text-gray-400">{{ $realization->position }}</td>
						<td class="p-4">
							@if ($realization->is_active)
								<span class="inline-flex rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800 dark:bg-green-900 dark:text-green-300">Visible</span>
							@else
								<span class="inline-flex rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-800 dark:bg-gray-900 dark:text-gray-300">Masquée</span>
							@endif
						</td>
						<td class="space-x-2 whitespace-nowrap p-4">
							@if ($realization->is_active)
								<a href="{{ route("realizations.show", $realization->slug) }}" target="_blank"
									class="inline-flex items-center rounded-lg border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-200">Voir</a>
							@endif
							@can("edit realizations")
								<a href="{{ route("admin.realizations.edit", $realization) }}"
									class="inline-flex items-center rounded-lg bg-green-500 px-3 py-2 text-sm font-medium text-white hover:bg-green-700">{{ __("Edit") }}</a>
							@endcan
							@can("delete realizations")
								<form action="{{ route("admin.realizations.destroy", $realization) }}" method="POST" class="inline-block"
									onsubmit="return confirm('Supprimer « {{ addslashes($realization->title) }} » ?')">
									@csrf
									@method("DELETE")
									<button type="submit" class="inline-flex items-center rounded-lg bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-800">{{ __("Delete") }}</button>
								</form>
							@endcan
						</td>
					</tr>
				@empty
					<tr>
						<td colspan="6" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">Aucune réalisation pour le moment.</td>
					</tr>
				@endforelse
			</tbody>
		</table>
	</div>

	@if ($realizations->hasPages())
		<div class="m-4">{{ $realizations->links() }}</div>
	@endif
</x-layouts.dashboard>
