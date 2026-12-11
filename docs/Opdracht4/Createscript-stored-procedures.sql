-- **********************************************************************************
-- Stored procedures voor userstory 01: Overzicht Allergenen
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            11-12-2026      Silvan Sob                  New
-- **********************************************************************************/

DELIMITER $$

-- Step: 01
-- Goal: Alle actieve allergenen voor de keuzelijst, gesorteerd op naam
DROP PROCEDURE IF EXISTS sp_actieve_allergenen$$
CREATE PROCEDURE sp_actieve_allergenen()
BEGIN
    SELECT Id, Naam
    FROM Allergeen
    WHERE IsActief = 1
    ORDER BY Naam;
END$$

-- Step: 02
-- Goal: Het aantal regels in het overzicht, nodig voor de paginering.
--       Zonder allergeen (NULL) worden alle producten met allergenen geteld.
DROP PROCEDURE IF EXISTS sp_aantal_producten_met_allergeen$$
CREATE PROCEDURE sp_aantal_producten_met_allergeen(IN p_allergeen_id INT UNSIGNED)
BEGIN
    SELECT COUNT(*) AS Aantal
    FROM ProductPerAllergeen ppa
    INNER JOIN Product p ON p.Id = ppa.ProductId
    INNER JOIN Allergeen a ON a.Id = ppa.AllergeenId
    WHERE ppa.IsActief = 1
      AND p.IsActief = 1
      AND a.IsActief = 1
      AND (p_allergeen_id IS NULL OR a.Id = p_allergeen_id);
END$$

-- Step: 03
-- Goal: Een pagina van het overzicht met producten die allergenen bevatten,
--       gesorteerd (A-Z) op naam product
DROP PROCEDURE IF EXISTS sp_producten_met_allergeen$$
CREATE PROCEDURE sp_producten_met_allergeen(
    IN p_allergeen_id INT UNSIGNED,
    IN p_offset INT UNSIGNED,
    IN p_aantal INT UNSIGNED
)
BEGIN
    SELECT p.Id AS ProductId,
           p.Naam AS ProductNaam,
           a.Naam AS AllergeenNaam,
           a.Omschrijving,
           m.AantalAanwezig
    FROM ProductPerAllergeen ppa
    INNER JOIN Product p ON p.Id = ppa.ProductId
    INNER JOIN Allergeen a ON a.Id = ppa.AllergeenId
    LEFT JOIN Magazijn m ON m.ProductId = p.Id AND m.IsActief = 1
    WHERE ppa.IsActief = 1
      AND p.IsActief = 1
      AND a.IsActief = 1
      AND (p_allergeen_id IS NULL OR a.Id = p_allergeen_id)
    ORDER BY p.Naam, a.Naam
    LIMIT p_aantal OFFSET p_offset;
END$$

-- Step: 04
-- Goal: De gegevens van de leverancier van een product. Contact is een LEFT JOIN,
--       zodat ook een leverancier zonder adresgegevens wordt gevonden.
DROP PROCEDURE IF EXISTS sp_leverancier_van_product$$
CREATE PROCEDURE sp_leverancier_van_product(IN p_product_id INT UNSIGNED)
BEGIN
    SELECT l.Naam,
           l.ContactPersoon,
           l.Mobiel,
           c.Stad,
           c.Straat,
           c.Huisnummer
    FROM ProductPerLeverancier ppl
    INNER JOIN Leverancier l ON l.Id = ppl.LeverancierId
    LEFT JOIN Contact c ON c.Id = l.ContactId AND c.IsActief = 1
    WHERE ppl.ProductId = p_product_id
      AND ppl.IsActief = 1
      AND l.IsActief = 1
    ORDER BY ppl.DatumLevering DESC, ppl.Id DESC
    LIMIT 1;
END$$

DELIMITER ;
