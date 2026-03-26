-- ============================================================
-- Online Learning Platform - Database Setup
-- Database: elearning_db
-- ============================================================

CREATE DATABASE IF NOT EXISTS elearning_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE elearning_db;

-- --------------------------------------------------------
-- Table: users
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(100)  NOT NULL,
    email    VARCHAR(150)  NOT NULL UNIQUE,
    password VARCHAR(255)  NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Table: courses
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS courses (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(200)  NOT NULL,
    description TEXT          NOT NULL,
    image       VARCHAR(300)  NOT NULL,
    category    VARCHAR(100)  DEFAULT 'General',
    duration    VARCHAR(50)   DEFAULT '4 weeks',
    level       VARCHAR(50)   DEFAULT 'Beginner',
    instructor  VARCHAR(150)  DEFAULT 'Expert Instructor',
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Table: enrollments
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS enrollments (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT NOT NULL,
    course_id   INT NOT NULL,
    enrolled_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)   REFERENCES users(id)   ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_enrollment (user_id, course_id)
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Sample Data: Courses
-- --------------------------------------------------------
INSERT INTO courses (title, description, image, category, duration, level, instructor) VALUES
('Web Development Bootcamp',
 'Master HTML, CSS, JavaScript, and modern frameworks like React and Node.js. Build real-world projects from scratch and land your first dev job. Covers responsive design, REST APIs, and database integration.',
 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=600&q=80',
 'Development', '12 weeks', 'Beginner', 'Dr. Sarah Mitchell'),

('Python for Data Science',
 'Learn Python programming and use it to analyze data, create visualizations, and build machine learning models. Includes pandas, NumPy, Matplotlib, and scikit-learn with hands-on projects.',
 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=600&q=80',
 'Data Science', '10 weeks', 'Intermediate', 'Prof. James Chen'),

('UI/UX Design Fundamentals',
 'Understand the principles of user-centered design. Learn Figma, wireframing, prototyping, and how to create stunning, accessible interfaces that delight users across all devices.',
 'https://images.unsplash.com/photo-1561070791-2526d30994b5?w=600&q=80',
 'Design', '6 weeks', 'Beginner', 'Emily Larson'),

('Digital Marketing Mastery',
 'From SEO and content marketing to paid ads and social media strategy. Learn how to build brand awareness, drive traffic, and convert leads into loyal customers.',
 'https://images.unsplash.com/photo-1432888622747-4eb9a8efeb07?w=600&q=80',
 'Marketing', '8 weeks', 'Beginner', 'Marcus Williams'),

('Machine Learning A-Z',
 'A comprehensive introduction to machine learning algorithms including regression, classification, clustering, and deep learning. Build end-to-end ML pipelines using Python and TensorFlow.',
 'https://images.unsplash.com/photo-1677442135703-1787eea5ce01?w=600&q=80',
 'AI & ML', '14 weeks', 'Advanced', 'Dr. Aisha Patel'),

('Cloud Computing with AWS',
 'Get hands-on with Amazon Web Services. Learn EC2, S3, Lambda, RDS, and more. Deploy scalable apps on the cloud and prepare for the AWS Cloud Practitioner certification.',
 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?w=600&q=80',
 'Cloud', '8 weeks', 'Intermediate', 'Tom Bradley'),

('Mobile App Development with Flutter',
 'Build beautiful cross-platform mobile apps for iOS and Android using Flutter and Dart. Covers state management, Firebase integration, animations, and publishing to app stores.',
 'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=600&q=80',
 'Mobile', '10 weeks', 'Intermediate', 'Nina Rodriguez'),

('Cybersecurity Essentials',
 'Understand the fundamentals of cybersecurity. Learn about network security, ethical hacking, vulnerability assessment, and how to protect systems from modern cyber threats.',
 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=600&q=80',
 'Security', '8 weeks', 'Beginner', 'Kevin O''Brien'),

('Full-Stack JavaScript (MERN)',
 'Become a full-stack developer using MongoDB, Express.js, React, and Node.js. Build complete web apps with authentication, real-time features, and cloud deployment.',
 'https://images.unsplash.com/photo-1579468118864-1b9ea3c0db4a?w=600&q=80',
 'Development', '12 weeks', 'Intermediate', 'Alex Turner');
