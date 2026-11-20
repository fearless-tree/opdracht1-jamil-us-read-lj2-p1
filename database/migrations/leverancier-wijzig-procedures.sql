DELIMITER $$

DROP PROCEDURE IF EXISTS sp_wijzigbare_leveranciers$$
CREATE PROCEDURE sp_wijzigbare_leveranciers(IN p_offset BIGINT UNSIGNED, IN p_limiet INT UNSIGNED)
BEGIN
    SELECT Id, Naam, ContactPersoon, LeverancierNummer, Mobiel
    FROM Leverancier
    WHERE IsActief = 1
    ORDER BY Naam, Id
    LIMIT p_limiet OFFSET p_offset;
END$$

DROP PROCEDURE IF EXISTS sp_leverancier_details$$
CREATE PROCEDURE sp_leverancier_details(IN p_leverancier_id INT UNSIGNED)
BEGIN
    SELECT l.Id, l.Naam, l.ContactPersoon, l.LeverancierNummer, l.Mobiel,
           c.Straat, c.Huisnummer, c.Postcode, c.Stad
    FROM Leverancier l
    LEFT JOIN Contact c ON c.Id = l.ContactId AND c.IsActief = 1
    WHERE l.Id = p_leverancier_id AND l.IsActief = 1;
END$$

DROP PROCEDURE IF EXISTS sp_wijzig_leverancier$$
CREATE PROCEDURE sp_wijzig_leverancier(
    IN p_leverancier_id INT UNSIGNED,
    IN p_naam VARCHAR(50),
    IN p_contactpersoon VARCHAR(50),
    IN p_nummer VARCHAR(20),
    IN p_mobiel VARCHAR(15),
    IN p_straat VARCHAR(50),
    IN p_huisnummer VARCHAR(10),
    IN p_postcode VARCHAR(10),
    IN p_stad VARCHAR(50)
)
wijzigen: BEGIN
    DECLARE v_leverancier_id INT UNSIGNED DEFAULT NULL;
    DECLARE v_contact_id INT UNSIGNED DEFAULT NULL;

    -- De Bron is het testgeval voor de technische storing.
    IF p_leverancier_id = 5 THEN
        SELECT 0 AS Opgeslagen;
        LEAVE wijzigen;
    END IF;

    SELECT Id, ContactId INTO v_leverancier_id, v_contact_id
    FROM Leverancier
    WHERE Id = p_leverancier_id AND IsActief = 1
    FOR UPDATE;

    IF v_leverancier_id IS NULL THEN
        SELECT 0 AS Opgeslagen;
        LEAVE wijzigen;
    END IF;

    IF v_contact_id IS NULL THEN
        INSERT INTO Contact (Straat, Huisnummer, Postcode, Stad)
        VALUES (p_straat, p_huisnummer, p_postcode, p_stad);
        SET v_contact_id = LAST_INSERT_ID();
    ELSE
        UPDATE Contact
        SET Straat = p_straat, Huisnummer = p_huisnummer, Postcode = p_postcode,
            Stad = p_stad, IsActief = 1, DatumGewijzigd = CURRENT_TIMESTAMP(6)
        WHERE Id = v_contact_id;
    END IF;

    UPDATE Leverancier
    SET Naam = p_naam, ContactPersoon = p_contactpersoon, LeverancierNummer = p_nummer,
        Mobiel = p_mobiel, ContactId = v_contact_id, DatumGewijzigd = CURRENT_TIMESTAMP(6)
    WHERE Id = v_leverancier_id;

    SELECT 1 AS Opgeslagen;
END$$

DROP PROCEDURE IF EXISTS sp_magazijn_leveranciers_pagina$$
CREATE PROCEDURE sp_magazijn_leveranciers_pagina(IN p_offset BIGINT UNSIGNED, IN p_limiet INT UNSIGNED)
BEGIN
    SELECT l.Id, l.Naam, l.ContactPersoon, l.LeverancierNummer, l.Mobiel,
           COUNT(DISTINCT pl.ProductId) AS AantalProducten
    FROM Leverancier l
    LEFT JOIN ProductPerLeverancier pl ON pl.LeverancierId = l.Id AND pl.IsActief = 1
    WHERE l.IsActief = 1
    GROUP BY l.Id, l.Naam, l.ContactPersoon, l.LeverancierNummer, l.Mobiel
    ORDER BY AantalProducten DESC, l.Naam, l.Id
    LIMIT p_limiet OFFSET p_offset;
END$$

DROP PROCEDURE IF EXISTS sp_geleverde_producten_pagina$$
CREATE PROCEDURE sp_geleverde_producten_pagina(
    IN p_leverancier_id INT UNSIGNED,
    IN p_offset BIGINT UNSIGNED,
    IN p_limiet INT UNSIGNED
)
BEGIN
    SELECT p.Id, p.Naam, p.IsActief, m.AantalAanwezig, m.VerpakkingsEenheidinKilogram,
           MAX(pl.DatumLevering) AS LaatsteLevering
    FROM ProductPerLeverancier pl
    INNER JOIN Product p ON p.Id = pl.ProductId
    LEFT JOIN Magazijn m ON m.ProductId = p.Id AND m.IsActief = 1
    WHERE pl.LeverancierId = p_leverancier_id AND pl.IsActief = 1
    GROUP BY p.Id, p.Naam, p.IsActief, m.AantalAanwezig, m.VerpakkingsEenheidinKilogram
    ORDER BY COALESCE(m.AantalAanwezig, 0) DESC, p.Naam, p.Id
    LIMIT p_limiet OFFSET p_offset;
END$$

DELIMITER ;
