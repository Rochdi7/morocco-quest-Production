# 21 — Notes techniques internes (ne pas transmettre à Mounir)

**Date :** 25 novembre 2026
**Accompagne :** `21-rapport-client-mounir.docx` / `.pdf`

## 1. Données d'exemple dans la base du dépôt

La base locale (`database/database.sqlite`) et les seeders (`database/seeders/TourSeeder.php`, `ActivitySeeder.php`, `TripSeeder.php`) contiennent 6 produits d'exemple qui n'existent pas sur le site en ligne. Chaque URL ci-dessous renvoie 404 en production (vérifié le 25/11/2026).

| Type | Slug | URL testée |
|---|---|---|
| Tour | `marrakech-desert-tour` | /tours/marrakech-desert-tour → 404 |
| Tour | `fez-cultural-tour` | /tours/fez-cultural-tour → 404 |
| Activity | `surfing-in-taghazout` | /activities/surfing-in-taghazout → 404 |
| Activity | `hiking-in-the-atlas-mountains` | /activities/hiking-in-the-atlas-mountains → 404 |
| Trip | `moroccan-imperial-cities-tour` | /trips/moroccan-imperial-cities-tour → 404 |
| Trip | `essaouira-coastal-getaway` | /trips/essaouira-coastal-getaway → 404 |

**Recommandation :**
- Supprimer ces données d'exemple des seeders, ou les isoler dans un seeder de démo qui n'est pas appelé par `DatabaseSeeder`. Elles ne doivent pas pouvoir atterrir en production via un `db:seed`.
- Le modèle et la table `trips` n'ont aucun contenu en production et aucune route publique. Décider s'ils doivent être supprimés.

Conséquence pour l'inventaire : la base du dépôt n'est pas une source fiable du catalogue. Le catalogue réel (31 produits, confirmé par Mounir dans l'admin) a été pris du sitemap en ligne, qui est généré depuis la base de production, puis croisé avec les pages de liste en ligne et les docs du dépôt.

## 2. URLs avec espaces dans le sitemap

`SitemapController` génère les pages de type de circuit à partir du libellé brut :

- `/tours/type/Art%20Tours`
- `/tours/type/Classical%20Tours`
- `/tours/type/Garden%20Tours`

**À faire :**
1. Générer ces pages à partir d'un slug (`/tours/type/art-tours`, `/tours/type/classical-tours`, `/tours/type/garden-tours`).
2. Mettre une redirection 301 depuis les anciennes URLs.
3. Mettre à jour les liens internes et le sitemap.

C'est la recommandation n° 10 du rapport client.

## 3. Mauvais classement de deux produits

Ces deux produits sont reclassés en « Day trip » dans `20-our-tours-inventory.csv`. La colonne `site_category` garde la catégorie actuelle du site :

- **MQ24** *A Day in the High Atlas* : catégorie du site **Local Experiences**.
- **MQ26** *Château Roslane* : catégorie du site **Food & Culinary Tours**.

Correction à faire dans l'admin : les passer en « Day Trips » (recommandation n° 9).

## 4. Chiffres de qualité des pages : correction

- Pendant l'étape 3, j'avais annoncé 35/43 pages avec avis et 32/43 avec réservation instantanée. Ces chiffres comptaient deux fois la page TourRadar t/264414, utilisée pour MQ01 et MQ03.
- Le rapport utilise les chiffres sur **42 pages uniques** : avis 34/42, réservation instantanée 31/42, annulation 31/42, FAQ 14/42.
- Source : `evidence/phase4-tours/tour-page-metrics-2026-11-25.csv`.

## 5. Vérification des liens (25/11/2026)

- 381 liens cliquables au total, soit 117 URLs uniques. Aucune URL mal formée.
- Toutes les URLs proviennent mot pour mot de `20-our-tours-inventory.csv`, `02-top-10-competitor-analysis.md` ou des deux benchmarks de prix de `docs/reports/`.

| Statut HTTP | Nombre | Signification |
|---|---|---|
| 200 | 99 | OK |
| 429 | 16 | Expedia / Travelocity bloquent les robots. Les pages s'ouvrent normalement dans un navigateur. Ce ne sont pas des liens cassés. |
| 202 | 1 | daytrip.com (page de vérification anti-robot) |
| Timeout | 1 | `https://www.moroccoroyale.com/private-tours/grand-morocco-10day`. Le site ne répondait pas au moment du test, alors qu'il répondait le 24/11. À revérifier avant l'envoi. |

## 6. Fabrication du document

- Le `.docx` a été généré avec docx-js, puis ouvert dans Microsoft Word 16 (automatisation COM) pour mettre à jour le sommaire et exporter le PDF.
- Word enregistre les styles de titre sous leurs noms français (`Titre1`, `Titre2`).
- La page de couverture n'a ni en-tête ni pied de page, pour ne pas doubler le logo. Toutes les autres pages ont le logo à gauche et le titre à droite.
- Les scripts de génération sont dans le scratchpad de la session (`scratchpad/rep/`), qui est temporaire. Ils peuvent être copiés dans `scripts/` si le rapport doit être régénéré.
