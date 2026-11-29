<!-- Navbar -->
<nav class="fixed z-30 w-full border-b border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
	<div class="px-3 py-3 lg:px-5 lg:pl-3">
		<div class="flex items-center justify-between">
			<div class="flex items-center justify-start">
				<button id="toggleSidebarMobile" aria-expanded="true" aria-controls="sidebar"
					class="cursor-pointer rounded p-2 text-gray-600 hover:bg-gray-100 hover:text-gray-900 focus:bg-gray-100 focus:ring-2 focus:ring-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white dark:focus:bg-gray-700 dark:focus:ring-gray-700 lg:hidden">
					<svg id="toggleSidebarMobileHamburger" class="h-6 w-6" fill="currentColor" viewBox="0 0 20 20"
						xmlns="http://www.w3.org/2000/svg">
						<path fill-rule="evenodd"
							d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h6a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
							clip-rule="evenodd"></path>
					</svg>
					<svg id="toggleSidebarMobileClose" class="hidden h-6 w-6" fill="currentColor" viewBox="0 0 20 20"
						xmlns="http://www.w3.org/2000/svg">
						<path fill-rule="evenodd"
							d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
							clip-rule="evenodd"></path>
					</svg>
				</button>
				<x-app-logo class="mr-14" />
			</div>
			<div class="flex items-center">
				<!-- Dark mode switcher -->
				<button @click="darkMode = !darkMode" type="button"
					class="mr-3 flex h-10 w-10 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-4 focus:ring-gray-200 dark:hover:bg-gray-700 dark:focus:ring-gray-700">
					<svg x-show="!darkMode" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
						<path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
					</svg>
					<svg x-show="darkMode" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
						<path
							d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z">
						</path>
					</svg>
					<span class="sr-only">Basculer le mode sombre</span>
				</button>

				<!-- Notifications : messages de contact non lus -->
				@php
					$unreadCount = \App\Models\Contact::where('status', 'new')->count();
					$unreadContacts = $unreadCount
					    ? \App\Models\Contact::where('status', 'new')->latest()->limit(5)->get()
					    : collect();
				@endphp
				<button type="button" data-dropdown-toggle="notification-dropdown"
					class="relative mr-3 inline-flex items-center rounded-lg p-2 text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-4 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-700">
					<span class="sr-only">Voir les notifications ({{ $unreadCount }} non lue(s))</span>
					<!-- Bell Icon -->
					<svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
							d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
						</path>
					</svg>
					@if ($unreadCount > 0)
						<!-- Notification Badge -->
						<div
							class="absolute -right-1 -top-1 inline-flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-red-500 px-1 text-xs font-bold text-white">
							{{ $unreadCount > 9 ? '9+' : $unreadCount }}
						</div>
					@endif
				</button>
				<!-- Dropdown menu -->
				<div
					class="z-50 my-4 hidden w-80 max-w-sm list-none divide-y divide-gray-100 overflow-hidden rounded-xl bg-white text-base shadow-lg dark:divide-gray-600 dark:bg-gray-700"
					id="notification-dropdown">
					<div
						class="flex items-center justify-between bg-gray-50 px-4 py-2 text-base font-medium text-gray-700 dark:bg-gray-700 dark:text-gray-300">
						<span>Notifications</span>
						@if ($unreadCount > 0)
							<form method="POST" action="{{ route('admin.contacts.markAllAsRead') }}">
								@csrf
								@method('PATCH')
								<button type="submit" class="text-xs font-medium text-blue-600 hover:underline dark:text-blue-400">
									Tout marquer comme lu
								</button>
							</form>
						@endif
					</div>
					<div class="max-h-96 divide-y divide-gray-100 overflow-y-auto dark:divide-gray-600">
						@forelse ($unreadContacts as $notif)
							<a href="{{ route('admin.contacts.show', $notif) }}" class="flex px-4 py-3 hover:bg-gray-100 dark:hover:bg-gray-600">
								<div class="flex-shrink-0">
									<div class="flex h-11 w-11 items-center justify-center rounded-full bg-blue-100 text-sm font-bold uppercase text-blue-700 dark:bg-blue-900 dark:text-blue-300">
										{{ collect(preg_split('/\s+/', trim((string) $notif->name)))->filter()->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('') ?: '?' }}
									</div>
								</div>
								<div class="w-full min-w-0 pl-3">
									<div class="mb-1 text-sm font-normal text-gray-500 dark:text-gray-400">
										Nouveau message de <span class="font-semibold text-gray-900 dark:text-white">{{ $notif->name }}</span>
									</div>
									<div class="mb-1.5 truncate text-xs text-gray-500 dark:text-gray-400">
										{{ $notif->subject ?: \Illuminate\Support\Str::limit((string) $notif->message, 60) }}
									</div>
									<div class="text-xs font-medium text-blue-600 dark:text-blue-400">
										{{ $notif->created_at?->locale('fr')->diffForHumans() }}
									</div>
								</div>
							</a>
						@empty
							<div class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
								Aucune nouvelle notification
							</div>
						@endforelse
						@if ($unreadCount > $unreadContacts->count())
							<div class="px-4 py-2 text-center text-xs text-gray-500 dark:text-gray-400">
								… et {{ $unreadCount - $unreadContacts->count() }} autre(s) message(s) non lu(s)
							</div>
						@endif
					</div>
					<a href="{{ route('admin.contacts.index') }}"
						class="block bg-gray-50 py-2 text-center text-base font-medium text-gray-900 hover:bg-gray-100 dark:bg-gray-700 dark:text-white dark:hover:underline">
						<div class="inline-flex items-center">
							<svg class="mr-2 h-4 w-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
								<path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
								<path fill-rule="evenodd"
									d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z"
									clip-rule="evenodd"></path>
							</svg>
							Voir tous les messages
						</div>
					</a>
				</div>

				<!-- Profile -->
				<div class="ml-3 flex items-center">
					<div>
						<button type="button"
							class="flex rounded-full bg-gray-800 text-sm focus:ring-4 focus:ring-gray-300 dark:focus:ring-gray-600"
							id="user-menu-button-2" aria-expanded="false" data-dropdown-toggle="dropdown-2">
							<span class="sr-only">Open user menu</span>
							<img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}"
								alt="user photo">
						</button>
					</div>
					<!-- Dropdown menu -->
					<div
						class="z-50 my-4 hidden list-none divide-y divide-gray-100 rounded bg-white text-base shadow dark:divide-gray-600 dark:bg-gray-700"
						id="dropdown-2">
						<div class="px-4 py-3" role="none">
							<p class="text-sm text-gray-900 dark:text-white" role="none">
								{{ auth()->user()->name }}
							</p>
							<p class="truncate text-sm font-medium text-gray-900 dark:text-gray-300" role="none">
								{{ auth()->user()->email }}
							</p>
						</div>
						<ul class="py-1" role="none">
							<li>
								<a href="{{ route("admin.settings.profile") }}" @class([
									"block px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white",
									"bg-gray-100 font-semibold text-gray-900 dark:bg-gray-600 dark:text-white" => request()->routeIs(
										"admin.settings.*"),
									"text-gray-700 dark:text-gray-300" => !request()->routeIs(
										"admin.settings.*"),
								]) role="menuitem">Paramètres</a>
							</li>
							<li>
								<form method="POST" action="{{ route("logout") }}">
									@csrf
									<button type="submit"
										class="block w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white">
										Déconnexion
									</button>
								</form>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
</nav>
