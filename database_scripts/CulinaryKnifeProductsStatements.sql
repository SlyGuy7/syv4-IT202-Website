CREATE TABLE CulinaryKnifeProducts (
    ProductID         INT(11)        NOT NULL,
    ProductCode       VARCHAR(10)    NOT NULL   UNIQUE,
    ProductName       VARCHAR(255)   NOT NULL,
    Description       TEXT           NOT NULL,
    BladeMaterial     VARCHAR(50)    NOT NULL,
    CategoryID        INT(11)        NOT NULL,
    WholesalePrice    DECIMAL(10,2)  NOT NULL,
    ListPrice         DECIMAL(10,2)  NOT NULL,
    DateCreated       DATETIME       NOT NULL,
    PRIMARY KEY (ProductID),
    FOREIGN KEY (CategoryID) REFERENCES CulinaryKnifeCategories(CategoryID)
);
INSERT INTO CulinaryKnifeProducts (ProductID, ProductCode, ProductName, Description, BladeMaterial, CategoryID, WholesalePrice, ListPrice, DateCreated) VALUES
(1000, 'CHFKN8', '8-inch Chef\'s Knife', 'Professional-grade chef\'s knife with ergonomic handle.', 'Stainless Steel', 100, 49.99, 79.99, NOW()),
(2000, 'PAR4', '4-inch Paring Knife', 'Precision blade for peeling and small cuts.', 'High Carbon Steel', 200, 19.99, 29.99, NOW()),
(3000, 'BRD10', '10-inch Bread Knife', 'Serrated knife for slicing through bread without crushing.', 'Stainless Steel', 300, 24.99, 39.99, NOW()),
(4000, 'STKSET', 'Premium Steak Knife Set', 'Set of four high-quality steak knives.', 'Surgical Steel', 400, 39.99, 59.99, NOW()),
(5000, 'BUTKN', 'Stainless Steel Butter Knife', 'Elegant stainless steel butter knife for smooth spreading.', 'Stainless Steel', 500, 9.99, 19.99, NOW());

SELECT * from `CulinaryKnifeProducts`