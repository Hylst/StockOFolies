# Stock'O Folie

Projet pédagogique de gestion de stock développé en PHP procédural avec architecture MVC
Templates non utilisés

## Installation

### Prérequis
- WAMPSERVER/XAMPP (Apache + MySQL + PHP)
- Navigateur web moderne

### Configuration de la base de données

1. Démarrer WAMPSERVER/XAMPP (Apache + MySQL)
2. Ouvrir phpMyAdmin : `http://localhost/phpmyadmin`
3. Exécuter les fichiers SQL dans l'ordre **alphabétique** :

```
 app/db/
   1> create_db.sql          (Crée la base et les tables)
   2> data.sql               (Insère les données de test)
   3> fix_passwords.sql      (Corrige les mots de passe)
   4> migration_add_mvt_type.sql  (Ajoute la colonne mvt_type)
```

**Important** : Respecter cet ordre pour éviter les erreurs !

### Lancement de l'application

1. Copier le dossier `app` dans `C:\xampp\htdocs\`
2. Accéder à : `http://localhost/app/public/`
3. Se connecter avec :
   - **Email** : `admin@stockofolie.fr`
   - **Mot de passe** : `Password123!`

## Fonctionnalités

- Authentification utilisateur (bcrypt)  
- CRUD Produits  
- CRUD Catégories  
- Saisie mouvements de stock (entrées/sorties)  
- Affichage mouvements avec filtres (période, produit)  
- Architecture MVC avec AbstractController

Geoffroy STREIT - 2026