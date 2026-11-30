<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\OpeningHour;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

/**
 * Paramètres administrables et horaires d'appel.
 *
 * Les coordonnées posées ici sont les vraies : elles figurent de toute façon
 * en clair sur le site, que la loi impose de publier. Les versionner rend le
 * déploiement reproductible, au lieu de dépendre d'une saisie manuelle après
 * chaque installation.
 *
 * Une valeur saisie depuis le back-office n'est jamais écrasée. Seules les
 * valeurs d'exemple encore en place le sont — sans quoi un site déjà installé
 * garderait indéfiniment son `0000000000`.
 */
class SettingSeeder extends Seeder
{
    /**
     * Valeurs que le semoir a lui-même posées par le passé.
     *
     * Les retrouver en base signifie que personne n'y a touché : les
     * remplacer ne détruit donc aucun travail. Une valeur retirée d'ici
     * devient définitivement acquise et ne sera plus jamais réécrite.
     *
     * @var array<int, string>
     */
    protected const array REPLACEABLE = [
        '0000000000',
        '00 00 00 00 00',
        'contact@example.test',
        'Votre conseiller numérique',
        'Vous pouvez laisser un message avec votre nom et votre numéro. Je vous rappellerai dès que possible.',

        // Textes de l'ancien positionnement (aide informatique aux
        // particuliers), remplacés en novembre 2026.
        'Conseiller numérique à Condé-en-Normandie',
        'Besoin d’aide avec un ordinateur, un smartphone ou une démarche en ligne ?',
        'Je vous accompagne pas à pas, avec patience et sans jargon, à domicile ou près de chez vous.',
        'Je me déplace dans un rayon de 20 kilomètres. Au-delà, des frais de déplacement peuvent s’appliquer : ils vous sont annoncés avant le rendez-vous.',
        'Aide informatique et démarches en ligne à Condé-en-Normandie et alentour. Je vous accompagne pas à pas, avec patience et sans jargon, à domicile ou près de chez vous.',
        'Une question ? Appelez-moi simplement ou demandez un rendez-vous.',

        // SIRET de l'ancien siège de Mondeville, fermé le 23 mai 2026.
        '939 474 755 00013',

        // Adresse de l'ancien nom « Atelier Normand du Web ».
        'contact@ateliernormandduweb.fr',
    ];

    public function run(): void
    {
        foreach ($this->definitions() as $position => $setting) {
            $current = SiteSetting::query()->where('key', $setting['key'])->value('value');

            SiteSetting::updateOrCreate(
                ['key' => $setting['key']],
                [
                    'value' => $this->isEdited($current) ? $current : $setting['value'],
                    'type' => $setting['type'] ?? 'string',
                    'group' => $setting['group'],
                    'label' => $setting['label'],
                    'help' => $setting['help'] ?? null,
                    'position' => $position,
                ],
            );
        }

        $this->seedOpeningHours();
    }

