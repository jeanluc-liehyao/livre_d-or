DROP DATABASE livreor;
CREATE DATABASE IF NOT EXISTS livreor;
USE livreor;
CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(255),
    password VARCHAR(255)
);

CREATE TABLE commentaires (
    id INT AUTO_INCREMENT PRIMARY KEY,
    commentaire TEXT,
    id_utilisateur INT,
    date DATETIME,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id)
);
