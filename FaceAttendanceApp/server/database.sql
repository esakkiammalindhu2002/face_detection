-- Run this in hPanel > Databases > phpMyAdmin (SQL tab)

CREATE TABLE userss (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  user_code VARCHAR(50) NOT NULL UNIQUE,   -- the "ID" typed at login
  face_vector TEXT NOT NULL,               -- 128 numbers (JSON) made from the face
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE face_attendance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  att_date DATE NOT NULL,
  marked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY one_per_day (user_id, att_date),
  FOREIGN KEY (user_id) REFERENCES userss(id)
);
