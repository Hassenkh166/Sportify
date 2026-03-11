--------------------------------------------------
SPORTIFY - GUIDE D'INSTALLATION LOCALE
--------------------------------------------------

1. COPIE DU PROJET
   - Extraire le dossier "sportify" du fichier .zip
   - Placer le dossier dans le répertoire :
     * Windows : C:\xampp\htdocs\sportify

2. LANCEMENT DES SERVICES
   - Ouvrir le Panneau de Contrôle XAMPP
   - Démarrer les modules :
     ✓ Apache (serveur web)
     ✓ MySQL (base de données)

3. CONFIGURATION DE LA BASE DE DONNÉES
   - Ouvrir phpMyAdmin dans votre navigateur :
     → http://localhost/phpmyadmin
   - Créer une nouvelle base de données :
     Nom : sportify
   - Importer les données :
     Onglet "Importer" → Choisir fichier → sportify.sql (dans le dossier du projet)
     Cocher "Exécuter"

4. LANCEMENT DU SITE
   - Accéder à l'application dans votre navigateur :
     → http://localhost/sportify/

--------------------------------------------------
INFORMATIONS COMPLÉMENTAIRES
--------------------------------------------------

● CONFIGURATION DE LA BASE DE DONNÉES :
1. Le fichier config.php contient :
   - Hôte : localhost
   - Utilisateur : "root"
   - Mot de passe : ""
2. Si votre configuration MySQL est différente :
   - Éditez config.php avec vos identifiants
   - Exemple : $password = 'votre_mdp';

