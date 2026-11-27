<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Importe les réalisations (codées en dur dans WebController) et les awards
 * (fichiers de public/images/awards), puis crée les permissions d'administration.
 * Idempotent.
 */
return new class extends Migration
{
    private array $permissions = [
        'view realizations', 'create realizations', 'edit realizations', 'delete realizations',
        'view awards', 'create awards', 'edit awards', 'delete awards',
    ];

    public function up(): void
    {
        $now = now();

        $realizations = [
            [
                'title' => 'Infrastructure Réseau Entreprise',
                'slug' => 'infrastructure-reseau-entreprise',
                'summary' => "Déploiement d'une infrastructure réseau complète pour une entreprise de 500 employés.",
                'content' => "Ce projet a consisté à moderniser complètement l'infrastructure réseau d'une entreprise manufacturière de 500 employés. Nous avons déployé un réseau Wi-Fi d'entreprise haute performance, installé des switches et routeurs de dernière génération, et mis en place un système de câblage structuré répondant aux normes les plus récentes.",
                'categories' => 'Réseaux, Sécurité',
                'services' => implode("\n", ['Câblage réseau professionnel', "Réseaux Wi-Fi d'entreprise", 'Interconnexion de sites (VPN / WAN)', 'Installation de serveurs et stockage']),
                'technologies' => 'Cisco, Ubiquiti, Fortinet, VMware',
                'duration' => '6 mois',
                'team_size' => '4 techniciens',
                'position' => 1,
            ],
            [
                'title' => 'Application Web Personnalisée',
                'slug' => 'application-web-personnalisee',
                'summary' => "Développement d'une plateforme de gestion métier sur mesure.",
                'content' => "Nous avons développé une plateforme web complète pour la gestion des ressources humaines d'une entreprise de services. L'application inclut la gestion des employés, des congés, des formations, et un système de reporting avancé. L'interface utilisateur est intuitive et responsive.",
                'categories' => 'Développement, Cloud',
                'services' => implode("\n", ['Applications web et mobiles', 'Intelligence artificielle', 'Plateformes métiers personnalisées', "Intégration d'API et automatisation"]),
                'technologies' => 'Laravel, Vue.js, MySQL, Docker',
                'duration' => '8 mois',
                'team_size' => '3 développeurs',
                'position' => 2,
            ],
            [
                'title' => 'Système de Sécurité Physique',
                'slug' => 'systeme-securite-physique',
                'summary' => "Installation complète de caméras de surveillance et contrôle d'accès.",
                'content' => "Pour un complexe immobilier de 200 appartements, nous avons installé un système de sécurité complet incluant 45 caméras HD, un système de contrôle d'accès biométrique, et une centrale d'alarme connectée. Le système est géré via une application mobile pour les résidents.",
                'categories' => 'Sécurité, IoT',
                'services' => implode("\n", ['Installation des caméras de surveillance', 'Système gestion des accès et authentification', "Système d'alarme et détection d'intrusion"]),
                'technologies' => 'Hikvision, Dahua, Samsung, Genetec',
                'duration' => '4 mois',
                'team_size' => '2 techniciens',
                'position' => 3,
            ],
        ];

        foreach ($realizations as $r) {
            if (! DB::table('realizations')->where('slug', $r['slug'])->exists()) {
                DB::table('realizations')->insert($r + [
                    'image' => null, 'client' => null, 'completed_at' => null,
                    'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        }

        // Awards : un enregistrement par image déjà présente dans public/images/awards
        if (DB::table('awards')->count() === 0) {
            $files = collect(glob(public_path('images/awards/*.{webp,png,jpg,jpeg,svg}'), GLOB_BRACE))
                ->map(fn ($path) => basename($path))
                ->sort(SORT_NATURAL | SORT_FLAG_CASE)
                ->values();

            foreach ($files as $i => $file) {
                DB::table('awards')->insert([
                    'name' => pathinfo($file, PATHINFO_FILENAME),
                    'image' => 'images/awards/' . $file,
                    'position' => $i + 1,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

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
        DB::table('realizations')
            ->whereIn('slug', ['infrastructure-reseau-entreprise', 'application-web-personnalisee', 'systeme-securite-physique'])
            ->delete();
        DB::table('awards')->where('image', 'like', 'images/awards/%')->where('image', 'not like', 'images/awards/uploads/%')->delete();

        Permission::whereIn('name', $this->permissions)->where('guard_name', 'web')->delete();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
