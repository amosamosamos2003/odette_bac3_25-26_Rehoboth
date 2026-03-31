-- =====================================================
-- SCHÉMA DE BASE DE DONNÉES - HÔPITAL REHOBOTH
-- Gestion de Facturation Hospitalière
-- =====================================================

-- Créer la base de données
CREATE DATABASE IF NOT EXISTS rehoboth_facturation;
USE rehoboth_facturation;

-- =====================================================
-- TABLE 1: UTILISATEURS (Gestion d'accès)
-- =====================================================
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    role ENUM('admin', 'doctor', 'nurse', 'accountant', 'receptionist', 'pharmacist') NOT NULL,
    department VARCHAR(100),
    phone VARCHAR(20),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login DATETIME,
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_role (role)
);

-- =====================================================
-- TABLE 2: PATIENTS
-- =====================================================
CREATE TABLE patients (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_number VARCHAR(50) UNIQUE NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    date_of_birth DATE NOT NULL,
    gender ENUM('M', 'F', 'Autre') NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(150),
    address VARCHAR(255),
    city VARCHAR(100),
    id_type ENUM('CNI', 'Passeport', 'Permis', 'Autre') DEFAULT 'CNI',
    id_number VARCHAR(50),
    insurance_number VARCHAR(100),
    insurance_provider VARCHAR(150),
    emergency_contact_name VARCHAR(150),
    emergency_contact_phone VARCHAR(20),
    medical_history TEXT,
    allergies TEXT,
    status ENUM('actif', 'inactif', 'décédé') DEFAULT 'actif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_patient_number (patient_number),
    INDEX idx_last_name (last_name),
    INDEX idx_phone (phone)
);

-- =====================================================
-- TABLE 3: SERVICES (Département/Spécialités)
-- =====================================================
CREATE TABLE services (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL UNIQUE,
    description TEXT,
    department_head_id INT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_head_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_name (name)
);

-- =====================================================
-- TABLE 4: TARIFS/PRIX DES SERVICES
-- =====================================================
CREATE TABLE service_prices (
    id INT PRIMARY KEY AUTO_INCREMENT,
    service_id INT NOT NULL,
    description VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    currency VARCHAR(3) DEFAULT 'CDF',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE,
    INDEX idx_service_id (service_id),
    UNIQUE KEY unique_service_description (service_id, description)
);

-- =====================================================
-- TABLE 5: CONSULTATIONS (Visites des patients)
-- =====================================================
CREATE TABLE consultations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    consultation_number VARCHAR(50) UNIQUE NOT NULL,
    patient_id INT NOT NULL,
    service_id INT NOT NULL,
    doctor_id INT,
    consultation_type ENUM('Consultation générale', 'Consultation spécialisée', 
                           'Laboratoire', 'Imagerie', 'Urgence', 'Nursing', 
                           'Ophtalmologie', 'Dentisterie', 'CPN', 'CPS', 'Autres') NOT NULL,
    consultation_date DATETIME NOT NULL,
    diagnosis TEXT,
    treatment_plan TEXT,
    status ENUM('En cours', 'Complétée', 'Annulée') DEFAULT 'En cours',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE RESTRICT,
    FOREIGN KEY (doctor_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_patient_id (patient_id),
    INDEX idx_service_id (service_id),
    INDEX idx_consultation_date (consultation_date),
    INDEX idx_status (status)
);

-- =====================================================
-- TABLE 6: HOSPITALISATIONS
-- =====================================================
CREATE TABLE hospitalizations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    hospitalization_number VARCHAR(50) UNIQUE NOT NULL,
    patient_id INT NOT NULL,
    service_id INT NOT NULL,
    admission_date DATETIME NOT NULL,
    discharge_date DATETIME,
    room_number VARCHAR(20),
    bed_number VARCHAR(20),
    diagnosis TEXT,
    doctor_id INT,
    status ENUM('Admis', 'Hospitalisé', 'Dischargé', 'Décédé') DEFAULT 'Admis',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE RESTRICT,
    FOREIGN KEY (doctor_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_patient_id (patient_id),
    INDEX idx_admission_date (admission_date),
    INDEX idx_status (status)
);

