<?php

namespace App\Livewire;

use Livewire\Component;

class Solutions extends Component
{
    public int $current = 0;

    public array $slides = [
        [
            'title' => 'Maintenance IT',
            'description' => 'Maintenance de vos infrastructures réseau et systèmes.',
            'text' => '
        <div class="space-y-10">

            <div class="flex gap-5">
                <p class="text-[15px] font-medium leading-relaxed text-gray-600">
                    Supervision proactive de vos systèmes et de votre réseau pour anticiper les incidents et garantir une performance continue.
                </p>
            </div>

            <div class="flex gap-5">
                <p class="text-[15px] font-medium leading-relaxed text-gray-600">
                    Interventions rapides de nos équipes techniques pour réduire les interruptions et rétablir vos services sans délai.
                </p>
            </div>

            <div class="flex gap-5">
                <p class="text-[15px] font-medium leading-relaxed text-gray-600">
                    Optimisation continue de votre infrastructure pour améliorer la fiabilité, la sécurité et l\'évolutivité à long terme.
                </p>
            </div>

        </div>
            ',
            'image' => 'Layer 5 copy 2.png',
        ],
        [
            'title' => 'Tigmma',
            'description' => 'Simplifie vos opérations et votre gestion',
            'text' => '
        <div class="space-y-10">

            <div class="flex gap-5">
                <p class="text-[15px] font-medium leading-relaxed text-gray-600">
                    Optimisez votre gestion commerciale avec un système complet de facturation intelligente.
                </p>
            </div>

            <div class="flex gap-5">
                <p class="text-[15px] font-medium leading-relaxed text-gray-600">
                    Optimisez vos approvisionnements et évitez les ruptures de stock grâce à des alertes automatiques.
                    </p>
            </div>

            <div class="flex gap-5">
                <p class="text-[15px] font-medium leading-relaxed text-gray-600">
                    Génération automatique de rapports détaillés et système d\' audit complet .                </p>
            </div>

        </div>
            ',
            'image' => 'Graphics-4.png',
        ],
        [
            'title' => 'Callcenter',
            'description' => 'Une solution de centre d’appels clé en main.',
            'text' => '
        <div class="space-y-10">

            <div class="flex gap-5">
                <p class="text-[15px] font-medium leading-relaxed text-gray-600">
                    Notre solution s’adresse aux centres d’urgence, hôpitaux, services d’ambulance et à toute organisation qui gère un volume important d’appels entrants et sortants.
                </p>
            </div>

            <div class="flex gap-5">
                <p class="text-[15px] font-medium leading-relaxed text-gray-600">
                    Nous mettons en place un système centralisé avec un numéro unique multi-agents, votre call center, votre numéro vert et l’enregistrement sécurisé des appels.
                </p>
            </div>

            <div class="flex gap-5">
                <p class="text-[15px] font-medium leading-relaxed text-gray-600">
                    Grâce à cette solution, vous gérez, centralisez et archivez efficacement vos appels pour une meilleure coordination et une continuité de service fiable.
                </p>
            </div>

        </div>
            ',
            'image' => 'callcenter.png',
        ]

    ];


    public function render()
    {
        return view('livewire.solutions');
    }
}
