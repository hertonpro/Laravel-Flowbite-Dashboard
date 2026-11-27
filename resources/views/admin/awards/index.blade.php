<x-layouts.dashboard>
	<div class="m-4 border-b border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800 sm:flex sm:items-end sm:justify-between lg:mt-1.5">
		<div>
			@include("admin.partials.page-header", ["section" => "Reconnaissances", "sectionRoute" => "admin.awards.index", "title" => "Reconnaissances & Awards"])
			<p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
				Logos affichés dans la section « Reconnaissances & Awards » de la page
				<a href="{{ route("about") }}#awards" target="_blank" class="text-blue-600 hover:underline">À propos</a>.
			</p>
		</div>
		@can("create awards")
			<a href="{{ route("admin.awards.create") }}"
				class="mt-4 inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 sm:mt-0">
				+ Ajouter une reconnaissance
			</a>
		@endcan
	</div>

	@if (session("success"))
		<div class="m-4 rounded-lg bg-green-50 p-4 text-sm text-green-800 dark:bg-gray-800 dark:text-green-400" role="alert">
			{{ session("success") }}
		</div>
	@endif

	<div class="m-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
		@forelse ($awards as $award)
			<div class="flex flex-col rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
				<div class="relative mb-4 flex h-28 items-center justify-center rounded-md bg-gray-50 p-3 dark:bg-gray-700">
					<img src="{{ $award->image_url }}" alt="{{ $award->name }}" class="h-full w-full object-contain">
					<span class="absolute left-2 top-2 rounded bg-white/90 px-1.5 text-xs font-medium text-gray-500">#{{ $award->position }}</span>
					@unless ($award->is_active)
						<span class="absolute right-2 top-2 rounded bg-gray-800 px-1.5 text-xs font-medium text-white">Masqué</span>
					@endunless
				</div>
				<p class="font-semibold text-gray-900 dark:text-white">{{ $award->name }}</p>
				<p class="mb-4 text-sm text-gray-500 dark:text-gray-400">
					{{ collect([$award->year, $award->description])->filter()->implode(" · ") ?: "—" }}
				</p>
				<div class="mt-auto flex gap-2">
					@can("edit awards")
						<a href="{{ route("admin.awards.edit", $award) }}"
							class="flex-1 rounded-lg bg-green-500 px-3 py-2 text-center text-sm font-medium text-white hover:bg-green-700">{{ __("Edit") }}</a>
					@endcan
					@can("delete awards")
						<form action="{{ route("admin.awards.destroy", $award) }}" method="POST" class="flex-1"
							onsubmit="return confirm('Supprimer « {{ addslashes($award->name) }} » ?')">
							@csrf
							@method("DELETE")
							<button type="submit" class="w-full rounded-lg bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-800">{{ __("Delete") }}</button>
						</form>
					@endcan
				</div>
			</div>
		@empty
			<p class="col-span-full py-8 text-center text-gray-500 dark:text-gray-400">Aucune reconnaissance pour le moment.</p>
		@endforelse
	</div>

	@if ($awards->hasPages())
		<div class="m-4">{{ $awards->links() }}</div>
	@endif
</x-layouts.dashboard>
