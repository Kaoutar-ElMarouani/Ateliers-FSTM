# Ateliers FSTM : gestion des inscriptions

Application web qui permet de **s'inscrire à des ateliers** (Git, Docker, sécurité web...)
et de **consulter ou annuler les inscriptions**.
Projet réalisé en **PHP orienté objet** avec **MySQL**, en utilisant **PDO**.

## Fonctionnalités

- Afficher la liste des ateliers, avec la capacité et les places restantes
- S'inscrire à un atelier avec un formulaire (nom + adresse électronique)
- Refuser l'inscription si l'atelier est **complet**
- Voir la liste des inscrits d'un atelier
- Annuler une inscription (la place est libérée)
- Messages de confirmation et d'erreur

## Technologies

PHP · MySQL · PDO · HTML · CSS · Sessions PHP

## Notions utilisées

- **Programmation orientée objet** : classe `Atelier` avec **encapsulation**
  (propriétés privées, règle de capacité dans les méthodes `inscrire()` et `desinscrire()`)
- **PDO** : connexion à MySQL, requêtes avec `query()` et requêtes préparées
  avec `prepare()` / `execute()`
- **Formulaires** : méthode GET pour consulter, méthode POST pour modifier des données
- **Sessions** : messages affichés après une redirection
- **`htmlspecialchars`** : protection de l'affichage contre les failles **XSS**
- Compte MySQL dédié à l'application (pas de `root` dans le code PHP)
- Code organisé en dossiers : `classes/`, `includes/`, `css/`, `sql/`

## Structure du projet

```
ateliers-fstm/
├── index.php                  Liste des ateliers
├── inscription.php            Formulaire d'inscription
├── traiter-inscription.php    Traitement du formulaire
├── inscrits.php               Liste des inscrits d'un atelier
├── annuler.php                Annulation d'une inscription
├── classes/Atelier.php        Classe métier
├── includes/
│   ├── config.php             Connexion PDO
│   └── fonctions.php          Fonction trouverAtelier()
├── css/style.css              Mise en forme
└── sql/ateliers_db.sql        Base de données + données de test
```

## Installation (WampServer ou XAMPP)

1. Copier le dossier `ateliers-fstm` dans `www` (WampServer) ou `htdocs` (XAMPP).
2. Démarrer Apache et MySQL.
3. Ouvrir phpMyAdmin, onglet **SQL**, puis exécuter `sql/ateliers_db.sql`
   (connecté avec `root`). Le script crée la base `ateliers_db`, les tables,
   des données de test et le compte `ateliers_user`.
4. Ouvrir `http://localhost/ateliers-fstm/`.

## Captures d'écran

![Liste des ateliers](Images/liste-ateliers.png)

![Formulaire d'inscription](Images/formulaire.png)

![Inscrits à un atelier](Images/inscrits.png)

## Améliorations possibles

- Mieux valider les données du formulaire (format de l'email)
- Empêcher la même personne de s'inscrire deux fois au même atelier
- Utiliser des transactions pour les opérations qui modifient plusieurs tables
- Ajouter une authentification pour l'administrateur
