<div class="rounded-[20px] border border-gray-100 bg-white p-3">
    <div class="mb-4">
        <h2 class="text-brand-black text-lg font-bold">Demande d'audit gratuite</h2>
        <p class="text-xs text-gray-500">
            Envoyez-nous votre projet et recevez une estimation personnalisée.
        </p>
    </div>

    @if ($success)
        <div class="mb-4 rounded-lg bg-green-100 p-3 text-sm text-green-700 dark:bg-green-200 dark:text-green-800"
            role="alert">
            <span class="font-medium">Merci !</span> Votre demande a bien été envoyée.
        </div>
    @endif

    <form wire:submit.prevent="save" class="space-y-3">
        <div>
            <label class="mb-1 block text-[11px] font-semibold text-gray-500" for="quote-name">Nom & Prénom</label>
            <input id="quote-name" type="text" wire:model="name" placeholder="Votre nom" required
                class="focus:ring-brand-orange w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-2" />
            @error("name") <span class="mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="mb-1 block text-[11px] font-semibold text-gray-500" for="quote-email">Email</label>
            <input id="quote-email" type="email" wire:model="email" placeholder="exemple@domaine.com" required
                class="focus:ring-brand-orange w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-2" />
            @error("email") <span class="mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="mb-1 block text-[11px] font-semibold text-gray-500" for="quote-phone">Téléphone</label>
            <input id="quote-phone" type="text" wire:model="phone" placeholder="Votre numéro de téléphone"
                class="focus:ring-brand-orange w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-2" />
            @error("phone") <span class="mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="mb-1 block text-[11px] font-semibold text-gray-500" for="quote-company">Entreprise</label>
            <input id="quote-company" type="text" wire:model="company" placeholder="Nom de votre société"
                class="focus:ring-brand-orange w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-2" />
        </div>
        <div>
            <label class="mb-1 block text-[11px] font-semibold text-gray-500" for="quote-message">Message</label>
            <textarea id="quote-message" wire:model="message" rows="3" placeholder="Décrivez votre projet / besoin" required
                class="focus:ring-brand-orange w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-2"></textarea>
            @error("message") <span class="mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
        </div>
        <button type="submit"
            class="bg-brand-orange hover:bg-brand-black w-full rounded-lg py-2 text-sm font-bold text-white transition-colors">
            <span wire:loading.remove wire:target="save">Envoyer ma demande</span>
            <span wire:loading wire:target="save">Envoi...</span>
        </button>
    </form>
</div>
