-- Schema & seed for Smart Donation (MySQL)

DROP TABLE IF EXISTS reports;
DROP TABLE IF EXISTS donations;
DROP TABLE IF EXISTS requests;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('donor','ngo','admin') NOT NULL DEFAULT 'donor',
  location VARCHAR(190),
  approved TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ngo_id INT NOT NULL,
  category ENUM('money','food','clothes') NOT NULL,
  description TEXT NOT NULL,
  urgency ENUM('low','medium','high') NOT NULL DEFAULT 'medium',
  status ENUM('open','fulfilled','closed') NOT NULL DEFAULT 'open',
  qty_needed INT NULL,
  created_at DATETIME NOT NULL,
  FOREIGN KEY (ngo_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE donations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  donor_id INT NOT NULL,
  request_id INT NOT NULL,
  amount DECIMAL(10,2) NULL,
  quantity INT NULL,
  status ENUM('pledged','completed') NOT NULL DEFAULT 'pledged',
  created_at DATETIME NOT NULL,
  FOREIGN KEY (donor_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (request_id) REFERENCES requests(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE reports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  donor_id INT NOT NULL,
  donation_id INT NOT NULL,
  impact_description TEXT NOT NULL,
  created_at DATETIME NOT NULL,
  FOREIGN KEY (donor_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (donation_id) REFERENCES donations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed users (passwords: admin123, donor123, ngo123)
INSERT INTO users(name, email, password_hash, role, location, approved) VALUES
('Admin', 'admin@example.com', '$2y$10$ZcN0dGv5vV8xg8G8h3Y0GuzG0vS8e9y2kzUBw7dC2gKzIh4Lw5c3K', 'admin', 'HQ', 1),
('Generous Donor', 'donor@example.com', '$2y$10$4m8qf8i8Hj8kA1S7Xo7M4eP3m9u9bKqXoZQn7b0hLqk5D0g2l8QCa', 'donor', 'City', 1),
('Helping Hands NGO', 'ngo@example.com', '$2y$10$2v3qg1Kqk1n9LxZ8bP9cUeGq6Wv9Xr8Qw1Jt8V3q7Yh2B5Nn5l9Ga', 'ngo', 'Metro', 0);

-- Seed sample requests (you may delete)
-- none by default; create via app as NGO once approved
