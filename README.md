# Erasmus Project Universal — V1

Thème bloc WordPress réutilisable et extension compagnon pour un réseau Multisite de projets Erasmus+. Le thème ne dépend pas de l’extension pour le rendu de base ; les données métier, réglages locaux et intégrations sont portés par **Erasmus Project Core**.

## Architecture

```text
wp-content/
├── themes/erasmus-project-universal/
│   ├── assets/css/theme.css
│   ├── functions.php
│   ├── patterns/                 # Accueil et état vide de démonstration
│   ├── parts/                    # En-tête et point d’insertion du footer
│   ├── templates/                # Accueil, pages, articles, archives, recherche, 404, CPT
│   ├── theme.json
│   └── style.css
└── plugins/erasmus-project-core/
    ├── assets/admin-media.js
    ├── assets/wizard.js
    ├── assets/flags/4x3/           # Drapeaux SVG locaux flag-icons
    ├── acf-json/                 # Groupes ACF versionnés et partagés par le plugin
    ├── includes/
    │   ├── acf-fields.php        # Chargement JSON ACF et réglages Polylang
    │   ├── post-types.php        # Projet, partenaire, livrable et secours sans ACF
    │   ├── presentation.php      # Footer, profils SEOPress, Polylang, couleurs
    │   ├── flags.php             # Choix/rendu local des drapeaux partenaires
    │   ├── settings.php          # Réglages site et réglages réseau distincts
    │   ├── translators.php       # Comptes traducteurs limités à une langue
    │   └── wizard.php            # Assistant réseau de création de sous-sites
    └── erasmus-project-core.php
```

Le thème utilise des blocs WordPress natifs, `theme.json` v2 et des variables CSS sémantiques. Les six couleurs sont enregistrées dans `epc_settings` (option du site), donc isolées entre sous-sites. Les réglages de portail/réseau sont conservés séparément dans `epc_network_settings` (option réseau). Aucun domaine ni ID de portail n’est présumé.

## Prérequis

- WordPress 6.5+ et PHP 7.4+.
- Multisite si les réglages partagés de portail et sous-sites sont nécessaires.
- ACF Pro est facultatif. Ses groupes sont versionnés en Local JSON dans l’extension ; en son absence, des metaboxes WordPress permettent de modifier les champs structurés.
- Polylang est facultatif ; les trois types de contenu sont ajoutés à sa liste de contenus traduisibles quand il est actif, et le sélecteur de langue est masqué s’il est absent.
- Essential Blocks Pro, SEOPress, CookieAdmin Pro, ShortPixel, WP 301 Redirects et User Switching restent des extensions indépendantes : le thème ne réimplémente pas leurs fonctions.

## Installation Multisite

1. Dans o2switch, faire pointer `erasmus-project.eu` et le joker `*.erasmus-project.eu` vers le compte/hébergement qui servira le Multisite. Configurer la racine de domaine du cPanel sur l’installation WordPress du portail. Vérifier l’émission et le renouvellement TLS pour le domaine racine **et** les sous-domaines avant mise en production ; les modalités DNS/AutoSSL dépendent de la configuration du compte.
2. Créer une seule installation WordPress à la racine du portail `erasmus-project.eu`, puis activer le Multisite en mode sous-domaines pendant le processus officiel d’installation WordPress. Configurer les paramètres réseau recommandés par l’installateur. Les sous-domaines doivent résoudre vers cette installation ; ce ne sont pas des installations WordPress séparées.
3. Sauvegarder cette installation et vérifier le domaine, HTTPS, les permaliens et l’administration réseau avant d’ajouter des projets. Ne pas installer ni modifier ici un autre WordPress autonome.
4. Copier `wp-content/themes/erasmus-project-universal` et `wp-content/plugins/erasmus-project-core` dans les répertoires correspondants de **cette** installation Multisite.
5. Dans **Administration du réseau → Extensions**, activer *Erasmus Project Core* pour le réseau. L’activation réseau couvre les sous-sites existants et futurs ; une activation locale reste possible si le réseau choisit de ne pas l’activer globalement.
6. Dans **Administration du réseau → Thèmes**, rendre *Erasmus Project Universal* disponible, puis l’activer sur le portail et sur chaque sous-site de projet souhaité.
7. Pour utiliser l’assistant de création, activer également Polylang au niveau du réseau. Les langues et la langue par défaut restent configurées individuellement sur chaque sous-site.
8. Enregistrer une fois **Réglages → Permaliens** sur le portail et chaque sous-site pour actualiser les routes des types de contenu.
9. Dans **Administration du réseau → Réglages → Erasmus Project**, saisir l’ID du site portail (obtenu dans l’administration Multisite, jamais supposé par le code) ainsi que les URL centrales des pages juridiques et, si souhaité, le logo officiel de cofinancement.
10. Créer sur le portail les pages juridiques correspondantes. Vérifier que leurs textes couvrent explicitement les sous-sites concernés sur `*.erasmus-project.eu` et les traitements propres à chaque projet. Une page centrale ne dispense pas de fournir les informations RGPD spécifiques nécessaires.
11. Sur chaque site, ouvrir **Réglages → Erasmus Project** pour renseigner identité, dates, numéro de convention, logo, disclaimer validé, navigation facultative, profils sociaux (activation d’affichage) et palette. Les URL juridiques locales, si remplies, remplacent celles du réseau/portail.
12. Dans **Apparence → Éditeur**, affecter une navigation primaire et, facultativement, une navigation de footer. Configurer la page d’accueil comme page statique dans **Réglages → Lecture** si nécessaire. Remplacer le contenu `DEMO` par les textes approuvés et leurs traductions.

