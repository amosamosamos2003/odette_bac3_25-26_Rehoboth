# 🏥 REHOBOTH - Project Overview & Features

## 📊 Project Summary

**Système de gestion de facturation hospitalière** pour l'Hôpital REHOBOTH à Bukavu.
Une application web moderne, professionnelle et complète pour gérer tous les aspects de la facturation et des services hospitaliers.

---

## ✨ Caractéristiques principales

### 🔐 Authentification & Sécurité
- Login sécurisé avec hashage bcrypt
- 6 rôles d'utilisateurs différents
  - Admin (accès complet)
  - Docteur (consultations, prescriptions)
  - Infirmier (nursing, administrations)
  - Comptable (facturation, paiements)
  - Réceptionniste (gestion patients)
  - Pharmacien (pharmacie)
- Gestion des sessions
- Audit complet des actions

### 👥 Gestion des patients
- Crée automatiquement numéros uniques
- Enregistrement complet des données (contact, adresse, assurance)
- Recherche et filtrage rapides
- Historique médical
- Gestion des contacts d'urgence
- Support des allergies et antécédents

### 📋 Gestion des services
- 22 services différents configurés
  - Consultations (générale, spécialisée, urgence)
  - Spécialités médicales (chirurgie, gynécologie, pédiatrie, etc.)
  - Autres services (laboratiore, imagerie, pharmacie, etc.)
- Tarification par service
- Support des variantes de prix
- Gestion des départements

### 📄 Facturation avancée
- Création factures détaillées
- Ajout flexible d'articles/services
- Calcul automatique des totaux
- Support des remises (montant et %)
- Calcul automatique des taxes
- Suivi du statut (Brouillon, Émise, Payée, etc.)
- Historique des paiements
- Génération PDF professionnelle

### 🏥 Services spécialisés
- **Consultations** : Suivi completes avec diagnoses et traitement
- **Hospitalisations** : Gestion complet des admissions, chambres, lits
- **Chirurgie** : Procédures opératoires avec durée, notes, complications
- **Pharmacie** : Gestion d'inventaire et prescriptions
- **Maternité** : Services spécialisés, accouchement
- **Pédiatrie** : Services pour enfants, vaccinations

### 📊 Dashboard & Rapports
- Vue d'ensemble des statistiques
- Nombre de patients
- Nombre de factures
- Consultations totales
- Revenus totaux
- Accès rapide aux fonctions principales

---

## 🛠️ Architecture Technique

### Backend
```
PHP 7.4+ / OOP
├── Controllers (Logique métier)
│   ├── AuthController
│   ├── PatientController
│   ├── InvoiceController
│   └── [Futures extensions]
├── Models (Accès données)
│   ├── User
│   ├── Patient
│   ├── Invoice
│   ├── Consultation
│   └── Hospitalization
└── Libraries (Utilitaires)
    └── InvoicePDF (TCPDF)
```

### Frontend
```
HTML5 / CSS3 / JavaScript
├── Tailwind CSS (Styling moderne)
├── Views (Interface utilisateur)
│   ├── Auth Login
│   ├── Dashboard
│   ├── Patients Management
│   ├── Invoices Management
│   └── Error Pages
└── JavaScript
    ├── API Manager
    ├── Form Validation
    ├── Notifications
    └── Utilities
```

### Database
```
MySQL 8.0+
├── Users (Authentification)
├── Patients (Données patients)
├── Services (Services hospitaliers)
├── Service_prices (Tarif)
├── Consultations
├── Hospitalizations
├── Surgical_procedures
├── Prescriptions
├── Pharmacy_items
├── Invoices (Factures)
├── Invoice_details
├── Payments (Paiements)
└── Audit_logs (Journal d'audit)
```

---

## 🎨 Interface utilisateur

### Design
- **Thème** : Gradient bleu-violet moderne
- **Framework CSS** : Tailwind CSS
- **Icons** : SVG intégrés
- **Animations** : Transitions fluides
- **Responsive** : Mobile-first (fonctionne sur tous appareils)

### Composants
- Navigation fluide
- Modales pour les formulaires
- Tableaux avec pagination
- Cartes statistiques
- Barres de recherche et filtrage
- Boutons d'action colorés
- Notifications système

---

## 🚀 Démarrage rapide

### 1. Installation
```bash
# Placer dans c:\wamp64\www\
# Importer database/schema.sql dans MySQL
# Vérifier app/config/database.php
```

### 2. Activation
```bash
# Activer mod_rewrite dans Apache
# Redémarrer les services WAMP
```

### 3. Accès
```
URL: http://localhost/rehoboth_facturation/
Login: admin / admin123
```

