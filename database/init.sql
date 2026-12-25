USE iot_platform;

-- create tables ...
create table Locations (Id integer primary key not null auto_increment,
Nom varchar(255) not null,
Adresse varchar(255) not null,Description varchar(255) );

create table Devices (Id integer primary key not null auto_increment,Nom varchar(255) not null,
Numero_serie varchar(255) unique not null, Etat varchar(50) not null,Id_Locations integer not null ,
-- Definir une cle etrangere vers la table Locations
constraint fk_locations foreign key (Id_Locations) references Locations (Id)
ON DELETE CASCADE
);

alter table Devices add constraint chk_etat check (Etat in('En ligne','Hors ligne','En maintenance'));

create table Sensors (Id int primary key not null auto_increment ,Nom varchar(255) not null,Type varchar(50) not null,
Unite_mesure varchar(20) not null,Id_Devices int not null,
-- Definir une cle etrangere vers la table Devices
constraint fk_Devices foreign key (Id_Devices) references Devices (Id)
ON DELETE CASCADE 
);

create table Measurements (Id int primary key not null auto_increment,Valeur_Mesuree decimal(10,2) not null,
Date_Mesure datetime not null,Id_Sensors int not null,
-- Definir une cle etrangere vers la table Sensors
constraint fk_sensors foreign key (Id_Sensors) references Sensors (Id)
ON DELETE CASCADE 
);

create table AllGroup( Id INT PRIMARY KEY AUTO_INCREMENT, Nom VARCHAR(255) not null,Description varchar(255));

create table DEVICE_GROUP (Id_devices int not null,Id_Groups int not null ,
-- Definir une cle etrangere vers Devices
constraint fk_Devices_groups foreign key (Id_devices) references Devices (Id)
ON DELETE CASCADE,
-- Definir une cle etrangere vers Groups
constraint fk_Groups_device foreign key (Id_Groups) references AllGroup (Id)
ON DELETE CASCADE,
-- Definir une cle primaire composee des deux identifiants
-- Elle empeche les associations en double
constraint pk_device_group primary key (Id_devices,Id_Groups));

-- ajouter des données dans une table
INSERT INTO Locations (Nom, Adresse, Description) VALUES
('Salle Serveur', 'Agadir, Maroc', 'Salle contenant les serveurs'),
('Bureau Administration', 'Agadir, Maroc', 'Espace administratif'),
('Salle de reunion', 'Agadir, Maroc', 'Salle de reunion'),
('Entrepot', 'Inezgane, Maroc', 'Zone de stockage'),
('Laboratoire', 'Taroudant, Maroc', 'Laboratoire de tests');

INSERT INTO Devices (Nom, Numero_serie, Etat, Id_Locations) VALUES
('Passerelle IoT', 'IOT-001', 'En ligne', 1),
('Camera intelligente', 'IOT-002', 'En ligne', 2),
('Controleur thermique', 'IOT-003', 'Hors ligne', 3),
('Systeme surveillance', 'IOT-004', 'En maintenance', 4),
('Station meteo', 'IOT-005', 'En ligne', 5),
('Alarme connectee', 'IOT-006', 'En ligne', 1),
('Compteur intelligent', 'IOT-007', 'Hors ligne', 2);

INSERT INTO Sensors (Nom, Type, Unite_mesure, Id_Devices) VALUES
('Capteur temperature', 'Temperature', '°C', 1),
('Capteur humidite', 'Humidite', '%', 1),
('Capteur luminosite', 'Luminosite', 'Lux', 2),
('Capteur temperature', 'Temperature', '°C', 3),
('Capteur mouvement', 'Mouvement', 'Detection', 4),
('Capteur pression', 'Pression', 'hPa', 5),
('Capteur temperature', 'Temperature', '°C', 5),
('Capteur fumee', 'Fumee', 'ppm', 6),
('Capteur consommation', 'Energie', 'kWh', 7);

INSERT INTO Measurements (Valeur_Mesuree, Date_Mesure, Id_Sensors) VALUES
(25.50, '2026-12-15 08:00:00', 1),
(26.20, '2026-12-15 09:00:00', 1),
(45.00, '2026-12-15 08:00:00', 2),
(48.50, '2026-12-15 09:00:00', 2),
(350.00, '2026-12-15 08:30:00', 3),
(29.00, '2026-12-15 09:00:00', 4),
(1.00, '2026-12-15 09:15:00', 5),
(1013.25, '2026-12-15 08:00:00', 6),
(22.80, '2026-12-15 08:00:00', 7),
(12.00, '2026-12-15 08:30:00', 8),
(125.75, '2026-12-15 09:00:00', 9);

INSERT INTO AllGroup (Nom, Description) VALUES
('Securite', 'Equipements de securite et surveillance'),
('Climatisation', 'Equipements de controle de temperature'),
('Energie', 'Equipements de gestion energetique'),
('Environnement', 'Equipements de surveillance environnementale');

INSERT INTO DEVICE_GROUP (Id_devices, Id_Groups) VALUES
(1, 2),
(1, 4),
(2, 1),
(3, 2),
(4, 1),
(5, 4),
(6, 1),
(7, 3);