Le numéro de site portail et les URL sont configurables : le code ne présume aucun domaine ni chemin. Le réglage réseau central prévaut ; à défaut, le plugin lit les valeurs locales du portail configuré.

### Activation, rôles et données

L’extension n’installe ni ne modifie de tables SQL et n’insère aucune donnée initiale. Les projets, partenaires et livrables sont des types de contenu WordPress enregistrés à chaque chargement du site ; leurs publications, options et profils SEOPress sont stockés dans les tables propres à ce sous-site. Une activation réseau les rend disponibles dans les sites du réseau, sans fusionner leurs contenus ou réglages. Il n’y a pas d’opération de création automatique de pages ou de livrables.

Les réglages locaux requièrent `manage_options` et sont modifiables par les administrateurs du sous-site. Les réglages centraux et l’assistant requièrent `manage_network_options`. Le rôle `Project translator` est ajouté au site du projet seulement ; il peut éditer et publier les contenus de sa langue assignée, sans pouvoir modifier les contenus source ou d’autres langues. Vérifier les rôles réels du réseau et des extensions de rôles avant d’ouvrir l’accès aux équipes projet.

### Assistant réseau de création de projet

L’assistant se trouve dans **Administration du réseau → Sites → Create project site**. Il crée un sous-site à partir du domaine réseau courant, sans domaine d’hébergement codé en dur. Il nécessite le mode Multisite en sous-domaines, *Erasmus Project Core* actif au niveau du réseau et le thème installé/rendu disponible dans l’administration du réseau.

1. Saisir les informations initiales du projet en anglais et le slug du sous-domaine.
2. Saisir manuellement les partenaires (l’API partenaires n’est pas encore intégrée). Chaque partenaire doit avoir une adresse email unique ; ses champs sont enregistrés dans le CPT `partner`.
3. Configurer Polylang sur le sous-site créé et définir l’anglais comme langue par défaut. Revenir à l’assistant : il lit les langues et libellés Polylang du sous-site, puis permet de sélectionner les langues du projet.
4. Assigner exactement une langue non-source à chaque partenaire. Les utilisateurs réseau existants sont réutilisés ; les autres sont créés et reçoivent l’email WordPress de création/réinitialisation. Leur rôle est ajouté uniquement à ce site. Les administrateurs réseau et les comptes possédant un autre rôle sur ce sous-site sont refusés afin de ne pas leur appliquer des restrictions incompatibles.
5. Choisir la palette de six couleurs. Le site et ses contenus restent en attente/non publics jusqu’à validation de la palette et publication finale.

Le site créé est bloqué par le plugin sur le front-end, l’API REST et l’administration des non-administrateurs pendant l’assistant ; `blog_public=0` seul ne constituerait pas une protection d’accès. L’assistant est mémorisé par administrateur réseau et peut reprendre une étape inachevée. Il ne supprime pas automatiquement de sites, d’utilisateurs ni de contenus en cas d’erreur. Les permissions exactes de publication, la délivrance des emails et l’isolation des langues doivent être testées sur un Multisite de recette.

## Contenus et démonstration

