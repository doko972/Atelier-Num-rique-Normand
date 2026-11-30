<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Configuration métier du site
|--------------------------------------------------------------------------
|
| Ces valeurs sont des réglages techniques ou des valeurs de repli. Tout ce
| que l'administrateur doit pouvoir changer sans développeur (téléphone,
| adresse, horaires, textes d'accueil) vit dans la table `site_settings`.
|
*/

return [

    /*
    |--------------------------------------------------------------------------
    | Sécurité
    |--------------------------------------------------------------------------
    */
    'security' => [
        'csp_enabled' => (bool) env('SECURITY_CSP_ENABLED', true),
        'force_https' => (bool) env('SECURITY_FORCE_HTTPS', false),

        // Nombre d'envois autorisés par heure et par adresse IP sur les
        // formulaires publics. Volontairement bas : une personne remplit
        // rarement plus de quelques formulaires dans l'heure.
        'form_rate_limit' => (int) env('SECURITY_FORM_RATE_LIMIT', 5),

        'login' => [
            'max_attempts' => (int) env('SECURITY_LOGIN_MAX_ATTEMPTS', 5),
            'decay_minutes' => (int) env('SECURITY_LOGIN_DECAY_MINUTES', 15),
        ],

        // Délai minimal, en secondes, entre l'affichage et l'envoi d'un
        // formulaire. Un envoi instantané trahit un automate.
        'min_form_seconds' => 3,

        'uploads' => [
            'max_size_kb' => 8192,
            'allowed_mimes' => ['pdf', 'jpg', 'jpeg', 'png', 'webp', 'odt', 'docx'],
            'image_mimes' => ['jpg', 'jpeg', 'png', 'webp'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | RGPD — durées de conservation, en jours
    |--------------------------------------------------------------------------
    |
    | Les demandes closes sont anonymisées, pas supprimées : les bilans
    | agrégés attendus par les partenaires restent exacts (codex §36).
    |
    */
    'retention' => [
        'appointments' => (int) env('RGPD_RETENTION_APPOINTMENTS', 1095),
        'registrations' => (int) env('RGPD_RETENTION_REGISTRATIONS', 1095),
        'contacts' => (int) env('RGPD_RETENTION_CONTACTS', 365),
        'partnerships' => (int) env('RGPD_RETENTION_PARTNERSHIPS', 1095),
        'consent_logs' => (int) env('RGPD_RETENTION_CONSENT_LOGS', 2190),
        'audit_logs' => (int) env('RGPD_RETENTION_AUDIT_LOGS', 1095),
    ],

    'contact' => [
        'admin_email' => env('ADMIN_NOTIFICATION_EMAIL', env('MAIL_FROM_ADDRESS')),
        'rgpd_email' => env('RGPD_CONTACT_EMAIL', env('MAIL_FROM_ADDRESS')),
    ],

    /*
    |--------------------------------------------------------------------------
    | Ateliers
    |--------------------------------------------------------------------------
    */
    'workshops' => [
        // Seuil à partir duquel « Il reste N places » passe en alerte.
        'low_seats_threshold' => 3,

        // Nombre de jours avant l'atelier pour l'envoi du rappel.
        'reminder_days_before' => 2,

        // Nombre d'ateliers affichés sur la page d'accueil.
        'home_limit' => 3,
    ],

    /*
    |--------------------------------------------------------------------------
    | Mesure d'audience respectueuse de la vie privée
    |--------------------------------------------------------------------------
    */
    'analytics' => [
        'enabled' => (bool) env('ANALYTICS_ENABLED', false),
        'matomo_url' => env('ANALYTICS_MATOMO_URL'),
        'matomo_site_id' => env('ANALYTICS_MATOMO_SITE_ID'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    */
    'per_page' => [
        'public' => 12,
        'admin' => 25,
    ],

    /*
    |--------------------------------------------------------------------------
    | Seuils de la micro-entreprise (prestations de services)
    |--------------------------------------------------------------------------
    |
    | En centimes. Revalorisés régulièrement par la loi de finances : à
    | vérifier chaque mois de janvier, avec le comptable ou sur
    | entreprendre.service-public.fr. Le registre des prestations s'en sert
    | pour prévenir avant qu'un seuil soit franchi.
    |
    */
    /*
    |--------------------------------------------------------------------------
    | Simulateur de devis : règles de dimensionnement
    |--------------------------------------------------------------------------
    |
    | Règles de terrain, à ajuster avec l'expérience des chantiers. Le
    | simulateur ne donne qu'une fourchette : l'audit sur place tranche.
    |
    */
    'estimator' => [
        // Une borne WiFi intérieure couvre environ 50 m² (murs ordinaires).
        'wifi_m2_per_access_point' => 50,
        // Murs en pierre épais : la couverture d'une borne chute.
        // Proposition de départ, à valider sur les chantiers.
        'wifi_m2_per_access_point_thick_walls' => 35,

        // Temps de main-d'œuvre, en minutes.
        'access_point_minutes' => 45,     // pose et configuration d'une borne
        'mesh_node_minutes' => 30,        // mise en place d'un module sans fil
        'line_adapter_minutes' => 30,     // paire d'adaptateurs sur ligne existante
        'network_setup_minutes' => 60,    // réseau invités, nom unique, tests

        // Câblage, en heures par borne à relier. Le temps dépend des
        // obstacles, pas de la longueur : 20 m peuvent prendre une journée
        // derrière un mur de 60 cm, et 40 m une heure dans des combles
        // dégagés. Un accès difficile n'est pas chiffré en ligne.
        'cabling_hours' => [
            'easy' => [0.5, 1.5],    // combles, sous-sol ou gaines accessibles
            'medium' => [1.0, 3.0],  // passages à créer dans des cloisons
        ],

        'radio_bridge_hours' => [2.0, 4.0],
        'starlink_extra_hours' => [
            'facade' => [0.0, 1.0],
            'roof' => [1.0, 2.0],
            'mast' => [1.0, 3.0],
        ],
        'failover_hours' => [1.0, 2.0],
    ],

    'micro' => [
        // Franchise en base de TVA : au-delà, la TVA est due l'année suivante.
        'vat_threshold_cents' => (int) env('MICRO_VAT_THRESHOLD_CENTS', 3_750_000),
        // Seuil majoré : au-delà, la TVA est due dès le jour du dépassement.
        'vat_increased_threshold_cents' => (int) env('MICRO_VAT_INCREASED_THRESHOLD_CENTS', 4_125_000),
        // Plafond de chiffre d'affaires du régime micro pour les services.
        'revenue_ceiling_cents' => (int) env('MICRO_REVENUE_CEILING_CENTS', 8_360_000),
        // Part d'un seuil à partir de laquelle le registre avertit.
        'warning_percent' => 80,
    ],
];
