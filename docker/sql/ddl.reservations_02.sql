SET NAMES utf8mb4;

DROP TABLE IF EXISTS `reservations`;
CREATE TABLE `reservations` (
                                `id` int(11) NOT NULL AUTO_INCREMENT,
                                `animalId` int(11) NOT NULL,
                                `name` varchar(100) NOT NULL,
                                `reservationDate` date NOT NULL,
                                `reservationTime` time NOT NULL,
                                PRIMARY KEY (`id`),
                                UNIQUE KEY `uq_reservations_term` (`animalId`, `reservationDate`, `reservationTime`),
                                CONSTRAINT `fk_reservations_animal` FOREIGN KEY (`animalId`) REFERENCES `animals` (`id`)
                                    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `reservations` (`animalId`, `name`, `reservationDate`, `reservationTime`)
VALUES (1, 'Jana Nováková', '2026-12-05', '10:00'),
       (1, 'Peter Kováč', '2026-12-05', '14:00'),
       (2, 'Martin Horváth', '2026-12-06', '09:00'),
       (3, 'Eva Malá', '2026-12-07', '11:00');
