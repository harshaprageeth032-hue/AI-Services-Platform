
-- =====================================================================
-- Section 8: Least-privilege account used by the PHP web application
-- (change the password before using this outside a coursework demo)
-- =====================================================================
CREATE USER IF NOT EXISTS 'freelance_app'@'localhost' IDENTIFIED BY 'App@Freelance2026';
GRANT SELECT, INSERT, UPDATE, DELETE, EXECUTE ON ai_freelance_platform.* TO 'freelance_app'@'localhost';
FLUSH PRIVILEGES;
