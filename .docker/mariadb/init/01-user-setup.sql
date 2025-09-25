-- MariaDB User Setup Script
-- Create database and user with proper permissions

-- Create the database
CREATE DATABASE IF NOT EXISTS laravel_blog_dev DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Create the user and grant permissions
CREATE USER IF NOT EXISTS 'laravel_user'@'%' IDENTIFIED BY 'laravel_pass';

-- Grant all privileges on the database
GRANT ALL PRIVILEGES ON laravel_blog_dev.* TO 'laravel_user'@'%';

-- Flush privileges to apply changes
FLUSH PRIVILEGES;

-- Show created user
SELECT user, host FROM mysql.user WHERE user='laravel_user';