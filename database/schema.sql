-- Culinary Knives Inventory — database schema (MySQL 8).
-- Table and column names match the original IT-202 database, so the app runs against either.

CREATE TABLE IF NOT EXISTS CulinaryKnifeCategories (
    CategoryID   INT          NOT NULL,
    CategoryCode VARCHAR(10)  NOT NULL,
    CategoryName VARCHAR(255) NOT NULL,
    AisleNumber  INT          NOT NULL,
    DateCreated  DATETIME     NOT NULL,
    PRIMARY KEY (CategoryID),
    UNIQUE KEY uq_category_code (CategoryCode),
    CONSTRAINT chk_aisle CHECK (AisleNumber >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS CulinaryKnifeProducts (
    ProductID      INT           NOT NULL,
    ProductCode    VARCHAR(10)   NOT NULL,
    ProductName    VARCHAR(255)  NOT NULL,
    Description    TEXT          NOT NULL,
    BladeMaterial  VARCHAR(50)   NOT NULL,
    CategoryID     INT           NOT NULL,
    WholesalePrice DECIMAL(10,2) NOT NULL,
    ListPrice      DECIMAL(10,2) NOT NULL,
    DateCreated    DATETIME      NOT NULL,
    PRIMARY KEY (ProductID),
    UNIQUE KEY uq_product_code (ProductCode),
    KEY idx_product_category (CategoryID),
    CONSTRAINT fk_product_category FOREIGN KEY (CategoryID) REFERENCES CulinaryKnifeCategories (CategoryID),
    CONSTRAINT chk_prices CHECK (WholesalePrice >= 0 AND ListPrice >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS CulinaryKnifeSetManagers (
    CulinaryKnifeSetManagerID INT          NOT NULL AUTO_INCREMENT,
    emailAddress              VARCHAR(255) NOT NULL,
    password                  VARCHAR(255) NOT NULL,  -- password_hash() output; legacy SHA-256 hashes still accepted
    pronouns                  VARCHAR(60)  NOT NULL DEFAULT '',
    firstName                 VARCHAR(60)  NOT NULL,
    lastName                  VARCHAR(60)  NOT NULL,
    dateCreated               DATETIME     NOT NULL,
    PRIMARY KEY (CulinaryKnifeSetManagerID),
    UNIQUE KEY uq_manager_email (emailAddress)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Failed sign-ins, used to rate-limit password guessing. Rows older than a day are pruned automatically.
CREATE TABLE IF NOT EXISTS LoginAttempts (
    id          BIGINT       NOT NULL AUTO_INCREMENT,
    email       VARCHAR(255) NOT NULL,
    ip          VARCHAR(45)  NOT NULL,
    attemptedAt DATETIME     NOT NULL,
    PRIMARY KEY (id),
    KEY idx_attempt_email (email, attemptedAt),
    KEY idx_attempt_ip (ip, attemptedAt)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
