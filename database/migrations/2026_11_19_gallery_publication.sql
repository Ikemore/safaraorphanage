USE orphanage_management;

ALTER TABLE gallery_images
    ADD COLUMN alt_text VARCHAR(255) NOT NULL DEFAULT '' AFTER caption,
    ADD COLUMN publication_status ENUM('draft','published','archived') NOT NULL DEFAULT 'draft' AFTER alt_text,
    ADD COLUMN consent_confirmed TINYINT(1) NOT NULL DEFAULT 0 AFTER publication_status,
    ADD KEY idx_gallery_images_publication (publication_status, consent_confirmed, created_at);
