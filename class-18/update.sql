drop database if exists website;
create database website;
use website;

create table wp(
    id int auto_increment primary key,
    name varchar(50)
);
insert into wp(
    name
) values (
    'index.php'
);

alter table wp add column language varchar(100);
update wp set language = 'php' where id = 1;

alter table wp modify column language varchar(10);
-- alter table wp drop column name; (/to drop a column)
select * from wp;
drop database website;