-- Active: 1737643274578@@sql1.njit.edu@3306@syv4
-- Create the CulinaryKnifeSetManagers table
CREATE TABLE CulinaryKnifeSetManagers (
    CulinaryKnifeSetManagerID INT(11) NOT NULL AUTO_INCREMENT,
    emailAddress VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(64) NOT NULL,
    pronouns VARCHAR(60) NOT NULL,
    firstName VARCHAR(60) NOT NULL,
    lastName VARCHAR(60) NOT NULL,
    dateCreated DATETIME NOT NULL,
    PRIMARY KEY (CulinaryKnifeSetManagerID)
);

-- Insert statements for store managers
INSERT INTO CulinaryKnifeSetManagers
(emailAddress, password, pronouns, firstName, lastName, dateCreated)
VALUES
('john@culinaryknives.com', SHA2('securePass123', 256), 'He/Him', 'John', 'Doe', NOW());

INSERT INTO CulinaryKnifeSetManagers
(emailAddress, password, pronouns, firstName, lastName, dateCreated)
VALUES
('jane@culinaryknives.com', SHA2('anotherSecurePass', 256), 'She/Her', 'Jane', 'Smith', NOW());

INSERT INTO CulinaryKnifeSetManagers
(emailAddress, password, pronouns, firstName, lastName, dateCreated)
VALUES
('alex@culinaryknives.com', SHA2('yetAnotherPass', 256), 'He/Him', 'Alex', 'Johnson', NOW());
