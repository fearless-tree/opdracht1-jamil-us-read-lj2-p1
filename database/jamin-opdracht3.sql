-- Jamin opdracht 3. Importeren in een lege MySQL-database.
-- De afzonderlijke procedurebestanden staan in database/migrations.

DROP TABLE IF EXISTS ProductPerAllergeen;
DROP TABLE IF EXISTS ProductPerLeverancier;
DROP TABLE IF EXISTS Magazijn;
DROP TABLE IF EXISTS Leverancier;
DROP TABLE IF EXISTS Contact;
DROP TABLE IF EXISTS Product;
DROP TABLE IF EXISTS Allergeen;

-- Step: 01
-- Goal: Create table Product
--
-- **********************************************************************************
-- Version    Date          Author          Description
-- 01         12-09-2026    Silvan Bos      New
-- **********************************************************************************
-- Drop table Product
DROP TABLE IF EXISTS Product;
CREATE TABLE Product
(
    Id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY
    ,Naam VARCHAR(50) NOT NULL
    ,Barcode CHAR(13) NOT NULL UNIQUE
    ,IsActief BIT NOT NULL DEFAULT b'1'
    ,Opmerking VARCHAR(250) NULL
    ,DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ,DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB;

-- Step: 02
-- Goal: Fill table Product with data
--
-- **********************************************************************************
-- Version    Date          Author          Description
-- 01         12-09-2026    Silvan Bos      New
-- **********************************************************************************
INSERT INTO Product
(
  Naam
,Barcode
,IsActief
,Opmerking
,DatumAangemaakt
,DatumGewijzigd
)
VALUES
('Mintnopjes', '8719587231278', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,('Schoolkrijt', '8719587326713', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,('Honingdrop', '8719587327836', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,('Zure Beren', '8719587321441', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,('Cola Flesjes', '8719587321237', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,('Turtles', '8719587322245', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,('Witte Muizen', '8719587328256', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,('Reuzen Slangen', '8719587325641', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,('Zoute Rijen', '8719587322739', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,('Winegums', '8719587327527', 0, NULL, SYSDATE(6), SYSDATE(6))
     ,('Drop Munten', '8719587322345', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,('Kruis Drop', '8719587322265', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,('Zoute Ruitjes', '8719587323256', 1, NULL, SYSDATE(6), SYSDATE(6));

-- Step: 03
-- Goal: Create table Allergeen
--
-- **********************************************************************************
-- Version    Date          Author          Description
-- 01         12-09-2026    Silvan Bos      New
-- **********************************************************************************
-- Drop table Allergeen
DROP TABLE IF EXISTS Allergeen;
CREATE TABLE Allergeen
(
    Id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY
    ,Naam VARCHAR(50) NOT NULL
    ,Omschrijving VARCHAR(250) NOT NULL
    ,IsActief BIT NOT NULL DEFAULT b'1'
    ,Opmerking VARCHAR(250) NULL
    ,DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ,DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB;

-- Step: 04
-- Goal: Fill table Allergeen with data
--
-- **********************************************************************************
-- Version    Date          Author          Description
-- 01         12-09-2026    Silvan Bos      New
-- **********************************************************************************
INSERT INTO Allergeen
(
  Naam
,Omschrijving
,IsActief
,Opmerking
,DatumAangemaakt
,DatumGewijzigd
)
VALUES
('Gluten', 'Dit product bevat gluten', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,('Gelatine', 'Dit product bevat gelatine', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,('AZO-Kleurstof', 'Dit product bevat AZO-kleurstoffen', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,('Lactose', 'Dit product bevat lactose', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,('Soja', 'Dit product bevat soja', 1, NULL, SYSDATE(6), SYSDATE(6));

CREATE TABLE Contact
(
    Id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    Straat VARCHAR(50) NOT NULL,
    Huisnummer VARCHAR(10) NOT NULL,
    Postcode VARCHAR(10) NOT NULL,
    Stad VARCHAR(50) NOT NULL,
    IsActief BIT(1) NOT NULL DEFAULT b'1',
    Opmerking VARCHAR(250) NULL,
    DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB;

INSERT INTO Contact (Id, Straat, Huisnummer, Postcode, Stad)
VALUES
    (1, 'Van Gilslaan', '34', '1045CB', 'Hilvarenbeek'),
    (2, 'Den Dolderpad', '2', '1067RC', 'Utrecht'),
    (3, 'Fredo Raalteweg', '257', '1236OP', 'Nijmegen'),
    (4, 'Bertrand Russellhof', '21', '2034AP', 'Den Haag'),
    (5, 'Leon van Bonstraat', '213', '145XC', 'Lunteren'),
    (6, 'Bea van Lingenlaan', '234', '2197FG', 'Sint Pancras');

-- Step: 05
-- Goal: Create table Leverancier
--
-- **********************************************************************************
-- Version    Date          Author          Description
-- 01         12-09-2026    Silvan Bos      New
-- **********************************************************************************
-- Drop table Leverancier
DROP TABLE IF EXISTS Leverancier;
CREATE TABLE Leverancier
(
    Id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY
    ,Naam VARCHAR(50) NOT NULL
    ,ContactPersoon VARCHAR(50) NOT NULL
    ,LeverancierNummer VARCHAR(20) NOT NULL
    ,Mobiel VARCHAR(15) NOT NULL
    ,ContactId INT UNSIGNED NULL UNIQUE
    ,CONSTRAINT leverancier_contactid_foreign FOREIGN KEY (ContactId) REFERENCES Contact(Id) ON DELETE RESTRICT
    ,IsActief BIT NOT NULL DEFAULT b'1'
    ,Opmerking VARCHAR(250) NULL
    ,DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ,DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB;

-- Step: 06
-- Goal: Fill table Leverancier with data
--
-- **********************************************************************************
-- Version    Date          Author          Description
-- 01         12-09-2026    Silvan Bos      New
-- **********************************************************************************
INSERT INTO Leverancier
(
  Naam
,ContactPersoon
,LeverancierNummer
,Mobiel
,ContactId
,IsActief
,Opmerking
,DatumAangemaakt
,DatumGewijzigd
)
VALUES
('Venco', 'Bert van Linge', 'L1029384719', '06-28493827', 1, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,('Astra Sweets', 'Jasper del Monte', 'L1029284315', '06-39398734', 2, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,('Haribo', 'Sven Stalman', 'L1029324748', '06-24383291', 3, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,('Basset', 'Joyce Stelterberg', 'L1023845773', '06-48293823', 4, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,('De Bron', 'Remco Veenstra', 'L1023857736', '06-34291234', 5, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,('Quality Street', 'Johan Nooij', 'L1029234586', '06-23458456', 6, 1, NULL, SYSDATE(6), SYSDATE(6));

-- Step: 07
-- Goal: Create table Magazijn
--
-- **********************************************************************************
-- Version    Date          Author          Description
-- 01         12-09-2026    Silvan Bos      New
-- **********************************************************************************
-- Drop table Magazijn
DROP TABLE IF EXISTS Magazijn;
CREATE TABLE Magazijn
(
    Id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY
    ,ProductId INT UNSIGNED NOT NULL UNIQUE
    ,VerpakkingsEenheidinKilogram DECIMAL(6,2) NOT NULL
    ,AantalAanwezig INT UNSIGNED NULL
    ,CONSTRAINT fk_magazijn_product FOREIGN KEY (ProductId) REFERENCES Product(Id)
    ,IsActief BIT NOT NULL DEFAULT b'1'
    ,Opmerking VARCHAR(250) NULL
    ,DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ,DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB;

-- Step: 08
-- Goal: Fill table Magazijn with data
--
-- **********************************************************************************
-- Version    Date          Author          Description
-- 01         12-09-2026    Silvan Bos      New
-- **********************************************************************************
INSERT INTO Magazijn
(
  ProductId
,VerpakkingsEenheidinKilogram
,AantalAanwezig
,IsActief
,Opmerking
,DatumAangemaakt
,DatumGewijzigd
)
VALUES
(1, 5, 453, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(2, 2.5, 400, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(3, 5, 1, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(4, 1, 800, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(5, 3, 234, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(6, 2, 345, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(7, 1, 795, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(8, 10, 233, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(9, 2.5, 123, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(10, 3, NULL, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(11, 2, 367, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(12, 1, 467, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(13, 5, 20, 1, NULL, SYSDATE(6), SYSDATE(6));

-- Step: 09
-- Goal: Create table ProductPerAllergeen
--
-- **********************************************************************************
-- Version    Date          Author          Description
-- 01         12-09-2026    Silvan Bos      New
-- **********************************************************************************
-- Drop table ProductPerAllergeen
DROP TABLE IF EXISTS ProductPerAllergeen;
CREATE TABLE ProductPerAllergeen
(
    Id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY
    ,ProductId INT UNSIGNED NOT NULL
    ,AllergeenId INT UNSIGNED NOT NULL
    ,CONSTRAINT fk_pa_product FOREIGN KEY (ProductId) REFERENCES Product(Id)
    ,CONSTRAINT fk_pa_allergeen FOREIGN KEY (AllergeenId) REFERENCES Allergeen(Id)
    ,IsActief BIT NOT NULL DEFAULT b'1'
    ,Opmerking VARCHAR(250) NULL
    ,DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ,DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB;

-- Step: 10
-- Goal: Fill table ProductPerAllergeen with data
--
-- **********************************************************************************
-- Version    Date          Author          Description
-- 01         12-09-2026    Silvan Bos      New
-- **********************************************************************************
INSERT INTO ProductPerAllergeen
(
  ProductId
,AllergeenId
,IsActief
,Opmerking
,DatumAangemaakt
,DatumGewijzigd
)
VALUES
(1, 2, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(1, 1, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(1, 3, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(3, 4, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(6, 5, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(9, 2, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(9, 5, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(10, 2, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(12, 4, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(13, 1, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(13, 4, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(13, 5, 1, NULL, SYSDATE(6), SYSDATE(6));

-- Step: 11
-- Goal: Create table ProductPerLeverancier
--
-- **********************************************************************************
-- Version    Date          Author          Description
-- 01         12-09-2026    Silvan Bos      New
-- **********************************************************************************
-- Drop table ProductPerLeverancier
DROP TABLE IF EXISTS ProductPerLeverancier;
CREATE TABLE ProductPerLeverancier
(
    Id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY
    ,LeverancierId INT UNSIGNED NOT NULL
    ,ProductId INT UNSIGNED NOT NULL
    ,DatumLevering DATE NOT NULL
    ,Aantal INT UNSIGNED NOT NULL
    ,DatumEerstvolgendeLevering DATE NULL
    ,CONSTRAINT fk_pl_leverancier FOREIGN KEY (LeverancierId) REFERENCES Leverancier(Id)
    ,CONSTRAINT fk_pl_product FOREIGN KEY (ProductId) REFERENCES Product(Id)
    ,IsActief BIT NOT NULL DEFAULT b'1'
    ,Opmerking VARCHAR(250) NULL
    ,DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ,DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB;

-- Step: 12
-- Goal: Fill table ProductPerLeverancier with data
--
-- **********************************************************************************
-- Version    Date          Author          Description
-- 01         12-09-2026    Silvan Bos      New
-- **********************************************************************************
INSERT INTO ProductPerLeverancier
(
  LeverancierId
,ProductId
,DatumLevering
,Aantal
,DatumEerstvolgendeLevering
,IsActief
,Opmerking
,DatumAangemaakt
,DatumGewijzigd
)
VALUES
(1, 1, '2023-04-09', 23, '2023-04-16', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(1, 1, '2023-04-18', 21, '2023-04-25', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(1, 2, '2023-04-09', 12, '2023-04-16', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(1, 3, '2023-04-10', 11, '2023-04-17', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(2, 4, '2023-04-14', 16, '2023-04-21', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(2, 4, '2023-04-21', 23, '2023-04-28', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(2, 5, '2023-04-14', 45, '2023-04-21', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(2, 6, '2023-04-14', 30, '2023-04-21', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(3, 7, '2023-04-12', 12, '2023-04-19', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(3, 7, '2023-04-19', 23, '2023-04-26', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(3, 8, '2023-04-10', 12, '2023-04-17', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(3, 9, '2023-04-11', 1, '2023-04-18', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(4, 10, '2023-04-16', 24, '2023-04-30', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(5, 11, '2023-04-10', 47, '2023-04-17', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(5, 11, '2023-04-19', 60, '2023-04-26', 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(5, 12, '2023-04-11', 45, NULL, 1, NULL, SYSDATE(6), SYSDATE(6))
     ,(5, 13, '2023-04-12', 23, NULL, 1, NULL, SYSDATE(6), SYSDATE(6));
