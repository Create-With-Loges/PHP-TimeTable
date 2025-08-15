CREATE DATABASE dayhour;

USE dayhour;

CREATE TABLE admin(
    id INT  ,
    username VARCHAR(25),
    password VARCHAR(25) PRIMARY KEY
    
);

CREATE TABLE staff(
    id INT ,
    username VARCHAR(25),
    password VARCHAR(25) PRIMARY KEY
);


CREATE TABLE day_hour_table (
    id INT ,
    day VARCHAR(10) UNIQUE,
    period1 VARCHAR(50),
    period2 VARCHAR(50),
    period3 VARCHAR(50),
    period4 VARCHAR(50),
    period5 VARCHAR(50)
    
);

INSERT INTO admin(username,password) values('TKS','TKS123');
INSERT INTO staff(username,password) values('NPR','NPR123');
INSERT INTO staff(username,password) values('S','S123');
INSERT INTO staff(username,password) values('KAP','KAP123');
INSERT INTO staff(username,password) values('AR','AR123');
INSERT INTO staff(username,password) values('AJ','AJ123');
INSERT INTO staff(username,password) values('TR','TR123');
INSERT INTO staff(username,password) values('TS','TS123');

