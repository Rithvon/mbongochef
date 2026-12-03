# Mbongo Chef — Formations de cuisine camerounaise (Symfony 8)

Projet Framework : site de vente de formations en ligne (centre de formation) sur la cuisine camerounaise.

## Fonctionnalités

**Partie publique**
- Navbar (Home, Courses, News, Contact) et footer sur toutes les pages
- Accueil : hero section, 4 dernières formations et 4 dernières actualités
- Courses : catégories affichées sur la page, filtre par catégorie, cartes avec note moyenne
- Détail d'une formation : onglets Profile / Détail (PDF du programme) / Commentaires / Postez un commentaire, tooltip sur le niveau (prérequis), note globale en étoiles
- Un membre ne peut poster qu'un commentaire par formation (il peut le modifier)
- News : actualités paginées, détail dans une fenêtre modale DaisyUI
- Contact : formulaire envoyé par email à l'administrateur choisi dans une liste déroulante
- Comptes : inscription, connexion, menu déroulant (profil, modifier son compte, changer son mot de passe, déconnexion)

**Administration** (`/admin`, réservée au rôle `ROLE_ADMIN`, layout séparé `admin/base.html.twig`)
- Formations : ajouter, éditer, supprimer, afficher / masquer (image + PDF avec VichUploader)
- Catégories et niveaux : CRUD (suppression refusée s'ils contiennent des formations)
- Utilisateurs : tableau paginé, ajout, promotion admin, afficher / masquer (un compte masqué ne peut plus se connecter)
- Commentaires : désactivation avec email à l'auteur pour qu'il reformule, réactivation, suppression
- Actualités : liste, publication, édition, suppression

Validation des formulaires, contraintes d'unicité, messages flash et protection CSRF partout.

## Installation

```bash
composer install
composer require vich/uploader-bundle
```

Créer un fichier `.env.local` :

```dotenv
APP_SECRET=une_chaine_aleatoire
DATABASE_URL="mysql://root:@127.0.0.1:3306/mbongo_db?serverVersion=8.0.32&charset=utf8mb4"
# Pour voir les emails : Mailtrap (sandbox) ou Mailpit (smtp://localhost:1025)
MAILER_DSN=null://null
```

Base de données :

```bash
php bin/console doctrine:database:drop --force --if-exists
php bin/console doctrine:database:create
php bin/console make:migration
php bin/console doctrine:migrations:migrate -n
php bin/console doctrine:fixtures:load -n
```

Lancer le site : `symfony serve` (ou `php -S 127.0.0.1:8000 -t public`).

## Comptes de test (mot de passe : `password`)

| Rôle | Email |
|---|---|
| Administrateur | admin@mbongochef.cm |
| Administrateur | formation@mbongochef.cm |
| Membre | membre@mbongochef.cm |

## Technique

- Symfony 8.1, Doctrine ORM, Twig, Security (form_login + UserChecker), Mailer
- VichUploaderBundle pour les images et le PDF du programme
- Tailwind CSS 4 + DaisyUI 5 (via CDN, aucune compilation), thème personnalisé « mbongo »
- Pagination avec le Paginator de Doctrine (`src/Pagination/Page.php`)
