<<<<<<< HEAD
# toodolist_Laravel_backend
Cas pratique Laravel pour maitriser les base du MVC et du rootage 
=======
📝 TodoApp - Application de Gestion de Tâches

![Capture](https://github.com/user-attachments/assets/27cd8f53-cd51-4eaf-876a-5e013c86bd8c)
![skjgd](https://github.com/user-attachments/assets/e3466add-8a99-432a-9aa0-2f361744c60f)
![creation de tache](https://github.com/user-attachments/assets/81a8a24f-034c-4a33-a1cd-5e21aa52dc0d)


Une application web moderne de 
gestion de tâches développée en PHP orienté objet avec l'architecture MVC, utilisant Bootstrap 5 pour l'interface utilisateur et MySQL comme base de données.
🖼️ Aperçu
Dashboard Principal
Show Image
Liste des Tâches
Show Image
Création de Tâche
Show Image
✨ Fonctionnalités
🎯 Gestion des Tâches

✅ Créer, modifier, supprimer des tâches
✅ Marquer comme terminée/en attente
✅ Système de priorités (Faible, Moyenne, Élevée)
✅ Catégorisation (Travail, Personnel, Éducation, Santé)
✅ Dates d'échéance avec notifications de retard

📊 Dashboard Interactif

✅ Statistiques en temps réel
✅ Graphiques avec Chart.js
✅ Alertes pour tâches en retard
✅ Actions rapides
✅ Vue d'ensemble par catégorie et priorité

🔍 Filtres et Recherche

✅ Filtrer par priorité, catégorie, statut
✅ Vue des tâches en retard
✅ Vue des tâches prioritaires
✅ Interface responsive (mobile-friendly)

🏗️ Architecture Technique

✅ MVC (Model-View-Controller) bien structuré
✅ POO avec encapsulation, héritage, polymorphisme
✅ Patterns : Singleton, Active Record
✅ Sécurité : Requêtes préparées, validation des données
✅ Design moderne avec Bootstrap 5

🚀 Installation
Prérequis

XAMPP (Apache + MySQL + PHP 8.0+)
Navigateur web moderne

Étapes d'installation

Cloner le repository

bash   git clone https://github.com/[votre-username]/todo-app-php.git
   cd todo-app-php

Placer dans XAMPP

   Copier le dossier dans : C:\xampp\htdocs\todo-app\

Démarrer XAMPP

Lancer Apache et MySQL dans XAMPP Control Panel


Créer la base de données

Aller sur http://localhost/phpmyadmin
Créer une base nommée bd_phppoo
Importer le fichier sql/database.sql


Configuration (optionnel)

php   // config/database.php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'bd_phppoo');
   define('DB_USER', 'root');
   define('DB_PASS', '');

Accéder à l'application

   http://localhost/todo-app/
📁 Structure du Projet
todo-app/
├── 📁 classes/              # Classes utilitaires
│   ├── Database.php         # Gestion base de données (Singleton)
│   ├── Router.php           # Routeur des URLs
│   └── View.php             # Moteur de templates
├── 📁 config/               # Configuration
│   └── database.php         # Paramètres DB
├── 📁 controllers/          # Contrôleurs (Logique métier)
│   ├── BaseController.php   # Contrôleur de base
│   ├── DashboardController.php
│   └── TaskController.php   # CRUD des tâches
├── 📁 models/              # Modèles (Données)
│   └── Task.php            # Modèle Task (Active Record)
├── 📁 views/               # Vues (Affichage)
│   ├── layout.php          # Template principal
│   ├── 📁 dashboard/
│   │   └── index.php       # Dashboard avec stats
│   └── 📁 tasks/
│       ├── index.php       # Liste des tâches
│       ├── create.php      # Formulaire création
│       └── edit.php        # Formulaire modification
├── 📁 sql/                 # Scripts SQL
│   └── database.sql        # Structure et données test
├── 📁 screenshots/         # Captures d'écran
├── index.php               # Point d'entrée
└── .htaccess              # Configuration Apache
💻 Technologies Utilisées
Backend

PHP 8.0+ - Langage serveur avec POO
MySQL - Base de données relationnelle
Architecture MVC - Séparation des responsabilités

Frontend

Bootstrap 5 - Framework CSS responsive
Chart.js - Graphiques interactifs
Bootstrap Icons - Icônes modernes
JavaScript vanilla - Interactions utilisateur

Outils

XAMPP - Environnement de développement
PHPMyAdmin - Administration MySQL

🎓 Concepts Pédagogiques
Ce projet démontre :
Programmation Orientée Objet
Architecture MVC

Modèle : Task.php gère les données
Vue : Templates dans views/
Contrôleur : TaskController.php orchestre

Patterns de Conception

Singleton : Une seule connexion DB
Active Record : Modèles qui se sauvegardent
Front Controller : Point d'entrée unique

🔧 URLs de l'Application
PageURLDescriptionDashboard/?page=dashboardVue d'ensembleMes Tâches/?page=tasksListe complèteNouvelle Tâche/?page=tasks&action=createFormulaire créationModifier/?page=tasks&action=edit&id=XFormulaire modificationPriorité Élevée/?page=tasks&filter=highTâches urgentesEn Retard/?page=tasks&filter=overdueTâches dépassées
🐛 Dépannage
Problème de mod_rewrite
Si les URLs ne fonctionnent pas, éditer C:\xampp\apache\conf\httpd.conf :
apache# Décommenter cette ligne
LoadModule rewrite_module modules/mod_rewrite.so

# Changer AllowOverride None en All
<Directory "C:/xampp/htdocs">
    AllowOverride All
</Directory>
Erreur de connexion MySQL
Vérifier que :

MySQL est démarré dans XAMPP
La base bd_phppoo existe
Les paramètres dans config/database.php sont corrects

📈 Améliorations Futures

 Système d'authentification utilisateurs
 API REST pour mobile
 Notifications par email
 Export PDF/Excel
 Thèmes sombres/clairs
 Recherche full-text
 Gestion des pièces jointes
 Mode collaboratif

🤝 Contribution
Les contributions sont les bienvenues ! Pour contribuer :

Fork le projet
Créer une branche (git checkout -b feature/amelioration)
Commit les changements (git commit -m 'Ajout fonctionnalité')
Push vers la branche (git push origin feature/amelioration)
Ouvrir une Pull Request

📝 Licence
Ce projet est sous licence MIT. Voir le fichier LICENSE pour plus de détails.
👨‍💻 Auteur
Sylla Youssouf - Développeur Full-Stack

GitHub: @Syllayoussoufdev
LinkedIn: www.linkedin.com/in/sylla-youssouf-devweb
Email: youssoufs1209@gmail.com

🙏 Remerciements

Bootstrap pour le framework CSS
Chart.js pour les graphiques
Bootstrap Icons pour les icônes
La communauté PHP pour l'inspiration


⭐ Si ce projet vous a plu, n'hésitez pas à lui donner une étoile ! ⭐ Readme Finalisé avec IA 
>>>>>>> adb8406 (Create README.md)
