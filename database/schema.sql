CREATE DATABASE IF NOT EXISTS nador_jobs
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE nador_jobs;

CREATE TABLE users (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  email         VARCHAR(150) NOT NULL UNIQUE,
  mot_de_passe  VARCHAR(255) NOT NULL,
  role          ENUM('etudiant', 'entreprise', 'admin') NOT NULL,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE profils_etudiants (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT NOT NULL UNIQUE,
  nom         VARCHAR(100) NOT NULL,
  filiere     VARCHAR(100),
  ville       VARCHAR(100),
  cv_fichier  VARCHAR(255),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE profils_entreprises (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  user_id      INT NOT NULL UNIQUE,
  nom_societe  VARCHAR(150) NOT NULL,
  secteur      VARCHAR(100),
  ville        VARCHAR(100),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE offres (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  entreprise_id  INT NOT NULL,
  titre          VARCHAR(150) NOT NULL,
  description    TEXT NOT NULL,
  ville          VARCHAR(100),
  duree          VARCHAR(50),
  created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (entreprise_id) REFERENCES profils_entreprises(id) ON DELETE CASCADE
);

CREATE TABLE candidatures (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  offre_id     INT NOT NULL,
  etudiant_id  INT NOT NULL,
  statut       ENUM('en_attente', 'accepte', 'refuse') NOT NULL DEFAULT 'en_attente',
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE (offre_id, etudiant_id),
  FOREIGN KEY (offre_id)    REFERENCES offres(id)            ON DELETE CASCADE,
  FOREIGN KEY (etudiant_id) REFERENCES profils_etudiants(id) ON DELETE CASCADE
);
