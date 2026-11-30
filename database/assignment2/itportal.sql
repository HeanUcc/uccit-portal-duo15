/**MY MAIN DATABASE FILE*/

/** So this is where im Create the project database Itportal and adding the character encoding*/
/** as you can see i used the "IF NOT EXISTS" so that it prevents errors if a database name itportal exist*/
/** when I import this the datbase will be created automatically in myphpadmin*/

CREATE DATABASE IF NOT EXISTS itportal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

/** this will now select the database so the tables can be created*/
USE itportal;

/** this will allow the tables to be created and editable without checks for a foreign key. A foreign key would be a column 
in one of the tables that has a link to a primary key in another table*/

SET FOREIGN_KEY_CHECKS = 0;

 /** this "DROP TABLE" function will prevent any errors if the "messages" table already exist when im importing the file again*/
DROP TABLE IF EXISTS messages;

/** this "DROP TABLE" function will prevent any errors if the "users" table already exist when im importing the file again*/
DROP TABLE IF EXISTS users;

  /** this "DROP TABLE" function will prevent any errors if the "staff" table already exist when im importing the file again*/
DROP TABLE IF EXISTS staff;

/** this "DROP TABLE" function will prevent any errors if the "courses" table already exist when im importing the file again*/
DROP TABLE IF EXISTS courses;

    /** this part will simply re-enable the foreign key check after the tables setup is complete*/
SET FOREIGN_KEY_CHECKS = 1;

/** DOWN THIS SECTION I WILL BE CREATING MY TABLES FOR THE DATABASE. */
/**THE "NOT NULL" FUNCTION MEANS THAT THE DETAIL MUST BE THERE.*/
/** THE "VARCHAR" IS FOR THE AMOUNT OF CHARACTERS THAT CAN BE ENTERED*/
/**ENGINE=InnoDB is storage engine and its basically for MySQL to use it for the tables and the features*/

/** here im creating my courses table for my database*/

CREATE TABLE courses (
      
    /** here im assigning each course with a unique ID*/
      id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
      
    /** here I implemented a 6 character code for each course*/ 
    code CHAR(6) NOT NULL UNIQUE,
    
    /** here im basically storing or adding the course names*/
    name VARCHAR(150) NOT NULL,
       
      /** here is for the course credits*/
      credits TINYINT UNSIGNED NOT NULL,
 
    /** here is for the prerequisite courses the students must do before doing certain course. Not all courses have prerequisites*/
    prerequisites VARCHAR(255) NOT NULL DEFAULT '',
    /**here is storing the description of the courses and the credits that should be between 1 - 4*/
    description TEXT NOT NULL,
    CONSTRAINT chk_course_credits CHECK (credits BETWEEN 1 AND 4) /** here is setting the credits to be between 1 and 4*/
) ENGINE=InnoDB; /** InnoDB is storage engine and its basically for MySQL to use it for the tables and the features*/


