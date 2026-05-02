<x-layouts.dashboard>
	<div
		class="m-4 block items-center justify-between border-b border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800 sm:flex lg:mt-1.5">
		<div class="mb-1 w-full">
			<div class="mb-4">
				<nav class="mb-5 flex" aria-label="Breadcrumb">
					<ol class="inline-flex items-center space-x-1 text-sm font-medium md:space-x-2">
						<li class="inline-flex items-center">
							<a href="{{ route("admin.dashboard") }}"
								class="hover:text-primary-600 inline-flex items-center text-gray-700 dark:text-gray-300 dark:hover:text-white">
								<svg class="mr-2.5 h-5 w-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
									<path
										d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z">
									</path>
								</svg>
								{{ __("Dashboard") }}
							</a>
						</li>
						<li>
							<div class="flex items-center">
								<svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
									<path fill-rule="evenodd"
										d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
										clip-rule="evenodd"></path>
								</svg>
								<span class="ml-1 text-gray-400 dark:text-gray-500 md:ml-2" aria-current="page">{{ __("Contacts") }}</span>
							</div>
						</li>
					</ol>
				</nav>
				<h1 class="text-xl font-semibold text-gray-900 dark:text-white sm:text-2xl">{{ __("Contacts Management") }}</h1>
			</div>
		</div>
	</div>

	@if (session("success"))
		<div class="m-4 mb-4 rounded-lg bg-green-50 p-4 text-sm text-green-800 dark:bg-gray-800 dark:text-green-400"
			role="alert">
			{{ session("success") }}
		</div>
	@endif

	<div class="m-4 flex flex-col">
		<div class="overflow-x-auto">
			<div class="inline-block min-w-full align-middle">
				<div class="overflow-hidden shadow">
					<table class="min-w-full table-fixed divide-y divide-gray-200 dark:divide-gray-600">
						<thead class="bg-gray-100 dark:bg-gray-700">
							<tr>
								<th scope="col" class="p-4 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
									{{ __("Name") }}
								</th>
								<th scope="col" class="p-4 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
									{{ __("Email") }}
								</th>
								<th scope="col" class="p-4 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
									{{ __("Subject") }}
								</th>
								<th scope="col" class="p-4 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
									{{ __("Status") }}
								</th>
								<th scope="col" class="p-4 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
									{{ __("Date") }}
								</th>
								<th scope="col" class="p-4 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
									{{ __("Actions") }}
								</th>
							</tr>
						</thead>
						<tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
							@forelse($contacts as $contact)
								<tr class="hover:bg-gray-100 dark:hover:bg-gray-700">
									<td class="whitespace-nowrap p-4 text-sm font-normal text-gray-500 dark:text-gray-400">
										<div class="text-base font-semibold text-gray-900 dark:text-white">{{ $contact->name }}</div>
									</td>
									<td class="whitespace-nowrap p-4 text-sm font-normal text-gray-500 dark:text-gray-400">
										{{ $contact->email }}
									</td>
									<td class="whitespace-nowrap p-4 text-sm font-normal text-gray-500 dark:text-gray-400">
										{{ $contact->subject }}
									</td>
									<td class="whitespace-nowrap p-4 text-sm font-normal text-gray-500 dark:text-gray-400">
										@if ($contact->status === "new")
											<span class="inline-flex rounded-full bg-red-100 px-2 text-xs font-semibold leading-5 text-red-800">
												{{ __("New") }}
											</span>
										@elseif($contact->status === "replied")
											<span class="inline-flex rounded-full bg-blue-100 px-2 text-xs font-semibold leading-5 text-blue-800">
												{{ __("Replied") }}
											</span>
										@else
											<span class="inline-flex rounded-full bg-green-100 px-2 text-xs font-semibold leading-5 text-green-800">
												{{ __("Read") }}
											</span>
										@endif
									</td>
									<td class="whitespace-nowrap p-4 text-sm font-normal text-gray-500 dark:text-gray-400">
										{{ $contact->created_at->format("Y-m-d H:i") }}
									</td>
									<td class="flex gap-2 space-x-2 whitespace-nowrap p-4">
										<a href="{{ route("admin.contacts.show", $contact) }}"
											class="inline-flex items-center rounded-lg bg-blue-700 px-3 py-2 text-center text-sm font-medium text-white hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
											{{ __("View") }}
										</a>
										@if ($contact->status === "new")
											<form action="{{ route("admin.contacts.markAsRead", $contact) }}" method="POST" class="inline">
												@csrf
												@method("PATCH")
												<button type="submit"
													class="inline-flex items-center rounded-lg bg-yellow-400 px-3 py-2 text-center text-sm font-medium text-white hover:bg-yellow-500 focus:ring-4 focus:ring-yellow-300 dark:focus:ring-yellow-900">
													{{ __("Mark Read") }}
												</button>
											</form>
										@endif
										<form action="{{ route("admin.contacts.destroy", $contact) }}" method="POST" class="inline"
											onsubmit="return confirm('{{ __("Are you sure you want to delete this contact message?") }}');">
											@csrf
											@method("DELETE")
											<button type="submit"
												class="inline-flex items-center rounded-lg bg-red-700 px-3 py-2 text-center text-sm font-medium text-white hover:bg-red-800 focus:ring-4 focus:ring-red-300 dark:focus:ring-red-900">
												{{ __("Delete") }}
											</button>
										</form>
									</td>
								</tr>
							@empty
								<tr>
									<td colspan="6" class="p-4 text-center text-sm text-gray-500 dark:text-gray-400">
										{{ __("No contact messages found.") }}
									</td>
								</tr>
							@endforelse
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

	<div class="m-4">
		{{ $contacts->links() }}
	</div>
</x-layouts.dashboard>
