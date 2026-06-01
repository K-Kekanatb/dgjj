-- ============================================================
-- PoziFynda - Database Schema (MySQL / MariaDB - XAMPP)
-- ============================================================
-- Run this file first, then seed.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS pozifynda CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pozifynda;

-- ============================================================
-- TABLES
-- ============================================================

-- Users
CREATE TABLE users (
    id            CHAR(36)     NOT NULL PRIMARY KEY,
    email         VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name     VARCHAR(255) NOT NULL,
    role          ENUM('STUDENT', 'OWNER', 'ADMIN') NOT NULL DEFAULT 'STUDENT',
    phone         VARCHAR(20),
    is_active     TINYINT(1)   NOT NULL DEFAULT 1,
    created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Campuses
CREATE TABLE campuses (
    id          CHAR(36)       NOT NULL PRIMARY KEY,
    name        VARCHAR(255)   NOT NULL,
    city        VARCHAR(100)   NOT NULL,
    latitude    DECIMAL(10, 7) NOT NULL,
    longitude   DECIMAL(10, 7) NOT NULL,
    created_at  DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Listings
CREATE TABLE listings (
    id               CHAR(36)     NOT NULL PRIMARY KEY,
    owner_id         CHAR(36)     NOT NULL,
    campus_id        CHAR(36)     NOT NULL,
    name             VARCHAR(255) NOT NULL,
    address          VARCHAR(500) NOT NULL,
    description      TEXT,
    price_monthly    INT          NOT NULL CHECK (price_monthly >= 0),
    available_rooms  INT          NOT NULL DEFAULT 0 CHECK (available_rooms >= 0),
    nsfas_accredited TINYINT(1)   NOT NULL DEFAULT 0,
    backup_power     TINYINT(1)   NOT NULL DEFAULT 0,
    verified         TINYINT(1)   NOT NULL DEFAULT 0,
    status           ENUM('active', 'removed', 'suspended') NOT NULL DEFAULT 'active',
    latitude         DECIMAL(10, 7),
    longitude        DECIMAL(10, 7),
    created_at       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    verified_at      DATETIME,

    CONSTRAINT fk_listings_owner  FOREIGN KEY (owner_id)  REFERENCES users(id)    ON DELETE CASCADE,
    CONSTRAINT fk_listings_campus FOREIGN KEY (campus_id) REFERENCES campuses(id) ON DELETE RESTRICT
);

-- Listing Photos
CREATE TABLE listing_photos (
    id          CHAR(36)      NOT NULL PRIMARY KEY,
    listing_id  CHAR(36)      NOT NULL,
    url         VARCHAR(1000) NOT NULL,
    sort_order  INT           NOT NULL DEFAULT 0,
    created_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_photos_listing FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE
);

-- Verification Requests
CREATE TABLE verification_requests (
    id           CHAR(36)  NOT NULL PRIMARY KEY,
    listing_id   CHAR(36)  NOT NULL,
    submitted_by CHAR(36)  NOT NULL,
    status       ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    admin_id     CHAR(36),
    notes        TEXT,
    created_at   DATETIME  NOT NULL DEFAULT CURRENT_TIMESTAMP,
    decided_at   DATETIME,

    CONSTRAINT fk_verif_listing   FOREIGN KEY (listing_id)   REFERENCES listings(id) ON DELETE CASCADE,
    CONSTRAINT fk_verif_submitter FOREIGN KEY (submitted_by) REFERENCES users(id)    ON DELETE CASCADE,
    CONSTRAINT fk_verif_admin     FOREIGN KEY (admin_id)     REFERENCES users(id)    ON DELETE SET NULL
);

-- Enquiries
CREATE TABLE enquiries (
    id          CHAR(36)  NOT NULL PRIMARY KEY,
    listing_id  CHAR(36)  NOT NULL,
    student_id  CHAR(36)  NOT NULL,
    owner_id    CHAR(36)  NOT NULL,
    message     TEXT      NOT NULL,
    reply       TEXT,
    status      ENUM('new', 'replied', 'closed') NOT NULL DEFAULT 'new',
    created_at  DATETIME  NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME  NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_enq_listing FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE,
    CONSTRAINT fk_enq_student FOREIGN KEY (student_id) REFERENCES users(id)    ON DELETE CASCADE,
    CONSTRAINT fk_enq_owner   FOREIGN KEY (owner_id)   REFERENCES users(id)    ON DELETE CASCADE
);

-- Favourites
CREATE TABLE favourites (
    id          CHAR(36) NOT NULL PRIMARY KEY,
    listing_id  CHAR(36) NOT NULL,
    student_id  CHAR(36) NOT NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uq_favourites (listing_id, student_id),
    CONSTRAINT fk_fav_listing FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE,
    CONSTRAINT fk_fav_student FOREIGN KEY (student_id) REFERENCES users(id)    ON DELETE CASCADE
);

-- Reviews
CREATE TABLE reviews (
    id          CHAR(36) NOT NULL PRIMARY KEY,
    listing_id  CHAR(36) NOT NULL,
    student_id  CHAR(36) NOT NULL,
    rating      INT      NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment     TEXT,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uq_reviews (listing_id, student_id),
    CONSTRAINT fk_rev_listing FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE,
    CONSTRAINT fk_rev_student FOREIGN KEY (student_id) REFERENCES users(id)    ON DELETE CASCADE
);

-- Notifications
CREATE TABLE notifications (
    id          CHAR(36)     NOT NULL PRIMARY KEY,
    user_id     CHAR(36)     NOT NULL,
    title       VARCHAR(255) NOT NULL,
    body        TEXT         NOT NULL,
    type        VARCHAR(100) NOT NULL,
    `read`      TINYINT(1)   NOT NULL DEFAULT 0,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_notif_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================================
-- INDEXES
-- ============================================================

CREATE INDEX idx_listings_owner_id   ON listings(owner_id);
CREATE INDEX idx_listings_campus_id  ON listings(campus_id);
CREATE INDEX idx_listings_status     ON listings(status);
CREATE INDEX idx_listings_verified   ON listings(verified);
CREATE INDEX idx_listings_price      ON listings(price_monthly);

CREATE INDEX idx_photos_listing_id   ON listing_photos(listing_id);

CREATE INDEX idx_verif_listing_id    ON verification_requests(listing_id);
CREATE INDEX idx_verif_status        ON verification_requests(status);
CREATE INDEX idx_verif_admin_id      ON verification_requests(admin_id);

CREATE INDEX idx_enq_listing_id      ON enquiries(listing_id);
CREATE INDEX idx_enq_student_id      ON enquiries(student_id);
CREATE INDEX idx_enq_owner_id        ON enquiries(owner_id);
CREATE INDEX idx_enq_status          ON enquiries(status);

CREATE INDEX idx_fav_student_id      ON favourites(student_id);
CREATE INDEX idx_rev_listing_id      ON reviews(listing_id);

CREATE INDEX idx_notif_user_id       ON notifications(user_id);
CREATE INDEX idx_notif_read          ON notifications(user_id, `read`);