---

## 📈 Cas d'usage prin

### Scénario 1 : Nouveau patient et consultation
1. Réceptionniste crée le dossier patient
2. Docteur effectue la consultation
3. Comptable crée la facture
4. Patient paie (comptable enregistre)
5. Facture PDF générée automatiquement

### Scénario 2 : Hospitalisation
1. Admission via système
2. Tracé de la durée et services
3. Prescriptions de médicaments
4. Facturation à la discharge
5. Historique complet conservé

### Scénario 3 : Procédure chirurgicale
1. Planification l'opération
2. Enregistrement de la durée et notes
3. Facturation de la salle d'opération
4. Suivi post-opératoire
5. Archivage dans dossier patient

---

## 🔄 Flow de données

```
Patient Registration
    ↓
Service/Consultation
    ↓
Invoice Creation
    ↓
Invoice Details
    ↓
Payment Recording
    ↓
PDF Generation
    ↓
Archive/Audit
```

---

## 📱 Fonctionnalités API REST

### Endpoints disponibles
```
POST    /api/auth/login              - Connexion
GET     /api/patients/list           - Liste patients
POST    /api/patients/create         - Créer patient
GET     /api/patients/search?q=...   - Rechercher
POST    /api/invoices/create         - Créer facture
GET     /api/invoices/list           - Liste factures
GET     /api/invoices/{id}           - Détails facture
```

---

## 🔒 Sécurité

- ✅ Protection SQL Injection (Prepared Statements)
- ✅ Hashage des mots de passe (Bcrypt)
- ✅ Sessions sécurisées
- ✅ Contrôle d'accès basé sur les rôles
- ✅ Validation des formulaires côté serveur
- ✅ Audit complet des actions

---

## 📊 Base de données

### Tables principales (14)
1. **users** - Gestionnaire des utilisateurs
2. **patients** - Données patientes
3. **services** - Services hospitalisés
4. **service_prices** - Tarification
5. **consultations** - Consultations médicales
6. **hospitalizations** - Admissions
7. **surgical_procedures** - Opérations
8. **prescriptions** - Médicaments prescrits
9. **pharmacy_items** - Inventaire pharmacie
10. **invoices** - Factures
11. **invoice_details** - Lignes factures
12. **payments** - Paiements
13. **audit_logs** - Journal des actions
14. (Infrastructure de support)

---

## 📞 Services gérés par l'hôpital

✅ Consultation générale
✅ Consultation spécialisée
✅ Médecin en thèse
✅ Laboratoire
✅ Imagerie
✅ Maternité
✅ Pédiatrie
✅ Pharmacie
✅ Salle d'opération
✅ Hospitalisation
✅ Ambulatoire
✅ Gynécologie
✅ Chirurgie
✅ Médecine interne (M/F)
✅ Urgence
✅ Nursing
✅ Hygiène
✅ Ophtalmologie
✅ Dentisterie
✅ CPN (Consultation pré-natale)
✅ CPS (Consultation pré-scolaire)

---

## 🎯 Avantages de l'application

### Pour l'administration
- Contrôle total des opérations
- Gestion des droits d'accès
- Audit complet et traçabilité

### Pour le personnel médical
- Interface intuitive
- Accès rapide aux infos patients
- Enregistrement facile des consultations

### Pour la comptabilité
- Génération automatique de factures
- Suivi des paiements
- Rapports détaillés
- Factures PDF professionnelles

### Pour les patients
- Historique médical complet
- Facturation claire et transparent
- Consultations enregistrées

---

## 📈 Métriques suivies

- Nombre de patients
- Nombre de consultations
- Nombre de factures
- Montant total des revenus
- Montant total des paiements
- Taux de trésorerie
- Consultations par service
- Hospitalisations actives

---

## 🔮 Fonctionnalités futures

- [ ] Rappels automatiques de paiement
- [ ] Portail patient (consultation en ligne)
- [ ] Multi-devises support
- [ ] Intégration gateway de paiement
- [ ] SMS/Email notifications
- [ ] Synchronisation avec dispositif external
- [ ] Application mobile
- [ ] Analytics avancées
- [ ] Machine Learning pour les recommandations

---

## 📄 Documentation

Voir les fichiers :
- `README.md` - Documentation générale
- `INSTALLATION.md` - Guide d'installation détaillé
- `.htaccess` - Notes configuration Apache

---

**Application** : REHOBOTH Gestion de facturation
**Version** : 1.0.0
**Statut** : ✅ Production-Ready
**Dernière mise à jour** : 30 Mars 2024