L’extension enregistre **Projects**, **Partners** et **Deliverables**, disponibles dans l’administration de chaque site. Le contenu éditorial (titre, résumé, description) utilise les champs WordPress natifs. ACF Pro charge les groupes JSON listés ci-dessous ; les groupes apparaissent dans **ACF → Groupes de champs** et peuvent être synchronisés/modifiés depuis l’administration. Sans ACF, des metaboxes WordPress de secours restent disponibles.

- **Project** : logo, acronyme, programme, numéro Erasmus+, dates, coordinateur, financement et site web. L’image mise en avant reste disponible comme solution de repli.
- **Partner** : logo, pays, drapeau par code ISO, SVG personnalisé facultatif, contact, fonction, email, site web, page Facebook et compte utilisateur associé. L’image mise en avant reste disponible comme solution de repli.

Les drapeaux de pays proviennent de la bibliothèque `flag-icons` fournie par l’utilisateur. Seuls les SVG 4:3 sont embarqués localement ; le code ISO est validé contre les fichiers présents et les pays proposés utilisent les libellés localisés de WordPress. Le champ ACF `flag-svg` existant reste disponible comme surcharge SVG locale. La licence MIT d’origine est conservée dans `wp-content/plugins/erasmus-project-core/assets/flags/LICENSE` ; aucun CDN ou service externe n’est appelé.
- **Deliverable** : type (PDF, outil, guide, plateforme, parcours de formation ou autre), fichier, URL externe, projet associé et page existante facultative.

Chaque livrable est créé manuellement. Aucun enregistrement ni aucune page WordPress ne sont générés automatiquement. Un livrable peut pointer vers un fichier, une URL externe et/ou une page existante.

### Polylang et traductions des contenus métier

Chaque sous-site garde ses propres langues Polylang. Lors de la création d’un projet, choisir **une langue** dans le sélecteur Polylang de l’éditeur ; pour publier le projet dans d’autres langues, créer les traductions liées avec les contrôles Polylang. Le même mécanisme s’applique aux partenaires et livrables. Il s’agit d’un contenu traduit par publication liée, pas d’un seul enregistrement affecté à plusieurs langues.

Les titres, résumés et corps sont des champs WordPress natifs. Avec Polylang Pro 3.9+ et son intégration ACF, l’extension préconfigure les champs ACF textuels/éditoriaux en `translate` et les dates, fichiers, sélecteurs et relations en `copy_once`. Les valeurs des champs restent portées par chaque traduction. Avec Polylang sans cette intégration Pro, traduire/saisir les champs ACF dans chaque publication traduite et vérifier **Langues → Réglages → Synchronisation** pour éviter que les champs traduits soient resynchronisés depuis la langue source. Aucune traduction automatique n’est déclenchée.

Le dossier `wp-content/plugins/erasmus-project-core/acf-json` est la source versionnée commune aux sous-sites. Après déploiement, ouvrir **ACF → Groupes de champs** et lancer la synchronisation proposée pour les groupes si elle est affichée. Pour modifier un schéma depuis l’interface ACF et conserver les changements JSON, l’environnement de développement doit autoriser l’écriture dans ce dossier ; relire et versionner les JSON avant déploiement.

Le modèle d’accueil utilise la composition `Project home page (demo content)` et les textes fictifs sont identifiés par `DEMO CONTENT`. Remplacer les exemples avant publication. Exemple de projet fictif uniquement pour les essais :

| Champ | Valeur de démonstration |
|---|---|
| Nom | `DEMO — Green Skills for Tomorrow` |
| Acronyme | `DEMO-GREEN` |
| Numéro de convention | `DEMO — ne pas publier` |
| Période | `2026-01-01` – `2027-12-31` |
| Partenaire | `DEMO — Organisation partenaire` |
| Livrable | `DEMO — Guide de formation`, type `Guide`, sans document réel |

Ne pas utiliser ces valeurs comme informations contractuelles ou juridiques réelles.

## SEOPress et autres extensions

Le footer lit les profils sociaux du site courant depuis l’option native SEOPress `seopress_social_option_name`, clés `seopress_social_accounts_facebook`, `..._twitter`, `..._instagram`, `..._linkedin`, `..._youtube` et `..._pinterest`. Chaque sous-site garde ainsi ses propres profils et choix d’affichage ; aucune langue ni liste de comptes commune n’est imposée. Cette structure est confirmée dans le code public SEOPress (`SocialOption`), mais aucune installation WordPress/SEOPress n’est présente dans ce dépôt pour en vérifier la version effectivement déployée. Le code masque les liens si SEOPress, l’option, les URL valides ou le réglage local d’affichage sont absents. Aucune donnée SEO structurée n’est générée.

