CREATE TABLE MOVIES(
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    release_date DATE,
    synopsis TEXT,
    director VARCHAR(100) NOT NULL
);

INSERT INTO MOVIES (title, release_date, synopsis, director)
VALUES ("Charlie et la chocolaterie","2005-07-13", " La famille de Charlie Bucket vit dans une maisonnette tordue et 
en ruine, à l'ombre de la plus mystérieuse des usines : la chocolaterie Wonka. Tous les ouvriers ont été renvoyés il y a bien 
longtemps, pourtant le monde entier continue de 
déguster les délicieuses confiseries et chocolats Wonka en tous genres.","TIM BURTON");


CREATE TABLE STUDENT (
id INT AUTO_INCREMENT PRIMARY KEY,
lastname VARCHAR(100) NOT NULL,
firsname VARCHAR(100) NOT NULL,
birthday DATE,
email VARCHAR(100),
password VARCHAR(100),
  favourite_movie INT,
  FOREIGN KEY (favourite_movie) REFERENCES MOVIES(id)
  ON DELETE SET NULL
);

INSERT INTO STUDENT (lastname, firsname, birthday, email,password,favourite_movie)
VALUES ("JANVIER AUBRY","Elyzio", "2007-11-08","elyziojanvieraubry@gmail.com","password", 1),
("SASASI","Dessame","2007-11-20","jadoreelyziolemeilleur@toutpourmoiiii.com","password", 1);

CREATE TABLE PROJECT1 (
id INT AUTO_INCREMENT PRIMARY KEY,
lastname VARCHAR(100) NOT NULL,
firsname VARCHAR(100) NOT NULL,
birthday DATE,
email VARCHAR(100),
password VARCHAR(100)
);

INSERT INTO PROJECT1 (lastname, firsname, birthday, email, password)