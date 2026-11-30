# Tarifs professionnels

Note de travail sur la grille de novembre 2026. Elle explique **pourquoi**
les prix sont ce qu'ils sont, afin qu'on ne les révise pas sans refaire le
raisonnement.

---

## 1. Le modèle : main-d'œuvre seule

Le client achète le matériel lui-même, au prix public, sur la liste exacte
remise après l'audit. Aucune marge n'est prise dessus.

- **Pourquoi** : en micro-entreprise, la revente de matériel remplirait vite
  le plafond de chiffre d'affaires, et engagerait la garantie du matériel.
- **Ce que ça impose** : le temps doit être facturé à son juste prix, et
  l'audit ne peut pas être gratuit.
- **Ce qui reste compris** : les petites fournitures (vis, chevilles,
  colliers, mastic).
- **Matériel acheté hors de la liste** : le temps perdu dessus est facturé ;
  aucune garantie sur le matériel fourni par le client.

## 2. La grille

| Prestation | Prix affiché |
|---|---|
| Audit WiFi et réseau (maison, gîte) | 69 € |
| Audit réseau professionnel, agricole ou multi-bâtiments | 90 € |
| Configuration réseau pour électricien | à partir de 110 € par baie |
| WiFi mesh ou bornes PoE (2 à 3 bornes) | à partir de 160 € |
| Installation Starlink | à partir de 180 €, hors nacelle |
| Prise RJ45 posée et testée | à partir de 75 €, dégressif |
| Montage et brassage de baie | à partir de 220 € |
| Caméra IP | à partir de 110 € par caméra |
| Intervention au temps passé | 55 € de l'heure |
| Ateliers pour les communes | sur devis |
| Déplacement | gratuit sur 25 km, puis 0,60 €/km aller-retour |

**L'audit est déduit de la facture** si l'installation est confiée dans les
trois mois. Il ne devient gratuit que pour le client qui signe, et ne fait
pas travailler pour rien face à celui qui posera lui-même.

**Pas de prix sans « à partir de »** pour les forfaits : un chantier réel
n'a jamais exactement la taille du forfait.

## 3. Ce qui a été écarté, et pourquoi

- **Débouchage de fourreau fibre** : déjà pratiqué, travail pénible et peu
  rentable. Les forces vont aux chantiers importants.
- **Téléphonie IP** : confiée à un partenaire. Le réseau qui accueille les
  postes reste dans l'offre.
- **Comparatif de prix avec les concurrents** : la publicité comparative doit
  être objective et vérifiable. Le site dit plutôt pourquoi le prix est bas :
  aucune marge sur le matériel, pas de frais de structure.

## 4. Les seuils à surveiller

Les montants sont dans `config/site.php` (`micro`), **à vérifier chaque
janvier** avec le comptable :

- **Franchise de TVA** (services) : 37 500 €, seuil majoré 41 250 €. Au-delà
  du premier, la TVA est due l'année suivante ; au-delà du second, dès le
  jour du dépassement.
- **Plafond micro-entreprise** (services) : 83 600 €.

Vivre de l'activité (environ 2 000 € nets par mois à 55 €/h) mène à peu
près au seuil de TVA. Le registre des prestations (*Au quotidien ›
Chiffre d'affaires*) prévient à 80 % de chaque seuil.

Pour les professionnels, la TVA est récupérable : la passer sera
indolore. Pour les gîtes et propriétaires, ce sera une hausse de 20 %.

## 5. Où se modifient ces tarifs

Comme avant : **depuis le back-office** (*Contenus › Tarifs*) pour un
ajustement, qui survit aux déploiements ; **dans
`database/seeders/ServiceSeeder.php`** quand la grille change durablement.
Les prix cités dans les pages d'offre sont, eux, dans `lang/fr/offers.php` :
les tenir alignés sur la grille.
