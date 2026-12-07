<?php

declare(strict_types=1);

require_once __DIR__ . '/Model.php';

class GalleryImage extends Model
{
    public static function findPublished(int $limit = 6): array
    {
        $limit = max(1, min($limit, 12));
        $stmt = self::db()->query(
            "SELECT image_id, file_name, caption, alt_text, created_at
             FROM gallery_images
             WHERE publication_status = 'published' AND consent_confirmed = 1
             ORDER BY created_at DESC
             LIMIT {$limit}"
        );

        return $stmt->fetchAll();
    }

    public static function findAllForAdmin(): array
    {
        $stmt = self::db()->query(
            'SELECT image_id, file_name, caption, alt_text, publication_status, consent_confirmed, created_at
             FROM gallery_images
             ORDER BY created_at DESC
             LIMIT 100'
        );

        return $stmt->fetchAll();
    }

    public static function findForDisplay(int $imageId): ?array
    {
        $stmt = self::db()->prepare(
            'SELECT file_name, publication_status, consent_confirmed
             FROM gallery_images
             WHERE image_id = :image_id'
        );
        $stmt->execute([':image_id' => $imageId]);
        $image = $stmt->fetch();

        return is_array($image) ? $image : null;
    }

    public static function add(string $path, string $caption, string $altText, bool $consentConfirmed): void
    {
        $db = self::db();
        $db->beginTransaction();

        try {
            $albumStmt = $db->prepare('SELECT album_id FROM gallery_albums WHERE name = :name LIMIT 1');
            $albumStmt->execute([':name' => 'Safara stories']);
            $albumId = $albumStmt->fetchColumn();

            if ($albumId === false) {
                $createAlbum = $db->prepare('INSERT INTO gallery_albums (name, description) VALUES (:name, :description)');
                $createAlbum->execute([
                    ':name' => 'Safara stories',
                    ':description' => 'Approved photographs shared by SafaraOrphanage.',
                ]);
                $albumId = (int) $db->lastInsertId();
            }

            $stmt = $db->prepare(
                "INSERT INTO gallery_images (album_id, file_name, caption, alt_text, publication_status, consent_confirmed)
                 VALUES (:album_id, :file_name, :caption, :alt_text, 'draft', :consent_confirmed)"
            );
            $stmt->execute([
                ':album_id' => (int) $albumId,
                ':file_name' => $path,
                ':caption' => $caption,
                ':alt_text' => $altText,
                ':consent_confirmed' => $consentConfirmed ? 1 : 0,
            ]);

            $db->commit();
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    public static function setPublicationStatus(int $imageId, string $status): bool
    {
        if (!in_array($status, ['draft', 'published', 'archived'], true)) {
            throw new InvalidArgumentException('Invalid gallery publication status.');
        }

        $stmt = self::db()->prepare(
            'UPDATE gallery_images
             SET publication_status = :status
             WHERE image_id = :image_id AND (:status_check != "published" OR consent_confirmed = 1)'
        );
        $stmt->execute([
            ':status' => $status,
            ':status_check' => $status,
            ':image_id' => $imageId,
        ]);

        if ($stmt->rowCount() > 0) {
            return true;
        }

        $check = self::db()->prepare(
            'SELECT publication_status, consent_confirmed FROM gallery_images WHERE image_id = :image_id'
        );
        $check->execute([':image_id' => $imageId]);
        $current = $check->fetch();

        return is_array($current)
            && $current['publication_status'] === $status
            && ($status !== 'published' || (int) $current['consent_confirmed'] === 1);
    }
}
