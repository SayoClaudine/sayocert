CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    role VARCHAR(20),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    matricule VARCHAR(50) NOT NULL UNIQUE,
    institution VARCHAR(100),
    startdate DATE,
    enddate DATE,
    gender VARCHAR(10),
    portfoliolink VARCHAR(255),
    category_id INT NOT NULL,
    specialty_id INT NOT NULL,
    batch_id INT NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (specialty_id) REFERENCES specialities(id),
    FOREIGN KEY (batch_id) REFERENCES batches(id)
);

CREATE TABLE batches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    category_id INT NOT NULL,
    speciality_id INT NOT NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (speciality_id) REFERENCES specialities(id)
);

-- insert into batch table
INSERT INTO batches (name, category_id, specialty_id) VALUES
('ESCHOSYS2026A1', (SELECT id FROM categories WHERE name='HND'), (SELECT id FROM specialities WHERE name='Software Engineering' AND category_id=(SELECT id FROM categories WHERE name='HND'))),
('ESCHOSYS2026A2', (SELECT id FROM categories WHERE name='HND'), (SELECT id FROM specialities WHERE name='Computer Science and Networks' AND category_id=(SELECT id FROM categories WHERE name='HND'))),
('ESCHOSYS2026A3', (SELECT id FROM categories WHERE name='HND'), (SELECT id FROM specialities WHERE name='Database Management' AND category_id=(SELECT id FROM categories WHERE name='HND'))),
('ESCHOSYS2026A4', (SELECT id FROM categories WHERE name='HND'), (SELECT id FROM specialities WHERE name='Computer Graphics and Web Design (CWD)' AND category_id=(SELECT id FROM categories WHERE name='HND'))),
('ESCHOSYS2026A5', (SELECT id FROM categories WHERE name='HND'), (SELECT id FROM specialities WHERE name='E-Commerce and Digital Marketing (EDM)' AND category_id=(SELECT id FROM categories WHERE name='HND')));


INSERT INTO batches (name, category_id, specialty_id) VALUES
('ESCHOSYS2026B1', (SELECT id FROM categories WHERE name='Degree'), (SELECT id FROM specialities WHERE name='Software Engineering (SWE)' AND category_id=(SELECT id FROM categories WHERE name='Degree'))),
('ESCHOSYS2026B2', (SELECT id FROM categories WHERE name='Degree'), (SELECT id FROM specialities WHERE name='Network and Security Engineering (NSE)' AND category_id=(SELECT id FROM categories WHERE name='Degree'))),
('ESCHOSYS2026B3', (SELECT id FROM categories WHERE name='Degree'), (SELECT id FROM specialities WHERE name='Computer Science and Engineering (CSE)' AND category_id=(SELECT id FROM categories WHERE name='Degree'))),
('ESCHOSYS2026B4', (SELECT id FROM categories WHERE name='Degree'), (SELECT id FROM specialities WHERE name='Data Science and Artificial Intelligence (AI)' AND category_id=(SELECT id FROM categories WHERE name='Degree'))),
('ESCHOSYS2026B5', (SELECT id FROM categories WHERE name='Degree'), (SELECT id FROM specialities WHERE name='Information Systems Management (ISM)' AND category_id=(SELECT id FROM categories WHERE name='Degree')));

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

INSERT INTO categories (name) VALUES 
('HND'),
('Degree');


CREATE TABLE specialties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

INSERT INTO specialties (category_id, name) VALUES
(1, 'Software Engineering'),
(1, 'Computer Science and Networks'),
(1, 'Database Management'),
(1, 'Computer Graphics and Web Design (CWD)'),
(1, 'E-Commerce and Digital Marketing (EDM)');

--Degree Specialties

INSERT INTO specialties (category_id, name) VALUES
(2, 'Software Engineering (SWE)'),
(2, 'Network and Security Engineering (NSE)'),
(2, 'Computer Science and Engineering (CSE)'),
(2, 'Data Science and Artificial Intelligence (AI)'),
(2, 'Information Systems Management (ISM)');


CREATE TABLE login_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_type ENUM('admin','student') NOT NULL,
    user_id INT NOT NULL,
    login_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE templates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,        
    content TEXT NOT NULL,       
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);


CREATE TABLE attestations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    template_id INT NOT NULL,
    batch_id INT NOT NULL,
    issue_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    printed TINYINT(1) DEFAULT 0,
    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (template_id) REFERENCES templates(id)
);
