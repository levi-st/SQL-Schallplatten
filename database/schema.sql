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

CREATE TABLE exemplar (
    exemplar_id      INT AUTO_INCREMENT PRIMARY KEY,
    verwendungsart   ENUM('verkauf', 'verleih') NOT NULL,
    zustand          ENUM('neu', 'sehr gut', 'gut', 'gebraucht') NOT NULL,
    verkaufspreis    DECIMAL(6,2),
    status           ENUM('verfuegbar', 'reserviert', 'ausgeliehen', 'verkauft') NOT NULL DEFAULT 'verfuegbar',
    schallplatte_id  INT NOT NULL,
    standort_id      INT NOT NULL,
    FOREIGN KEY (schallplatte_id) REFERENCES schallplatte(schallplatte_id),
    FOREIGN KEY (standort_id) REFERENCES standort(standort_id),
    -- Verkauf braucht einen Preis über 0, Verleih hat keinen Preis (nachträglich mit ALTER TABLE ergänzt)
    CONSTRAINT preis_regel CHECK (
        (verwendungsart = 'verkauf' AND verkaufspreis IS NOT NULL AND verkaufspreis > 0)
        OR (verwendungsart = 'verleih' AND verkaufspreis IS NULL)
    )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 'abgeholt' wurde nachträglich ergänzt (ALTER TABLE): reservierte Verkaufs-Exemplare, die abgeholt und gekauft wurden
CREATE TABLE reservierung (
    reservierung_id    INT AUTO_INCREMENT PRIMARY KEY,
    reserviert_am      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    abholfrist         DATE,
    ausgeliehen_am     DATE,
    faellig_am         DATE,
    zurueckgegeben_am  DATE,
    status             ENUM('reserviert', 'ausgeliehen', 'zurueckgegeben', 'storniert', 'abgeholt') NOT NULL DEFAULT 'reserviert',
    kunde_id           INT NOT NULL,
    exemplar_id        INT NOT NULL,
    FOREIGN KEY (kunde_id) REFERENCES kunde(kunde_id),
    FOREIGN KEY (exemplar_id) REFERENCES exemplar(exemplar_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