-- =====================================================
-- TABLE 7: PROCÉDURES/INTERVENTIONS CHIRURGICALES
-- =====================================================
CREATE TABLE surgical_procedures (
    id INT PRIMARY KEY AUTO_INCREMENT,
    procedure_number VARCHAR(50) UNIQUE NOT NULL,
    patient_id INT NOT NULL,
    service_id INT NOT NULL,
    surgeon_id INT,
    anesthesiologist_id INT,
    procedure_date DATETIME NOT NULL,
    procedure_type VARCHAR(150) NOT NULL,
    duration_minutes INT,
    description TEXT,
    status ENUM('Planifiée', 'En cours', 'Complétée', 'Annulée') DEFAULT 'Planifiée',
    complications TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE RESTRICT,
    FOREIGN KEY (surgeon_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (anesthesiologist_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_patient_id (patient_id),
    INDEX idx_procedure_date (procedure_date),
    INDEX idx_status (status)
);

-- =====================================================
-- TABLE 8: ARTICLES PHARMACEUTIQUES
-- =====================================================
CREATE TABLE pharmacy_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    item_code VARCHAR(50) UNIQUE NOT NULL,
    item_name VARCHAR(255) NOT NULL,
    description TEXT,
    unit_price DECIMAL(10, 2) NOT NULL,
    quantity_in_stock INT DEFAULT 0,
    unit_of_measure VARCHAR(20), -- comprimés, ml, unités, etc.
    expiration_date DATE,
    supplier VARCHAR(150),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_item_code (item_code),
    INDEX idx_item_name (item_name)
);

-- =====================================================
-- TABLE 9: PRESCRIPTION DE MÉDICAMENTS
-- =====================================================
CREATE TABLE prescriptions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    prescription_number VARCHAR(50) UNIQUE NOT NULL,
    consultation_id INT,
    hospitalization_id INT,
    patient_id INT NOT NULL,
    doctor_id INT,
    prescription_date DATETIME NOT NULL,
    status ENUM('Actif', 'Complété', 'Annulé') DEFAULT 'Actif',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (consultation_id) REFERENCES consultations(id) ON DELETE SET NULL,
    FOREIGN KEY (hospitalization_id) REFERENCES hospitalizations(id) ON DELETE SET NULL,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_patient_id (patient_id),
    INDEX idx_prescription_date (prescription_date),
    INDEX idx_status (status)
);

-- =====================================================
-- TABLE 10: DÉTAIL DES PRESCRIPTIONS
-- =====================================================
CREATE TABLE prescription_details (
    id INT PRIMARY KEY AUTO_INCREMENT,
    prescription_id INT NOT NULL,
    pharmacy_item_id INT NOT NULL,
    quantity INT NOT NULL,
    dosage VARCHAR(100),
    frequency VARCHAR(100),
    duration_days INT,
    unit_price DECIMAL(10, 2) NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    dispensed_quantity INT DEFAULT 0,
    FOREIGN KEY (prescription_id) REFERENCES prescriptions(id) ON DELETE CASCADE,
    FOREIGN KEY (pharmacy_item_id) REFERENCES pharmacy_items(id) ON DELETE RESTRICT,
    INDEX idx_prescription_id (prescription_id)
);

-- =====================================================
-- TABLE 11: TRANSACTIONS/FACTURATION
-- =====================================================
CREATE TABLE invoices (
    id INT PRIMARY KEY AUTO_INCREMENT,
    invoice_number VARCHAR(50) UNIQUE NOT NULL,
    patient_id INT NOT NULL,
    invoice_date DATE NOT NULL,
    due_date DATE,
    status ENUM('Brouillon', 'Émise', 'Payée', 'Partiellement payée', 'Annulée') DEFAULT 'Brouillon',
    subtotal DECIMAL(12, 2) NOT NULL DEFAULT 0,
    discount_amount DECIMAL(12, 2) DEFAULT 0,
    discount_percentage DECIMAL(5, 2) DEFAULT 0,
    tax_amount DECIMAL(12, 2) DEFAULT 0,
    total_amount DECIMAL(12, 2) NOT NULL DEFAULT 0,
    amount_paid DECIMAL(12, 2) DEFAULT 0,
    amount_due DECIMAL(12, 2) NOT NULL DEFAULT 0,
    payment_method VARCHAR(50),
    notes TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    paid_at DATETIME,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE RESTRICT,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_patient_id (patient_id),
    INDEX idx_invoice_date (invoice_date),
    INDEX idx_status (status),
    INDEX idx_invoice_number (invoice_number)
);

