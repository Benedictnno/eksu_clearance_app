
-- EKSU Clearance DB Schema
CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  matric_no VARCHAR(100) NOT NULL UNIQUE,
  first_name VARCHAR(100) NULL,
  last_name VARCHAR(100) NOT NULL,
  email VARCHAR(200) NULL,
  department VARCHAR(150) NULL,
  created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(200) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS clearance_steps (
  id INT AUTO_INCREMENT PRIMARY KEY,
  step_no INT NOT NULL,
  step_name VARCHAR(255) NOT NULL,
  requires_payment TINYINT(1) NOT NULL DEFAULT 0,
  UNIQUE KEY step_no_unique (step_no)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS officers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(200) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  step_id INT NOT NULL,
  created_at DATETIME NOT NULL,
  FOREIGN KEY (step_id) REFERENCES clearance_steps(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS student_clearance_progress (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  step_id INT NOT NULL,
  status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  officer_comment TEXT NULL,
  updated_at DATETIME NOT NULL,
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
  FOREIGN KEY (step_id) REFERENCES clearance_steps(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_type ENUM('student','officer','admin') NOT NULL,
  user_id INT NOT NULL,
  message TEXT NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed admin
INSERT INTO admins (name,email,password_hash,created_at) VALUES
('Super Admin','admin@eksu.test','$2b$12$X5ytQfw9lVf0m82LTPFbsemsBvF2Hv/fJboqMOfV2.ECyOpBFp6u.',NOW())
ON DUPLICATE KEY UPDATE email=email;

-- Seed steps
INSERT INTO clearance_steps (step_no, step_name, requires_payment) VALUES (1, 'Payments (NOR, Clearance Slip, Advancement & Linkages, Sports, NYSC)', 1) ON DUPLICATE KEY UPDATE step_name=VALUES(step_name), requires_payment=VALUES(requires_payment);
INSERT INTO clearance_steps (step_no, step_name, requires_payment) VALUES (2, 'Examinations & Records (Collect Clearance Slip)', 1) ON DUPLICATE KEY UPDATE step_name=VALUES(step_name), requires_payment=VALUES(requires_payment);
INSERT INTO clearance_steps (step_no, step_name, requires_payment) VALUES (3, 'Head of Department', 0) ON DUPLICATE KEY UPDATE step_name=VALUES(step_name), requires_payment=VALUES(requires_payment);
INSERT INTO clearance_steps (step_no, step_name, requires_payment) VALUES (4, 'Faculty Officer', 0) ON DUPLICATE KEY UPDATE step_name=VALUES(step_name), requires_payment=VALUES(requires_payment);
INSERT INTO clearance_steps (step_no, step_name, requires_payment) VALUES (5, 'Faculty Library', 0) ON DUPLICATE KEY UPDATE step_name=VALUES(step_name), requires_payment=VALUES(requires_payment);
INSERT INTO clearance_steps (step_no, step_name, requires_payment) VALUES (6, 'Main Library', 0) ON DUPLICATE KEY UPDATE step_name=VALUES(step_name), requires_payment=VALUES(requires_payment);
INSERT INTO clearance_steps (step_no, step_name, requires_payment) VALUES (7, 'Sports Directorate', 1) ON DUPLICATE KEY UPDATE step_name=VALUES(step_name), requires_payment=VALUES(requires_payment);
INSERT INTO clearance_steps (step_no, step_name, requires_payment) VALUES (8, 'Alumni Office (Teller/Remita)', 1) ON DUPLICATE KEY UPDATE step_name=VALUES(step_name), requires_payment=VALUES(requires_payment);
INSERT INTO clearance_steps (step_no, step_name, requires_payment) VALUES (9, 'Guidance & Counselling', 0) ON DUPLICATE KEY UPDATE step_name=VALUES(step_name), requires_payment=VALUES(requires_payment);
INSERT INTO clearance_steps (step_no, step_name, requires_payment) VALUES (10, 'Alumni Receipt Confirmation', 1) ON DUPLICATE KEY UPDATE step_name=VALUES(step_name), requires_payment=VALUES(requires_payment);
INSERT INTO clearance_steps (step_no, step_name, requires_payment) VALUES (11, 'Smart School Payment Confirmation', 1) ON DUPLICATE KEY UPDATE step_name=VALUES(step_name), requires_payment=VALUES(requires_payment);
INSERT INTO clearance_steps (step_no, step_name, requires_payment) VALUES (12, 'Faculty Accountant (Bursary)', 1) ON DUPLICATE KEY UPDATE step_name=VALUES(step_name), requires_payment=VALUES(requires_payment);
INSERT INTO clearance_steps (step_no, step_name, requires_payment) VALUES (13, 'Internal Audit', 0) ON DUPLICATE KEY UPDATE step_name=VALUES(step_name), requires_payment=VALUES(requires_payment);
INSERT INTO clearance_steps (step_no, step_name, requires_payment) VALUES (14, 'Security Unit', 0) ON DUPLICATE KEY UPDATE step_name=VALUES(step_name), requires_payment=VALUES(requires_payment);
INSERT INTO clearance_steps (step_no, step_name, requires_payment) VALUES (15, 'Examinations & Records (Final)', 0) ON DUPLICATE KEY UPDATE step_name=VALUES(step_name), requires_payment=VALUES(requires_payment);
INSERT INTO clearance_steps (step_no, step_name, requires_payment) VALUES (16, 'Students Affairs', 1) ON DUPLICATE KEY UPDATE step_name=VALUES(step_name), requires_payment=VALUES(requires_payment);
INSERT INTO clearance_steps (step_no, step_name, requires_payment) VALUES (17, 'Advancement & Linkages', 1) ON DUPLICATE KEY UPDATE step_name=VALUES(step_name), requires_payment=VALUES(requires_payment);

-- Seed officers (one per step)
INSERT INTO officers (name,email,password_hash,step_id,created_at) VALUES ('Officer 1','officer1@eksu.test','$2b$12$cYwFwaXA6XWNba2rRo0qUeNxLcnUVhHi3Sgly3DqMYHgC2tfPleDG',1,NOW()) ON DUPLICATE KEY UPDATE email=email;
INSERT INTO officers (name,email,password_hash,step_id,created_at) VALUES ('Officer 2','officer2@eksu.test','$2b$12$cYwFwaXA6XWNba2rRo0qUeNxLcnUVhHi3Sgly3DqMYHgC2tfPleDG',2,NOW()) ON DUPLICATE KEY UPDATE email=email;
INSERT INTO officers (name,email,password_hash,step_id,created_at) VALUES ('Officer 3','officer3@eksu.test','$2b$12$cYwFwaXA6XWNba2rRo0qUeNxLcnUVhHi3Sgly3DqMYHgC2tfPleDG',3,NOW()) ON DUPLICATE KEY UPDATE email=email;
INSERT INTO officers (name,email,password_hash,step_id,created_at) VALUES ('Officer 4','officer4@eksu.test','$2b$12$cYwFwaXA6XWNba2rRo0qUeNxLcnUVhHi3Sgly3DqMYHgC2tfPleDG',4,NOW()) ON DUPLICATE KEY UPDATE email=email;
INSERT INTO officers (name,email,password_hash,step_id,created_at) VALUES ('Officer 5','officer5@eksu.test','$2b$12$cYwFwaXA6XWNba2rRo0qUeNxLcnUVhHi3Sgly3DqMYHgC2tfPleDG',5,NOW()) ON DUPLICATE KEY UPDATE email=email;
INSERT INTO officers (name,email,password_hash,step_id,created_at) VALUES ('Officer 6','officer6@eksu.test','$2b$12$cYwFwaXA6XWNba2rRo0qUeNxLcnUVhHi3Sgly3DqMYHgC2tfPleDG',6,NOW()) ON DUPLICATE KEY UPDATE email=email;
INSERT INTO officers (name,email,password_hash,step_id,created_at) VALUES ('Officer 7','officer7@eksu.test','$2b$12$cYwFwaXA6XWNba2rRo0qUeNxLcnUVhHi3Sgly3DqMYHgC2tfPleDG',7,NOW()) ON DUPLICATE KEY UPDATE email=email;
INSERT INTO officers (name,email,password_hash,step_id,created_at) VALUES ('Officer 8','officer8@eksu.test','$2b$12$cYwFwaXA6XWNba2rRo0qUeNxLcnUVhHi3Sgly3DqMYHgC2tfPleDG',8,NOW()) ON DUPLICATE KEY UPDATE email=email;
INSERT INTO officers (name,email,password_hash,step_id,created_at) VALUES ('Officer 9','officer9@eksu.test','$2b$12$cYwFwaXA6XWNba2rRo0qUeNxLcnUVhHi3Sgly3DqMYHgC2tfPleDG',9,NOW()) ON DUPLICATE KEY UPDATE email=email;
INSERT INTO officers (name,email,password_hash,step_id,created_at) VALUES ('Officer 10','officer10@eksu.test','$2b$12$cYwFwaXA6XWNba2rRo0qUeNxLcnUVhHi3Sgly3DqMYHgC2tfPleDG',10,NOW()) ON DUPLICATE KEY UPDATE email=email;
INSERT INTO officers (name,email,password_hash,step_id,created_at) VALUES ('Officer 11','officer11@eksu.test','$2b$12$cYwFwaXA6XWNba2rRo0qUeNxLcnUVhHi3Sgly3DqMYHgC2tfPleDG',11,NOW()) ON DUPLICATE KEY UPDATE email=email;
INSERT INTO officers (name,email,password_hash,step_id,created_at) VALUES ('Officer 12','officer12@eksu.test','$2b$12$cYwFwaXA6XWNba2rRo0qUeNxLcnUVhHi3Sgly3DqMYHgC2tfPleDG',12,NOW()) ON DUPLICATE KEY UPDATE email=email;
INSERT INTO officers (name,email,password_hash,step_id,created_at) VALUES ('Officer 13','officer13@eksu.test','$2b$12$cYwFwaXA6XWNba2rRo0qUeNxLcnUVhHi3Sgly3DqMYHgC2tfPleDG',13,NOW()) ON DUPLICATE KEY UPDATE email=email;
INSERT INTO officers (name,email,password_hash,step_id,created_at) VALUES ('Officer 14','officer14@eksu.test','$2b$12$cYwFwaXA6XWNba2rRo0qUeNxLcnUVhHi3Sgly3DqMYHgC2tfPleDG',14,NOW()) ON DUPLICATE KEY UPDATE email=email;
INSERT INTO officers (name,email,password_hash,step_id,created_at) VALUES ('Officer 15','officer15@eksu.test','$2b$12$cYwFwaXA6XWNba2rRo0qUeNxLcnUVhHi3Sgly3DqMYHgC2tfPleDG',15,NOW()) ON DUPLICATE KEY UPDATE email=email;
INSERT INTO officers (name,email,password_hash,step_id,created_at) VALUES ('Officer 16','officer16@eksu.test','$2b$12$cYwFwaXA6XWNba2rRo0qUeNxLcnUVhHi3Sgly3DqMYHgC2tfPleDG',16,NOW()) ON DUPLICATE KEY UPDATE email=email;
INSERT INTO officers (name,email,password_hash,step_id,created_at) VALUES ('Officer 17','officer17@eksu.test','$2b$12$cYwFwaXA6XWNba2rRo0qUeNxLcnUVhHi3Sgly3DqMYHgC2tfPleDG',17,NOW()) ON DUPLICATE KEY UPDATE email=email;
