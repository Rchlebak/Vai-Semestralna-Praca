SET NAMES utf8mb4;

DROP TABLE IF EXISTS `treatments`;
CREATE TABLE `treatments` (
                              `id` int(11) NOT NULL AUTO_INCREMENT,
                              `animalId` int(11) NOT NULL,
                              `name` varchar(100) NOT NULL,
                              `treatmentDate` date NOT NULL,
                              PRIMARY KEY (`id`),
                              KEY `fk_treatments_animal` (`animalId`),
                              CONSTRAINT `fk_treatments_animal` FOREIGN KEY (`animalId`) REFERENCES `animals` (`id`)
                                  ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `treatments` (`animalId`, `name`, `treatmentDate`)
VALUES (1, 'Očkovanie proti besnote', '2026-03-12'),
       (1, 'Odčervenie', '2026-05-02'),
       (2, 'Čipovanie', '2026-04-20'),
       (3, 'Kastrácia', '2026-02-15');
