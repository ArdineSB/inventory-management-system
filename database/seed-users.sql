-- Recreate users (terhapus oleh migrate:fresh)
SET FOREIGN_KEY_CHECKS=0;
TRUNCATE users;
TRUNCATE sessions;
SET FOREIGN_KEY_CHECKS=1;

INSERT INTO users (name, email, email_verified_at, password, type, created_at, updated_at) VALUES
  ('Ardine',     'asbimasakti@gmail.com', NOW(), '$2y$12$8xnJkwaSnFvNsQ5lM.1KZuAoMZOPPmA76n6NU9wcafd7D6XAr0vum', 'admin', NOW(), NOW()),
  ('Test Admin',  'testadmin@gmail.com',   NOW(), '$2y$12$8xnJkwaSnFvNsQ5lM.1KZuAoMZOPPmA76n6NU9wcafd7D6XAr0vum', 'admin', NOW(), NOW()),
  ('Test User',   'testuser@gmail.com',    NOW(), '$2y$12$8xnJkwaSnFvNsQ5lM.1KZuAoMZOPPmA76n6NU9wcafd7D6XAr0vum', 'user',  NOW(), NOW()),
  ('test_user',   'test@gmail.com',        NULL,  '$2y$12$8xnJkwaSnFvNsQ5lM.1KZuAoMZOPPmA76n6NU9wcafd7D6XAr0vum', 'user',  NOW(), NOW());
