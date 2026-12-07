<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Pages d'offre : WiFi et réseau, électriciens, collectivités
|--------------------------------------------------------------------------
|
| Une page par situation, telle que le client la décrit (« mon gîte n'a pas
| de réseau »), plutôt que par technologie (« pont point à point »). C'est
| aussi ce qui fait trouver chaque page sur une recherche locale précise.
|
| Les prix sont des « à partir de » : un client qui ne voit aucun prix
| craint la facture et n'appelle pas.
|
*/

return [

    // -- Blocs communs à toutes les pages d'offre ------------------------------
    'common' => [
        'includes_title' => 'Ce que je fais',
        'situations_title' => 'Vous vous reconnaissez ?',
        'prices_title' => 'Tarifs',
        'prices_note' => 'Main-d’œuvre uniquement : le matériel est acheté par vous, au prix public. Déplacement compris dans un rayon de 25 km autour de Condé-en-Normandie. Prix nets, TVA non applicable (article 293 B du CGI).',
        'faq_title' => 'Questions fréquentes',
        'children_title' => 'Selon votre situation',
        'cta_title' => 'Parlons de votre projet',
        'cta_text' => 'Décrivez votre situation en quelques lignes : je vous rappelle pour fixer l’audit.',
        'cta_quote' => 'Demander un devis',
        'learn_more' => 'Voir le détail',

        'method_title' => 'Comment je travaille',
        'method' => [
            'audit' => [
                'title' => 'L’audit sur place',
                'text' => 'Je mesure la couverture et les débits, je repère l’épaisseur des murs, les fourreaux et les points d’accès possibles.',
            ],
            'list' => [
                'title' => 'La liste de matériel',
                'text' => 'Vous recevez la liste exacte du matériel à acheter, au prix public, et le devis de pose. Je ne prends aucune marge sur le matériel.',
            ],
            'install' => [
                'title' => 'L’installation',
                'text' => 'Pose, câblage propre, configuration et tests, pièce par pièce. Les petites fournitures (vis, chevilles, colliers, mastic) sont comprises.',
            ],
            'file' => [
                'title' => 'Le dossier de réseau',
                'text' => 'Vous gardez un schéma, le plan d’adressage, les accès et le repérage des prises : n’importe quel technicien pourra reprendre après moi.',
            ],
        ],

        'audit_deduction' => 'L’audit est intégralement déduit de la facture si vous me confiez l’installation dans les trois mois.',
    ],

    'pages' => [

        // =====================================================================
        // WiFi et réseau
        // =====================================================================
        'wifi' => [
            'title' => 'Réseaux, WiFi et connectivité',
            'meta_title' => 'WiFi et réseau en Suisse Normande — maisons en pierre, gîtes, entreprises',
            'meta_description' => 'Audit WiFi, mesh, ponts radio entre bâtiments, Starlink, baies de brassage autour de Condé-en-Normandie. Main-d’œuvre seule, matériel au prix public.',
            // Plusieurs paragraphes : chacun devient un <p>.
            'lead' => [
                'Technicien informatique de proximité, j’accompagne les entreprises, les artisans, les collectivités et les particuliers dans l’installation, la configuration et la sécurisation de leurs infrastructures réseau.',
                'J’interviens également en complément des électriciens et des installateurs pour assurer la mise en service de leurs équipements informatiques.',
            ],
            // Le WiFi extérieur n'a plus sa carte : la page « Dépendances et
            // WiFi extérieur » (liaison entre bâtiments) y renvoie.
            'children' => ['wifi_business', 'electricians', 'wifi_farm', 'wifi_stone', 'wifi_link', 'wifi_starlink'],
        ],

        'wifi_stone' => [
            'parent' => 'wifi',
            'title' => 'Maisons en pierre, gîtes et chambres d’hôtes',
            'card_title' => 'Gîtes et maisons en pierre',
            'card' => 'Une couverture WiFi adaptée aux bâtiments anciens.',
            'meta_title' => 'WiFi maison en pierre, gîte et chambre d’hôtes — Suisse Normande',
            'meta_description' => 'Le WiFi ne passe pas les murs en pierre ? Audit de couverture, WiFi mesh filaire, bornes PoE et réseau invités sécurisé pour gîtes, autour de Condé-en-Normandie.',
            'lead' => 'Dans une longère ou une maison en pierre, la box seule ne suffit jamais : le signal s’arrête au premier mur porteur. La solution n’est pas un répéteur de plus, c’est un réseau pensé pour le bâtiment.',
            'situations' => [
                'Le WiFi est bon dans le salon, absent à l’étage ou dans la chambre du fond.',
                'Vos vacanciers se plaignent de la connexion dans les avis.',
                'Vous avez empilé des répéteurs, et ça décroche quand même.',
                'Vos locataires utilisent le même réseau que vous et vos appareils.',
            ],
            'includes' => [
                'Audit de couverture et de débit sur place : zones mortes, épaisseur des murs, interférences.',
                'WiFi mesh relié par câble, ou bornes alimentées par le câble réseau (PoE) : le même débit dans toute la maison, aux étages et dehors.',
                'Un seul nom de réseau : vos appareils passent d’une borne à l’autre sans couper.',
                'Réseau invités étanche, avec page d’accueil si vous le souhaitez : vos vacanciers n’accèdent jamais à vos appareils.',
            ],
            'prices' => [
                ['label' => 'Audit WiFi et réseau', 'amount' => '69 €', 'note' => 'Déduit de la facture si vous me confiez l’installation.'],
                ['label' => 'WiFi mesh ou bornes PoE (2 à 3 bornes, réseau invités)', 'amount' => 'à partir de 160 €', 'note' => 'Hors tirage de câbles longs.'],
            ],
            'faq' => [
                ['q' => 'Un répéteur WiFi ne suffirait pas ?', 'a' => 'Un répéteur divise le débit par deux à chaque saut, et il doit lui-même recevoir un bon signal, ce qu’un mur en pierre empêche. Relier les bornes par un câble supprime les deux problèmes.'],
                ['q' => 'Faut-il refaire des saignées dans les murs ?', 'a' => 'Rarement. Les câbles passent par les combles, les planchers, les gaines existantes ou en goulotte discrète. L’audit sert justement à trouver le chemin le plus simple.'],
                ['q' => 'Pourquoi un réseau séparé pour les vacanciers ?', 'a' => 'Pour qu’ils ne voient ni vos ordinateurs ni vos caméras, et que vous ne soyez pas mis en cause pour ce qu’ils font sur internet.'],
            ],
        ],

        'wifi_link' => [
            'parent' => 'wifi',
            'title' => 'Relier les dépendances, ateliers et gîtes',
            'card_title' => 'Dépendances et WiFi extérieur',
            'card' => 'Relier vos bâtiments, ateliers et espaces extérieurs.',
            'meta_title' => 'Pont WiFi et liaison réseau entre bâtiments — Calvados, Orne',
            'meta_description' => 'Amener internet dans une dépendance, un atelier ou un gîte : pont radio point à point ou câble extérieur, installé et configuré autour de Condé-en-Normandie.',
            'lead' => 'Le bureau dans l’ancienne étable, le gîte au fond du terrain, l’atelier de l’autre côté de la cour : pas besoin d’un second abonnement, le réseau de la maison peut y aller.',
            'situations' => [
                'Votre dépendance ou votre gîte est à 20, 50 ou 300 mètres de la box.',
                'Le WiFi y arrive faiblement, ou pas du tout.',
                'Vous envisagez de prendre un deuxième abonnement internet.',
            ],
            'includes' => [
                'Pont radio point à point : deux antennes qui se voient, une liaison stable sur plusieurs centaines de mètres, sans travaux.',
                'Ou câble extérieur, dans un fourreau existant ou une tranchée préparée par vos soins.',
                'Raccordement au réseau de la maison et diffusion WiFi dans le bâtiment relié.',
                'Mesure du débit de bout en bout, avant et après.',
            ],
            'links' => [
                ['label' => 'Le WiFi extérieur : terrasse, piscine, cour', 'route' => 'offers.wifi.outdoor'],
            ],
            'prices' => [
                ['label' => 'Audit réseau multi-bâtiments', 'amount' => '90 €', 'note' => 'Déduit de la facture si vous me confiez l’installation.'],
                ['label' => 'Liaison entre bâtiments', 'amount' => 'sur devis', 'note' => 'Selon la distance, la visibilité entre les bâtiments et la hauteur de pose.'],
            ],
            'faq' => [
                ['q' => 'Un pont radio, c’est fiable ?', 'a' => 'Oui, à condition que les deux antennes se voient. Une haie ou un arbre en feuilles peut suffire à gêner : l’audit vérifie la visibilité avant tout achat.'],
                ['q' => 'Creusez-vous la tranchée ?', 'a' => 'Non. Je tire le câble dans un fourreau existant ou dans une tranchée réalisée par vos soins ou par un terrassier. Avant de creuser, une déclaration de travaux près des réseaux enterrés est obligatoire.'],
            ],
        ],

        'wifi_outdoor' => [
            'parent' => 'wifi',
            'title' => 'WiFi extérieur',
            'card' => 'Terrasse, piscine, camping, cour de ferme : le WiFi dehors aussi.',
            'meta_title' => 'WiFi extérieur pour gîte, camping et cour de ferme — Suisse Normande',
            'meta_description' => 'Bornes WiFi extérieures étanches pour terrasse, piscine, emplacements de camping ou cour de ferme, installées autour de Condé-en-Normandie.',
            'lead' => 'Dehors, une borne d’intérieur derrière une fenêtre ne porte pas loin. Des bornes extérieures, étanches et bien placées, couvrent la terrasse, les emplacements ou la cour.',
            'situations' => [
                'Vos vacanciers veulent du WiFi au bord de la piscine ou sur la terrasse.',
                'Vos emplacements de camping ou vos chalets sont mal desservis.',
                'Vous avez besoin du réseau dans la cour, pour une caméra ou un portail.',
            ],
            'includes' => [
                'Choix des emplacements à partir de l’audit : hauteur, orientation, obstacles.',
                'Pose de bornes extérieures étanches, alimentées par le câble réseau.',
                'Raccordement au réseau existant, avec le même nom de réseau que l’intérieur.',
                'Réseau invités séparé, si l’accès est destiné à vos clients.',
            ],
            'prices' => [
                ['label' => 'Audit WiFi et réseau', 'amount' => '69 €', 'note' => 'Déduit de la facture si vous me confiez l’installation.'],
                ['label' => 'Bornes extérieures', 'amount' => 'sur devis', 'note' => 'Selon le nombre de bornes et la longueur de câble.'],
            ],
        ],

        'wifi_starlink' => [
            'parent' => 'wifi',
            'title' => 'Starlink et secours internet',
            'card_title' => 'Starlink et secours Internet',
            'card' => 'Des solutions pour rester connecté.',
            'meta_title' => 'Installation Starlink et secours internet 4G/5G — Suisse Normande',
            'meta_description' => 'Pose d’antenne Starlink sur toit, pignon ou mât, intégration au réseau existant, bascule automatique 4G/5G en cas de panne. Autour de Condé-en-Normandie.',
            'lead' => 'Pour les hameaux que la fibre n’atteint pas encore, et pour les professionnels qui ne peuvent pas se permettre une coupure : terminal de paiement, logiciel métier, robot de traite.',
            'situations' => [
                'Votre ligne est trop lente, et la fibre n’est pas annoncée.',
                'Une coupure de quelques heures vous fait perdre des ventes ou bloque votre activité.',
                'Vous avez reçu une antenne Starlink, et vous ne voulez pas monter sur le toit.',
            ],
            'includes' => [
                'Fixation de l’antenne sur toiture, pignon ou mât déporté, orientée sans obstacle.',
                'Passage propre du câble jusqu’à l’intérieur.',
                'Raccordement à votre propre routeur ou à vos bornes (mode « bypass ») pour diffuser le signal dans tout le bâtiment.',
                'Secours automatique : si la fibre ou l’ADSL tombe, la connexion bascule sur Starlink ou sur la 4G/5G, sans intervention.',
            ],
            'prices' => [
                ['label' => 'Installation Starlink standard', 'amount' => 'à partir de 180 €', 'note' => 'Selon la hauteur et l’accès. Hors location de nacelle si nécessaire.'],
                ['label' => 'Secours internet automatique', 'amount' => 'sur devis', 'note' => 'Selon le routeur et la solution de secours choisie.'],
            ],
        ],

        'wifi_business' => [
            'parent' => 'wifi',
            'title' => 'Entreprises, commerces et artisans',
            'card' => 'Baies, réseaux professionnels et accès sécurisés.',
            'meta_title' => 'Baie de brassage, prises RJ45 et réseau d’entreprise — Condé-en-Normandie',
            'meta_description' => 'Installation et remise au propre de baies de brassage, prises RJ45 Cat 6, réseaux séparés (VLAN), pare-feu et VPN pour TPE, commerces et artisans.',
            'lead' => 'Un interlocuteur unique pour le câblage et la configuration : la baie remise au propre, chaque prise repérée, le réseau de la caisse séparé de celui des clients.',
            'situations' => [
                'Votre baie est un nid de câbles que personne n’ose toucher.',
                'Il manque des prises réseau dans un bureau ou un atelier.',
                'Votre terminal de paiement partage le réseau du WiFi clients.',
                'Vous voulez accéder à vos fichiers depuis chez vous, en sécurité.',
            ],
            'includes' => [
                'Installation ou remise au propre de baie : fixation, panneau de brassage, switch, cordons courts, étiquetage de chaque port.',
                'Création de prises RJ45 Cat 6 / 6A : passage de câble propre (goulotte, combles, faux plafond), sertissage, test de chaque prise.',
                'Réseaux séparés (VLAN) : bureaux, caisse, caméras, invités.',
                'Pare-feu et accès à distance sécurisé (VPN).',
            ],
            'prices' => [
                ['label' => 'Audit réseau professionnel', 'amount' => '90 €', 'note' => 'Déduit de la facture si vous me confiez l’installation.'],
                ['label' => 'Prise RJ45 posée et testée', 'amount' => 'à partir de 75 €', 'note' => 'Par prise, dégressif à partir de plusieurs prises.'],
                ['label' => 'Montage et brassage de baie', 'amount' => 'à partir de 220 €', 'note' => 'Coffret mural, panneau de brassage et switch.'],
            ],
            'faq' => [
                ['q' => 'Et la téléphonie, avec la fin du réseau cuivre ?', 'a' => 'Je travaille avec un partenaire spécialisé en téléphonie IP. Je prépare le réseau qui accueillera les postes, il s’occupe de la ligne et du standard.'],
            ],
        ],

        'wifi_farm' => [
            'parent' => 'wifi',
            'title' => 'Exploitations agricoles et vidéosurveillance',
            'card_title' => 'Exploitations agricoles',
            'card' => 'Connectivité des bâtiments et réseaux extérieurs.',
            'meta_title' => 'Réseau et caméras IP pour exploitations agricoles — Calvados, Orne',
            'meta_description' => 'Liaison réseau des stabulations et bâtiments d’élevage, robots de traite, caméras IP PoE avec accès smartphone sans abonnement, autour de Condé-en-Normandie.',
            'lead' => 'Robot de traite, automates, capteurs, surveillance des vêlages : les bâtiments agricoles ont besoin d’un réseau robuste, qui supporte la poussière, l’humidité et la distance.',
            'situations' => [
                'Le robot ou les automates de la stabulation perdent la connexion.',
                'Vous voulez surveiller un vêlage depuis la maison.',
                'Vous voulez garder un œil sur le matériel et la cour, sans abonnement mensuel.',
            ],
            'includes' => [
                'Liaison réseau des bâtiments d’élevage : câble, pont radio ou fibre selon les distances.',
                'Raccordement du robot de traite, des automates, des capteurs et du bureau.',
                'Caméras IP alimentées par le câble réseau, intérieures ou extérieures, avec enregistreur.',
                'Accès sécurisé depuis votre smartphone, sans abonnement.',
            ],
            'prices' => [
                ['label' => 'Audit réseau multi-bâtiments', 'amount' => '90 €', 'note' => 'Déduit de la facture si vous me confiez l’installation.'],
                ['label' => 'Caméra IP posée et réglée', 'amount' => 'à partir de 110 €', 'note' => 'Par caméra, réglage de l’enregistreur et de l’application compris.'],
            ],
            'faq' => [
                ['q' => 'Puis-je filmer ce que je veux ?', 'a' => 'Chez vous, oui, mais pas la voie publique ni la propriété du voisin. Si des salariés travaillent dans le champ des caméras, ils doivent en être informés. Je vous indique les règles au moment de choisir les emplacements.'],
            ],
        ],

        // =====================================================================
        // Électriciens et intégrateurs
        // =====================================================================
        'electricians' => [
            'title' => 'Électriciens et intégrateurs : vous posez, je configure',
            'card_title' => 'Électriciens et intégrateurs',
            'card' => 'Configuration et mise en service de vos installations.',
            'meta_title' => 'Configuration réseau pour électriciens — sous-traitance, Suisse Normande',
            'meta_description' => 'Vous posez la baie et le switch administrable, je configure le routeur, les VLAN et les bornes WiFi, et je remets un dossier de réseau à votre client. Forfait dès 110 €.',
            'lead' => 'Vous savez poser une baie et tirer les câbles. La configuration du switch administrable, des réseaux séparés et des bornes WiFi, c’est mon métier. Votre client reçoit une installation qui fonctionne, et un dossier qui le prouve.',
            'situations' => [
                'Votre client veut un réseau invités, des caméras, un WiFi qui couvre tout : le câblage est fait, il reste la configuration.',
                'Vous avez posé un switch administrable que personne ne paramètre.',
                'Votre prestataire informatique habituel ne se déplace pas pour une seule baie.',
                'Vous préférez ne pas engager votre responsabilité sur la partie informatique.',
            ],
            'includes' => [
                'Configuration du routeur, du switch administrable et des réseaux séparés (VLAN) : bureaux, caméras, invités, domotique.',
                'Configuration des bornes WiFi et de leur contrôleur, réseau invités sécurisé.',
                'Tests de chaque port et de la couverture, en votre présence ou après votre passage.',
                'Dossier de réseau remis à votre client : schéma, plan d’adressage, accès, repérage des ports.',
                'Une partie de la configuration peut se faire à distance, pendant que vous êtes sur place.',
            ],
            'prices' => [
                ['label' => 'Configuration réseau d’une baie', 'amount' => 'à partir de 110 €', 'note' => 'Routeur, switch administrable, réseaux séparés et bornes, dossier de réseau compris.'],
                ['label' => 'Intervention au temps passé', 'amount' => '55 € de l’heure', 'note' => 'Pour les installations plus importantes.'],
            ],
            'faq' => [
                ['q' => 'Qui facture le client ?', 'a' => 'Comme vous le préférez. Soit je vous facture en sous-traitance et vous intégrez la prestation à votre devis, soit je facture directement votre client. Dans les deux cas, un bon de commande précise qui fait quoi.'],
                ['q' => 'Qui choisit le matériel ?', 'a' => 'Je vous indique les références compatibles avant la commande : routeur, switch, bornes. Vous les fournissez avec votre installation, je ne prends aucune marge dessus.'],
                ['q' => 'Et pour un marché public ?', 'a' => 'Je peux intervenir comme sous-traitant déclaré sur un marché de mairie. Prévoyez-le au moment de la réponse.'],
            ],
            'show_method' => false,
        ],

        // =====================================================================
        // Collectivités
        // =====================================================================
        'collectivites' => [
            'title' => 'Collectivités',
            'meta_title' => 'Ateliers numériques et réseau des bâtiments communaux — Suisse Normande',
            'meta_description' => 'Pour les mairies autour de Condé-en-Normandie : ateliers numériques collectifs pour les habitants, WiFi et réseau de la mairie, de l’école et de la salle des fêtes.',
            'lead' => 'Deux façons d’aider votre commune : former vos habitants en petits groupes, et équiper vos bâtiments d’un réseau qui fonctionne.',
            'children' => ['collectivites_workshops', 'collectivites_network'],
            'show_method' => false,
        ],

        'collectivites_workshops' => [
            'parent' => 'collectivites',
            'title' => 'Ateliers numériques pour vos habitants',
            'card' => 'Des ateliers en petits groupes, dans vos locaux, sur les thèmes qui posent problème.',
            'meta_title' => 'Ateliers numériques pour les communes — Condé-en-Normandie et alentour',
            'meta_description' => 'Ateliers numériques collectifs organisés pour les mairies : smartphone, démarches en ligne, arnaques, intelligence artificielle. Dans vos locaux, en petits groupes.',
            'lead' => 'Vos habitants viennent en mairie pour une démarche en ligne qu’ils n’arrivent pas à faire seuls. Des ateliers en petits groupes, dans une salle de la commune, leur donnent les bases pour se débrouiller.',
            'includes' => [
                'Ateliers de deux heures, de six à dix personnes, dans une salle communale.',
                'Un thème par séance : prise en main du smartphone, démarches en ligne, courriel, arnaques, intelligence artificielle.',
                'Une fiche écrite par participant, à garder chez soi.',
                'Inscriptions en ligne ou par téléphone, gérées de mon côté : vous n’avez qu’à annoncer les dates.',
                'Le matériel peut être fourni pour les participants qui n’en ont pas.',
            ],
            'prices' => [
                ['label' => 'Atelier ou cycle d’ateliers', 'amount' => 'sur devis', 'note' => 'Selon le nombre de séances. La commune finance les ateliers et décide de leur gratuité pour les habitants.'],
            ],
            'show_method' => false,
            'links' => [
                ['label' => 'Voir l’agenda des ateliers', 'route' => 'workshops.index'],
                ['label' => 'Les fiches pratiques remises aux participants', 'route' => 'resources.index'],
            ],
        ],

        'collectivites_network' => [
            'parent' => 'collectivites',
            'title' => 'Réseau des bâtiments communaux',
            'card' => 'WiFi et réseau de la mairie, de l’école et de la salle des fêtes.',
            'meta_title' => 'WiFi et réseau des bâtiments communaux — mairie, école, salle des fêtes',
            'meta_description' => 'WiFi de la salle des fêtes, réseau de la mairie et de l’école, réseau invités pour les associations : audit, installation et configuration autour de Condé-en-Normandie.',
            'lead' => 'Le WiFi de la salle des fêtes qui ne fonctionne jamais le jour de la location, le réseau de l’école installé par étapes, la baie de la mairie que personne n’a documentée : je remets de l’ordre.',
            'situations' => [
                'La salle des fêtes est louée, mais le WiFi ne couvre pas toute la salle.',
                'Le réseau de l’école ou de la mairie s’est construit au fil des années, sans plan.',
                'Les associations utilisent le même réseau que le secrétariat de mairie.',
            ],
            'includes' => [
                'Audit des bâtiments : couverture, câblage, baies existantes.',
                'WiFi de la salle des fêtes, avec réseau invités séparé pour les locataires et les associations.',
                'Remise au propre des baies, réseaux séparés entre secrétariat, école et public.',
                'Dossier de réseau remis à la commune : la prochaine intervention, par moi ou un autre, part d’une base claire.',
            ],
            'prices' => [
                ['label' => 'Audit des bâtiments', 'amount' => '90 €', 'note' => 'Déduit de la facture si vous me confiez l’installation.'],
                ['label' => 'Installation', 'amount' => 'sur devis', 'note' => 'Devis détaillé, compatible avec un bon de commande ou un marché public.'],
            ],
        ],
    ],

];
