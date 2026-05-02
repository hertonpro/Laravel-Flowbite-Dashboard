<x-layouts.public>
    <div class="bg-gray-50 py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Contactez-nous
                </h2>
                <p class="mt-4 text-lg leading-6 text-gray-500 max-w-2xl mx-auto">
                    Vous avez un projet ou une question ? Remplissez ce formulaire et notre équipe vous recontactera dans les plus brefs délais.
                </p>
            </div>

            <div class="mt-12 bg-white p-8 rounded-lg shadow-sm max-w-3xl mx-auto">
                @livewire('contact-form')
            </div>
        </div>
    </div>
</x-layouts.public>