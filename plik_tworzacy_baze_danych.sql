USE [master];
GO
IF NOT EXISTS (SELECT * FROM sys.databases WHERE name = 'B66')
    CREATE DATABASE [B66];
GO
USE [B66];
GO


IF OBJECT_ID('dbo.Zamowienia', 'U') IS NOT NULL DROP TABLE dbo.Zamowienia;
IF OBJECT_ID('dbo.Rezerwacje', 'U') IS NOT NULL DROP TABLE dbo.Rezerwacje;
IF OBJECT_ID('dbo.AtrybutyNieruchomosci', 'U') IS NOT NULL DROP TABLE dbo.AtrybutyNieruchomosci;
IF OBJECT_ID('dbo.Nieruchomosci', 'U') IS NOT NULL DROP TABLE dbo.Nieruchomosci;
IF OBJECT_ID('dbo.Klienci', 'U') IS NOT NULL DROP TABLE dbo.Klienci;
IF OBJECT_ID('dbo.Adresy', 'U') IS NOT NULL DROP TABLE dbo.Adresy;
IF OBJECT_ID('dbo.Pracownicy', 'U') IS NOT NULL DROP TABLE dbo.Pracownicy;
IF OBJECT_ID('dbo.Miejscowosci', 'U') IS NOT NULL DROP TABLE dbo.Miejscowosci;
IF OBJECT_ID('dbo.Atrybuty', 'U') IS NOT NULL DROP TABLE dbo.Atrybuty;
IF OBJECT_ID('dbo.Kategoria', 'U') IS NOT NULL DROP TABLE dbo.Kategoria;
IF OBJECT_ID('dbo.StatusyOfert', 'U') IS NOT NULL DROP TABLE dbo.StatusyOfert;
GO


CREATE TABLE dbo.Miejscowosci (
    IdMiejscowosci int IDENTITY(1,1) NOT NULL PRIMARY KEY,
    Nazwa varchar(50) NOT NULL CONSTRAINT UN_Miejscowosci_Nazwa UNIQUE
);

CREATE TABLE dbo.Adresy (
    IdAdresu int IDENTITY(1,1) NOT NULL PRIMARY KEY,
    Miejscowosc int NOT NULL,
    Ulica varchar(50) NOT NULL,
    NumerDomu varchar(10) NOT NULL,
    NumerLokalu varchar(10) NULL,
    KodPocztowy char(6) NOT NULL CONSTRAINT CK_Adresy_KodPocztowy CHECK (KodPocztowy LIKE '[0-9][0-9]-[0-9][0-9][0-9]')
);

CREATE TABLE dbo.Atrybuty (
    IdAtrybutu int IDENTITY(1,1) NOT NULL PRIMARY KEY,
    NazwaAtrybutu varchar(60) NOT NULL
);

CREATE TABLE dbo.Kategoria (
    IdKategorii int IDENTITY(1,1) NOT NULL PRIMARY KEY,
    Nazwa varchar(30) NOT NULL CONSTRAINT UN_Kategoria_Nazwa UNIQUE
);

CREATE TABLE dbo.Pracownicy (
    IdPracownika int IDENTITY(1,1) NOT NULL PRIMARY KEY,
    Imie varchar(20) NOT NULL,
    Nazwisko varchar(30) NOT NULL,
    NumerTelefonu varchar(9) NULL,
    Pesel char(11) NULL CONSTRAINT UN_Pracownicy_Pesel UNIQUE
);

CREATE TABLE dbo.Klienci (
    IdKlienta int IDENTITY(1,1) NOT NULL PRIMARY KEY,
    IdAdresu int NOT NULL,
    Imie varchar(20) NOT NULL,
    Nazwisko varchar(30) NOT NULL,
    AdresEmail varchar(50) NOT NULL,
    NumerTelefonu varchar(9) NOT NULL,
    DataRejestracji datetime NOT NULL DEFAULT (GETDATE())
);

CREATE TABLE dbo.StatusyOfert (
    IdStatusu int IDENTITY(1,1) NOT NULL PRIMARY KEY,
    NazwaStatusu varchar(25) NOT NULL CONSTRAINT UN_StatusyOfert_NazwaStatusu UNIQUE
);

