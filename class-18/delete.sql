drop database if exists col;
create database col;
use col;

create table row(
    name varchar(50)
);
insert into row(name)values
    ("hehe"),
    ("hihi"),
    ("huhu");

delete from row where name = 'hehe';
select * from row;