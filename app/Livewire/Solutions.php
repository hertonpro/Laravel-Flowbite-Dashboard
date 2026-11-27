<?php

namespace App\Livewire;

use App\Models\Solution;
use Livewire\Component;

/**
 * Section « Nos Solutions et Produits » de l'accueil.
 * Les données viennent de la table `solutions` (gérée dans Admin → Solutions).
 */
class Solutions extends Component
{
    public array $slides = [];

    public function mount(): void
    {
        $this->slides = Solution::active()->ordered()->get()
            ->map(fn (Solution $s) => [
                'name' => $s->name,
                'title' => $s->title,
                'paragraphs' => $s->paragraphs,
                'image' => $s->image_url,
                'link' => $s->link,
                'external' => $s->is_external_link,
            ])
            ->all();
    }

    public function render()
    {
        return view('livewire.solutions');
    }
}