-- =====================================================
-- TABLE 12: DÉTAILS DES FACTURES
-- =====================================================
CREATE TABLE invoice_details (
    id INT PRIMARY KEY AUTO_INCREMENT,
    invoice_id INT NOT NULL,
    service_id INT,
    consultation_id INT,
    hospitalization_id INT,
    surgical_procedure_id INT,
    pharmacy_item_id INT,
    description VARCHAR(255) NOT NULL,
    quantity INT DEFAULT 1,
    unit_price DECIMAL(10, 2) NOT NULL,
    total_price DECIMAL(12, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL,
    FOREIGN KEY (consultation_id) REFERENCES consultations(id) ON DELETE SET NULL,
    FOREIGN KEY (hospitalization_id) REFERENCES hospitalizations(id) ON DELETE SET NULL,
    FOREIGN KEY (surgical_procedure_id) REFERENCES surgical_procedures(id) ON DELETE SET NULL,
    FOREIGN KEY (pharmacy_item_id) REFERENCES pharmacy_items(id) ON DELETE SET NULL,
    INDEX idx_invoice_id (invoice_id)
);

-- =====================================================
-- TABLE 13: PAIEMENTS
-- =====================================================
CREATE TABLE payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    payment_number VARCHAR(50) UNIQUE NOT NULL,
    invoice_id INT NOT NULL,
    patient_id INT NOT NULL,
    amount_paid DECIMAL(12, 2) NOT NULL,
    payment_date DATETIME NOT NULL,
    payment_method ENUM('Espèces', 'Chèque', 'Virement', 'Carte bancaire', 'Assurance') NOT NULL,
    reference_number VARCHAR(100),
    notes TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE RESTRICT,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE RESTRICT,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_invoice_id (invoice_id),
    INDEX idx_patient_id (patient_id),
    INDEX idx_payment_date (payment_date)
);

-- =====================================================
-- TABLE 14: AUDIT/LOGS
-- =====================================================
CREATE TABLE audit_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(255) NOT NULL,
    table_name VARCHAR(100),
    record_id INT,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_created_at (created_at),
    INDEX idx_table_name (table_name)
);

-- =====================================================
-- INSÉRER LES SERVICES
-- =====================================================
INSERT INTO services (name, description, is_active) VALUES
('Consultation générale', 'Consultation par le médecin généraliste', TRUE),
('Consultation spécialisée', 'Consultation par le médecin spécialiste', TRUE),
('Médecin en thèse', 'Consultation par le DM en thèse', TRUE),
('Laboratoire', 'Analyses et tests de laboratoire', TRUE),
('Maternité', 'Services de maternité et accouchement', TRUE),
('Pédiatrie', 'Services pédiatriques pour enfants', TRUE),
('Pharmacie', 'Services pharmaceutiques', TRUE),
('Salle d\'opération', 'Procédures chirurgicales', TRUE),
('Hospitalisation', 'Services d\'hospitalisation', TRUE),
('Ambulatoire', 'Soins ambulatoires', TRUE),
('Génécologie', 'Services génécologiques', TRUE),
('Chirurgie', 'Services chirurgicaux', TRUE),
('Médecine interne homme', 'Médecine interne (hommes)', TRUE),
('Médecine interne femme', 'Médecine interne (femmes)', TRUE),
('Urgence', 'Services d\'urgence', TRUE),
('Imagerie', 'Services d\'imagerie médicale', TRUE),
('Nursing', 'Services de nursing infirmiers', TRUE),
('Hygiène', 'Services d\'hygiène et nettoyage', TRUE),
('Ophtalmologie', 'Services ophtalmologiques', TRUE),
('Dentisterie', 'Services dentaires', TRUE),
('CPN', 'Consultation pré-natale', TRUE),
('CPS', 'Consultation pré-scolaire', TRUE);

-- =====================================================
-- INSÉRER UN UTILISATEUR ADMIN PAR DÉFAUT
-- =====================================================
INSERT INTO users (username, email, password, full_name, role, department, phone, is_active) VALUES
('admin', 'admin@rehoboth.cd', '$2y$10$Y2QDbKb.O7JKQW4.f.7XvO/p1c.Pk/jL3t8Kd8L4mUq7xGW9.e7ym', 'Administrateur', 'admin', 'Administration', '+243123456789', TRUE);

-- =====================================================
-- INSÉRER DES TARIFS PAR DÉFAUT POUR LES SERVICES
-- =====================================================
INSERT INTO service_prices (service_id, description, price, currency) VALUES
(1, 'Consultation générale', 50.00, 'CDF'),
(2, 'Consultation spécialisée', 100.00, 'CDF'),
(3, 'Consultation DM en thèse', 75.00, 'CDF'),
(4, 'Analyse de sang', 30.00, 'CDF'),
(5, 'Accouchement normal', 500.00, 'CDF'),
(6, 'Consultation pédiatrie', 45.00, 'CDF'),
(15, 'Consultation urgence', 150.00, 'CDF'),
(16, 'Radiographie', 80.00, 'CDF'),
(19, 'Consultation ophtalmologie', 60.00, 'CDF'),
(20, 'Consultation dentaire', 55.00, 'CDF');
