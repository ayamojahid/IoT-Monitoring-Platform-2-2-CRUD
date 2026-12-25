
-- create tables ...

USE iot_platform;


CREATE TABLE Locations (
    idL INT AUTO_INCREMENT PRIMARY KEY,
    Nom VARCHAR(50) NOT NULL,
    Adresse VARCHAR(100),
    Description VARCHAR(100)
);

CREATE TABLE Devices (
    idD INT AUTO_INCREMENT PRIMARY KEY,
    NumeroSerie VARCHAR(50) UNIQUE NOT NULL,
    Nom VARCHAR(50) NOT NULL,
    etat enum('active' , 'inactive' , 'maintenance'),
    idLocations INT NOT NULL,
    CONSTRAINT FkLocations
    FOREIGN KEY (idLocations) REFERENCES Locations(idL)
    ON DELETE CASCADE
);

CREATE TABLE Sensors (
    IdSensors INT AUTO_INCREMENT PRIMARY KEY,
    Nom VARCHAR(50) NOT NULL,
    Type VARCHAR(50),
    unite VARCHAR(50),
    idDevice INT,
    CONSTRAINT FkDevices
    FOREIGN KEY (idDevice) REFERENCES Devices(idD)
    ON DELETE CASCADE
);

CREATE TABLE Mesures (
    IdMesures INT AUTO_INCREMENT PRIMARY KEY,
    ValeurMesure FLOAT NOT NULL,
    DateMesure DATETIME NOT NULL,
    IdSensor INT NOT NULL,
    CONSTRAINT FkSensor
    FOREIGN KEY (IdSensor) REFERENCES Sensors(IdSensors)
    ON DELETE CASCADE
);

CREATE TABLE Groupes (
    IdGroups INT AUTO_INCREMENT PRIMARY KEY,
    Nom VARCHAR(50) NOT NULL,
    Description VARCHAR(255)
);

CREATE TABLE DevicesGroupLink (
    IdDevGroupLink INT AUTO_INCREMENT PRIMARY KEY,
    idDevicesLink INT,
    idGroupsLink INT,
    CONSTRAINT FkIdDevices
    FOREIGN KEY (idDevicesLink) REFERENCES Devices(idD) 
    ON DELETE CASCADE ,
    CONSTRAINT FkIdGroups
    FOREIGN KEY (idGroupsLink) REFERENCES Groupes(IdGroups)
    ON DELETE CASCADE 
);


-- Donnees de test pour le schema de Aya (aya_DDL.sql)
-- A executer une seule fois, sur des tables vides.

USE iot_platform;

-- Pour recommencer a zero, decommenter ces lignes.
-- ATTENTION : elles suppriment toutes les donnees existantes.
-- DELETE FROM DevicesGroupLink;
-- DELETE FROM Mesures;
-- DELETE FROM Sensors;
-- DELETE FROM Devices;
-- DELETE FROM Groupes;
-- DELETE FROM Locations;




-- 1. Locations (location 6 has no equipment)
INSERT INTO Locations (idL, Nom, Adresse, Description) VALUES
(1, 'Casablanca Headquarters', '12 Zerktouni Boulevard, Casablanca', 'Administrative offices'),
(2, 'Tangier Warehouse', 'Free Zone, Tangier', 'Storage and cold room'),
(3, 'Kenitra Factory', 'Industrial Zone, Kenitra', 'Production site'),
(4, 'Rabat Data Center', 'Technopolis, Rabat', 'Server room'),
(5, 'Marrakech Agency', 'Gueliz District, Marrakech', 'Commercial agency'),
(6, 'Agadir Agency', 'Talborjt District, Agadir', 'Agency under construction'),
(7, 'Fes Office', 'Atlas District, Fes', 'Regional office'),
(8, 'Oujda Warehouse', 'Industrial Zone, Oujda', 'Equipment storage'),
(9, 'Mohammedia Factory', 'Industrial Zone, Mohammedia', 'Manufacturing site'),
(10, 'Tetouan Agency', 'City Center, Tetouan', 'Customer service office'),
(11, 'Safi Plant', 'Industrial Zone, Safi', 'Production facility');