CREATE TABLE dbo.Nieruchomosci (
    IdNieruchomosci int IDENTITY(1,1) NOT NULL PRIMARY KEY,
    IdKategorii int NOT NULL,
    IdAdresu int NOT NULL,
    IdPracownika int NOT NULL,
    IdStatusu int NOT NULL,
    NazwaOferty varchar(120) NOT NULL,
    Cena money NOT NULL CONSTRAINT CK_Nieruchomosci_Cena CHECK (Cena > 0),
    OpisOferty varchar(1500) NOT NULL,
    Powierzchnia decimal(10, 2) NOT NULL CONSTRAINT CK_Nieruchomosci_Powierzchnia CHECK (Powierzchnia > 0),
    DataDodania datetime NOT NULL DEFAULT (GETDATE())
);

CREATE TABLE dbo.AtrybutyNieruchomosci (
    IdNieruchomosci int NOT NULL,
    IdAtrybutu int NOT NULL,
    PRIMARY KEY (IdNieruchomosci, IdAtrybutu)
);

CREATE TABLE dbo.Rezerwacje (
    IdRezerwacji int IDENTITY(1,1) NOT NULL PRIMARY KEY,
    IdKlienta int NOT NULL,
    IdNieruchomosci int NOT NULL,
    DataSpotkania datetime NOT NULL,
    Uwagi varchar(500) NULL
);

CREATE TABLE dbo.Zamowienia (
    IdZamowienia int IDENTITY(1,1) NOT NULL PRIMARY KEY,
    IdKlienta int NOT NULL,
    IdNieruchomosci int NOT NULL,
    DataZamowienia datetime NOT NULL DEFAULT (GETDATE()),
    Cena money NOT NULL CONSTRAINT CK_Zamowienia_Cena CHECK (Cena > 0),
    Uwagi varchar(500) NULL
);
GO


ALTER TABLE dbo.Adresy ADD CONSTRAINT FK_Adresy_Miejscowosci FOREIGN KEY (Miejscowosc) REFERENCES dbo.Miejscowosci(IdMiejscowosci);
ALTER TABLE dbo.Klienci ADD CONSTRAINT FK_Klienci_Adresy FOREIGN KEY (IdAdresu) REFERENCES dbo.Adresy(IdAdresu);
ALTER TABLE dbo.Nieruchomosci ADD CONSTRAINT FK_Nieruchomosci_Adresy FOREIGN KEY (IdAdresu) REFERENCES dbo.Adresy(IdAdresu);
ALTER TABLE dbo.Nieruchomosci ADD CONSTRAINT FK_Nieruchomosci_Kategoria FOREIGN KEY (IdKategorii) REFERENCES dbo.Kategoria(IdKategorii);
ALTER TABLE dbo.Nieruchomosci ADD CONSTRAINT FK_Nieruchomosci_Pracownicy FOREIGN KEY (IdPracownika) REFERENCES dbo.Pracownicy(IdPracownika);
ALTER TABLE dbo.Nieruchomosci ADD CONSTRAINT FK_Nieruchomosci_StatusyOfert FOREIGN KEY (IdStatusu) REFERENCES dbo.StatusyOfert(IdStatusu);
ALTER TABLE dbo.AtrybutyNieruchomosci ADD CONSTRAINT FK_AtrybutyN_Atrybuty FOREIGN KEY (IdAtrybutu) REFERENCES dbo.Atrybuty(IdAtrybutu) ON DELETE CASCADE;
ALTER TABLE dbo.AtrybutyNieruchomosci ADD CONSTRAINT FK_AtrybutyN_Nieruchomosci FOREIGN KEY (IdNieruchomosci) REFERENCES dbo.Nieruchomosci(IdNieruchomosci) ON DELETE CASCADE;
ALTER TABLE dbo.Rezerwacje ADD CONSTRAINT FK_Rezerwacje_Klienci FOREIGN KEY (IdKlienta) REFERENCES dbo.Klienci(IdKlienta);
ALTER TABLE dbo.Rezerwacje ADD CONSTRAINT FK_Rezerwacje_Nieruchomosci FOREIGN KEY (IdNieruchomosci) REFERENCES dbo.Nieruchomosci(IdNieruchomosci) ON DELETE CASCADE;
ALTER TABLE dbo.Zamowienia ADD CONSTRAINT FK_Zamowienia_Klienci FOREIGN KEY (IdKlienta) REFERENCES dbo.Klienci(IdKlienta);
ALTER TABLE dbo.Zamowienia ADD CONSTRAINT FK_Zamowienia_Nieruchomosci FOREIGN KEY (IdNieruchomosci) REFERENCES dbo.Nieruchomosci(IdNieruchomosci);
GO


