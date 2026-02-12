-- StudyCompanion database schema

CREATE DATABASE studycompanion_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE studycompanion_db;

-- 1) User
CREATE TABLE user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL
);

-- 2) TeacherProfile
CREATE TABLE teacher_profile (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    created_at DATETIME NOT NULL,
    CONSTRAINT fk_teacher_user
        FOREIGN KEY (user_id) REFERENCES user(id)
        ON DELETE CASCADE
);

-- 3) Group
CREATE TABLE `group` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    CONSTRAINT fk_group_teacher
        FOREIGN KEY (teacher_id) REFERENCES teacher_profile(id)
        ON DELETE CASCADE
);

-- 4) StudentProfile
CREATE TABLE student_profile (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    grade VARCHAR(50),
    group_id INT,
    CONSTRAINT fk_student_user
        FOREIGN KEY (user_id) REFERENCES user(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_student_group
        FOREIGN KEY (group_id) REFERENCES `group`(id)
        ON DELETE SET NULL
);

-- 5) Lesson
CREATE TABLE lesson (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    subject VARCHAR(100) NOT NULL,
    difficulty INT NOT NULL,
    file_path VARCHAR(255)
);

-- 6) StudyMaterial
CREATE TABLE study_material (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lesson_id INT NOT NULL,
    summary TEXT,
    flashcards TEXT,
    type VARCHAR(50),
    content TEXT,
    CONSTRAINT fk_material_lesson
        FOREIGN KEY (lesson_id) REFERENCES lesson(id)
        ON DELETE CASCADE
);

-- 7) Quiz
CREATE TABLE quiz (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lesson_id INT NOT NULL,
    difficulty INT NOT NULL,
    CONSTRAINT fk_quiz_lesson
        FOREIGN KEY (lesson_id) REFERENCES lesson(id)
        ON DELETE CASCADE
);

-- 8) Question
CREATE TABLE question (
    id INT AUTO_INCREMENT PRIMARY KEY,
    quiz_id INT NOT NULL,
    text TEXT NOT NULL,
    options TEXT NOT NULL,
    correct_answer VARCHAR(255) NOT NULL,
    CONSTRAINT fk_question_quiz
        FOREIGN KEY (quiz_id) REFERENCES quiz(id)
        ON DELETE CASCADE
);

-- 9) StudentAnswer
CREATE TABLE student_answer (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    question_id INT NOT NULL,
    answer VARCHAR(255),
    is_correct BOOLEAN,
    CONSTRAINT fk_answer_student
        FOREIGN KEY (student_id) REFERENCES student_profile(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_answer_question
        FOREIGN KEY (question_id) REFERENCES question(id)
        ON DELETE CASCADE
);

-- 10) PerformanceReport
CREATE TABLE performance_report (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    lesson_id INT NOT NULL,
    quiz_score FLOAT,
    weak_topics TEXT,
    mastery_status VARCHAR(50),
    CONSTRAINT fk_report_student
        FOREIGN KEY (student_id) REFERENCES student_profile(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_report_lesson
        FOREIGN KEY (lesson_id) REFERENCES lesson(id)
        ON DELETE CASCADE
);

-- 11) TeacherComment
CREATE TABLE teacher_comment (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT NOT NULL,
    student_id INT NOT NULL,
    content TEXT NOT NULL,
    CONSTRAINT fk_comment_teacher
        FOREIGN KEY (teacher_id) REFERENCES teacher_profile(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_comment_student
        FOREIGN KEY (student_id) REFERENCES student_profile(id)
        ON DELETE CASCADE
);

