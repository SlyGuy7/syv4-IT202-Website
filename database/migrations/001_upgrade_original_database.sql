-- Run once against a database created by the original IT-202 scripts (e.g. the NJIT sql1 database)
-- before pointing the new app at it. Safe to run on data you want to keep.

-- password_hash() output is longer than the 64-character SHA-256 hashes the old scripts stored.
-- Existing SHA-256 passwords keep working and are upgraded automatically at each manager's next sign-in.
ALTER TABLE CulinaryKnifeSetManagers MODIFY password VARCHAR(255) NOT NULL;

-- Used to rate-limit failed sign-ins.
CREATE TABLE IF NOT EXISTS LoginAttempts (
    id          BIGINT       NOT NULL AUTO_INCREMENT,
    email       VARCHAR(255) NOT NULL,
    ip          VARCHAR(45)  NOT NULL,
    attemptedAt DATETIME     NOT NULL,
    PRIMARY KEY (id),
    KEY idx_attempt_email (email, attemptedAt),
    KEY idx_attempt_ip (ip, attemptedAt)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
