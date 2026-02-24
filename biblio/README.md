# 📚 Ma Bibliothèque - Système de Gestion de Bibliothèque

Une application web complète de gestion de bibliothèque construite avec PHP et MySQL. Permet aux utilisateurs de consulter, emprunter et réserver des livres, tandis que les administrateurs gèrent le catalogue et les frais.

## ✨ Fonctionnalités Principales

### 👤 Pour les Utilisateurs:
- **Catalogue**: Parcourir et rechercher des livres
- **Emprunts**: Emprunter des livres disponibles
- **Réservations**: Réserver des livres indisponibles
- **Avis**: Évaluer et commenter les livres
- **Frais**: Consulter ses frais de retard ou de dégâts
- **Historique**: Voir ses emprunts et réservations actuels

### 👨‍💼 Pour les Administrateurs:
- **Gestion des Livres**: Ajouter, modifier, supprimer des livres
- **Gestion des Utilisateurs**: Créer et gérer les comptes
- **Gestion des Frais**: Ajouter, modifier et suivre les frais utilisateur
- **Réservations**: Voir et gérer toutes les réservations
- **Dashboard**: Vue d'ensemble des statistiques

---

## 🚀 Installation Rapide

### Prérequis:
- PHP 7.4+
- MySQL 5.7+
- Apache/Nginx avec support PHP

### Étapes:

1. **Cloner le projet**:
```bash
git clone <repo-url>
cd ma_bibliotheque
```

2. **Créer la base de données**:
```sql
CREATE DATABASE ma_bibliotheque CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

3. **Importer la structure**:
```bash
mysql -u root ma_bibliotheque < schema.sql
```

4. **Configurer la connexion BD**:
Éditer `config/db.php`:
```php
$host = "localhost";
$username = "root";
$password = "";
$db = "ma_bibliotheque";
```

5. **Accéder l'application**:
```
http://localhost/ma_bibliotheque/
```

---

## 📁 Structure du Projet

```
ma_bibliotheque/
├── config/
│   └── db.php                 # Configuration base de données
├── includes/
│   ├── auth.php              # Fonction d'authentification
│   ├── header.php            # En-tête HTML
│   └── footer.php            # Pied de page HTML
├── admin/
│   ├── index.php             # Dashboard admin
│   ├── modifier_retour.php   # Gestion dates retour
│   ├── annuler.php           # Annulation réservations
│   ├── livres/
│   │   ├── index.php         # Liste des livres
│   │   ├── ajouter.php       # Ajouter un livre
│   │   ├── modifier.php      # Modifier un livre
│   │   ├── supprimer.php     # Supprimer un livre
│   │   ├── augmenter.php     # Augmenter exemplaires
│   │   └── diminuer.php      # Réduire exemplaires
│   ├── utilisateurs/
│   │   ├── index.php         # Liste utilisateurs
│   │   ├── ajouter.php       # Ajouter utilisateur
│   │   ├── modifier.php      # Modifier utilisateur
│   │   └── supprimer.php     # Supprimer utilisateur
│   └── frais/
│       └── index.php         # Gestion des frais
├── auth/
│   ├── login.php             # Page de connexion
│   ├── register.php          # Page d'inscription
│   └── logout.php            # Déconnexion
├── api/
│   └── reserver.php          # API de réservation (JSON)
├── public/
│   ├── css/style.css         # Feuilles de style
│   ├── js/main.js            # JavaScript client
│   └── images/
│       ├── covers/           # Couvertures de livres
│       └── logo/             # Logo site
├── index.php                 # Page d'accueil
├── livre.php                 # Page détail livre
├── search.php                # Moteur de recherche
├── emprunter.php             # Emprunter un livre
├── reserver.php              # Réserver un livre
├── annuler_reservation.php   # Annuler une réservation
├── mes_emprunts.php          # Mes emprunts/réservations
├── mes_reservations.php      # Liste de lecture
├── mes_frais.php             # Mes frais
└── (rapports archivés dans `archive_removed/`)
```

---

## 🔐 Authentification

### Rôles:
- **Administrateur** (role_id = 1): Accès complet au dashboard admin
- **Membre** (role_id = 2): Accès à la consultation et emprunts

### Comptes de Test:
```sql
-- Admin (à créer)
INSERT INTO utilisateurs (prenom, nom, email, mot_de_passe_hash, role_id, est_actif)
VALUES ('Admin', 'Test', 'admin@example.com', PASSWORD_HASH, 1, 1);

-- Créer de nouveaux comptes via /auth/register.php
```

---

## 📊 Base de Données

### Tables Principales:
- `utilisateurs`: Utilisateurs du système
- `livres`: Catalogue de livres
- `auteurs`: Auteurs des livres
- `categories`: Catégories de livres
- `emprunts`: Enregistrement des emprunts
- `reservations`: Enregistrement des réservations
- `frais`: Frais des utilisateurs
- `avis`: Avis et évaluations des livres
- `roles`: Rôles utilisateur

---

## 🎨 Fonctionnalités UI/UX

### Design:
- Interface responsive (desktop, tablette, mobile)
- Navigation intuitive
- Messages de feedback clairs
- Design moderne avec CSS personnalisé

### Accessibilité:
- Sémantique HTML5
- Labels explicites
- Validation côté client et serveur
- Messages d'erreur clairs

---

## 🔧 Maintenance

### Logs et Erreurs:
- Les erreurs MySQLi sont activées en développement
- Les messages d'erreur sont loggés en production
- Sessions sécurisées avec httponly cookies

### Performance:
- Requêtes optimisées avec prepared statements
- Pas de N+1 queries
- Indexation des tables principales

### Sécurité:
- Protection XSS avec htmlspecialchars()
- Protection SQL injection avec prepared statements
- Validation des entrées utilisateur
- Hashage des mots de passe avec password_hash()

---

## 📝 Notes de Développement

### Chemins Relatifs:
Tous les chemins utilisent `__DIR__` pour une portabilité maximale:
```php
include __DIR__ . '/../includes/auth.php';
```

### Configuration:
- BASE_URL défini dans config/db.php
- Utilisé pour tous les liens et redirections
- Facilite le changement de répertoire d'installation

### Messages Flash:
```php
flash_set('success', 'Opération réussie');
$msg = flash_get('success');
```

---

## 🚨 Troubleshooting

### Erreur: "La connexion a échoué"
- Vérifier les paramètres dans config/db.php
- Vérifier que MySQL est actif
- Vérifier le nom de la base de données

### Erreur: "Fichiers non trouvés"
- Vérifier les chemins dans includes
- S'assurer que BASE_URL est défini correctement
- Vérifier les permissions des fichiers

### Erreur: "Erreur de session"
- Vérifier les permissions du dossier tmp
- S'assurer que session_start() est appelé
- Vérifier les paramètres session dans php.ini

---

## 📞 Support

Pour toute question ou problème:
1. Les rapports d'audit et nettoyage ont été archivés dans `archive_removed/` pour référence.
2. Vérifier les logs d'erreur PHP
3. Vérifier les requêtes SQL dans les commentaires du code

---

## 📄 Licence

Ce projet est fourni tel quel à titre informatif.

---

**Dernière mise à jour:** 22 décembre 2025  
**Version:** 3.0 (Post-Audit)  
**État:** ✅ Production Ready
