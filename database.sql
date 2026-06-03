-- ============================================================
--  CRAVR — Database Schema v1
--  mysql -u root -p < database.sql
-- ============================================================


-- Users
CREATE TABLE IF NOT EXISTS users (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  email         VARCHAR(255) NOT NULL UNIQUE,
  username      VARCHAR(50)  NOT NULL UNIQUE,
  name          VARCHAR(100) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  bio           TEXT,
  avatar        VARCHAR(255) DEFAULT NULL,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Food categories
CREATE TABLE IF NOT EXISTS food_categories (
  id    INT AUTO_INCREMENT PRIMARY KEY,
  name  VARCHAR(60)  NOT NULL,
  emoji VARCHAR(10)  NOT NULL,
  color VARCHAR(20)  NOT NULL DEFAULT '#D4A017'
) ENGINE=InnoDB;

-- Taste tags
CREATE TABLE IF NOT EXISTS taste_tags (
  id    INT AUTO_INCREMENT PRIMARY KEY,
  name  VARCHAR(40) NOT NULL,
  emoji VARCHAR(10) NOT NULL,
  color VARCHAR(20) NOT NULL DEFAULT '#D4A017'
) ENGINE=InnoDB;

-- Posts
CREATE TABLE IF NOT EXISTS posts (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  user_id       INT NOT NULL,
  caption       TEXT,
  location_name VARCHAR(255),
  location_lat  DECIMAL(10,7),
  location_lng  DECIMAL(10,7),
  category_id   INT DEFAULT NULL,
  share_count   INT DEFAULT 0,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id)    REFERENCES users(id)           ON DELETE CASCADE,
  FOREIGN KEY (category_id) REFERENCES food_categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Post images (max 3)
CREATE TABLE IF NOT EXISTS post_images (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  post_id    INT NOT NULL,
  image_path VARCHAR(255) NOT NULL,
  order_num  TINYINT DEFAULT 0,
  FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Post taste tags (many-to-many)
CREATE TABLE IF NOT EXISTS post_taste_tags (
  post_id INT NOT NULL,
  tag_id  INT NOT NULL,
  PRIMARY KEY (post_id, tag_id),
  FOREIGN KEY (post_id) REFERENCES posts(id)       ON DELETE CASCADE,
  FOREIGN KEY (tag_id)  REFERENCES taste_tags(id)  ON DELETE CASCADE
) ENGINE=InnoDB;

-- Likes
CREATE TABLE IF NOT EXISTS likes (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT NOT NULL,
  post_id    INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_like (user_id, post_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Ratings (1–5 stars)
CREATE TABLE IF NOT EXISTS ratings (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT NOT NULL,
  post_id    INT NOT NULL,
  score      TINYINT NOT NULL CHECK (score BETWEEN 1 AND 5),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_rating (user_id, post_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Comments
CREATE TABLE IF NOT EXISTS comments (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT NOT NULL,
  post_id    INT NOT NULL,
  parent_id  INT DEFAULT NULL,
  content    TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id)   REFERENCES users(id)    ON DELETE CASCADE,
  FOREIGN KEY (post_id)   REFERENCES posts(id)    ON DELETE CASCADE,
  FOREIGN KEY (parent_id) REFERENCES comments(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Follows
CREATE TABLE IF NOT EXISTS follows (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  follower_id  INT NOT NULL,
  following_id INT NOT NULL,
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_follow (follower_id, following_id),
  FOREIGN KEY (follower_id)  REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (following_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Taste preference scores per user (auto-updated when rating)
CREATE TABLE IF NOT EXISTS user_taste_prefs (
  user_id INT NOT NULL,
  tag_id  INT NOT NULL,
  score   INT NOT NULL DEFAULT 0,
  PRIMARY KEY (user_id, tag_id),
  FOREIGN KEY (user_id) REFERENCES users(id)      ON DELETE CASCADE,
  FOREIGN KEY (tag_id)  REFERENCES taste_tags(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── Seed: Categories ──────────────────────────────────────────────
INSERT IGNORE INTO food_categories (name, emoji, color) VALUES
('Japanese',    '🍣', '#C0392B'),
('Italian',     '🍝', '#27AE60'),
('Korean',      '🫕', '#8E44AD'),
('Mexican',     '🌮', '#E67E22'),
('Street Food', '🌯', '#D35400'),
('Dessert',     '🍰', '#F39C12'),
('Breakfast',   '🍳', '#F1C40F'),
('Fine Dining', '🍽️', '#D4A017'),
('Seafood',     '🦐', '#2980B9'),
('BBQ',         '🔥', '#C0392B'),
('Vegan',       '🥗', '#27AE60'),
('Coffee',      '☕', '#795548'),
('Burgers',     '🍔', '#E74C3C'),
('Ramen',       '🍜', '#E91E63'),
('Bakery',      '🥐', '#FF9800'),
('Other',       '🍴', '#607D8B');

-- ── Seed: Taste Tags ──────────────────────────────────────────────
INSERT IGNORE INTO taste_tags (name, emoji, color) VALUES
('Spicy',   '🌶️', '#E63946'),
('Sweet',   '🍯', '#F4A261'),
('Savory',  '🧂', '#6D6875'),
('Umami',   '🍄', '#7B4F3E'),
('Sour',    '🍋', '#E9C46A'),
('Crispy',  '✨', '#D4A017'),
('Creamy',  '🧈', '#FFD166'),
('Fresh',   '🌿', '#2D6A4F'),
('Smoky',   '💨', '#495057'),
('Rich',    '💰', '#9C6B30');

-- ── Seed: Demo users (password: password) ────────────────────────
INSERT IGNORE INTO users (email, username, name, password_hash, bio) VALUES
('demo@cravr.com',  'foodie_demo', 'Food Explorer',  '$2y$10$TKh8H1.PfbuNIcJHM18/uuFzJNpuBFPEkn4fxWMBCXr2FeHxODGYK', 'Always hungry, always exploring 🍜'),
('chef@cravr.com',  'chef_demo',   'Chef Amateur',   '$2y$10$TKh8H1.PfbuNIcJHM18/uuFzJNpuBFPEkn4fxWMBCXr2FeHxODGYK', 'Cooking is my therapy 🔪❤️');
