# REHOBOTH - Système de Gestion de Facturation Hospitalière

Bienvenue dans l'application de gestion de facturation de l'Hôpital REHOBOTH, situé à Bukavu.

## 📋 Description

Cette application web moderne et professionnelle est conçue pour gérer efficacement la facturation et les services hospitaliers. Elle intègre la gestion des patients, des consultations, des hospitalisations, des procédures chirurgicales, et génère des factures professionnelles.

## 🏥 Services gérés

L'application gère tous les services de l'hôpital :

- Consultation générale (médecin généraliste)
- Consultation spécialisée (médecin spécialiste)
- Médecin en thèse
- Laboratoire
- Imagerie
- Maternité
- Pédiatrie
- Pharmacie
- Salle d'opération (Chirurgie)
- Hospitalisation
- Ambulatoire (Soins ambulatoires)
- Gynécologie
- Urgence
- Nursing (Services infirmiers)
- Hygiène (Techniciens de surface)
- Ophtalmologie
- Dentisterie
- CPN (Consultation pré-natale)
- CPS (Consultation pré-scolaire pour vaccination)
- Médecine interne (Hommes et Femmes)

## 🛠️ Stack technologique

- **Frontend** : HTML5, CSS3 (Tailwind CSS), JavaScript ES6+
- **Backend** : PHP 7.4+
- **Base de données** : MySQL 8.0+
- **Génération PDF** : TCPDF
- **Serveur** : Apache (WAMP)

## 📁 Structure du projet

```
rehoboth_facturation/
├── app/
│   ├── config/          # Configuration (base de données)
│   ├── controllers/     # Contrôleurs (logique métier)
│   ├── models/         # Modèles (accès données)
│   ├── views/          # Vues (interfaces)
│   └── libs/           # Classes utilitaires
├── public/
│   ├── css/            # Fichiers CSS personnalisés
│   ├── js/             # Fichiers JavaScript
│   └── images/         # Images et assets
├── database/           # Scripts SQL et migrations
├── exports/
│   └── invoices/       # Factures PDF générées
└── index.php          # Point d'entrée principal
```

## 🚀 Installation

### 1. Prérequis

- Apache Web Server avec PHP 7.4+ activé
- MySQL 8.0+
- Composer (pour les dépendances PHP)

### 2. Configuration

1. **Cloner/placer le projet** dans le répertoire WAMP :
   ```bash
   c:\wamp64\www\rehoboth_facturation\
   ```

2. **Créer la base de données** :
   - Ouvrir phpMyAdmin
   - Importer le fichier `database/schema.sql`

3. **Configurer la base de données** :
   - Éditer `app/config/database.php`
   - Vérifier les paramètres de connexion (host, user, password)

4. **Installer les dépendances** (si TCPDF n'est pas inclus) :
   ```bash
   cd c:\wamp64\www\rehoboth_facturation\
   composer require tecnickcom/tcpdf
   ```

### 3. Accès initial

- **URL** : `http://localhost/rehoboth_facturation/`
- **Identifiants par défaut** :
  - Utilisateur : `admin`
  - Mot de passe : `admin123`

## 📖 Utilisation

### Tableau de bord
- Vue d'ensemble des statistiques
- Accès rapide aux fonctions principales
- Affichage des services de l'hôpital

### Gestion des patients
- Créer/Modifier les dossiers patients
- Rechercher et consulter les informations
- Gérer l'historique médical
- Enregistrer les assurances

### Gestion des factures
- Créer des factures détaillées
- Ajouter des articles/services
- Appliquer des remises et taxes
- Suivre le statut de paiement
- Générer des factures PDF professionnelles

## 🔐 Sécurité

- Authentification utilisateur sécurisée
- Gestion des rôles et permissions :
  - Admin
  - Doctor (Médecin)
  - Nurse (Infirmier)
  - Accountant (Comptable)
  - Receptionist (Réceptionniste)
  - Pharmacist (Pharmacien)
- Hashage des mots de passe (bcrypt)
- Audit des actions
- Protection contre les injections SQL

## 💾 Base de données

### Tables principales

- **users** : Gestion des utilisateurs et accès
- **patients** : Informations des patients
- **services** : Services/Départements de l'hôpital
- **service_prices** : Tarifs des services
- **consultations** : Consultations des patients
- **hospitalizations** : Admissions hospitalières
- **surgical_procedures** : Procédures chirurgicales
- **prescriptions** : Prescriptions médicales
- **pharmacy_items** : Articles pharmaceutiques
- **invoices** : Factures
- **invoice_details** : Détails des factures
- **payments** : Enregistrements des paiements
- **audit_logs** : Journal des activités

## 📊 API REST

L'application exposte une API REST pour les opérations principales :

### Authentification
- `POST /api/auth/login` - Connexion
- `POST /api/auth/logout` - Déconnexion
- `GET /api/auth/check` - Vérifier session

### Patients
- `POST /api/patients/create` - Créer patient
- `GET /api/patients/list` - Lister patients
- `GET /api/patients/{id}` - Détails patient
- `GET /api/patients/search?q=keyword` - Rechercher
- `PUT/POST /api/patients/{id}/update` - Mettre à jour

### Factures
- `POST /api/invoices/create` - Créer facture
- `GET /api/invoices/list` - Lister factures
- `GET /api/invoices/{id}` - Détails facture
- `GET /api/invoices/patient/{id}` - Factures d'un patient
- `PUT/POST /api/invoices/{id}/status` - Mettre à jour statut

## 🎨 Interface utilisateur

L'application utilise **Tailwind CSS** pour une interface moderne et responsive :

- Design coloré avec gradient (bleu et violet)
- Navigation intuitive
- Modales pour les formulaires
- Tableaux avec tri et filtrage
- Icônes SVG intégrées
- Responsive (mobile, tablette, desktop)

## 📝 Genération de factures PDF

Les factures PDF sont générées avec TCPDF avec :
- En-tête de l'hôpital
- Numéro et date de facture
- Détails du patient
- Tableau détaillé des services/articles
- Calcul des totaux, remises et taxes
- Conditions de paiement
- Pied de page professionnel

## 🐛 Dépannage

### Erreur de connexion à la base de données
- Vérifier que MySQL est en cours d'exécution
- Vérifier les paramètres dans `app/config/database.php`
- S'assurer que la base de données existe

### Erreur 404
- Vérifier l'URL (commençant par `/rehoboth_facturation/`)
- Vérifier que mod_rewrite est activé dans Apache

### Fichiers de factures non sauvegardés
- Vérifier les permissions d'écriture sur le dossier `exports/invoices/`

## 📞 Support

Pour toute question ou problème, contactez l'administrateur système de l'hôpital.

## 📄 License

© 2024 Hôpital REHOBOTH. Tous les droits réservés.

---

**Dernière mise à jour** : 30 Mars 2024
