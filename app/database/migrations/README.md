# Database migrations

Run the relevant migrations against the `badminton` database before using the feature it supports.

For an existing Compose database, open phpMyAdmin at `http://localhost:8080`, select the `badminton` database, and import the migration file. The customer equipment migration creates one `customer_equipment` table, migrates records from the previous racket, shoe, and stringing tables when present, then removes those old tables. It can be safely re-run.

- `20261121_customer_equipment.sql`: stores rackets, shoes, and per-racket stringing history in `customer_equipment`.
- `20261129_website_learning.sql`: creates website learning accounts, lesson progress and login/registration throttling tables.
- `20261129_website_learning_content.sql`: creates website learning roadmaps and lessons. Run after the learning account migration.
- `20261130_website_learning_video_provider.sql`: one-time upgrade for existing `learning_lessons` tables with a `youtube_id` column. It preserves current YouTube IDs and changes the lesson video fields to provider and ID. Back up the database first; do not run it on a fresh database.
- `20261129_rename_learning_tables.sql`: one-time upgrade for databases containing all five old `website_learning_*` tables. Run it before the two learning creation scripts; do not run it on a fresh database. It fails without changing tables if any old table is missing or a new name already exists.
- `20261222_ai_chat.sql`: creates `ai_conversations` and `ai_messages` for the admin AI assistant, and `ai_chat_attempts` for throttling the public website chat. It can be safely re-run.
