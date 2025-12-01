

USE `coursework_db`;

--
--
TRUNCATE TABLE `member`;

--
-- Insert Default Users
-- 1. Administrator (Username: admin, Password: 123)
-- 2. Student (Username: student, Password: 123)
-- The password hash below corresponds to '123'
--

INSERT INTO `member` (`mem_id`, `firstname`, `lastname`, `username`, `password`) VALUES
(1, 'Super', 'Admin', 'admin', '$2y$10$vI8aWBnW3fID.ZQ4/zo1G.q1lRps.9cGLcZEiGDMVr5yUP1KUOYTa'),
(2, 'John', 'Student', 'student', '$2y$10$vI8aWBnW3fID.ZQ4/zo1G.q1lRps.9cGLcZEiGDMVr5yUP1KUOYTa');

COMMIT;