<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Importe les solutions qui étaient codées en dur dans App\Livewire\Solutions
 * et crée les permissions d'administration. Idempotent : peut tourner sur une base
 * qui contient déjà ces données.
 */
return new class extends Migration
{
    private array $permissions = ['view solutions', 'create solutions', 'edit solutions', 'delete solutions'];

    public function up(): void
    {
        $now = now();

        $solutions = [
            [
                'name' => 'Maintenance IT',
                'slug' => 'maintenance-it',
                'title' => 'Maintenance de vos infrastructures réseau et systèmes.',
                'description' => implode("\n", [
                    'Supervision proactive de vos systèmes et de votre réseau pour anticiper les incidents et garantir une performance continue.',
                    'Interventions rapides de nos équipes techniques pour réduire les interruptions et rétablir vos services sans délai.',
                    "Optimisation continue de votre infrastructure pour améliorer la fiabilité, la sécurité et l'évolutivité à long terme.",
                ]),
                'image' => 'images/solutions/Layer 5 copy 2.webp',
                'position' => 1,
            ],
            [
                'name' => 'Tigmma',
                'slug' => 'tigmma',
                'title' => 'Simplifie vos opérations et votre gestion',
                'description' => implode("\n", [
                    'Optimisez votre gestion commerciale avec un système complet de facturation intelligente.',
                    'Optimisez vos approvisionnements et évitez les ruptures de stock grâce à des alertes automatiques.',
                    "Génération automatique de rapports détaillés et système d'audit complet.",
                ]),
                'image' => 'images/solutions/Graphics-4.webp',
                'position' => 2,
            ],
            [
                'name' => 'Callcenter',
                'slug' => 'callcenter',
                'title' => 'Une solution de centre d’appels clé en main.',
                'description' => implode("\n", [
                    'Notre solution s’adresse aux centres d’urgence, hôpitaux, services d’ambulance et à toute organisation qui gère un volume important d’appels entrants et sortants.',
                    'Nous mettons en place un système centralisé avec un numéro unique multi-agents, votre call center, votre numéro vert et l’enregistrement sécurisé des appels.',
                    'Grâce à cette solution, vous gérez, centralisez et archivez efficacement vos appels pour une meilleure coordination et une continuité de service fiable.',
                ]),
                'image' => 'images/solutions/callcenter.webp',
                'position' => 3,
            ],
        ];

        foreach ($solutions as $solution) {
            if (! DB::table('solutions')->where('slug', $solution['slug'])->exists()) {
                DB::table('solutions')->insert($solution + [
                    'link' => null,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // Permissions d'administration
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach ($this->permissions as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }

        foreach (['super-admin', 'admin'] as $roleName) {
            Role::where('name', $roleName)->where('guard_name', 'web')->first()?->givePermissionTo($this->permissions);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        DB::table('solutions')->whereIn('slug', ['maintenance-it', 'tigmma', 'callcenter'])->delete();

        Permission::whereIn('name', $this->permissions)->where('guard_name', 'web')->delete();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
