# Guide de migration du projet Laravel avec MariaDB

Ce guide explique comment transférer ce projet Laravel **avec toutes les données admin** (services, projets, membres, etc.) d’un PC à un autre, ou à une autre personne, **sans rien perdre**.

---

## 1. Exporter la base de données `calco` (sur l’ancien PC)

1. Ouvre un terminal (Invite de commandes ou PowerShell).
2. Place-toi dans un dossier où tu veux enregistrer la sauvegarde.
3. Tape la commande suivante :

   ```bash
   mysqldump -u root -p calco > calco.sql
   ```
   - Si tu utilises WAMP/XAMPP, le mot de passe est souvent vide (appuie sur Entrée si demandé).
   - Un fichier `calco.sql` sera créé dans ce dossier.

---

## 2. Transférer le projet et la base

- Copie **tout le dossier du projet** (le code)
- Copie aussi le fichier `calco.sql`
- Transfère-les sur le nouvel ordinateur (clé USB, cloud, etc.)

---

## 3. Importer la base de données (sur le nouveau PC)

1. Ouvre un terminal (Invite de commandes ou PowerShell).
2. Place-toi dans le dossier où se trouve `calco.sql`.
3. Si la base `calco` n’existe pas encore, crée-la :

   ```bash
   mysql -u root -p -e "CREATE DATABASE calco CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```

4. Importe la sauvegarde :

   ```bash
   mysql -u root -p calco < calco.sql
   ```

---

## 4. Configurer le fichier `.env`

Dans le dossier du projet, ouvre le fichier `.env` et vérifie ces lignes :

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=calco
DB_USERNAME=root
DB_PASSWORD=
```

- Adapte le mot de passe si besoin (par défaut, il est souvent vide sous WAMP/XAMPP).

---

## 5. Lancer le serveur et accéder au site

- Démarre WAMP/XAMPP
- Va dans le dossier du projet
- Lance :
  ```bash
  php artisan serve
  ```
- Ouvre le site dans le navigateur

---

## ⚠️ À ne pas faire

- **Ne fais pas** `php artisan migrate:fresh` ou `php artisan migrate` après l’import, sinon tu risques d’effacer les données transférées.

---

## Besoin d’aide ?

Contacte l’expéditeur du projet ou demande de l’aide sur [Laravel France](https://laravel.fr/) ou StackOverflow. 