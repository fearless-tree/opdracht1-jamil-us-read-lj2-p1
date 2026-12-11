-- **********************************************************************************
-- Stored procedures voor userstory 01: Overzicht Allergenen
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            11-12-2026      fearless-tree               New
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

DELIMITER ;
