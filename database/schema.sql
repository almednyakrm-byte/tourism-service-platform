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

CREATE TABLE تجارة (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE مواعيد (
  id INT AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE إحصائيات (
  id INT AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  value INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE pages (
  id INT AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  content TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE user_pages (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  page_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (page_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (page_id) REFERENCES pages(id)
);

INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO تجارة (name, description) VALUES
('تجارة 1', 'وصف تجارة 1'),
('تجارة 2', 'وصف تجارة 2');

INSERT INTO مواعيد (title, start_date, end_date) VALUES
('مواعيد 1', '2022-01-01', '2022-01-31'),
('مواعيد 2', '2022-02-01', '2022-02-28');

INSERT INTO إحصائيات (title, value) VALUES
('إحصائية 1', 100),
('إحصائية 2', 200);

INSERT INTO pages (title, content) VALUES
('الصفحة الرئيسية', 'محتوى الصفحة الرئيسية'),
('تسجيل الدخول', 'محتوى تسجيل الدخول'),
('تسجيل', 'محتوى تسجيل'),
('قائمة المواعيد', 'محتوى قائمة المواعيد'),
('قائمة الإحصائيات', 'محتوى قائمة الإحصائيات');

INSERT INTO user_pages (user_id, page_id) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5);