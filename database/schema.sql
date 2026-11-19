-- SPINNIN' – Datenbankschema (MySQL/MariaDB)
-- Datenbank: Runnin_M290_1
-- Reihenfolge: zuerst Tabellen ohne Fremdschlüssel, dann die abhängigen Tabellen.

CREATE TABLE kuenstler (
    kuenstler_id   INT AUTO_INCREMENT PRIMARY KEY,
    name           VARCHAR(100) NOT NULL,
    herkunftsland  VARCHAR(60)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE genre (
    genre_id     INT AUTO_INCREMENT PRIMARY KEY,
    bezeichnung  VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE standort (
    standort_id  INT AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(100) NOT NULL,
    adresse      VARCHAR(150) NOT NULL,
    plz          VARCHAR(10)  NOT NULL,
    ort          VARCHAR(80)  NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE kunde (
    kunde_id  INT AUTO_INCREMENT PRIMARY KEY,
    vorname   VARCHAR(50),
    nachname  VARCHAR(100) NOT NULL,
    email     VARCHAR(100) NOT NULL UNIQUE,
    telefon   VARCHAR(20)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
