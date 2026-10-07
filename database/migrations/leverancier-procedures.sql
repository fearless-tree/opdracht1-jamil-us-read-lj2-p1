DELIMITER $$

DROP PROCEDURE IF EXISTS sp_overzicht_leveranciers$$
CREATE PROCEDURE sp_overzicht_leveranciers()
BEGIN
    SELECT l.Id, l.Naam, l.ContactPersoon, l.LeverancierNummer, l.Mobiel,
           COUNT(DISTINCT pl.ProductId) AS AantalProducten
    FROM Leverancier l
    LEFT JOIN ProductPerLeverancier pl ON pl.LeverancierId = l.Id AND pl.IsActief = 1
    WHERE l.IsActief = 1
    GROUP BY l.Id, l.Naam, l.ContactPersoon, l.LeverancierNummer, l.Mobiel
    ORDER BY AantalProducten DESC, l.Naam;
END$$

DROP PROCEDURE IF EXISTS sp_geleverde_producten$$
CREATE PROCEDURE sp_geleverde_producten(IN leverancierId INT UNSIGNED)
BEGIN
    SELECT p.Id, p.Naam, p.IsActief, m.AantalAanwezig, m.VerpakkingsEenheidinKilogram,
           MAX(pl.DatumLevering) AS LaatsteLevering
    FROM ProductPerLeverancier pl
    INNER JOIN Product p ON p.Id = pl.ProductId
    LEFT JOIN Magazijn m ON m.ProductId = p.Id AND m.IsActief = 1
    WHERE pl.LeverancierId = leverancierId AND pl.IsActief = 1
    GROUP BY p.Id, p.Naam, p.IsActief, m.AantalAanwezig, m.VerpakkingsEenheidinKilogram
    ORDER BY COALESCE(m.AantalAanwezig, 0) DESC, p.Naam;
END$$

DELIMITER ;
