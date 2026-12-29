SET NAMES utf8mb4;
START TRANSACTION;
INSERT INTO categorie(id,libelle) VALUES (1,'Informatique'),(2,'Audiovisuel'),(3,'Réseau');
INSERT INTO etiquette(id,libelle) VALUES (1,'Mobilité'),(2,'Studio');
INSERT INTO materiel(id,categorie_id,reference,nom,description,date_achat,valeur,etat) VALUES
(1,1,'PC-001','ThinkPad T14','16 Go de RAM, chargeur USB-C','2025-01-15',950,'en_service'),
(2,2,'CAM-002','Sony Alpha 6400','Boîtier et objectif 16–50 mm','2024-06-02',890,'en_service'),
(3,3,'NET-003','Kit Cisco','Deux commutateurs et câbles RJ45',NULL,480,'en_reparation'),
(4,2,'VID-004','Epson EB-X49','Lampe à remplacer',NULL,510,'hors_service'),
(5,1,'PC-005','Dell Latitude 5450','Écran 14 pouces','2025-05-01',1250,'en_service'),
(6,2,'MIC-006','Røde NT1','Microphone avec suspension',NULL,220,'en_service');
INSERT INTO materiel_etiquette(materiel_id,etiquette_id) VALUES (1,1),(2,1),(2,2),(6,2);
INSERT INTO emprunteur(id,nom,prenom,email) VALUES (1,'Martin','Inès','ines@example.org'),(2,'Diallo','Ali','ali@example.org');
INSERT INTO emprunt(materiel_id,emprunteur_id,date_emprunt,date_retour_prevue,date_retour) VALUES
(1,1,CURDATE()-INTERVAL 30 DAY,CURDATE()-INTERVAL 23 DAY,CURDATE()-INTERVAL 24 DAY),
(2,2,CURDATE()-INTERVAL 10 DAY,CURDATE()-INTERVAL 3 DAY,NULL),
(5,1,CURDATE(),CURDATE()+INTERVAL 7 DAY,NULL);
COMMIT;
