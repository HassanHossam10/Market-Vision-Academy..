USE market_vision_academy;

-- Add enrolled_courses column if it doesn't exist
-- We use TEXT to store comma-separated course IDs (e.g., "course1,course2")
ALTER TABLE users ADD COLUMN enrolled_courses TEXT DEFAULT NULL;

-- Update the admin user to have access to everything (optional but helpful)
UPDATE users SET enrolled_courses = 'course1,course2' WHERE email = 'admin@admin.com';
