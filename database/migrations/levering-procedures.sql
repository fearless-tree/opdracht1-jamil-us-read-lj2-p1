DELIMITER $$

DROP PROCEDURE IF EXISTS sp_levering_product$$
CREATE PROCEDURE sp_levering_product(IN pLeverancierId INT UNSIGNED, IN pProductId INT UNSIGNED)
BEGIN
    SELECT p.Id, p.Naam, p.IsActief, m.AantalAanwezig
    FROM Product p
    LEFT JOIN Magazijn m ON m.ProductId = p.Id AND m.IsActief = 1
    WHERE p.Id = pProductId AND EXISTS (
        SELECT 1 FROM ProductPerLeverancier pl
        INNER JOIN Leverancier l ON l.Id = pl.LeverancierId AND l.IsActief = 1
        WHERE pl.LeverancierId = pLeverancierId AND pl.ProductId = p.Id AND pl.IsActief = 1
    );
END$$

DROP PROCEDURE IF EXISTS sp_toevoegen_levering$$
CREATE PROCEDURE sp_toevoegen_levering(
    IN pLeverancierId INT UNSIGNED,
    IN pProductId INT UNSIGNED,
    IN pAantal INT UNSIGNED,
    IN pEerstvolgendeLevering DATE
)
levering: BEGIN
    DECLARE productActief BOOLEAN DEFAULT NULL;
    DECLARE magazijnId INT UNSIGNED DEFAULT NULL;

    SELECT IsActief INTO productActief FROM Product WHERE Id = pProductId FOR UPDATE;

    IF productActief IS NULL OR NOT EXISTS (
        SELECT 1 FROM ProductPerLeverancier pl
        INNER JOIN Leverancier l ON l.Id = pl.LeverancierId AND l.IsActief = 1
        WHERE pl.LeverancierId = pLeverancierId AND pl.ProductId = pProductId AND pl.IsActief = 1
    ) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Dit product hoort niet bij deze leverancier';
    END IF;

    IF productActief = 0 THEN
        SELECT 0 AS Opgeslagen;
        LEAVE levering;
    END IF;

    IF pAantal IS NULL OR pAantal = 0 OR pEerstvolgendeLevering IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Vul een geldig aantal en een leverdatum in';
    END IF;

    SELECT Id INTO magazijnId FROM Magazijn WHERE ProductId = pProductId AND IsActief = 1 FOR UPDATE;

    IF magazijnId IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Er is geen magazijnregistratie voor dit product';
    END IF;

    UPDATE Magazijn
    SET AantalAanwezig = COALESCE(AantalAanwezig, 0) + pAantal,
        DatumGewijzigd = NOW(6)
    WHERE Id = magazijnId;

    INSERT INTO ProductPerLeverancier
        (LeverancierId, ProductId, DatumLevering, Aantal, DatumEerstvolgendeLevering,
         IsActief, DatumAangemaakt, DatumGewijzigd)
    VALUES
        (pLeverancierId, pProductId, CURDATE(), pAantal, pEerstvolgendeLevering, 1, NOW(6), NOW(6));

    SELECT 1 AS Opgeslagen;
END$$

DELIMITER ;