Avant déploiement, vérifier ces clés dans la version SEOPress réellement installée et faire un essai sur un site de recette. Les URL des réseaux doivent utiliser HTTP(S) et inclure un hôte. Aucun champ ACF de profils sociaux n’est ajouté. Essential Blocks Pro peut être utilisé pour construire des sections mais aucun de ses blocs n’est requis par les templates. Polylang est interrogé dans le contexte courant du sous-site. CookieAdmin Pro reste responsable de son bandeau et du consentement : le thème n’ajoute pas de script de suivi, de cookie ni d’intégration de consentement propriétaire.

## Mise à jour

1. Sauvegarder la base de données et les médias avant mise à jour.
2. Remplacer les dossiers du thème et du plugin par leur nouvelle version sans supprimer les autres extensions ni le contenu `uploads`.
3. Ne pas éditer les fichiers livrés : utiliser l’éditeur de site, les réglages du plugin ou des extensions de traduction. Les modifications de templates sauvegardées en base dans l’éditeur de site sont prioritaires sur les fichiers du thème ; vérifier leur compatibilité après une mise à jour.
4. Vérifier les changements éventuels de champs versionnés ACF sur la recette, puis répéter la checklist ci-dessous.
5. Si un type de contenu ou une règle de permalien change, enregistrer les permaliens sur chaque site concerné.

Les réglages sont des options propres au site et sont conservés lors d’une mise à jour. Le réglage réseau est conservé séparément.

## Traduction, accessibilité et vie privée

Les chaînes PHP utilisent les domaines `erasmus-project-universal` et `erasmus-project-core`. Les textes éditoriaux d’exemple sont destinés à être remplacés/traduits dans les pages Polylang. Le disclaimer du footer peut être traduit via les chaînes Polylang après son enregistrement. Les sites sans Polylang conservent leur contenu saisi localement.

Les couleurs sont refusées si les combinaisons configurées ne respectent pas le ratio de contraste texte WCAG AA 4.5:1 pour les usages prévus (texte/fonds, liens, footer et bouton accent), et 3:1 pour les icônes sociales sur le fond du footer. L’accessibilité complète WCAG 2.2 AA doit toutefois être vérifiée sur les contenus, médias, menus et blocs réels, notamment au clavier et avec un lecteur d’écran.

Les pages juridiques du portail doivent nommer les sites/domaines couverts et les responsabilités de chaque traitement. Ajouter des informations locales complémentaires lorsque les finalités, responsables, formulaires, cookies ou outils diffèrent. Valider le texte et les rôles GRETA Auvergne avec les responsables juridiques avant publication ; le thème n’impose aucune formulation de gestionnaire.

## Checklist de tests fonctionnels et sécurité

### Tests techniques locaux

- [ ] `php -l` sur tous les fichiers PHP du thème et du plugin.
- [ ] Parser `theme.json` comme JSON valide.
- [ ] Vérifier les blocs/templates dans l’éditeur du site sur la version WordPress cible.

### Tests WordPress/Multisite

