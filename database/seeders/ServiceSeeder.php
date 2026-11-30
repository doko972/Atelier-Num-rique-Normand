<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Enums\PricingModel;
use App\Enums\SkillLevel;
use App\Models\Pricing;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

/**
 * Catalogue des services et grille tarifaire de démonstration (codex §9 et §16).
 */
class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->categories() as $position => $category) {
            $model = ServiceCategory::updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'summary' => $category['summary'],
                    'icon' => $category['icon'],
                    'status' => ContentStatus::Published,
                    'position' => $position,
                ],
            );

            foreach ($category['services'] as $index => $service) {
                Service::updateOrCreate(
                    ['slug' => $service['slug']],
                    [
                        'service_category_id' => $model->id,
                        'title' => $service['title'],
                        'summary' => $service['summary'],
                        'description' => $service['description'] ?? null,
                        'learning_points' => $service['learning_points'] ?? null,
                        'icon' => $category['icon'],
                        'level' => $service['level'] ?? SkillLevel::Beginner,
                        'estimated_duration_minutes' => $service['duration'] ?? 60,
                        'status' => ContentStatus::Published,
                        'is_featured' => $service['featured'] ?? false,
                        'position' => $index,
                    ],
                );
            }
        }

        $this->seedPricings();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function categories(): array
    {
        return [
            [
                'name' => 'Premiers pas avec l’informatique',
                'slug' => 'premiers-pas-informatique',
                'summary' => 'Apprivoiser l’ordinateur, sans se presser.',
                'icon' => 'ordinateur',
                'services' => [
                    [
                        'title' => 'Utiliser la souris et le clavier',
                        'slug' => 'souris-et-clavier',
                        'summary' => 'Prendre en main la souris, comprendre le double-clic, écrire sans se crisper.',
                        'featured' => true,
                        'learning_points' => [
                            'Déplacer le pointeur sans perdre la souris de vue',
                            'Faire la différence entre un clic et un double-clic',
                            'Écrire un accent, une majuscule, un arobase',
                        ],
                        'description' => "Beaucoup de personnes se découragent dès cette étape. C'est pourtant la plus facile à surmonter, avec un peu d'entraînement et quelqu'un qui ne s'impatiente pas.\n\nNous partons de zéro, et nous prenons le temps qu'il faut.",
                    ],
                    [
                        'title' => 'Organiser ses dossiers et retrouver un document',
                        'slug' => 'organiser-ses-dossiers',
                        'summary' => 'Ranger vos documents pour ne plus jamais les chercher.',
                        'learning_points' => [
                            'Créer un dossier et lui donner un nom clair',
                            'Enregistrer un document au bon endroit',
                            'Retrouver un fichier téléchargé',
                        ],
                    ],
                    [
                        'title' => 'Imprimer et numériser un document',
                        'slug' => 'imprimer-et-numeriser',
                        'summary' => 'Sortir un document sur papier, ou transformer un papier en fichier.',
                    ],
                    [
                        'title' => 'Utiliser une clé USB',
                        'slug' => 'utiliser-une-cle-usb',
                        'summary' => 'Copier vos documents, et retirer la clé sans rien perdre.',
                    ],
                ],
            ],

            [
                'name' => 'Smartphone et tablette',
                'slug' => 'smartphone-et-tablette',
                'summary' => 'Tirer parti de l’appareil que vous avez déjà dans la poche.',
                'icon' => 'telephone',
                'services' => [
                    [
                        'title' => 'Utiliser un smartphone ou une tablette',
                        'slug' => 'utiliser-smartphone-tablette',
                        'summary' => 'Comprendre l’écran d’accueil, installer une application, régler le volume.',
                        'featured' => true,
                        'learning_points' => [
                            'Reconnaître les icônes principales',
                            'Installer et supprimer une application',
                            'Agrandir le texte pour mieux lire',
                        ],
                    ],
                    [
                        'title' => 'Prendre et envoyer une photo',
                        'slug' => 'prendre-et-envoyer-une-photo',
                        'summary' => 'Photographier vos petits-enfants, et leur envoyer la photo.',
                        'featured' => true,
                    ],
                    [
                        'title' => 'Libérer de l’espace sur son téléphone',
                        'slug' => 'liberer-de-l-espace',
                        'summary' => 'Quand le téléphone dit « mémoire pleine », voici quoi faire.',
                        'level' => SkillLevel::Intermediate,
                    ],
                ],
            ],

            [
                'name' => 'Internet et courrier électronique',
                'slug' => 'internet-et-courriel',
                'summary' => 'Chercher, lire, écrire, sans se faire piéger.',
                'icon' => 'courriel',
                'services' => [
                    [
                        'title' => 'Créer et utiliser une adresse électronique',
                        'slug' => 'creer-une-adresse-email',
                        'summary' => 'Créer votre boîte aux lettres électronique, et vous en servir tranquillement.',
                        'featured' => true,
                        'learning_points' => [
                            'Créer une adresse et retenir son mot de passe en sécurité',
                            'Envoyer un message et y joindre une photo',
                            'Reconnaître un message frauduleux',
                        ],
                    ],
                    [
                        'title' => 'Faire une recherche sur Internet',
                        'slug' => 'faire-une-recherche',
                        'summary' => 'Trouver une information, et savoir si le résultat est fiable.',
                        'featured' => true,
                    ],
                    [
                        'title' => 'Enregistrer un site en favori',
                        'slug' => 'enregistrer-un-favori',
                        'summary' => 'Retrouver un site sans avoir à retaper son adresse.',
                    ],
                ],
            ],

            [
                'name' => 'Démarches administratives',
                'slug' => 'demarches-administratives',
                'summary' => 'Impôts, retraite, santé, carte grise : avancer sans stress.',
                'icon' => 'administration',
                'services' => [
                    [
                        'title' => 'Effectuer une démarche administrative en ligne',
                        'slug' => 'demarche-administrative-en-ligne',
                        'summary' => 'Créer votre espace personnel, retrouver une attestation, suivre un dossier.',
                        'featured' => true,
                        'duration' => 90,
                        'description' => "Je vous accompagne, mais vous restez aux commandes : c'est vous qui saisissez, moi qui explique.\n\nCertaines démarches ne peuvent être faites que par vous : je vous le dis clairement le cas échéant.",
                    ],
                    [
                        'title' => 'Utiliser FranceConnect',
                        'slug' => 'utiliser-franceconnect',
                        'summary' => 'Un seul identifiant pour la plupart des sites de l’administration.',
                        'duration' => 45,
                    ],
                    [
                        'title' => 'Prendre un rendez-vous médical en ligne',
                        'slug' => 'rendez-vous-medical-en-ligne',
                        'summary' => 'Trouver un praticien et réserver un créneau, sans passer par le téléphone.',
                    ],
                ],
            ],

            [
                'name' => 'Rester en lien avec ses proches',
                'slug' => 'communiquer-avec-ses-proches',
                'summary' => 'Voir et entendre sa famille, même loin.',
                'icon' => 'famille',
                'services' => [
                    [
                        'title' => 'Faire un appel vidéo',
                        'slug' => 'faire-un-appel-video',
                        'summary' => 'Voir vos enfants et petits-enfants, où qu’ils soient.',
                        'featured' => true,
                    ],
                    [
                        'title' => 'Partager des photos avec sa famille',
                        'slug' => 'partager-des-photos',
                        'summary' => 'Envoyer vos photos, ou recevoir celles des autres.',
                    ],
                ],
            ],

            [
                'name' => 'Sécurité numérique',
                'slug' => 'securite-numerique',
                'summary' => 'Se protéger des arnaques, sans devenir méfiant de tout.',
                'icon' => 'securite',
                'services' => [
                    [
                        'title' => 'Reconnaître les arnaques',
                        'slug' => 'reconnaitre-les-arnaques',
                        'summary' => 'Faux courriels, faux SMS, faux conseiller bancaire : apprendre à les repérer.',
                        'featured' => true,
                        'learning_points' => [
                            'Repérer les signes d’un message frauduleux',
                            'Savoir quoi faire en cas de doute',
                            'Savoir où signaler une arnaque',
                        ],
                    ],
                    [
                        'title' => 'Créer et retenir des mots de passe solides',
                        'slug' => 'mots-de-passe-solides',
                        'summary' => 'Des mots de passe sûrs, sans avoir à tout mémoriser.',
                        'level' => SkillLevel::Intermediate,
                    ],
                    [
                        'title' => 'Sauvegarder ses données',
                        'slug' => 'sauvegarder-ses-donnees',
                        'summary' => 'Ne plus rien perdre en cas de panne ou de vol.',
                        'level' => SkillLevel::Intermediate,
                    ],
                ],
            ],

            [
                'name' => 'Photos et souvenirs',
                'slug' => 'photos-et-souvenirs',
                'summary' => 'Classer, sauvegarder et partager vos souvenirs.',
                'icon' => 'photo',
                'services' => [
                    [
                        'title' => 'Transférer et classer ses photos',
                        'slug' => 'transferer-et-classer-ses-photos',
                        'summary' => 'Sortir les photos du téléphone et les ranger sur l’ordinateur.',
                    ],
                    [
                        'title' => 'Numériser d’anciennes photos',
                        'slug' => 'numeriser-anciennes-photos',
                        'summary' => 'Donner une seconde vie aux photos papier de vos albums.',
                        'level' => SkillLevel::Intermediate,
                        'duration' => 90,
                    ],
                ],
            ],
        ];
    }

    protected function seedPricings(): void
    {
        // Grille professionnelle (novembre 2026) : main-d'œuvre seule, le
        // client achète le matériel au prix public. Les anciens tarifs pour
        // particuliers sont archivés par migration.
        $pricings = [
            [
                'label' => 'Audit WiFi et réseau',
                'slug' => 'audit-wifi-reseau',
                'model' => PricingModel::Audit,
                'amount_cents' => 6900,
                'unit' => 'maison, gîte ou chambre d’hôtes',
                'duration_minutes' => 90,
                'is_highlighted' => true,
                'description' => 'Déduit de la facture si vous me confiez l’installation dans les trois mois.',
                'includes' => [
                    'Mesures de couverture et de débit sur place',
                    'La liste exacte du matériel à acheter, au prix public',
                    'Le devis de pose',
                ],
            ],
            [
                'label' => 'Audit réseau professionnel',
                'slug' => 'audit-reseau-professionnel',
                'model' => PricingModel::Audit,
                'amount_cents' => 9000,
                'unit' => 'entreprise, exploitation ou plusieurs bâtiments',
                'description' => 'Déduit de la facture si vous me confiez l’installation dans les trois mois.',
                'includes' => [
                    'Relevé des bâtiments, des baies et du câblage existants',
                    'La liste exacte du matériel à acheter, au prix public',
                    'Le devis de pose',
                ],
            ],
            [
                'label' => 'Configuration réseau pour électricien',
                'slug' => 'configuration-electricien',
                'model' => PricingModel::Flat,
                'amount_cents' => 11000,
                'is_starting_price' => true,
                'unit' => 'par baie',
                'description' => 'Routeur, switch administrable, réseaux séparés et bornes WiFi, sur une baie posée par vos soins.',
                'includes' => ['Tests de chaque port et de la couverture', 'Dossier de réseau remis à votre client'],
            ],
            [
                'label' => 'WiFi mesh ou bornes PoE',
                'slug' => 'wifi-mesh-bornes',
                'model' => PricingModel::Flat,
                'amount_cents' => 16000,
                'is_starting_price' => true,
                'unit' => '2 à 3 bornes',
                'description' => 'Fixation des bornes, configuration du contrôleur, réseau invités sécurisé. Hors tirage de câbles longs.',
            ],
            [
                'label' => 'Installation Starlink',
                'slug' => 'installation-starlink',
                'model' => PricingModel::Flat,
                'amount_cents' => 18000,
                'is_starting_price' => true,
                'unit' => 'selon la hauteur et l’accès',
                'description' => 'Fixation, passage de câble, orientation, mise en service et raccordement à votre réseau. Hors location de nacelle si nécessaire.',
            ],
            [
                'label' => 'Prise réseau RJ45',
                'slug' => 'prise-rj45',
                'model' => PricingModel::Flat,
                'amount_cents' => 7500,
                'is_starting_price' => true,
                'unit' => 'par prise, dégressif',
                'description' => 'Tirage du câble, pose de la prise, sertissage, repérage et test.',
            ],
            [
                'label' => 'Montage et brassage de baie',
                'slug' => 'baie-de-brassage',
                'model' => PricingModel::Flat,
                'amount_cents' => 22000,
                'is_starting_price' => true,
                'unit' => 'coffret mural, panneau et switch',
                'description' => 'Fixation, raccordement du panneau de brassage, cordons courts, étiquetage de chaque port.',
            ],
            [
                'label' => 'Caméra IP',
                'slug' => 'camera-ip',
                'model' => PricingModel::Flat,
                'amount_cents' => 11000,
                'is_starting_price' => true,
                'unit' => 'par caméra',
                'description' => 'Pose, raccordement, réglage de l’enregistreur et de l’accès sur smartphone, sans abonnement.',
            ],
            [
                'label' => 'Intervention au temps passé',
                'slug' => 'taux-horaire',
                'model' => PricingModel::Hourly,
                'amount_cents' => 5500,
                'unit' => 'de l’heure',
                'description' => 'Pour ce qui ne rentre dans aucun forfait.',
            ],
            [
                'label' => 'Ateliers numériques pour les communes',
                'slug' => 'ateliers-collectivites',
                'model' => PricingModel::Quote,
                'is_quote_only' => true,
                'description' => 'Ateliers de deux heures en petits groupes, dans une salle de la commune. Devis selon le nombre de séances.',
                'payment_methods' => 'Sur facture, après service fait, ou par bon de commande.',
            ],
            [
                'label' => 'Déplacement',
                'slug' => 'deplacement',
                'model' => PricingModel::Mileage,
                'amount_cents' => 60,
                'unit' => 'par kilomètre, aller-retour, au-delà de 25 km',
                'description' => 'Gratuit dans un rayon de 25 km autour de Condé-en-Normandie : Flers, Athis-Val de Rouvre, Clécy, Pont-d’Ouilly, Vassy, Tinchebray.',
            ],
        ];

        foreach ($pricings as $position => $pricing) {
            $existing = Pricing::query()->where('slug', $pricing['slug'])->first();

            // Un tarif retouché depuis le back-office porte un auteur de
            // modification ; le semoir, qui tourne sans utilisateur connecté,
            // n'en pose jamais. Réécrire une telle ligne à chaque déploiement
            // ramènerait silencieusement l'ancien prix.
            if ($existing !== null && $existing->updated_by !== null) {
                $existing->update(['position' => $position]);

                continue;
            }

            Pricing::updateOrCreate(
                ['slug' => $pricing['slug']],
                [
                    ...$pricing,
                    'status' => ContentStatus::Published,
                    'position' => $position,
                ],
            );
        }
    }
}
