<?php

namespace Database\Seeders;

use App\Enums\ContactRole;
use App\Models\Contact;
use App\Models\Jiri;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = fake('fr_BE');

        $user = User::first() ?? User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ]);

        $contacts = collect(range(1, 10))->map(fn() => Contact::create([
            'id' => (string)Str::uuid(),
            'name' => $faker->name(),
            'email' => $faker->unique()->safeEmail(),
            'user_id' => $user->id,
        ]));

        $jirisData = [
            [
                'name_project' => 'Jiri PW',
                'description' => 'Évaluation du projet web : sites vitrines et applications pour clients',
                'date_jiri' => '2026-12-18',
                'hours_start' => '09:00',
                'hours_end' => '12:30',
                'projects' => [
                    ['Site client – Restaurant', 'Site vitrine avec menu, réservation et galerie photos', 'https://example.com/restaurant'],
                    ['Site client – Artisan', 'Site vitrine avec formulaire de devis et catalogue de réalisations', 'https://example.com/artisan'],
                    ['Site client – Association', 'Site avec agenda d\'événements et espace membres', 'https://example.com/association'],
                ],
            ],
            [
                'name_project' => 'Jiri Portfolio',
                'description' => 'Évaluation des portfolios personnels des étudiants',
                'date_jiri' => '2027-01-22',
                'hours_start' => '13:00',
                'hours_end' => '17:00',
                'projects' => [
                    ['Portfolio développeur', 'Portfolio présentant les projets, compétences et CV', 'https://example.com/portfolio-dev'],
                    ['Portfolio designer', 'Portfolio visuel avec galerie, animations et blog', 'https://example.com/portfolio-design'],
                    ['Portfolio freelance', 'Portfolio avec page services, témoignages et contact', 'https://example.com/portfolio-freelance'],
                ],
            ],
            [
                'name_project' => 'Jiri SaaS & Mobile',
                'description' => 'Évaluation des applications SaaS et des applications mobiles',
                'date_jiri' => '2027-02-12',
                'hours_start' => '09:00',
                'hours_end' => '16:00',
                'projects' => [
                    ['SaaS de gestion de tâches', 'Application SaaS multi-utilisateurs avec abonnements', 'https://example.com/saas-tasks'],
                    ['SaaS de facturation', 'Plateforme de facturation en ligne pour indépendants', 'https://example.com/saas-invoice'],
                    ['Application mobile', 'Application mobile (PWA) de suivi d\'habitudes', 'https://example.com/mobile-app'],
                ],
            ],
        ];

        $roles = ContactRole::cases();

        foreach ($jirisData as $jiriIndex => $data) {
            $jiri = Jiri::create([
                'id' => (string)Str::uuid(),
                'name_project' => $data['name_project'],
                'description' => $data['description'],
                'date_jiri' => $data['date_jiri'],
                'hours_start' => $data['hours_start'],
                'hours_end' => $data['hours_end'],
                'user_id' => $user->id,
            ]);

            $projects = collect($data['projects'])->map(fn($p) => Project::create([
                'id' => (string)Str::uuid(),
                'name_project' => $p[0],
                'description' => $p[1],
                'link' => $p[2],
                'user_id' => $user->id,
            ]));

            DB::table('jiri_project')->insert(
                $projects->map(fn($p) => [
                    'jiri_id' => $jiri->id,
                    'project_id' => $p->id,
                ])->all()
            );

            foreach ($contacts as $contactIndex => $contact) {
                $role = $roles[($contactIndex + $jiriIndex) % count($roles)];

                DB::table('contact_jiri')->insert([
                    'jiri_id' => $jiri->id,
                    'contact_id' => $contact->id,
                    'role' => $role->value,
                    'token' => Str::random(32),
                ]);

                if ($role === $roles[0]) {
                    $project = $projects[$contactIndex % $projects->count()];

                    $jiriProjectId = DB::table('jiri_project')
                        ->where('jiri_id', $jiri->id)
                        ->where('project_id', $project->id)
                        ->value('id');

                    DB::table('contact_project')->insertOrIgnore([
                        'jiri_project_id' => $jiriProjectId,
                        'contact_id' => $contact->id,
                        'link_github' => 'https://github.com/' . Str::slug($contact->name),
                        'link_website' => 'https://' . Str::slug($contact->name) . '.example.com',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        foreach (range(1, 10) as $i) {
            Contact::create([
                'id' => (string)Str::uuid(),
                'name' => $faker->name(),
                'email' => $faker->unique()->safeEmail(),
                'user_id' => $user->id,
            ]);
        }

        $freeProjects = [
            ['Site e-commerce', 'Boutique en ligne avec panier et paiement'],
            ['Blog personnel', 'Blog avec articles, catégories et commentaires'],
            ['Landing page startup', 'Page de présentation avec formulaire de contact'],
            ['Dashboard analytics', 'Tableau de bord avec graphiques et statistiques'],
            ['Plateforme de réservation', 'Réservation en ligne de rendez-vous'],
            ['Site de recettes', 'Catalogue de recettes avec recherche et favoris'],
            ['Application de chat', 'Messagerie en temps réel avec salons'],
            ['Site événementiel', 'Site de festival avec programme et billetterie'],
            ['Mini réseau social', 'Profils, posts, likes et abonnements'],
            ['API REST publique', 'API documentée avec authentification par token'],
        ];

        foreach ($freeProjects as $i => $p) {
            Project::create([
                'id' => (string)Str::uuid(),
                'name_project' => $p[0],
                'description' => $p[1],
                'link' => 'https://example.com/projet-libre-' . ($i + 1),
                'user_id' => $user->id,
            ]);
        }
    }
}
