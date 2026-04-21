CREATE DATABASE IF NOT EXISTS quiz_db;
USE quiz_db;

CREATE TABLE IF NOT EXISTS questions (
    id INT AUTO_INCREMENT PRIMARY KEY, 
    question_text TEXT NOT NULL,       
    option_1 VARCHAR(255) NOT NULL,    
    option_2 VARCHAR(255) NOT NULL,    
    option_3 VARCHAR(255) NOT NULL,    
    option_4 VARCHAR(255) NOT NULL,    
    correct_option TINYINT NOT NULL    
);