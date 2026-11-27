<div x-data="{
    current: 0,
    slides: @js($slides),
    next() { this.current = (this.current + 1) % this.slides.length },
    setSlide(index) { this.current = index }
}"
x-init="setInterval(() => next(), 5000)"
class="mb-16"
>

<!-- Boutons de navigation -->
<div class="flex flex-wrap justify-center gap-3">
    <template x-for="(slide, index) in slides" :key="index">
        <button
            @click="setSlide(index)"
            :class="current === index ? 'bg-brand-orange text-white shadow-lg' : 'bg-gray-50 text-gray-500 hover:bg-gray-100'"
            class="flex items-center gap-2 rounded-full px-5 py-2 text-[13px] font-medium transition-all focus:outline-none focus:ring-2 focus:ring-brand-orange"
            x-text="slide.title"
        ></button>
    </template>
</div>

<!-- Contenu principal -->
<div class="relative mt-8 flex items-center justify-center gap-4 md:gap-8">

    <!-- Images décoratives -->
    <template x-for="(slide, index) in slides" :key="'img-'+index">
        <img
            :src="'{{ asset('images/') }}/' + slide.image"
            alt=""
            class="fixed absolute -left-20 right-80 top-0 z-20 hidden w-[40%] md:block object-cover transition-opacity duration-700"
            :class="current===index?'opacity-100':'opacity-0 pointer-events-none'"
            loading="lazy"
        />
    </template>

    <!-- Formulaire latéral -->
    <div class="left-200 fixed absolute right-0 top-10 z-20 hidden w-[23%] overflow-hidden rounded-[24px] border border-gray-100 bg-gray-50 p-3 shadow-[0_40px_120px_-25px_rgba(0,0,0,0.18)] shadow-xl md:block">
        @livewire('audit-form')
    </div>

    <!-- Vidéos -->
    <div class="relative w-full md:w-[80%]">
        <div class="overflow-hidden rounded-[24px] border border-gray-100 bg-white p-2 shadow-[0_40px_100px_-20px_rgba(0,0,0,0.15)]">
            <div class="aspect-[16/10] overflow-hidden rounded-[18px] bg-gray-50 relative">
                <template x-for="(slide, index) in slides" :key="'vid-'+index">
                    {{-- Seule la vidéo de la slide active est téléchargée et lue (avant : les 6 vidéos, ~21 Mo, au chargement) --}}
                    <video
                        muted loop playsinline preload="none" aria-hidden="true" tabindex="-1"
                        :src="'{{ asset('videos/') }}/' + slide.video"
                        x-effect="if (current === index) { $el.preload = 'auto'; $el.play().catch(() => {}); } else { $el.pause(); }"
                        class="absolute top-0 left-0 w-full h-full object-cover transition-opacity duration-700"
                        :class="current===index?'opacity-100 z-10':'opacity-0 z-0 pointer-events-none'"
                    ></video>
                </template>
                <!-- Message fallback si vidéo non disponible -->
                <div class="flex h-full items-center justify-center text-sm text-gray-400 absolute top-0 left-0 w-full h-full" x-show="!slides[current].video">
                    Vidéo non disponible
                </div>
            </div>
        </div>
    </div>

    <!-- Texte et description -->
    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 mb-4 text-center w-full md:w-auto">
        <template x-for="(slide,index) in slides" :key="'desc-'+index">
            <div x-show="current===index" class="transition-opacity duration-700">
                <h3 class="text-[28px] font-bold" x-text="slide.description"></h3>
            </div>
        </template>
    </div>

</div>