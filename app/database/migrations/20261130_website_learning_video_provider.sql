ALTER TABLE learning_lessons
    ADD COLUMN video_provider ENUM('youtube', 'tiktok') NOT NULL DEFAULT 'youtube' AFTER description,
    ADD COLUMN video_id VARCHAR(32) CHARACTER SET ascii COLLATE ascii_bin NULL AFTER video_provider;

UPDATE learning_lessons
SET video_id = youtube_id;

ALTER TABLE learning_lessons
    MODIFY COLUMN video_id VARCHAR(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    DROP COLUMN youtube_id;