-- 2. Devices (DEV-012 has no sensors)
INSERT INTO Devices (NumeroSerie, Nom, etat, idLocations) VALUES
('DEV-001', 'Roof Weather Station', 'active', 1),
('DEV-002', 'Room A Thermostat', 'active', 1),
('DEV-003', 'Air Quality Monitor', 'active', 1),
('DEV-004', 'Electricity Meter', 'active', 1),
('DEV-005', 'Cold Room Controller', 'active', 2),
('DEV-006', 'Warehouse Monitor', 'maintenance', 2),
('DEV-007', 'Vibration Analyzer', 'active', 3),
('DEV-008', 'Motor Controller', 'active', 3),
('DEV-009', 'Hydraulic Controller', 'active', 3),
('DEV-010', 'Furnace Controller', 'inactive', 3),
('DEV-011', 'Server Rack Monitor', 'active', 4),
('DEV-012', 'Network Gateway', 'inactive', 5),
('DEV-013', 'Fes Temperature Monitor', 'active', 7),
('DEV-014', 'Oujda Humidity Monitor', 'active', 8),
('DEV-015', 'Mohammedia Energy Meter', 'maintenance', 9),
('DEV-016', 'Tetouan Air Monitor', 'active', 10),
('DEV-017', 'Safi Pressure Controller', 'inactive', 11);


-- 3. Sensors (sensor 14 has no measurements)
INSERT INTO Sensors (IdSensors, Nom, Type, unite, idDevice) VALUES
(1, 'Outdoor Temperature', 'temperature', 'C', 1),
(2, 'Outdoor Humidity', 'humidity', '%', 1),
(3, 'Atmospheric Pressure', 'pressure', 'hPa', 1),
(4, 'Room A Temperature', 'temperature', 'C', 2),
(5, 'Office CO2', 'CO2', 'ppm', 3),
(6, 'Office Humidity', 'humidity', '%', 3),
(7, 'Power Consumption', 'power', 'kW', 4),
(8, 'Cold Room Temperature', 'temperature', 'C', 5),
(9, 'Warehouse Humidity', 'humidity', '%', 6),
(10, 'Machine Vibration', 'vibration', 'mm/s', 7),
(11, 'Motor Temperature', 'temperature', 'C', 8),
(12, 'Circuit Pressure', 'pressure', 'bar', 9),
(13, 'Server Rack Temperature', 'temperature', 'C', 11),
(14, 'Furnace Temperature', 'temperature', 'C', 10),
(15, 'Fes Temperature', 'temperature', 'C', 13),
(16, 'Oujda Humidity', 'humidity', '%', 14),
(17, 'Energy Consumption', 'power', 'kW', 15),
(18, 'Tetouan Air Quality', 'CO2', 'ppm', 16),
(19, 'Safi Pressure', 'pressure', 'bar', 17);


