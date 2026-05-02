<div>
	@if ($success)
		<div class="mb-4 rounded-lg bg-green-100 p-4 text-sm text-green-700 dark:bg-green-200 dark:text-green-800"
			role="alert">
			<span class="font-medium">Merci !</span> Votre message a bien été envoyé.
		</div>
	@endif

	<form wire:submit.prevent="save" class="space-y-6">
		<div class="grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-8">
			<div>
				<label for="name" class="block text-sm font-medium text-gray-700">Nom</label>
				<div class="mt-1">
					<input type="text" wire:model="name" id="name" autocomplete="name"
						class="focus:ring-brand-orange focus:border-brand-orange block w-full rounded-md border border-gray-200 bg-gray-50 px-4 py-3 shadow-sm outline-none transition-all focus:bg-white focus:ring-1">
					@error("name")
						<span class="mt-1 text-xs text-red-500">{{ $message }}</span>
					@enderror
				</div>
			</div>
			<div>
				<label for="email" class="block text-sm font-medium text-gray-700">Email</label>
				<div class="mt-1">
					<input type="email" wire:model="email" id="email" autocomplete="email"
						class="focus:ring-brand-orange focus:border-brand-orange block w-full rounded-md border border-gray-200 bg-gray-50 px-4 py-3 shadow-sm outline-none transition-all focus:bg-white focus:ring-1">
					@error("email")
						<span class="mt-1 text-xs text-red-500">{{ $message }}</span>
					@enderror
				</div>
			</div>

			<div class="sm:col-span-2">
				<label for="phone" class="block text-sm font-medium text-gray-700">Téléphone (Optionnel)</label>
				<div class="mt-1">
					<input type="text" wire:model="phone" id="phone" autocomplete="tel"
						class="focus:ring-brand-orange focus:border-brand-orange block w-full rounded-md border border-gray-200 bg-gray-50 px-4 py-3 shadow-sm outline-none transition-all focus:bg-white focus:ring-1">
					@error("phone")
						<span class="mt-1 text-xs text-red-500">{{ $message }}</span>
					@enderror
				</div>
			</div>

			<div class="sm:col-span-2">
				<label for="subject" class="block text-sm font-medium text-gray-700">Sujet</label>
				<div class="mt-1">
					<select wire:model="subject" id="subject"
						class="focus:ring-brand-orange focus:border-brand-orange block w-full rounded-md border border-gray-200 bg-gray-50 px-4 py-3 shadow-sm outline-none transition-all focus:bg-white focus:ring-1">
						<option value="">Sélectionnez un sujet</option>
						<option value="Demande d'information générale">Demande d'information générale</option>
						<option value="Infrastructures IT">Infrastructures IT</option>
						<option value="Réseaux & Connectivité">Réseaux & Connectivité</option>
						<option value="Téléphonie sur IP">Téléphonie sur IP</option>
						<option value="Smart Security">Smart Security</option>
						<option value="Solutions Cloud">Solutions Cloud</option>
						<option value="Développement Logiciel">Développement Logiciel</option>
						<option value="Support & Maintenance">Support & Maintenance</option>
						<option value="Autre">Autre</option>
					</select>
					@error("subject")
						<span class="mt-1 text-xs text-red-500">{{ $message }}</span>
					@enderror
				</div>
			</div>

			<div class="sm:col-span-2">
				<label for="message" class="block text-sm font-medium text-gray-700">Message</label>
				<div class="mt-1">
					<textarea id="message" wire:model="message" rows="4"
					 class="focus:ring-brand-orange focus:border-brand-orange block w-full rounded-md border border-gray-200 bg-gray-50 px-4 py-3 shadow-sm outline-none transition-all focus:bg-white focus:ring-1"></textarea>
					@error("message")
						<span class="mt-1 text-xs text-red-500">{{ $message }}</span>
					@enderror
				</div>
			</div>
		</div>

		<div>
			<button type="submit"
				class="bg-brand-orange hover:bg-brand-black focus:ring-brand-orange inline-flex w-full justify-center rounded-[4px] border border-transparent px-6 py-3 text-base font-bold text-white shadow-sm transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2">
				<span wire:loading.remove wire:target="save">Envoyer le message</span>
				<span wire:loading wire:target="save">Envoi en cours...</span>
			</button>
		</div>
	</form>
</div>