ALTER TABLE dbo.Klienci ADD CONSTRAINT CK_Klienci_Imie CHECK ((Imie NOT LIKE '%[0-9]%') AND (ASCII(UPPER(SUBSTRING(Imie, 1, 1))) = ASCII(SUBSTRING(Imie, 1, 1))));
ALTER TABLE dbo.Klienci ADD CONSTRAINT CK_Klienci_Nazwisko CHECK ((Nazwisko NOT LIKE '%[0-9]%') AND (ASCII(UPPER(SUBSTRING(Nazwisko, 1, 1))) = ASCII(SUBSTRING(Nazwisko, 1, 1))));
ALTER TABLE dbo.Klienci ADD CONSTRAINT CK_Klienci_AdresEmail CHECK ((AdresEmail LIKE '%_@%_.[a-z][a-z]%') AND (AdresEmail NOT LIKE '% %'));
ALTER TABLE dbo.Pracownicy ADD CONSTRAINT CK_Pracownicy_Imie CHECK ((Imie NOT LIKE '%[0-9]%') AND (ASCII(UPPER(SUBSTRING(Imie, 1, 1))) = ASCII(SUBSTRING(Imie, 1, 1))));
ALTER TABLE dbo.Pracownicy ADD CONSTRAINT CK_Pracownicy_Nazwisko CHECK ((Nazwisko NOT LIKE '%[0-9]%') AND (ASCII(UPPER(SUBSTRING(Nazwisko, 1, 1))) = ASCII(SUBSTRING(Nazwisko, 1, 1))));
GO


-- PROCEDURY PRZECHOWYWANE
CREATE PROCEDURE sp_Nieruchomosci_GetAll AS
BEGIN
    SELECT n.IdNieruchomosci, n.NazwaOferty, n.Cena, n.Powierzchnia, k.Nazwa AS KategoriaNazwa
    FROM Nieruchomosci n
    INNER JOIN Kategoria k ON n.IdKategorii = k.IdKategorii;
END;
GO

CREATE PROCEDURE sp_Nieruchomosci_GetById @Id INT AS
BEGIN
    SELECT * FROM Nieruchomosci WHERE IdNieruchomosci = @Id;
END;
GO

CREATE PROCEDURE sp_Kategoria_GetAll AS
BEGIN
    SELECT IdKategorii, Nazwa FROM Kategoria;
END;
GO

CREATE PROCEDURE sp_Nieruchomosci_Insert
    @IdKategorii INT, @NazwaOferty VARCHAR(120), @Cena MONEY, @OpisOferty VARCHAR(1500), @Powierzchnia DECIMAL(10,2)
AS
BEGIN
    INSERT INTO Nieruchomosci (IdKategorii, IdAdresu, IdPracownika, IdStatusu, NazwaOferty, Cena, OpisOferty, Powierzchnia, DataDodania)
    VALUES (@IdKategorii, 1, 1, 1, @NazwaOferty, @Cena, @OpisOferty, @Powierzchnia, GETDATE());
END;
GO

CREATE PROCEDURE sp_Nieruchomosci_Update
    @IdNieruchomosci INT, @IdKategorii INT, @NazwaOferty VARCHAR(120), @Cena MONEY, @OpisOferty VARCHAR(1500), @Powierzchnia DECIMAL(10,2)
AS
BEGIN
    UPDATE Nieruchomosci
    SET IdKategorii = @IdKategorii, NazwaOferty = @NazwaOferty, Cena = @Cena, OpisOferty = @OpisOferty, Powierzchnia = @Powierzchnia
    WHERE IdNieruchomosci = @IdNieruchomosci;
END;
GO

CREATE PROCEDURE sp_Nieruchomosci_Delete @Id INT AS
BEGIN
    DELETE FROM Nieruchomosci WHERE IdNieruchomosci = @Id;
END;
GO

INSERT INTO dbo.Miejscowosci (Nazwa) VALUES ('Kalisz');
INSERT INTO dbo.Adresy (Miejscowosc, Ulica, NumerDomu, KodPocztowy) VALUES (1, 'Nowy Świat', '1', '62-800');
INSERT INTO dbo.Pracownicy (Imie, Nazwisko) VALUES ('Jan', 'Rosik');
INSERT INTO dbo.StatusyOfert (NazwaStatusu) VALUES ('Aktywna');

INSERT INTO dbo.Kategoria (Nazwa) VALUES 
('Mieszkania'), ('Domy'), ('Działki'), ('Lokale użytkowe'), ('Garaże');

-- Pierwsza testowa nieruchomość
EXEC sp_Nieruchomosci_Insert 1, 'Mieszkanie w centrum', 350000, 'Przytulne mieszkanie 2-pokojowe', 45.50;
GO