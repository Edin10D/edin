<?php

namespace Database\Seeders;

use App\Models\Camion;
use App\Models\Entrepot;
use App\Models\Franchise;
use App\Models\PurchaseOrder;
use App\Models\Sale;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $roleAdmin     = Role::firstOrCreate(['name' => 'ADMIN']);
        $roleFranchise = Role::firstOrCreate(['name' => 'FRANCHISE']);

        $admin = User::firstOrCreate(
            ['email' => 'admin@drivncook.test'],
            ['name' => 'Admin', 'password' => Hash::make('password'), 'franchise_id' => null]
        );
        $admin->syncRoles([$roleAdmin]);

        $e1 = Entrepot::firstOrCreate(['nom' => 'Entrepôt Paris'], [
            'adresse' => '12 rue du Port',
            'ville' => 'Paris',
            'code_postal' => '75010',
            'telephone' => '0102030405',
        ]);

        $e2 = Entrepot::firstOrCreate(['nom' => 'Entrepôt Lyon'], [
            'adresse' => '5 avenue des Alpes',
            'ville' => 'Lyon',
            'code_postal' => '69003',
            'telephone' => '0405060708',
        ]);

        $f1 = Franchise::firstOrCreate(['email' => 'paris@drivncook.test'], [
            'nom' => 'Franchise Paris',
            'telephone' => '0600000001',
            'adresse' => 'Paris Centre',
            'date_signature' => Carbon::now()->subMonths(8)->toDateString(),
            'droit_entree' => 50000,
            'chiffre_affaires' => 0,
            'entrepot_id' => $e1->id,
            'actif' => true,
        ]);

        $f2 = Franchise::firstOrCreate(['email' => 'lyon@drivncook.test'], [
            'nom' => 'Franchise Lyon',
            'telephone' => '0600000002',
            'adresse' => 'Lyon Part-Dieu',
            'date_signature' => Carbon::now()->subMonths(5)->toDateString(),
            'droit_entree' => 50000,
            'chiffre_affaires' => 0,
            'entrepot_id' => $e2->id,
            'actif' => true,
        ]);

        $f3 = Franchise::firstOrCreate(['email' => 'nantes@drivncook.test'], [
            'nom' => 'Franchise Nantes',
            'telephone' => '0600000003',
            'adresse' => 'Nantes Sud',
            'date_signature' => Carbon::now()->subMonths(2)->toDateString(),
            'droit_entree' => 50000,
            'chiffre_affaires' => 0,
            'entrepot_id' => $e1->id,
            'actif' => false,
        ]);

        $u1 = User::firstOrCreate(['email' => 'paris.owner@drivncook.test'], [
            'name' => 'Paris Owner',
            'password' => Hash::make('password'),
            'franchise_id' => $f1->id,
        ]);
        $u1->syncRoles([$roleFranchise]);

        $u2 = User::firstOrCreate(['email' => 'lyon.owner@drivncook.test'], [
            'name' => 'Lyon Owner',
            'password' => Hash::make('password'),
            'franchise_id' => $f2->id,
        ]);
        $u2->syncRoles([$roleFranchise]);

        $u3 = User::firstOrCreate(['email' => 'nantes.owner@drivncook.test'], [
            'name' => 'Nantes Owner',
            'password' => Hash::make('password'),
            'franchise_id' => $f3->id,
        ]);
        $u3->syncRoles([$roleFranchise]);

        $this->seedCamions($f1);
        $this->seedCamions($f2);
        $this->seedCamions($f3);

        $this->seedOrdersAndSales($f1, $e1);
        $this->seedOrdersAndSales($f2, $e2);
        $this->seedOrdersAndSales($f3, $e1);

        foreach ([$f1, $f2, $f3] as $fr) {
            $ca = Sale::where('franchise_id', $fr->id)
                ->where('status', 'validated')
                ->get()
                ->sum(fn (Sale $s) => $s->total);
            $fr->update(['chiffre_affaires' => $ca]);
        }
    }

    protected function seedCamions(Franchise $fr): void
    {
        $states  = ['en_service', 'en_panne', 'en_maintenance'];
        $brands  = ['Renault', 'Peugeot', 'Citroën'];
        $models  = ['Master', 'Boxer', 'Jumper'];
        $count   = $fr->actif ? 2 : 1;

        for ($i = 0; $i < $count; $i++) {
            $brand = $brands[array_rand($brands)];
            $model = $models[array_rand($models)];

            Camion::firstOrCreate(
                ['immatriculation' => strtoupper(Str::random(2)) . '-' . rand(100, 999) . '-' . strtoupper(Str::random(2))],
                [
                    'franchise_id' => $fr->id,
                    'marque' => $brand,
                    'modele' => $model,
                    'kilometrage' => rand(20_000, 180_000),
                    'etat' => $states[array_rand($states)],
                    'date_derniere_revision' => Carbon::now()->subDays(rand(10, 180))->toDateString(),
                    'emplacements' => [
                        [
                            'type' => 'entrepot',
                            'description' => 'Arrivée entrepôt',
                            'date' => Carbon::now()->subMonths(2)->toDateString(),
                        ],
                        [
                            'type' => 'zone_vente',
                            'description' => 'Zone centre-ville',
                            'date' => Carbon::now()->subMonth()->toDateString(),
                        ],
                    ],
                    'entretiens' => [
                        [
                            'type' => 'revision',
                            'description' => 'Révision complète',
                            'cout' => 350,
                            'date' => Carbon::now()->subDays(40)->toDateString(),
                        ],
                        [
                            'type' => 'vidange',
                            'description' => 'Vidange + filtres',
                            'cout' => 120,
                            'date' => Carbon::now()->subDays(12)->toDateString(),
                        ],
                    ],
                ]
            );
        }
    }

    protected function seedOrdersAndSales(Franchise $fr, Entrepot $entrepot): void
    {
        foreach ([2, 1, 0] as $m) {
            $day = rand(5, 24);

            // Statut achat : plus récent validé, les autres aléatoires
            $poStatus = $m === 0 ? 'validated' : (rand(0, 1) ? 'validated' : 'draft');

            // Lignes ACHAT : si validated => 80/20 garanti, sinon libre
            if ($poStatus === 'validated') {
                // total entre 600 et 1400
                $totalPo   = rand(600, 1400);
                // part interne entre 80% et 95%
                $ratioInt  = rand(80, 95) / 100;
                $internal  = (int) round($totalPo * $ratioInt);
                $external  = max(0, $totalPo - $internal);
                $poLines = [
                    [
                        'source' => 'internal',
                        'amount' => $internal,
                        'entrepot_id' => $entrepot->id,
                        'note' => 'Approvisionnement entrepôt',
                    ],
                ];
                if ($external > 0) {
                    $poLines[] = [
                        'source' => 'external',
                        'amount' => $external,
                        'note' => 'Complément fournisseur',
                    ];
                }
            } else {
                // brouillon : on laisse varié
                $poLines = [
                    [
                        'source' => 'internal',
                        'amount' => rand(200, 800),
                        'entrepot_id' => $entrepot->id,
                        'note' => 'Approvisionnement entrepôt',
                    ],
                    [
                        'source' => 'external',
                        'amount' => rand(50, 600),
                        'note' => 'Complément fournisseur',
                    ],
                ];
            }

            PurchaseOrder::create([
                'franchise_id' => $fr->id,
                'ordered_at'   => Carbon::now()->subMonths($m)->setDay($day),
                'status'       => $poStatus,
                'lines'        => $poLines,
            ]);

            // VENTES : toujours validated, 2 lignes simples (montants aléatoires)
            Sale::create([
                'franchise_id' => $fr->id,
                'sold_at'      => Carbon::now()->subMonths($m)->setDay($day + 1),
                'status'       => 'validated',
                'lines'        => [
                    ['amount' => rand(800, 2000)],
                    ['amount' => rand(300, 900)],
                ],
            ]);
        }
    }
}
