-- SmartHire AI Database Demo Seeder Script
USE `project`;

-- Clear existing legacy data to avoid key duplicates
DELETE FROM applications;
DELETE FROM ai_evaluations;
DELETE FROM vacancy;
DELETE FROM students;
DELETE FROM companys;

-- 1. Insert Premium Demo Students
INSERT INTO `students` (`name`, `email`, `dob`, `branch`, `year`, `cpi`, `12p`, `10p`, `pwd`, `phone`, `degree`, `resume`) VALUES
('Aarav Mehta', 'aarav@gmail.com', '2004-05-15', 'CSE', 2026, 8.80, 92.50, 95.00, 'password123', '9876543210', 'B.Tech', 'aarav_resume.pdf'),
('Diya Sharma', 'diya@gmail.com', '2004-08-22', 'IT', 2026, 9.10, 94.00, 93.50, 'password123', '9876543211', 'B.Tech', 'diya_resume.pdf'),
('Kabir Singh', 'kabir@gmail.com', '2003-12-10', 'ECE', 2026, 7.90, 88.00, 90.00, 'password123', '9876543212', 'B.Tech', 'kabir_resume.pdf');

-- 2. Insert Premium Demo Companies
INSERT INTO `companys` (`name`, `email`, `pwd`, `phone`, `location`, `ceo`, `cto`, `hr`, `worth`, `founded`, `founder`, `resume`) VALUES
('Google', 'careers@google.com', 'google123', '1234567890', 'Banglore', 'Sundar Pichai', 'Sergey Brin', 'Sarah Jenkins', '85000', '1998', 'Larry Page', ' '),
('Microsoft', 'recruitment@microsoft.com', 'microsoft123', '1234567891', 'Banglore', 'Satya Nadella', 'Kevin Scott', 'Jessica Miller', '78000', '1975', 'Bill Gates', ' '),
('SmartHire AI', 'recruiting@smarthire.ai', 'smarthire123', '1234567892', 'Mumbai', 'James Carter', 'Alan Turing', 'Emily Watson', '1500', '2024', 'John Smith', ' ');

-- 3. Insert Premium Demo Vacancies
INSERT INTO `vacancy` (`job_id`, `company_name`, `job_title`, `salary`, `location`, `deadline`, `bond`, `age_e`, `degree_e`, `cpi_e`, `year_e`, `12p_e`, `10p_e`) VALUES
(1, 'Google', 'Developer', 32.50, 'Banglore', '2026-06-30', 0, 28, 'B.Tech', 8.00, 2026, 80.00, 80.00),
(2, 'Microsoft', 'Developer', 28.00, 'Banglore', '2026-06-15', 1, 28, 'B.Tech', 7.50, 2026, 75.00, 75.00),
(3, 'SmartHire AI', 'Analyst', 14.00, 'Mumbai', '2026-07-01', 0, 26, 'B.Tech', 7.00, 2026, 70.00, 70.00);

-- 4. Insert Premium Demo Applications
-- Aarav & Diya are placed in Google & Microsoft as Developers in Banglore (status = 1)
-- Kabir has a pending application (status = 0)
INSERT INTO `applications` (`app_id`, `job_id`, `s_mail`, `c_mail`, `status`) VALUES
(1, 1, 'aarav@gmail.com', 'careers@google.com', 1),
(2, 2, 'diya@gmail.com', 'recruitment@microsoft.com', 1),
(3, 3, 'kabir@gmail.com', 'recruiting@smarthire.ai', 0);

-- 5. Insert Premium Demo AI Evaluations
INSERT INTO `ai_evaluations` (`email`, `resume_score`, `resume_verdict`, `resume_summary`, `aptitude_score`, `technical_score`, `feedback_json`) VALUES
('aarav@gmail.com', 94, 'Shortlist', 'Exceptional Python programmer with thorough concepts of Data Structures, MVC patterns, and secure database configurations.', 92, 95, '{"skills":["Python","Data Structures","MySQL"],"positives":["Strong core concepts","Great CPI"],"negatives":[]}'),
('diya@gmail.com', 96, 'Shortlist', 'Exceptional cloud architecture capabilities. Proven skillset in serverless paradigms, system designs, and Docker clusters.', 95, 98, '{"skills":["AWS","System Design","Docker"],"positives":["Perfect GPA","System Architect mindset"],"negatives":[]}'),
('kabir@gmail.com', 82, 'Shortlist', 'Strong React frontend developer. Highly skilled in UI polishing, vanilla CSS animations, and modular styling systems.', 85, 80, '{"skills":["React","CSS Animations","JavaScript"],"positives":["Good aesthetic UI capabilities"],"negatives":["Needs minor backend improvements"]}');
