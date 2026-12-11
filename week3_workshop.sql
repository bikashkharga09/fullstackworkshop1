CREATE TABLE Category (
    CategoryID INT AUTO_INCREMENT PRIMARY KEY,
    CategoryName VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE Course (
    CourseID INT AUTO_INCREMENT PRIMARY KEY,
    CourseName VARCHAR(100) NOT NULL,
    CategoryID INT NOT NULL,
    FOREIGN KEY (CategoryID) REFERENCES Category(CategoryID)
) ENGINE=InnoDB;

CREATE TABLE Resource (
    ResourceID INT AUTO_INCREMENT PRIMARY KEY,
    Title VARCHAR(150) NOT NULL,
    ResourceType VARCHAR(50) NOT NULL,
    ResourceURL VARCHAR(255) NOT NULL,
    CourseID INT NOT NULL,
    FOREIGN KEY (CourseID) REFERENCES Course(CourseID)
) ENGINE=InnoDB;

INSERT INTO Category (CategoryName) VALUES
('Web Development'),
('Programming'),
('Databases'),
('Security');

INSERT INTO Course (CourseName, CategoryID) VALUES
('Full-Stack Web Development', 1),
('Java Programming', 2),
('Database Systems', 3),
('Cyber Security', 4);

INSERT INTO Resource (Title, ResourceType, ResourceURL, CourseID) VALUES
('Semantic HTML and CSS Guide', 'Article', 'https://example.com/html-css', 1),
('PHP Arrays and Functions Notes', 'PDF', 'https://example.com/php-notes', 1),
('Java OOP and Swing Basics', 'Video', 'https://example.com/java-oop', 2),
('SQL Normalization 1NF to 3NF', 'PDF', 'https://example.com/sql-nf', 3),
('MySQL Joins and Views Practice', 'Guide', 'https://example.com/mysql-joins', 3);

SELECT r.Title, r.ResourceType, c.CourseName, cat.CategoryName
FROM Resource r
INNER JOIN Course c ON r.CourseID = c.CourseID
INNER JOIN Category cat ON c.CategoryID = cat.CategoryID;

SELECT c.CourseName, r.Title
FROM Course c
LEFT JOIN Resource r ON c.CourseID = r.CourseID;

CREATE VIEW course_resources AS
SELECT c.CourseName, r.Title, r.ResourceType, r.ResourceURL
FROM Course c
INNER JOIN Resource r ON c.CourseID = r.CourseID;

SELECT * FROM course_resources;

SELECT c.CourseName, COUNT(r.ResourceID) AS ResourceCount
FROM Course c
LEFT JOIN Resource r ON c.CourseID = r.CourseID
GROUP BY c.CourseID, c.CourseName;

WITH ResourceCounts AS (
    SELECT c.CourseName, COUNT(r.ResourceID) AS ResourceCount
    FROM Course c
    LEFT JOIN Resource r ON c.CourseID = r.CourseID
    GROUP BY c.CourseID, c.CourseName
)
SELECT CourseName, ResourceCount
FROM ResourceCounts
WHERE ResourceCount > 0;
