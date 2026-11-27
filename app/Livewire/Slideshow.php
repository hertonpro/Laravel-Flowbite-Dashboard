<?php

namespace App\Livewire;

use Livewire\Component;

class Slideshow extends Component
{
    public array $slides = [
        [
            'title' => 'Sans-fils et télécom',
            'description' => 'Connectivité fiable pour tous vos besoins métier.',
            'video' => 'Conception-Reseau.webm',
            'image' => 'telecommunication-tower.webp',
        ],
        [
            'title' => 'Surveillance et accés',
            'description' => 'Connectivité fiable pour tous vos besoins métier.',
            'video' => 'cctv.mp4',
            'image' => 'cameras.png',
        ],
        [
            'title' => 'Câblage et infra',
            'description' => 'Connectivité fiable pour tous vos besoins métier.',
            'video' => 'Server-Leds-Blink.webm',
            'image' => 'lan-network.png',
        ],
        [
            'title' => 'Code et IA',
            'description' => 'Connectivité fiable pour tous vos besoins métier.',
            'video' => 'Program-Displays.webm',
            'image' => 'robo.png',
        ],
        [
            'title' => 'Cloud privé',
            'description' => 'Solutions cloud flexibles pour une agilité maximale.',
            'video' => 'cloud.webm',
            'image' => 'shield.png',
        ]
    ];

    public function render()
    {
        return view('livewire.slideshow');
    }
}
