CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE مشاريع (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE مواد (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE موظفين (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE project_user (
  id INT AUTO_INCREMENT,
  project_id INT NOT NULL,
  user_id INT NOT NULL,
  PRIMARY KEY (id),
  KEY (project_id),
  KEY (user_id),
  FOREIGN KEY (project_id) REFERENCES مشاريع(id),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE material_project (
  id INT AUTO_INCREMENT,
  material_id INT NOT NULL,
  project_id INT NOT NULL,
  PRIMARY KEY (id),
  KEY (material_id),
  KEY (project_id),
  FOREIGN KEY (material_id) REFERENCES مواد(id),
  FOREIGN KEY (project_id) REFERENCES مشاريع(id)
);

CREATE TABLE employee_project (
  id INT AUTO_INCREMENT,
  employee_id INT NOT NULL,
  project_id INT NOT NULL,
  PRIMARY KEY (id),
  KEY (employee_id),
  KEY (project_id),
  FOREIGN KEY (employee_id) REFERENCES موظفين(id),
  FOREIGN KEY (project_id) REFERENCES مشاريع(id)
);

INSERT INTO users (username, email, password, role)
VALUES ('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO مشاريع (name, description)
VALUES ('Project 1', 'This is project 1'),
       ('Project 2', 'This is project 2'),
       ('Project 3', 'This is project 3');

INSERT INTO مواد (name, description)
VALUES ('Material 1', 'This is material 1'),
       ('Material 2', 'This is material 2'),
       ('Material 3', 'This is material 3');

INSERT INTO موظفين (name, email, role)
VALUES ('Employee 1', 'employee1@example.com', 'user'),
       ('Employee 2', 'employee2@example.com', 'user'),
       ('Employee 3', 'employee3@example.com', 'admin');