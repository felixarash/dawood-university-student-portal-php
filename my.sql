create database dawooduni;
use dawooduni;

CREATE TABLE courses (
    ccode INT PRIMARY KEY,
    name VARCHAR(50),
    department VARCHAR(50)
);

CREATE TABLE teachers (
    idno INT PRIMARY KEY,
    name VARCHAR(50),
    department VARCHAR(50),
    courses VARCHAR(50)
);


CREATE TABLE students (
    rollno INT PRIMARY KEY,
    name VARCHAR(50),
    attendance INT,
    course_1 INT,
    course_2 INT,
    course_3 INT,
    FOREIGN KEY (course_1) REFERENCES courses(ccode),
    FOREIGN KEY (course_2) REFERENCES courses(ccode),
    FOREIGN KEY (course_3) REFERENCES courses(ccode)
);


insert into courses (ccode, name, department)
values (10, "Functional English", "Computer Science"), (11, "Digital Logic Design", "Computer Science");

insert into teachers (idno, name, department, courses)
values (9, "Sir Saleem", "Computer Sceince", "Digital Logic Design"), (8, "Sir Hassan Ali Abbasi", "Computer Science", "Functional English");

INSERT INTO students (rollno, name, attendance, course_1, course_2, course_3)
VALUES (2, "Najeeb Ullah Siddiqui", 70, 10, 11, NULL);


select * from students;