- [ ] Activer le plugin sur le réseau, créer ensuite un sous-site et vérifier que les types de contenu y sont disponibles ; désactiver réseau/activer site pour contrôler le mode local. Aucune erreur fatale.
- [ ] Vérifier qu’aucune table ou donnée automatique n’est créée, et que les contenus/options de deux sous-sites restent séparés.
- [ ] Activer le plugin avec ACF Pro, puis sans ACF ; aucune erreur fatale. Vérifier que les metaboxes de secours permettent de modifier les champs.
- [ ] Activer le thème sur le portail et deux sous-sites ; changer chaque palette et confirmer qu’aucune autre palette ne change.
- [ ] Tester des couleurs conformes et non conformes ; la palette non conforme doit être refusée avec un message et l’ancienne palette conservée.
- [ ] Créer/modifier un projet et un partenaire ; vérifier image, champs et rendu de leurs pages.
- [ ] Ajouter manuellement un livrable avec fichier, lien externe, projet et page existante, puis avec liens facultatifs absents. Vérifier qu’aucune page n’est créée par le plugin.
- [ ] Tester le logo de cofinancement central puis le remplacement local. Tester les trois URL juridiques centrales, leur surcharge locale et les valeurs vides.
- [ ] Confirmer que le texte juridique central couvre explicitement le réseau concerné et que les sites peuvent afficher une notice complémentaire.
- [ ] Activer/désactiver l’affichage social sur un seul sous-site ; tester SEOPress absent, profils absents, URL invalide puis profils configurés.
- [ ] Avec Polylang actif, vérifier que les trois types de contenu sont traduisibles, que chaque site propose uniquement ses langues et qu’un projet peut être relié à ses traductions.
- [ ] Tester les champs ACF traduisibles sur chaque traduction, les champs `copy_once`, les logos, les relations projet/page, et vérifier qu’une synchronisation ne remplace pas le texte traduit.
- [ ] Tester sans Polylang, puis vérifier les liens de langue et le disclaimer avec Polylang actif.
- [ ] Vérifier l’affichage et l’édition des menus, de la page d’accueil, des archives, de la recherche et de la 404.
- [ ] Vérifier les rôles administrateur réseau, administrateur local, éditeur et auteur. Confirmer l’accès souhaité aux réglages et aux contenus métier avant ouverture aux équipes projet.
- [ ] Sur une recette, créer un sous-site via l’assistant et vérifier le domaine calculé, le thème/Core actifs, l’état privé en attente et l’absence de modifications sur les autres sous-sites.
- [ ] Configurer des langues Polylang différentes sur deux sites, définir l’anglais par défaut, puis confirmer que l’assistant ne propose que les langues du site en cours.
- [ ] Tester partenaire sans email, email invalide/dupliqué, utilisateur réseau existant et invitation d’un nouvel utilisateur. Confirmer que le compte n’est ajouté qu’au sous-site concerné.
- [ ] Avec un compte `Project translator`, tenter via l’interface et REST d’éditer une page/article/CPT d’une autre langue : l’accès doit être refusé. Confirmer l’édition et la publication dans la langue assignée, y compris pour les Pages, Articles et CPT.
- [ ] Tester les reprises après erreur à chaque étape ; vérifier qu’aucun site/donnée existante n’est supprimé, que le sous-site reste bloqué tant que l’assistant n’est pas achevé, et qu’il ne devient public qu’à la fin.
- [ ] Tester le domaine du portail, un sous-domaine existant, un futur sous-domaine, le certificat TLS et les redirections HTTPS sur l’hébergement o2switch.

### Sécurité, responsive et accessibilité

- [ ] Vérifier nonce, permissions et sanitisation sur les formulaires admin ; tester des tableaux inattendus pour les champs texte/URL/date et les valeurs hors type.
- [ ] Tester les valeurs de liens externes (schéma `javascript:`, URL sans hôte) : elles ne doivent pas être rendues comme liens actifs.
- [ ] Vérifier l’absence de warnings PHP sous les versions PHP cibles, et les journaux WordPress en mode debug.
- [ ] Tester clavier seul, focus visible, ordre de navigation, libellés, textes alternatifs, zoom 200 %, contraste et préférences de réduction du mouvement.
- [ ] Vérifier mobile/tablette/desktop, textes longs, logos de formats différents et langues avec chaînes plus longues.
- [ ] Auditer les pages juridiques, cookies et formulaires sur le site réellement déployé ; ce dépôt ne remplace pas un audit RGPD/WCAG.

## Vérifications faites dans ce dépôt

Le dépôt ne contient pas WordPress, de base de données ni d’extensions tierces installées. Les vérifications locales se limitent donc au lint PHP, à la validation JSON et aux contrôles statiques ; les tests d’intégration de la checklist nécessitent un Multisite WordPress de recette.

Le test autonome des couleurs et dates peut être lancé avec `php wp-content/plugins/erasmus-project-core/tests/palette-validation.php`.

## Version 1.2.0 — thème

- **Badges de langues des partenaires** sur les fiches et dans les cartes de requête (accueil, archives) via le shortcode `[epu_partner_languages]` et l'enrichissement automatique des cartes ; le profil utilisateur reste géré par le plugin.
- **Images des livrables** : l'image à la une est reprise dans les cartes de livrables de l'accueil et de la recherche, dans la fiche livrable et dans le bloc CTA `[epu_deliverables_cta limit="3"]`. Un visuel de repli est affiché en l'absence d'image. La période du livrable est rendue par `[epu_deliverable_period]` et ajoutée aux cartes.
- **CSS par site** : panneau Apparence > Personnaliser > « Erasmus Project site CSS », chargé après le thème et la palette du plugin ; un enfant de thème peut aussi fournir `assets/css/site.css`. Exemple importable : `assets/css/site.css.sample`.
- La synchronisation CRI (`inc/cri-sync.php`) est conservée.
