# 🚀 Démarrage Rapide

## Lancer l'Application

### Option 1 : Avec Symfony CLI
```bash
cd pratique
symfony server:start
```

### Option 2 : Avec PHP
```bash
cd pratique
php -S localhost:8000 -t public
```

Puis ouvrir dans le navigateur : **http://localhost:8000**

## 👤 Comptes de Test

### Administrateur (tous les droits)
- **Email** : `admin@example.com`
- **Mot de passe** : `admin123`

### Utilisateur Normal
- **Email** : `user@example.com`
- **Mot de passe** : `user123`


Autres commandes possibles:

### Créer un nouvel administrateur
```bash
php bin/console app:create-admin
```

### Ajouter des données de test
```bash
php bin/console app:load-test-data
```

### Voir toutes les routes
```bash
php bin/console debug:router
```

### Vider le cache
```bash
php bin/console cache:clear
```