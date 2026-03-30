# Configuration et installation complète - REHOBOTH

## 📋 Checklist de mise en œuvre

### Phase 1 : Préparation (✓ Complétée)

- [x] Créer la structure des dossiers
- [x] Configurer la base de données MySQL
- [x] Mettre en place l'authentification
- [x] Créer les modèles de données
- [x] Développer les contrôleurs API

### Phase 2 : Interfaces (✓ Complétée)

- [x] Interface de connexion moderne
- [x] Tableau de bord
- [x] Page gestion des patients
- [x] Page gestion des factures
- [x] Styling avec Tailwind CSS
- [x] Navigation responsive

### Phase 3 : Fonctionnalités avancées (À faire)

- [ ] Intégration TCPDF pour les factures PDF
- [ ] Système de paiement
- [ ] Rapports et statistiques
- [ ] Gestion des consultations
- [ ] Gestion des hospitalisations
- [ ] Gestion des prescriptions
- [ ] Module de pharmacie
- [ ] Audit et logs

---

## 🔧 Configuration initiale - Étapes détaillées

### ÉTAPE 1 : Configuration de la base de données

1. **Ouvrir phpMyAdmin**
   - URL : `http://localhost/phpmyadmin/`

2. **Importer le schéma**
   - Aller dans l'onglet "Importer"
   - Sélectionner le fichier `database/schema.sql`
   - Cliquer sur "Go"

3. **Vérifier les tables créées**
   - La base `rehoboth_facturation` doit être créée
   - Les 14 tables doivent être présentes

### ÉTAPE 2 : Configuration de la connexion PHP

1. **Éditer le fichier de configuration**
   - Ouvrir `app/config/database.php`
   - Vérifier/ajuster les paramètres :

```php
define('DB_HOST', 'localhost');      // Serveur MySQL
define('DB_USER', 'root');           // Utilisateur (root par défaut dans WAMP)
define('DB_PASS', '');               // Mot de passe (vide par défaut dans WAMP)
define('DB_NAME', 'rehoboth_facturation');
define('DB_PORT', 3306);
```

### ÉTAPE 3 : Activation de mod_rewrite (important!)

1. **Localiser Apache**
   - Aller dans `c:\wamp64\bin\apache\apache2.4.x\conf\`

2. **Éditer `httpd.conf`**
   - Chercher la ligne : `#LoadModule rewrite_module modules/mod_rewrite.so`
   - Enlever le `#` devant
   - Enregistrer

3. **Redémarrer Apache**
   - Clic-droit sur l'icône WAMP
   - Redémarrer tous les services

### ÉTAPE 4 : Accès à l'application

1. **Ouvrir le navigateur**
   - URL : `http://localhost/rehoboth_facturation/`

2. **Identifiants de connexion par défaut**
```
Utilisateur : admin
Mot de passe : admin123
```

3. **Accédez au tableau de bord**

---

## 📱 Utilisation de base

### 1. Créer un nouveau patient

1. Aller dans "Patients" (menu supérieur)
2. Cliquer sur "+ Ajouter un patient"
3. Remplir le formulaire :
   - Prénom et nom requis
   - Date de naissance
   - Genre (M/F/Autre)
   - Téléphone et email
   - Adresse et ville
   - Informations d'assurance (optionnel)
4. Cliquer sur "Enregistrer patient"
5. Le numéro patient est générés automatiquement

### 2. Créer une facture

1. Aller dans "Factures" (menu supérieur)
2. Cliquer sur "+ Créer une facture"
3. Sélectionner un patient
4. Ajouter les services/articles :
   - Cliquer sur "+ Ajouter article"
   - Remplir description, quantité, prix
5. Appliquer une remise si nécessaire (en %)
6. Les totaux se calculent automatiquement
7. Cliquer sur "Créer facture"

### 3. Générer une facture PDF

1. Ouvrir une facture
2. Cliquer sur le bouton "PDF"
3. La facture est téléchargée

---

## 🔓 Gestion des utilisateurs

### Créer un nouvel utilisateur (Admin uniquement)

Pour l'instant, créer directement via SQL :

```sql
INSERT INTO users (username, email, password, full_name, role, department, phone, is_active)
VALUES (
    'username',
    'email@hopital.cd',
    SHA2('password123', 256),
    'Nom Complet',
    'doctor',  -- Role: admin, doctor, nurse, accountant, receptionist, pharmacist
    'Chirurgie',
    '+243123456789',
    TRUE
);
```

### Rôles disponibles

- **admin** : Accès complet
- **doctor** : Consultations, prescriptions
- **nurse** : Nursing, administrations
- **accountant** : Facturation, paiements
- **receptionist** : Gestion patients
- **pharmacist** : Pharmacie

---

## 🐛 Dépannage courant

### Problème : Erreur "Connexion refusée" à la base de données

**Solution** :
1. Vérifier que MySQL est en cours d'exécution (icône WAMP)
2. Vérifier les identifiants dans `app/config/database.php`
3. Vérifier que la base `rehoboth_facturation` existe

### Problème : Page blanche ou erreur 500

**Solution** :
1. Vérifier les logs d'Apache : `c:\wamp64\bin\apache\apache2.4.x\logs\error.log`
2. Vérifier que PHP est activé
3. Vérifier la syntaxe PHP des fichiers modifiés

### Problème : Les URL ne fonctionnent pas (erreur 404)

**Solution** :
1. Vérifier que mod_rewrite est activé (voir ÉTAPE 3)
2. Vérifier que le fichier `.htaccess` existe à la racine
3. Redémarrer Apache

### Problème : Les fichiers PDF ne se génèrent pas

**Solution** :
1. Installer TCPDF via Composer :
   ```bash
   cd c:\wamp64\www\rehoboth_facturation\
   composer install
   ```
2. Vérifier les permissions d'écriture sur `exports/invoices/`

---

## 📚 Ressources utiles

- **Documentation MySQL** : https://dev.mysql.com/doc/
- **Documentation PHP** : https://www.php.net/docs.php
- **Tailwind CSS** : https://tailwindcss.com/
- **TCPDF** : https://tcpdf.org/

---

## 📞 Support et maintenance

### Sauvegarder la base de données

```bash
mysqldump -u root rehoboth_facturation > backup.sql
```

### Restaurer la base de données

```bash
mysql -u root rehoboth_facturation < backup.sql
```

### Nettoyer les fichiers temporaires

Supprimer les anciens fichiers PDF dans `exports/invoices/` régulièrement.

---

## ✅ Points importants à retenir

1. ✅ Toujours vérifier que MySQL et Apache sont en cours d'exécution
2. ✅ Sauvegarder la base de données régulièrement
3. ✅ Changer les mots de passe par défaut (admin/admin123)
4. ✅ Activer mod_rewrite pour les URLs propres
5. ✅ Vérifier les permissions des dossiers (surtout `exports/`, `public/`)
6. ✅ Mettre à jour les informations de l'hôpital dans la configuration

---

**Dernière mise à jour** : 30 Mars 2024
**Version** : 1.0.0
**Statut** : Application fonctionnelle - Prête pour le déploiement
