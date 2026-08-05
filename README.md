# Portail de workflow de validation — MEDMILK

Portail web interne permettant de digitaliser le circuit de validation des demandes de création de données de base de l'ERP Sage X3 (articles, fournisseurs, clients, tarifs), avec circuit d'approbation paramétrable, notifications par e-mail, signature électronique et génération de fiche PDF.

Projet réalisé dans le cadre d'un stage d'initiation (Génie Informatique, ENSA Marrakech) au sein du Département Systèmes d'Information de MEDMILK.

---

## Sommaire

- [Prérequis](#prérequis)
- [Installation pas à pas](#installation-pas-à-pas)
- [Comptes de test](#comptes-de-test)
- [Structure du projet](#structure-du-projet)
- [Points d'attention](#points-dattention)
- [Aide au dépannage](#aide-au-dépannage)

---

## Prérequis

Le projet a été développé et testé avec :

| Composant | Version utilisée |
|---|---|
| Serveur local | EasyPHP DevServer 17 |
| PHP | 7.1.3 |
| MySQL | 5.7.17 |
| Composer | toute version récente |
| Navigateur | Chrome / Edge à jour |

> ⚠️ Le projet a été développé sans framework, en veillant à rester compatible avec PHP 7.1. Il fonctionnera aussi avec des versions plus récentes de PHP/MySQL, mais n'a pas été testé au-delà de ces versions.

Vous aurez besoin de :
- **EasyPHP DevServer** (ou tout environnement équivalent avec Apache + PHP + MySQL + phpMyAdmin) : [https://www.easyphp.org/](https://www.easyphp.org/)
- **Composer** : [https://getcomposer.org/download/](https://getcomposer.org/download/)
- **Git** (pour cloner le dépôt)

---

## Installation pas à pas

### 1. Cloner le projet

Placez-vous dans le dossier racine de votre serveur EasyPHP (généralement `eds-www`), puis clonez le dépôt :

```bash
cd "C:\Program Files (x86)\EasyPHP-Devserver-17\eds-www"
git clone https://github.com/aya-boussader/portail-medmilk.git
```

Le projet doit se retrouver à ce chemin :
```
C:\Program Files (x86)\EasyPHP-Devserver-17\eds-www\portail-medmilk\
```

### 2. Installer les dépendances PHP (Composer)

Depuis la racine du projet :

```bash
cd portail-medmilk
composer install
```

Cette commande installe PHPMailer (envoi d'e-mails) et mPDF (génération des fiches PDF) dans le dossier `vendor/`.

> Si `composer install` échoue avec un message sur la compatibilité PHP, vérifiez que vous utilisez bien PHP 7.1+ (voir section [Aide au dépannage](#aide-au-dépannage)).

### 3. Créer la base de données

1. Démarrez EasyPHP (Apache **et** MySQL doivent être actifs).
2. Ouvrez phpMyAdmin (`http://localhost:8080/phpmyadmin` ou le port utilisé par votre installation).
3. Créez une nouvelle base nommée exactement **`portail_medmilk`**, avec l'interclassement `utf8mb4_general_ci`.
4. Sélectionnez cette base, allez dans l'onglet **SQL**, et copiez-collez l'intégralité du fichier **`database_portail_medmilk.sql`** (fourni à la racine du dépôt), puis exécutez.

Ce script crée automatiquement :
- Les 9 tables du projet (rôles, utilisateurs, types de demande, règles de demandeur, circuits de validation, demandes, historique, délégations, paramètres SMTP)
- Les rôles et types de demande de base
- Les circuits de validation pré-configurés pour 5 des 6 types de demande (le type **Tarif** est volontairement laissé sans circuit, à paramétrer depuis l'écran d'administration)
- **13 comptes utilisateurs de test**, un par rôle (voir tableau ci-dessous)

### 4. Configurer la connexion à la base de données

Ouvrez `app/config/database.php` et vérifiez/adaptez si besoin :

```php
$host   = 'localhost';
$dbname = 'portail_medmilk';
$user   = 'root';
$pass   = '';
```

Ces valeurs sont celles par défaut d'EasyPHP — à ajuster uniquement si votre configuration MySQL diffère.

### 5. Configurer l'URL de base

Ouvrez `app/config/config.php` et adaptez `BASE_URL` selon le port réellement utilisé par votre EasyPHP (visible dans l'interface EasyPHP, à côté de "HTTP SERVER") :

```php
define('BASE_URL', 'http://localhost:8080/portail-medmilk/public/');
```

### 6. Créer le dossier de stockage des fiches PDF

Créez manuellement, à la racine du projet, le dossier :
```
storage/pdf/
```
Ce dossier doit exister et être accessible en écriture — c'est là que sont enregistrées les fiches PDF générées à la clôture de chaque demande.

### 7. Activer la réécriture d'URL (`mod_rewrite`)

Le portail utilise un routeur interne qui nécessite que `mod_rewrite` soit actif et que les fichiers `.htaccess` soient pris en compte par Apache.

1. Ouvrez le fichier de configuration Apache (`eds-binaries/httpserver/apache.../conf/httpd.conf`).
2. Vérifiez que cette ligne **n'est pas commentée** (pas de `#` devant) :
   ```
   LoadModule rewrite_module modules/mod_rewrite.so
   ```
3. Recherchez le bloc `<Directory>` correspondant à `eds-www`, et assurez-vous que :
   ```
   AllowOverride All
   ```
4. Redémarrez complètement Apache depuis l'interface EasyPHP après modification.

> ⚠️ Piège fréquent sous Windows : vérifiez que le fichier `public/.htaccess` du projet s'appelle bien exactement `.htaccess`, et non `.htaccess.txt` (l'extension `.txt` peut être ajoutée silencieusement si le fichier a été édité puis enregistré depuis certains éditeurs, l'Explorateur Windows masquant les extensions connues par défaut). Vérifiez avec `dir /a` en ligne de commande dans le dossier `public/`.

### 8. Configurer l'envoi d'e-mails (SMTP Office 365)

Deux options :

**Option A — via l'interface du portail (recommandé)**
1. Connectez-vous avec le compte administrateur (voir tableau des comptes de test).
2. Allez dans **Administration > Paramètres**.
3. Renseignez le compte de service Office 365 (hôte `smtp.office365.com`, port `587`, e-mail et mot de passe du compte de service).

**Option B — directement dans le code**
Modifiez les constantes dans `app/config/config.php` :
```php
define('SMTP_USER', 'votre-compte@medmilk.ma');
define('SMTP_PASS', 'mot-de-passe');
```
Ces valeurs ne servent que de secours si la table `parametres_smtp` est vide.

### 9. Lancer le portail

Ouvrez votre navigateur sur l'URL configurée à l'étape 5, par exemple :
```
http://localhost:8080/portail-medmilk/public/
```

Vous devriez arriver sur la page d'accueil du portail.

---

## Comptes de test

Tous les comptes ci-dessous utilisent le même mot de passe : **`password123`**

| Rôle | E-mail |
|---|---|
| Administrateur | admin@medmilk.ma |
| Marketing | marketing@medmilk.ma |
| Supply Chain | supplychain@medmilk.ma |
| Commercial | commercial@medmilk.ma |
| Qualité | qualite@medmilk.ma |
| Comptabilité et Finance | compta@medmilk.ma |
| Achat | achat@medmilk.ma |
| Directeur Commercial | dircommercial@medmilk.ma |
| Directeur Financier | dirfinancier@medmilk.ma |
| Amont Laitier | amontlaitier@medmilk.ma |
| Responsable Client | client@medmilk.ma |
| Superviseur | superviseur@medmilk.ma |
| Service Informatique | informatique@medmilk.ma |

> Pensez à changer ces mots de passe (ou à créer de vrais comptes nominatifs) avant tout usage en dehors d'un environnement de test, depuis **Administration > Utilisateurs**.

### Parcours de test suggéré

1. Connectez-vous avec `marketing@medmilk.ma` → soumettez une demande **Article Produit Fini**.
2. Connectez-vous avec `supplychain@medmilk.ma` → validez la section Colisage (signature requise).
3. Répétez avec `commercial@medmilk.ma`, `qualite@medmilk.ma`, `compta@medmilk.ma` pour parcourir tout le circuit.
4. Connectez-vous avec `informatique@medmilk.ma` → clôturez la demande avec un code Sage X3 fictif → la fiche PDF s'affiche.
5. Connectez-vous avec `admin@medmilk.ma` → explorez **Administration > Circuits / Utilisateurs / Paramètres**.

---

## Structure du projet

```
portail-medmilk/
├── app/
│   ├── config/          → configuration (base de données, constantes)
│   ├── core/             → routeur, contrôleur et modèle de base
│   ├── models/            → une classe par entité métier
│   ├── controllers/       → un contrôleur par domaine fonctionnel
│   ├── services/           → notifications, PDF, sections de formulaire, authentification
│   └── views/               → gabarits, formulaires, tableaux de bord, administration
├── public/                  → seul dossier accessible par le navigateur (point d'entrée)
├── storage/pdf/               → fiches PDF générées (à créer manuellement, voir étape 6)
├── vendor/                    → dépendances Composer (générées par composer install)
├── composer.json
├── database_portail_medmilk.sql  → script de création de la base de données
└── README.md
```

---

## Points d'attention

- **Intégration Sage X3** : non implémentée dans cette version. Deux pistes sont documentées dans le rapport de stage (export au format d'import Sage X3, ou appel direct au web service Sage X3), à évaluer selon l'accès technique disponible à l'environnement Sage X3 de l'entreprise.
- **Signature électronique** : la signature manuscrite capturée n'a pas de valeur légale (norme eIDAS) — c'est une preuve visuelle de l'acte de validation, cohérente avec le périmètre du projet.
- **Circuit du type "Tarif"** : volontairement laissé sans étape de validation dans le script SQL fourni — à définir dans **Administration > Circuits** selon les besoins réels du service concerné.
- **Compatibilité PHP** : le code évite volontairement les syntaxes PHP 7.4+ (fonctions fléchées, opérateur `?->`, arguments nommés) pour rester compatible avec PHP 7.1.

---

## Aide au dépannage

| Symptôme | Cause probable | Solution |
|---|---|---|
| Page blanche ou erreur 500 | Erreur PHP non affichée | Ajouter temporairement `ini_set('display_errors', 1); error_reporting(E_ALL);` en haut de `public/index.php` |
| "Page introuvable" sur toutes les URL sauf l'accueil | `.htaccess` non pris en compte | Vérifier `mod_rewrite` + `AllowOverride All` (étape 7) et le nom exact du fichier `.htaccess` |
| Erreur de connexion à la base de données | Identifiants incorrects dans `database.php` | Vérifier `$user`/`$pass` (étape 4) |
| Les e-mails ne partent pas | Compte SMTP non configuré ou non autorisé | Configurer via Administration > Paramètres (étape 8) ; vérifier que le SMTP authentifié est activé côté Microsoft 365 |
| Erreur `Class not found` après ajout d'un fichier | Autoload Composer non régénéré | Lancer `composer dump-autoload` |
| Le PDF ne se génère pas | Dossier `storage/pdf/` manquant ou sans droits d'écriture | Créer le dossier manuellement (étape 6) |

---

## Contact

Projet réalisé par **BOUSSADER Aya**, élève ingénieure en Génie Informatique (ENSA Marrakech), dans le cadre d'un stage d'initiation au sein du Département Systèmes d'Information de MEDMILK, sous l'encadrement de **Khalil El Qassimi**.
