DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS class_enrollments;
DROP TABLE IF EXISTS class_sessions;
DROP TABLE IF EXISTS classes;
DROP TABLE IF EXISTS equipment;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  username TEXT UNIQUE NOT NULL,
  password TEXT NOT NULL,
  email TEXT UNIQUE NOT NULL,
  full_name TEXT NOT NULL,
  role TEXT CHECK(role IN ('member', 'trainer', 'admin')) DEFAULT 'member',
  profile_photo TEXT DEFAULT 'default.png',
  bio TEXT,
  specializations TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  is_active INTEGER DEFAULT 1
);

CREATE TABLE classes(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  abbreviation TEXT NOT NULL,
  description TEXT,
  duration_minutes INTEGER NOT NULL,
  max_capacity INTEGER NOT NULL,
  color_code TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE class_sessions(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  class_id INTEGER NOT NULL,
  trainer_id INTEGER NOT NULL,
  day_of_week TEXT CHECK (day_of_week IN ('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')) NOT NULL,
  start_time TEXT NOT NULL, 
  end_time TEXT NOT NULL,
  room TEXT,
  max_capacity INTEGER,
  FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
  FOREIGN KEY (trainer_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE class_enrollments(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  session_id INTEGER NOT NULL,
  member_id INTEGER NOT NULL,
  enrolled_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  status TEXT CHECK (status IN ('enrolled', 'cancelled', 'attended', 'waitlisted')) DEFAULT 'enrolled',
  FOREIGN KEY (session_id) REFERENCES class_sessions(id) ON DELETE CASCADE,
  FOREIGN KEY (member_id) REFERENCES users(id) ON DELETE CASCADE,
  UNIQUE(session_id, member_id)
);

CREATE TABLE equipment (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  type TEXT NOT NULL,
  quantity INTEGER NOT NULL,
  available INTEGER NOT NULL,
  status TEXT CHECK (status IN ('available', 'maintenance', 'out_of_service')) DEFAULT 'available',
  last_maintenance DATE
);

CREATE TABLE reviews (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  class_id INTEGER NOT NULL,
  member_id INTEGER NOT NULL,
  rating INTEGER CHECK(rating >= 1 and rating <= 5) NOT NULL,
  comment TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
  FOREIGN KEY (member_id) REFERENCES users(id) ON DELETE CASCADE
);


INSERT INTO users (username, password, email, full_name, role, bio, specializations) VALUES
('admin', '$2y$12$uZXA8dUu2jzjkH0uCVlJYO6dKLg5p6TtoUN.tEJCM3EBb5BxZjo5y', 'admin@fitnesshub.com', 'Admin User', 'admin', 'System Administrator', NULL),
('francisco', '$2y$12$uZXA8dUu2jzjkH0uCVlJYO6dKLg5p6TtoUN.tEJCM3EBb5BxZjo5y', 'francisco@fitnesshub.com', 'Francisco Correia', 'trainer', 'Certified personal trainer with 10 years of experience', 'HIIT,SP,ST'),
('ricardo', '$2y$12$uZXA8dUu2jzjkH0uCVlJYO6dKLg5p6TtoUN.tEJCM3EBb5BxZjo5y', 'ricardo@fitnesshub.com', 'Ricardo Silva', 'trainer', 'Yoga and HIIT specialist', 'YG,HIIT,Abs'),
('john_doe', '$2y$12$uZXA8dUu2jzjkH0uCVlJYO6dKLg5p6TtoUN.tEJCM3EBb5BxZjo5y', 'john@example.com', 'John Doe', 'member', NULL, NULL);

-- Insert class types
INSERT INTO classes (name, abbreviation, description, duration_minutes, max_capacity, color_code) VALUES
('High Intensity Interval Training', 'HIIT', 'High-energy cardio workout', 60, 20, '#E89B7E'),
('Strength Training', 'ST', 'Build muscle and strength', 60, 15, '#D4915D'),
('Spinning', 'SP', 'Indoor cycling workout', 60, 25, '#C97132'),
('Yoga', 'YG', 'Mind and body wellness', 60, 20, '#6B8E23'),
('Abs Work', 'Abs', 'Core strengthening exercises', 45, 20, '#4A7C59');

-- Monday sessions
INSERT INTO class_sessions (class_id, trainer_id, day_of_week, start_time, end_time) VALUES
(2, 2, 'Monday', '09:00', '10:00'),
(5, 3, 'Monday', '10:00', '11:00'),
(1, 3, 'Monday', '11:00', '12:00'),
(3, 2, 'Monday', '17:00', '18:00'),
(3, 2, 'Monday', '18:00', '19:00'),
(1, 2, 'Monday', '19:00', '20:00');

-- Tuesday sessions
INSERT INTO class_sessions (class_id, trainer_id, day_of_week, start_time, end_time) VALUES
(1, 3, 'Tuesday', '09:00', '10:00'),
(3, 2, 'Tuesday', '10:00', '11:00'),
(2, 2, 'Tuesday', '11:00', '12:00'),
(4, 3, 'Tuesday', '17:00', '18:00'),
(4, 3, 'Tuesday', '18:00', '19:00'),
(3, 2, 'Tuesday', '19:00', '20:00');

-- Wednesday sessions
INSERT INTO class_sessions (class_id, trainer_id, day_of_week, start_time, end_time) VALUES
(3, 2, 'Wednesday', '09:00', '10:00'),
(4, 3, 'Wednesday', '10:00', '11:00'),
(3, 2, 'Wednesday', '11:00', '12:00'),
(1, 3, 'Wednesday', '17:00', '18:00'),
(1, 3, 'Wednesday', '18:00', '19:00'),
(2, 2, 'Wednesday', '19:00', '20:00');

-- Thursday sessions
INSERT INTO class_sessions (class_id, trainer_id, day_of_week, start_time, end_time) VALUES
(5, 3, 'Thursday', '09:00', '10:00'),
(2, 2, 'Thursday', '10:00', '11:00'),
(5, 3, 'Thursday', '11:00', '12:00'),
(2, 2, 'Thursday', '17:00', '18:00'),
(2, 2, 'Thursday', '18:00', '19:00'),
(5, 3, 'Thursday', '19:00', '20:00');

-- Friday sessions
INSERT INTO class_sessions (class_id, trainer_id, day_of_week, start_time, end_time) VALUES
(4, 3, 'Friday', '09:00', '10:00'),
(1, 3, 'Friday', '10:00', '11:00'),
(4, 3, 'Friday', '11:00', '12:00'),
(5, 3, 'Friday', '17:00', '18:00'),
(5, 3, 'Friday', '18:00', '19:00'),
(4, 3, 'Friday', '19:00', '20:00');

-- Insert equipment
INSERT INTO equipment (name, type, quantity, available, status) VALUES
('Treadmill', 'Cardio', 10, 8, 'available'),
('Stationary Bike', 'Cardio', 15, 12, 'available'),
('Weight Bench', 'Strength', 8, 6, 'available'),
('Dumbbells Set', 'Strength', 20, 18, 'available'),
('Yoga Mat', 'Flexibility', 30, 25, 'available');

-- Insert sample reviews
INSERT INTO reviews (class_id, member_id, rating, comment) VALUES
(1, 4, 5, 'Excellent HIIT class! Great workout.'),
(4, 4, 4, 'Very relaxing yoga session.');