CREATE DATABASE IF NOT EXISTS mu_csefest2k25;
USE mu_csefest2k25;

-- Temporary table
CREATE TABLE registration_temp (
    regi_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100),
    age INT,
    gender VARCHAR(10),
    email VARCHAR(100),
    phone VARCHAR(20),
    city VARCHAR(50),
    district VARCHAR(50),
    division VARCHAR(50),
    university VARCHAR(100),
    department VARCHAR(100),
    student_id VARCHAR(50),
    event_selected TEXT,
    team_name VARCHAR(100),
    member2_name VARCHAR(100),
    member3_name VARCHAR(100),
    tshirt_size VARCHAR(10),
    member2_tshirt_size VARCHAR(10),
    member3_tshirt_size VARCHAR(10),
    food_preference VARCHAR(20),
    payment_method VARCHAR(20),
    transaction_id VARCHAR(100),
    registration_date DATE,
    member2_student_id VARCHAR(50),
    member3_student_id VARCHAR(50),
    member2_uni VARCHAR(100),
    member3_uni VARCHAR(100),
    document_path VARCHAR(255)
);

-- Normalized tables (3NF)

CREATE TABLE participants (
    regi_id INT,
    full_name VARCHAR(100),
    age INT,
    gender VARCHAR(10),
    phone VARCHAR(20),
    email VARCHAR(100),
    food_preference VARCHAR(20)
);

CREATE TABLE address (
    regi_id INT,
    city VARCHAR(50),
    district VARCHAR(50),
    division VARCHAR(50)
);

CREATE TABLE universities (
    regi_id INT,
    student_id VARCHAR(50),
    department VARCHAR(100),
    university VARCHAR(100)
);

CREATE TABLE payments (
    regi_id INT,
    payment_method VARCHAR(20),
    transaction_id VARCHAR(100)
);

CREATE TABLE documents (
    regi_id INT,
    participant_id VARCHAR(50),
    file_path VARCHAR(255)
);

CREATE TABLE event (
    regi_id INT,
    event_name VARCHAR(100)
);

CREATE TABLE ideathon (
    regi_id INT,
    team_name VARCHAR(100),
    member1_name VARCHAR(100),
    member2_name VARCHAR(100),
    member3_name VARCHAR(100),
    member2_student_id VARCHAR(50),
    member3_student_id VARCHAR(50),
    member2_uni VARCHAR(100),
    member3_uni VARCHAR(100),
    member1_tshirt_size VARCHAR(10),
    member2_tshirt_size VARCHAR(10),
    member3_tshirt_size VARCHAR(10)
);
