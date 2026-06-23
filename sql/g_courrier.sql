-- ============================================
-- Base de données : g_courrier
-- Projet : G-Courrier
-- ============================================

CREATE DATABASE IF NOT EXISTS g_courrier CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE g_courrier;

-- --------------------------------------------
-- Table : utilisateurs
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_complet VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'utilisateur'
) ENGINE=InnoDB;

-- --------------------------------------------
-- Table : courriers
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS courriers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reference VARCHAR(50) NOT NULL UNIQUE,
    type_courrier VARCHAR(20) NOT NULL,
    expediteur_destinataire VARCHAR(150) NOT NULL,
    objet TEXT NOT NULL,
    priorite VARCHAR(20) DEFAULT 'Normale',
    date_reception DATE NOT NULL,
    cree_par INT NOT NULL,
    FOREIGN KEY (cree_par) REFERENCES utilisateurs(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- --------------------------------------------
-- Utilisateur administrateur par défaut
-- Email    : admin@monprojet.com
-- Mot de passe : password
-- --------------------------------------------
INSERT INTO utilisateurs (nom_complet, email, mot_de_passe, role) VALUES
('Administrateur', 'admin@monprojet.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