/** here im creating my staff table for my database*/
CREATE TABLE staff (
    /** id assigned to the staff members which holds their details. Its like a Id that the portal can use to identify and managenthe staff details*/
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    
    /** here is for the staff members name */
    name VARCHAR(150) NOT NULL,
/** this is for the staff members positions. For example Lecturer.*/
      position VARCHAR(120) NOT NULL,
   
    /** HERE IS FOR THE THE STAFF MEMBER PHONE NUMBER*/
    phone VARCHAR(30) NOT NULL,
    
    /* this is for the staff members email address that will be mailto link*/
     email VARCHAR(190) NOT NULL,
    /** this will be storing the staff members profile photo filename or it will be blank if none is there*/
     photo VARCHAR(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB; /** InnoDB is storage engine and its basically for MySQL to use it for the tables and the features*/

/** here im creating my messages table for my database*/
CREATE TABLE messages (
    /** unique id assigned to the messages table so that it can be identified on the database records*/
      id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
/** here will store the name of the person that is submitting the message to the HOD on the "contact the hod page"*/
    
     name VARCHAR(150) NOT NULL,
   
    /** this is for the email of the person contacting the hod*/ 
     email VARCHAR(190) NOT NULL,

/** this is the message subject*/
    subject VARCHAR(200) NOT NULL,

      /** here is for the message section the the user have to enter when contacting the hod*/
    message TEXT NOT NULL,
/** this stores the date the message was submitted to the hod*/
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB; /** InnoDB is storage engine and its basically for MySQL to use it for the tables and the features*/

/** here im creating my users table for my database. Which you will be able to login on the staff login page*/
CREATE TABLE users (
    
    /** each admin account have a ID to identify the database record*/
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
/** here is for the admin name*/
     name VARCHAR(150) NOT NULL,

    /** here is for the admin email address*/
      email VARCHAR(190) NOT NULL UNIQUE,
/** here is for the admin password*/
    password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB; /** InnoDB is storage engine and its basically for MySQL to use it for the tables and the features*/


/** here im inserting the different sample courses and details into the database*/

INSERT INTO courses (code, name, credits, prerequisites, description) VALUES

/** intro to information technology details*/
('ITT307','Introduction to Information Technology',3,'','Introduces information technology concepts, basic computer systems and functionality, information technology terminologies.'),
 /** computer application details*/
('ITT113','Computer Applications',3,'ITT116 & ITT307','Introduces students to basic computer software, applications and digital tools.'),

/** programming techniques details*/
('ITT209','Programming Techniques',3,'ITT307','Develop skills in basic programming tools, learning the fundamentals of programming, basic app development techniques.'),
 /** database management system details*/
('ITT304','Database Management Systems',3,'ITT201','Covers data modelling, keys, SQL, and relational database concepts.'),
 /** internet authoring details*/
('ITT116','Internet Authoring',3,'ITT201','Introduces CSS, HTML, client server and web development.'),

/** computer essentials details*/
('ITT316','Computer Essentials',3,'ITT307','Covers basic hardware, software, operating systems, and computer concepts.'),
/** data analysis details*/
('ITT208','Data Analysis',3,'ITT304','Introduces students to the process of collecting, organizing, interpreting, preparing and presenting data.'),

/** cybersecurity details*/
('ITT302','Cybersecurity',3,'ITT303','Introduces students to the processes to protecting computer systems, data, network, and security principles,.'),
/** object-oriented programming details*/
('ITT107','Object-Oriented Programming',4,'ITT209','Develop student skills to better organize coding by using classes and objects to structure.'),

/** computer troubleshooting fundamentals details*/
('ITT303','Computer Troubleshooting Fundamentals',3,'ITT316','Introduces students to the process of identifying, resolving, and diagnosing common computer software and hardware problems.');


/** here im adding the sample staff members to the database*/

INSERT INTO staff (name, position, phone, email, photo) VALUES

/** staff members and there contact details*/

 /** Dalton details*/
('Dr. Dalton Hall','Head of Department','876-525-3051','dalton.hall@hod.com',''),

/** Rashford details*/

('Mr. Rashford Seymour','Senior Lecturer','876-345-1212','rashford.senior@sl.com',''),
 
   /** Daviah details*/

('Ms. Daviah Mannings','Lecturer','876-648-3333','daviah.mannings@cl.com',''),

/** CM details*/

('Mr. Cristiano Messi','Systems Administrator','876-710-1077','cristiano.messi@goatssa.com',''),
  /** Sabrina details*/
('Mrs. Sabrina Bondy','Department Administrator','876-745-4891','sabrina.bondy@da.com','');

/** ADMINISTRATOR LOGIN*/

/** here I added a administrator user account to the users table for the staff login functionality*/
/** the email is duoadmin@itportal.com and I created a hash PHP password using powershell terminal*/

INSERT INTO users (name, email, password_hash) VALUES /** here im inserting it into the users table the the features*/

/** as you can see here, I added the admin email address and the PHP hashed password that I created using Powershell terminal*/
('Portal Administrator','duoadmin@itportal.com','$2y$12$OMro.Qd.tQaMV3fxRGecOubG3gS/Tzzl0S.WhZUMhjb.jvtmd0RVW');
