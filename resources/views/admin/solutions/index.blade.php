<x-layouts.dashboard>
	<div class="m-4 border-b border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800 sm:flex sm:items-end sm:justify-between lg:mt-1.5">
		<div>
			@include("admin.partials.page-header", ["section" => "Solutions", "sectionRoute" => "admin.solutions.index", "title" => "Solutions et produits"])
			<p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
				Affichées sur l'accueil (« Nos Solutions et Produits ») et sur la page
				<a href="{{ route("solutions.index") }}" target="_blank" class="text-blue-600 hover:underline">Nos solutions</a>,
				dans l'ordre de la colonne « Ordre ».
			</p>
		</div>
		@can("create solutions")
			<a href="{{ route("admin.solutions.create") }}"
				class="mt-4 inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 sm:mt-0">
				<svg class="-ml-1 mr-2 h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
					<path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z"
						clip-rule="evenodd" />
				</svg>
				Ajouter une solution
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
					@foreach (["Photo", "Nom / Titre", "Lien", "Ordre", "Statut", "Actions"] as $col)
						<th scope="col" class="p-4 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">{{ $col }}</th>
					@endforeach
				</tr>
			</thead>
			<tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
				@forelse ($solutions as $solution)
					<tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
						<td class="p-4">
							@if ($solution->image_url)
								<img src="{{ $solution->image_url }}" alt="" class="h-14 w-24 rounded border border-gray-200 bg-gray-50 object-contain">
							@endif
						</td>
						<td class="max-w-md p-4">
							<div class="text-base font-semibold text-gray-900 dark:text-white">{{ $solution->name }}</div>
							<div class="text-sm text-gray-500 dark:text-gray-400">{{ Str::limit($solution->title, 80) }}</div>
						</td>
						<td class="max-w-[220px] truncate p-4 text-sm text-gray-500 dark:text-gray-400">
							@if ($solution->link)
								<a href="{{ $solution->link }}" target="_blank" class="text-blue-600 hover:underline">{{ $solution->link }}</a>
							@else
								<span class="text-gray-400">—</span>
							@endif
						</td>
						<td class="p-4 text-sm text-gray-500 dark:text-gray-400">{{ $solution->position }}</td>
						<td class="p-4">
							@if ($solution->is_active)
								<span class="inline-flex rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800 dark:bg-green-900 dark:text-green-300">Visible</span>
							@else
								<span class="inline-flex rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-800 dark:bg-gray-900 dark:text-gray-300">Masquée</span>
							@endif
						</td>
						<td class="space-x-2 whitespace-nowrap p-4">
							@can("edit solutions")
								<a href="{{ route("admin.solutions.edit", $solution) }}"
									class="inline-flex items-center rounded-lg bg-green-500 px-3 py-2 text-sm font-medium text-white hover:bg-green-700 focus:ring-4 focus:ring-green-300">
									{{ __("Edit") }}
								</a>
							@endcan
							@can("delete solutions")
								<form action="{{ route("admin.solutions.destroy", $solution) }}" method="POST" class="inline-block"
									onsubmit="return confirm('Supprimer la solution « {{ addslashes($solution->name) }} » ?')">
									@csrf
									@method("DELETE")
									<button type="submit"
										class="inline-flex items-center rounded-lg bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-800 focus:ring-4 focus:ring-red-300">
										{{ __("Delete") }}
									</button>
								</form>
							@endcan
						</td>
					</tr>
				@empty
					<tr>
						<td colspan="6" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">Aucune solution pour le moment.</td>
					</tr>
				@endforelse
			</tbody>
		</table>
	</div>

	@if ($solutions->hasPages())
		<div class="m-4">{{ $solutions->links() }}</div>
	@endif
</x-layouts.dashboard>
