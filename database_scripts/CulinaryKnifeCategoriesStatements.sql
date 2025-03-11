CREATE TABLE CulinaryKnifeCategories (
    CategoryID         INT(11)        NOT NULL,
    CategoryCode       VARCHAR(10)    NOT NULL   UNIQUE,
    CategoryName       VARCHAR(255)   NOT NULL,
    AisleNumber       INT(11)        NOT NULL, 
    DateCreated        DATETIME       NOT NULL,
    PRIMARY KEY (CategoryID)
);
INSERT INTO CulinaryKnifeCategories (CategoryID, CategoryCode, CategoryName, AisleNumber, DateCreated) VALUES
(100, 'CHEF', 'Chef\'s Knife', 5, NOW()),
(200, 'PAR', 'Paring Knife', 3, NOW()),
(300, 'BREAD', 'Bread Knife', 4, NOW()),
(400, 'STEAK', 'Steak Knife Set', 6, NOW()),
(500, 'BUTTER', 'Butter Knife', 2, NOW());

SELECT * from `CulinaryKnifeCategories`