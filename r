CREATE DATABASE music_awards;

USE music_awards;

CREATE TABLE nominees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    category VARCHAR(100),
    image VARCHAR(255),
    votes INT DEFAULT 0
);

CREATE TABLE votes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nominee_id INT,
    email VARCHAR(150),
    votes INT,
    reference VARCHAR(150) UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample nominees
INSERT INTO nominees (name, category, image) VALUES
('King Jay', 'Best Artist', 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f'),
('Queen Lisa', 'Best Female Artist', 'https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91'),
('DJ Sonic', 'Best DJ', 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4');