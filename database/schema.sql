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

CREATE TABLE schallplatte (
    schallplatte_id   INT AUTO_INCREMENT PRIMARY KEY,
    titel             VARCHAR(150) NOT NULL,
    erscheinungsjahr  YEAR,
    beschreibung      TEXT,
    bild_url          VARCHAR(255),
    kuenstler_id      INT NOT NULL,
    FOREIGN KEY (kuenstler_id) REFERENCES kuenstler(kuenstler_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Zwischentabelle für die n:m-Beziehung Schallplatte <-> Genre
CREATE TABLE schallplatte_genre (
    schallplatte_id  INT NOT NULL,
    genre_id         INT NOT NULL,
    PRIMARY KEY (schallplatte_id, genre_id),
    FOREIGN KEY (schallplatte_id) REFERENCES schallplatte(schallplatte_id) ON DELETE CASCADE,
    FOREIGN KEY (genre_id) REFERENCES genre(genre_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
