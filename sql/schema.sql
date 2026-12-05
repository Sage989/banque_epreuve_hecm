-- Base : hecm_banque
CREATE DATABASE IF NOT EXISTS hecm_banque CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hecm_banque;

CREATE TABLE IF NOT EXISTS filieres (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(150) NOT NULL UNIQUE
);

-- Liste officielle des étudiants (importée par l'administration)
CREATE TABLE IF NOT EXISTS matricules_officiels (
  id INT AUTO_INCREMENT PRIMARY KEY,
  matricule VARCHAR(30) NOT NULL UNIQUE,
  nom VARCHAR(150) NULL,
  filiere_id INT NULL,
  cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (filiere_id) REFERENCES filieres(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS utilisateurs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  matricule VARCHAR(30) NULL UNIQUE,          -- UNIQUE : 1 matricule = 1 compte
  nom VARCHAR(150) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  mot_de_passe VARCHAR(255) NOT NULL,
  filiere_id INT NULL,
  role ENUM('etudiant','admin') NOT NULL DEFAULT 'etudiant',
  -- permissions des admins (ignorées pour les étudiants)
  permissions SET('matricules','inscriptions','comptes','epreuves') NOT NULL DEFAULT '',
  statut ENUM('actif','en_attente','suspendu','refuse') NOT NULL DEFAULT 'en_attente',
  consentement_le DATETIME NULL,               -- preuve horodatée du consentement
  consentement_version VARCHAR(20) NULL,       -- version des textes acceptés
  verifie TINYINT(1) NOT NULL DEFAULT 0,       -- 1 = matricule trouvé dans la liste officielle
  cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (filiere_id) REFERENCES filieres(id) ON DELETE SET NULL
);

-- Épreuves publiées par l'administration (fichier PDF stocké dans uploads/, servi uniquement aux connectés)
CREATE TABLE IF NOT EXISTS epreuves (
  id INT AUTO_INCREMENT PRIMARY KEY,
  filiere_id INT NOT NULL,
  niveau VARCHAR(50) NOT NULL,
  semestre VARCHAR(50) NOT NULL,
  matiere VARCHAR(150) NOT NULL,
  annee SMALLINT NOT NULL,
  fichier VARCHAR(100) NOT NULL,
  cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (filiere_id) REFERENCES filieres(id) ON DELETE CASCADE
);

-- Premier administrateur : créez-le avec setup_admin.php (voir README), puis supprimez ce fichier.
