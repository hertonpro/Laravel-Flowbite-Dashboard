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
								<a href="{{ route("admin.contacts.index") }}"
									class="ml-1 text-sm font-medium text-gray-700 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white md:ml-2">
									{{ __("Contacts") }}
								</a>
							</div>
						</li>
						<li>
							<div class="flex items-center">
								<svg class="h-6 w-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
									<path fill-rule="evenodd"
										d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
										clip-rule="evenodd"></path>
								</svg>
								<span class="ml-1 text-gray-400 dark:text-gray-500 md:ml-2" aria-current="page">{{ __("View Message") }}</span>
							</div>
						</li>
					</ol>
				</nav>
				<h1 class="text-xl font-semibold text-gray-900 dark:text-white sm:text-2xl">{{ __("Message Details") }}</h1>
			</div>
		</div>
	</div>

	@if (session("success"))
		<div class="m-4 mb-4 rounded-lg bg-green-50 p-4 text-sm text-green-800 dark:bg-gray-800 dark:text-green-400"
			role="alert">
			{{ session("success") }}
		</div>
	@endif

	<div class="m-4 rounded-lg bg-white p-6 shadow dark:bg-gray-800">
		<div class="mb-6 grid grid-cols-1 gap-6 md:grid-cols-2">
			<div>
				<h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __("From") }}</h3>
				<p class="mt-1 text-base text-gray-900 dark:text-white">{{ $contact->name }} ({{ $contact->email }})</p>
				@if ($contact->phone)
					<p class="mt-1 text-sm text-gray-600 dark:text-gray-400">📞 {{ $contact->phone }}</p>
				@endif
			</div>
			<div>
				<h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __("Date") }}</h3>
				<p class="mt-1 text-base text-gray-900 dark:text-white">{{ $contact->created_at->format("Y-m-d H:i") }}</p>
			</div>
			<div>
				<h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">État</h3>
				<p class="mt-1">
					@if ($contact->status === "new")
						<span class="inline-flex rounded-full bg-red-100 px-2 text-xs font-semibold leading-5 text-red-800">{{ __("New") }}</span>
					@elseif ($contact->status === "replied")
						<span class="inline-flex rounded-full bg-blue-100 px-2 text-xs font-semibold leading-5 text-blue-800">{{ __("Replied") }}</span>
					@else
						<span class="inline-flex rounded-full bg-green-100 px-2 text-xs font-semibold leading-5 text-green-800">{{ __("Read") }}</span>
					@endif
				</p>
			</div>
			<div class="col-span-1 md:col-span-2">
				<h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __("Subject") }}</h3>
				<p class="mt-1 text-base font-semibold text-gray-900 dark:text-white">{{ $contact->subject }}</p>
			</div>
			<div class="col-span-1 md:col-span-2">
				<h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __("Message") }}</h3>
				<div class="mt-2 rounded-lg bg-gray-50 p-4 text-gray-700 dark:bg-gray-700 dark:text-gray-300">
					{!! nl2br(e($contact->message)) !!}
				</div>
			</div>
		</div>

		<div class="mt-6 flex space-x-3">
			<a href="{{ route("admin.contacts.index") }}"
				class="inline-flex rounded-lg border border-gray-300 bg-white px-4 py-2 text-center text-sm font-medium text-gray-700 hover:bg-gray-100 focus:ring-4 focus:ring-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white dark:focus:ring-gray-700">
				{{ __("Back to Messages") }}
			</a>

			@if ($contact->status === "new")
				<form action="{{ route("admin.contacts.markAsRead", $contact) }}" method="POST">
					@csrf
					@method("PATCH")
					<button type="submit"
						class="inline-flex items-center rounded-lg bg-yellow-400 px-4 py-2 text-center text-sm font-medium text-white hover:bg-yellow-500 focus:outline-none focus:ring-4 focus:ring-yellow-300 dark:focus:ring-yellow-900">
						{{ __("Mark as Read") }}
					</button>
				</form>
			@endif

			<form action="{{ route("admin.contacts.destroy", $contact) }}" method="POST"
				onsubmit="return confirm('{{ __("Are you sure you want to delete this contact message?") }}');">
				@csrf
				@method("DELETE")
				<button type="submit"
					class="inline-flex items-center rounded-lg bg-red-700 px-4 py-2 text-center text-sm font-medium text-white hover:bg-red-800 focus:outline-none focus:ring-4 focus:ring-red-300 dark:focus:ring-red-900">
					{{ __("Delete Message") }}
				</button>
			</form>
		</div>
	</div>
</x-layouts.dashboard>
