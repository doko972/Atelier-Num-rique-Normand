# Journal des versions

Le format suit [Keep a Changelog](https://keepachangelog.com/fr/1.1.0/) et le
[versionnage sémantique](https://semver.org/lang/fr/).

Les migrations destructives sont signalées explicitement.

---

## [Non publié]

### Ajouté — simulateur de devis « Estimer mon projet »

- Page `/estimer-mon-projet`, trois situations : WiFi maison ou gîte,
  liaison entre bâtiments, Starlink. Formulaire en GET, utilisable sans
  JavaScript.
- WiFi : deux scénarios côte à côte, **câblé** et **sans travaux** (mesh
  sans fil, adaptateurs sur lignes téléphoniques ou câbles TV existants).
- Le câblage est estimé selon les **obstacles**, jamais au mètre ; un accès
  difficile n'est pas chiffré en ligne (« à évaluer à l'audit »). Option
  « je perce moi-même », avec mise en garde.
- Matériel tiré du catalogue (prix public, vendeur, lien, date du prix),
  main-d'œuvre au taux horaire de la grille, forfait Starlink de la grille.
  Résultat en fourchette, avec mention « estimation indicative ».
- « Demander l'audit avec cette estimation » préremplit la demande de devis
  (besoins cochés, estimation recopiée dans le message).
- Règles réglables dans `config/site.php` (`estimator`).
- Liens depuis l'accueil, les tarifs et les pages WiFi, liaison et Starlink.

### Ajouté — catalogue du matériel conseillé (base du simulateur de devis)

- *Contenus › Matériel conseillé* : nom, famille, marque et référence, prix
  public TTC, unité, vendeur, lien d'achat, date de vérification du prix,
  proposé ou non dans le simulateur. Liens simples, sans affiliation.
- La date de vérification se met à jour seule quand le prix change.
- Alerte au tableau de bord pour tout prix non revérifié depuis 90 jours.
- Règle de dimensionnement `site.estimator.wifi_m2_per_access_point` :
  une borne WiFi pour 50 m².
- Migration `2026_11_30_000300_create_materials_table` (non destructive).

### Ajouté — contact par message (WhatsApp et SMS)

- Boutons **WhatsApp** (vert assombri, contraste supérieur à 5:1) et
  **SMS** avec un début de message prérempli, qui reprend le titre de la
  page d'offre : le visiteur décrit son besoin et joint des photos.
- Barre fixe sur téléphone : **WhatsApp · SMS · Appeler**, l'écrit avant
  l'appel. Raccourci en tête de la demande de devis.
- Nouveau paramètre `whatsapp_number` : vide, le bouton WhatsApp est masqué.
- Le site ne promet plus de décrocher : « souvent sur un chantier, je vous
  rappelle dans la journée ».
- **Le numéro de téléphone n'est plus écrit en clair** nulle part : ni dans
  le texte, ni dans les liens `tel:` / `sms:` / `wa.me`, ni dans les données
  structurées. Les boutons « M'appeler », « SMS » et « WhatsApp » le
  reconstituent au clic (`resources/js/modules/contact-links.js`) ; sans
  JavaScript, ils mènent au formulaire de contact. Les mentions légales
  l'affichent sur demande (bouton « Afficher le numéro »).

### Changé — repositionnement vers le réseau professionnel (étape 2 sur 2)

- **Anciennes pages redirigées en 301** : `/mes-services/*`,
  `/demarches-en-ligne`, `/securite-et-arnaques` → ateliers numériques des
  collectivités ; `/prendre-rendez-vous` → demande de devis ;
  `/partenariats/*` → collectivités ; `/plaquette` → accueil. Contrôleurs,
  vues, plaquette A5 et présentation imprimable retirés.
- **Tarifs** : grille professionnelle (audit 69 € / 90 €, Starlink, prises,
  baie, mesh, caméras, forfait électricien, 55 €/h, déplacement). Nouveau
  champ « prix à partir de ». Les tarifs pour particuliers sont archivés.
- **Fin des services à la personne** : éligibilité SAP, numéro de
  déclaration et règle des 70 / 30 supprimés.
- **Registre des prestations → suivi du chiffre d'affaires** : natures
  calquées sur l'offre, seuil de franchise de TVA et plafond micro-entreprise
  (`config/site.php`, `micro`), alerte à 80 %, ventilation mensuelle et
  trimestrielle exportable pour la déclaration URSSAF, rendement horaire par
  nature.
- **Recherche** : indexe les pages d'offre, n'indexe plus le catalogue pour
  particuliers ; onze groupes de synonymes métier (mesh, pont radio,
  Starlink, baie, VLAN, caméra, électricien, mairie, gîte, exploitation…).
- **Bandeau « Réglages d'affichage »** replié derrière un seul bouton.
- Pied de page, plan du site et tableau de bord mis à jour.

### Déploiement de l'étape 2

- Migration `2026_11_30_000200_switch_to_professional_pricing` :
  **destructive** pour la colonne `pricings.sap_eligible` et le paramètre
  `sap_declaration_number` ; les natures de prestation SAP du registre
  deviennent « autre ».
- `db:seed --force` (nouvelle grille, synonymes).
- Feuilles de style modifiées : téléverser `public/build`.

### Changé — repositionnement vers le réseau professionnel (étape 1 sur 2)

L'activité quitte l'aide informatique aux particuliers pour le WiFi, le
réseau et la connexion (gîtes, entreprises, exploitations, électriciens),
plus les ateliers numériques financés par les mairies. Main-d'œuvre
seule : le client achète le matériel au prix public.

- **Pages d'offre** (`lang/fr/offers.php`, une par situation) :
  `/wifi-et-reseau` et ses six sous-pages (maisons en pierre et gîtes,
  liaison entre bâtiments, WiFi extérieur, Starlink et secours, entreprises,
  exploitations agricoles), `/electriciens-et-integrateurs`,
  `/collectivites` avec `/ateliers-numeriques` et
  `/reseau-batiments-communaux`. Prix « à partir de », méthode en quatre
  étapes, questions fréquentes.
- **Demande de devis** (`/demande-de-devis`) par profil : électricien,
  prestataire informatique, entreprise, exploitation, gîte, propriétaire,
  mairie. Téléphone ou courriel au choix. Enregistrée avec les demandes de
  partenariat, renommées « Demandes de devis » dans le back-office.
- **Accueil, menu et accroche** réécrits ; menu ramené à six entrées.
- Mention de consentement élargie (version 1.1).

### Déploiement de l'étape 1

- Migration `2026_11_30_000100_allow_quote_requests_without_email`.
- `db:seed --force` : les anciens textes d'accueil, s'ils n'ont pas été
  retouchés depuis le back-office, sont remplacés par les nouveaux.
- Feuilles de style modifiées : téléverser `public/build`.

### Ajouté — distinction services à la personne / hors SAP

- **Registre des prestations réalisées** (*Au quotidien › Prestations
  réalisées*) : date, nature, client, durée, montant facturé en euros,
  numéro de facture. C'est la comptabilité séparée qu'exige la dispense
  d'exclusivité SAP.
- Quatre natures SAP, toutes **à domicile** : formation informatique,
  installation de PC, maintenance logicielle (assistance informatique) et
  assistance administrative. Hors SAP : distance, lieu partenaire, atelier
  collectif, intervention pour une structure, autre.
- **Bilan SAP** : part SAP de l'année (objectif ≥ 70 %), plafond légal du
  hors SAP (30 % du CA de l'année précédente) et marge restante, chiffres
  par trimestre et par activité pour les états d'activité nova, export CSV.
- Alerte au tableau de bord dès que le hors SAP atteint 80 % de sa limite.
- Bouton « Enregistrer une prestation » sur une demande de rendez-vous,
  qui reprend le client, la date et une nature suggérée.
- Tarifs : case « Éligible aux services à la personne ». Le crédit d'impôt
  (badge, prix après crédit, encadré explicatif) ne s'affiche sur le site
  qu'une fois le **numéro de déclaration SAP** renseigné dans les
  paramètres.
- Nouvelle permission `manage_interventions`, détenue par les
  administrateurs uniquement.

### Ajouté — recherche sur le site public

- Page `/rechercher`, bouton « Rechercher » dans l'en-tête (repris en tête
  du menu sur téléphone) et champ de recherche sur l'accueil.
- Recherche tolérante, faite pour des visiteurs qui écrivent comme ils
  parlent : accents, majuscules et pluriels ignorés, début de mot suffisant
  (« ordi »), faute de frappe d'une lettre admise, mots vides écartés
  (« comment », « mon », « aide »).
- Cherche dans les services, fiches pratiques (étapes comprises), articles,
  questions fréquentes, ateliers à venir et pages éditoriales, plus des
  raccourcis vers les pages fixes (« combien » mène aux tarifs).
- **Dictionnaire de synonymes** administrable (*Contenus › Synonymes de
  recherche*), amorcé avec une vingtaine de groupes : « mail » trouve
  « courriel », « lent » trouve « libérer de l'espace ».
- **Recherches sans réponse** relevées (*Contenus › Recherches sans
  réponse*), sans adresse IP ; une recherche contenant une adresse
  électronique ou un numéro n'est pas conservée. Purge automatique après
  un an (`model:prune`, mensuel).
- Aucun résultat : message rassurant, appel au téléphone, exemples de
  recherches et rubriques.
- Page de résultats exclue des moteurs de recherche, limitée à 30
  recherches par minute et par adresse.

### Déploiement

- Migrations `2026_11_13_000100_create_interventions_table` et
  `2026_11_13_000200_create_search_tables` (non destructives), puis
  `db:seed --force` pour la permission, le paramètre et les synonymes.
- **Feuilles de style modifiées** : reconstruire `public/build` en local
  (`npm run build`) et le téléverser.

---

## [1.0.0] — 2026-08-06

Première version. Couvre les phases 1 à 4 du cahier des charges.

### Socle

- Laravel 13, PHP 8.3, MySQL 8, Vite 8, SASS en architecture 7-1
- 33 tables, 5 rôles, 13 permissions élémentaires
- Authentification d'administration : connexion, mot de passe oublié,
  réinitialisation, vérification d'adresse, limitation des tentatives,
  révocation des sessions
- Journalisation séparée par domaine : sécurité, authentification, courriels,
  rendez-vous, ateliers, administration, RGPD

### Site public

- 17 pages, dont les 4 pages légales
- Demande de rendez-vous fonctionnelle **sans adresse électronique**
- Agenda des ateliers, inscription en ligne, liste d'attente automatique
- Formulaires de contact et de partenariat
- Centre de ressources : articles, fiches pratiques en étapes numérotées,
  version imprimable
- Plan du site XML, `robots.txt`, données structurées Schema.org
  (`ProfessionalService`, `Event`, `Article`, `FAQPage`, `BreadcrumbList`,
  `Service`, `Person`)

### Accessibilité

- Palette dont chaque couple texte/fond atteint au moins 4,5:1
- Contraste renforcé, agrandissement du texte sur 3 crans, réduction des
  animations — réglages conservés sur l'appareil
- Navigation clavier complète, liens d'évitement, fils d'Ariane
- Protection anti-spam sans captcha : champ leurre et délai minimal
- Barre d'appel fixe sur mobile

### Back-office

- Tableau de bord avec compteurs, alertes et statistiques mensuelles
- Suivi des demandes avec transitions de statut contrôlées et notes internes
- Gestion des ateliers, annulation avec information des inscrits
- Inscription manuelle pour les demandes reçues par téléphone
- 14 CRUD de contenu, corbeille et restauration
- Exports CSV protégés contre l'injection de formule
- Journal d'audit sans donnée personnelle d'usager
- Paramètres du site et horaires d'appel administrables

### Conformité

- Registre des consentements conservant le texte exact affiché
- Anonymisation plutôt que suppression, pour préserver les bilans agrégés
- Purge automatique hebdomadaire selon les durées configurées
- Écran de traitement des demandes RGPD avec délai légal et vérification
  d'identité obligatoire
- Adresses IP conservées uniquement sous forme de condensé salé

### Sécurité

- Politique de sécurité du contenu avec nonce par réponse
- En-têtes de sécurité sur toutes les réponses
- Limitation à 5 envois de formulaire par heure et par adresse IP
- Compte désactivé déconnecté immédiatement

### Qualité

- 102 tests, 265 assertions, exécutés sur MySQL
- Laravel Pint (PSR-12)
- Seeders idempotents, réexécutables après déploiement

---

## Écarts assumés par rapport au cahier des charges

| Point du codex | Choix retenu | Raison |
| --- | --- | --- |
| `app/Http/Controllers/Public/` | `Site/` | `public` est un mot réservé de PHP et ne peut pas être un segment d'espace de noms |
| `resources/lang/` | `lang/` | Emplacement standard depuis Laravel 9 |
| Laravel Breeze | Authentification écrite sur mesure | Breeze ne propose plus de variante Blade seule ; l'écrire permet des libellés français maîtrisés et une limitation des tentatives adaptée |
| Bootstrap 5.3 | CSS accessible sur mesure | Le codex laissait le choix. 41 ko de CSS au total, contre plus de 200 ko avec Bootstrap, et un contrôle total sur les contrastes et les cibles tactiles |
| PDF accessible des fiches | Version imprimable HTML | Un PDF réellement balisé demande une chaîne de production dédiée ; l'impression HTML est accessible, imprimable et toujours à jour |
| `email:rfc,dns` | `email:rfc` | La vérification DNS ajoute un appel réseau à chaque envoi et rejette des adresses valides quand la résolution échoue |

## Ce qui reste à faire

Fonctionnalités du codex non couvertes par cette version :

- **Téléversement de fichiers depuis le back-office** : la table
  `downloadable_files`, le modèle, la validation et le téléchargement public
  existent ; l'écran d'envoi reste à construire. Les images se renseignent
  aujourd'hui par leur chemin.
- **Double authentification** : les colonnes sont en place, le parcours
  d'activation reste à écrire.
- **Génération de l'archive d'export RGPD** : les données sont consultables
  au format JSON depuis le back-office ; la production d'un fichier
  téléchargeable et son expiration automatique restent à finaliser.
- **Rappels par SMS** et **agenda avec réservation directe de créneau** :
  prévus en phase 5 par le codex.
- **Audit d'accessibilité externe** : la déclaration publie honnêtement un
  audit interne partiel, comme le prévoit la réglementation.
