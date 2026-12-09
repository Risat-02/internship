create database if not exists school;

use school;
drop table if exists students;

-- create table in sql:
create table students
(
    id int auto_increment primary key,
    name varchar(100) not null,
    roll varchar(10) not null unique,
    email varchar(100) not null unique,
    registration varchar(12) unique,
    created_at  timestamp default current_timestamp
)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
insert into students(name, roll, email) values
    ('J', '74', 'j@gmail.com'),
    ('K','75', 'k@gmail.com');

select registration from students;