    /**
     * La valeur en base a-t-elle été renseignée pour de bon ?
     *
     * Une valeur vide n'a jamais été saisie ; une valeur listée dans
     * {@see self::REPLACEABLE} a été posée par ce seeder. Dans les deux cas,
     * il peut la remplacer.
     */
    protected function isEdited(?string $current): bool
    {
        return filled($current) && ! in_array($current, self::REPLACEABLE, true);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function definitions(): array
    {
        return [
            // -- Identité ------------------------------------------------
            [
                'key' => 'site_name',
                'value' => 'L’Atelier Numérique Normand',
                'group' => 'general',
                'label' => 'Nom du service',
            ],
            [
                'key' => 'site_tagline',
                'value' => 'Réseau, WiFi et connexion en Suisse Normande',
                'group' => 'general',
                'label' => 'Phrase de présentation',
                'help' => 'Affichée sous le nom et reprise dans le titre de la page d’accueil. Mentionnez le métier et la commune : c’est ainsi qu’on vous cherchera.',
            ],
            [
                'key' => 'adviser_name',
                'value' => 'David Grougi',
                'group' => 'general',
                'label' => 'Nom du conseiller',
            ],

            // -- Coordonnées ---------------------------------------------
            [
                'key' => 'phone',
                'value' => '0616602898',
                'group' => 'contact',
                'label' => 'Numéro de téléphone',
                'help' => 'Sans espaces. Utilisé pour le lien d’appel direct.',
            ],
            [
                'key' => 'phone_display',
                'value' => '06 16 60 28 98',
                'group' => 'contact',
                'label' => 'Numéro tel qu’il s’affiche',
                'help' => 'Avec des espaces, pour être lu et recopié facilement.',
            ],
            [
                // Vide tant que le compte WhatsApp n'existe pas : le bouton
                // ne s'affiche qu'une fois ce numéro renseigné.
                'key' => 'whatsapp_number',
                'value' => '',
                'group' => 'contact',
                'label' => 'Numéro WhatsApp',
                'help' => 'Le numéro sur lequel WhatsApp (Business, de préférence) est installé, par exemple 06 12 34 56 78. Laissez vide pour masquer le bouton WhatsApp.',
            ],
            [
                'key' => 'email',
                'value' => 'contact@numeriquenormand.fr',
                'group' => 'contact',
                'label' => 'Adresse électronique de contact',
            ],
            [
                // Exigée par l'article 19 de la LCEN pour un entrepreneur
                // individuel. L'activité se déroulant au domicile des
                // personnes, c'est une adresse de rattachement et non un lieu
                // d'accueil : les pages publiques ne la mettent pas en avant.
                'key' => 'address',
                'value' => '3 route de Vassy',
                'group' => 'contact',
                'label' => 'Adresse postale',
                'help' => 'Rue et numéro, comme l’exige la loi dans les mentions légales.',
            ],
            [
                'key' => 'postal_code',
                'value' => '14110',
                'group' => 'contact',
                'label' => 'Code postal',
            ],
            [
                // Reprise dans les données structurées lues par les moteurs de
                // recherche : c'est elle qui rattache le service à sa commune.
                'key' => 'city',
                'value' => 'Condé-en-Normandie',
                'group' => 'contact',
                'label' => 'Commune',
            ],
            [
                'key' => 'closed_message',
                'value' => 'Vous pouvez laisser un message avec votre nom et votre numéro, ou m’envoyer un SMS. Je vous rappelle dans la journée.',
                'type' => 'text',
                'group' => 'contact',
                'label' => 'Message affiché hors des horaires d’appel',
            ],

            // -- Page d'accueil -------------------------------------------
            [
                'key' => 'home_hero_title',
                'value' => 'Le WiFi qui passe les murs en pierre, et le réseau qui relie vos bâtiments.',
                'type' => 'text',
                'group' => 'home',
                'label' => 'Titre principal de la page d’accueil',
            ],
            [
                'key' => 'home_hero_subtitle',
                'value' => 'Gîtes, entreprises, exploitations agricoles et mairies : audit, installation et configuration, de la baie de brassage au pont WiFi.',
                'type' => 'text',
                'group' => 'home',
                'label' => 'Sous-titre de la page d’accueil',
            ],
            [
                'key' => 'home_visit_area',
                'value' => 'J’interviens dans un rayon de 25 kilomètres autour de Condé-en-Normandie, déplacement compris. Au-delà, sur devis.',
                'type' => 'text',
                'group' => 'home',
                'label' => 'Zone d’intervention',
            ],
            [
                'key' => 'meta_description',
                'value' => 'WiFi pour maisons en pierre et gîtes, ponts radio entre bâtiments, Starlink, baies de brassage et configuration réseau pour électriciens, autour de Condé-en-Normandie.',
                'type' => 'text',
                'group' => 'home',
                'label' => 'Description pour les moteurs de recherche',
                'help' => 'Le texte affiché sous le titre dans les résultats de recherche. Environ 155 caractères : au-delà, la fin est coupée. Nommez le métier et la commune dès la première phrase.',
            ],
            [
                'key' => 'home_final_cta',
                'value' => 'Décrivez votre projet en quelques lignes, ou appelez-moi : je vous rappelle pour fixer l’audit.',
                'type' => 'text',
                'group' => 'home',
                'label' => 'Dernier appel à l’action',
            ],

            // -- Mentions légales -----------------------------------------
            [
                'key' => 'legal_status',
                'value' => 'Entreprise individuelle — micro-entrepreneur',
                'group' => 'legal',
                'label' => 'Forme juridique',
                'help' => 'Exemple : entreprise individuelle, association loi 1901.',
            ],
            [
                'key' => 'siret',
                // Siège de Condé-en-Normandie, ouvert le 23 mai 2026.
                'value' => '939 474 755 00021',
                'group' => 'legal',
                'label' => 'Numéro SIRET',
            ],
            [
                'key' => 'publication_director',
                'value' => 'David Grougi',
                'group' => 'legal',
                'label' => 'Directeur de la publication',
            ],
            [
                // L'article 6 de la LCEN impose de nommer l'hébergeur.
                // Hostinger ne publie pas de numéro de téléphone : le support
                // se fait par messagerie. L'adresse de son siège et son moyen
                // de contact suffisent à satisfaire l'obligation.
                'key' => 'hosting_provider',
                'value' => "Hostinger International Ltd\n61 Lordou Vironos str., 6023 Larnaca, Chypre\nhttps://www.hostinger.fr — support par messagerie",
                'type' => 'text',
                'group' => 'legal',
                'label' => 'Hébergeur du site',
                'help' => 'Nom, adresse et moyen de contact, comme l’exige la loi.',
            ],
        ];
    }

    /**
     * Horaires d'appel : exemple de permanence du lundi au vendredi.
     */
    protected function seedOpeningHours(): void
    {
        if (OpeningHour::query()->exists()) {
            return;
        }

        foreach (range(1, 7) as $weekday) {
            $closed = $weekday >= 6;

            OpeningHour::create([
                'weekday' => $weekday,
                'opens_at' => $closed ? null : '09:00',
                'closes_at' => $closed ? null : '17:00',
                'is_closed' => $closed,
                'position' => $weekday,
            ]);
        }
    }
}