-- 4. Measurements
-- For sensors 4, 8 and 11, measurement IDs do not follow date order.
-- The latest measurement must be found using DateMesure, not the ID.
INSERT INTO Mesures (IdMesures, ValeurMesure, DateMesure, IdSensor) VALUES
(1, 14.5, '2026-12-01 08:00:00', 1),
(2, 18.0, '2026-12-01 14:00:00', 1),
(3, 13.5, '2026-12-02 08:00:00', 1),
(4, 17.0, '2026-12-02 14:00:00', 1),
(5, 72.0, '2026-12-01 08:00:00', 2),
(6, 60.0, '2026-12-01 14:00:00', 2),
(7, 75.0, '2026-12-02 08:00:00', 2),
(8, 1015.0, '2026-12-01 08:00:00', 3),
(9, 1018.5, '2026-12-01 14:00:00', 3),
(10, 1021.0, '2026-12-02 08:00:00', 3),
(11, 23.5, '2026-12-03 09:00:00', 4),
(12, 20.0, '2026-12-01 09:00:00', 4),
(13, 21.5, '2026-12-02 09:00:00', 4),
(14, 22.0, '2026-12-02 15:00:00', 4),
(15, 450.0, '2026-12-01 08:30:00', 5),
(16, 820.0, '2026-12-01 11:30:00', 5),
(17, 1250.0, '2026-12-01 16:30:00', 5),
(18, 480.0, '2026-12-02 08:30:00', 5),
(19, 45.0, '2026-12-01 08:30:00', 6),
(20, 48.0, '2026-12-01 11:30:00', 6),
(21, 51.0, '2026-12-01 16:30:00', 6),
(22, 12.5, '2026-12-01 10:00:00', 7),
(23, 18.0, '2026-12-01 18:00:00', 7),
(24, 14.5, '2026-12-02 10:00:00', 7),
(25, -18.0, '2026-12-01 06:00:00', 8),
(26, -15.5, '2026-12-03 06:00:00', 8),
(27, -19.0, '2026-12-01 18:00:00', 8),
(28, -17.5, '2026-12-02 06:00:00', 8),
(29, 55.0, '2026-12-01 07:00:00', 9),
(30, 58.5, '2026-12-02 07:00:00', 9),
(31, 62.0, '2026-12-03 07:00:00', 9),
(32, 2.5, '2026-12-01 09:15:00', 10),
(33, 3.0, '2026-12-02 09:15:00', 10),
(34, 6.5, '2026-12-03 09:15:00', 10),
(35, 65.0, '2026-12-01 10:00:00', 11),
(36, 88.0, '2026-12-02 16:00:00', 11),
(37, 71.0, '2026-12-01 16:00:00', 11),
(38, 76.0, '2026-12-02 10:00:00', 11),
(39, 5.5, '2026-12-01 10:30:00', 12),
(40, 6.0, '2026-12-02 10:30:00', 12),
(41, 6.5, '2026-12-03 10:30:00', 12),
(42, 22.0, '2026-12-01 00:00:00', 13),
(43, 24.5, '2026-12-02 00:00:00', 13),
(44, 27.0, '2026-12-03 00:00:00', 13),
(45, 19.5, '2026-12-03 08:00:00', 15),
(46, 68.0, '2026-12-03 09:00:00', 16),
(47, 35.5, '2026-12-03 10:00:00', 17),
(48, 620.0, '2026-12-03 11:00:00', 18),
(49, 7.5, '2026-12-03 12:00:00', 19);


-- 5. Groups (group 5 is empty)
INSERT INTO Groupes (IdGroups, Nom, Description) VALUES
(1, 'Climate Monitoring', 'Temperature, humidity and air quality'),
(2, 'Critical Equipment', 'Equipment requiring priority monitoring'),
(3, 'Production', 'Production line equipment'),
(4, 'Energy', 'Electricity consumption monitoring'),
(5, 'Pilot Project', 'Group reserved for future tests'),
(6, 'Fes Monitoring', 'Monitoring equipment in Fes'),
(7, 'Oujda Monitoring', 'Monitoring equipment in Oujda'),
(8, 'Energy Management', 'Energy monitoring and management'),
(9, 'Air Quality', 'Air quality monitoring'),
(10, 'Pressure Control', 'Pressure monitoring equipment');


-- 6. Equipment / Group Links (DEV-012 is not in any group)
INSERT INTO DevicesGroupLink (IdDevGroupLink, idDevicesLink, idGroupsLink) VALUES
(1, 1, 1),
(2, 2, 1),
(3, 3, 1),
(4, 5, 1),
(5, 6, 1),
(6, 11, 1),
(7, 5, 2),
(8, 8, 2),
(9, 9, 2),
(10, 11, 2),
(11, 7, 3),
(12, 8, 3),
(13, 9, 3),
(14, 10, 3),
(15, 4, 4),
(16, 8, 4),
(17, 13, 6),
(18, 14, 7),
(19, 15, 8),
(20, 16, 9),
(21, 17, 10);

