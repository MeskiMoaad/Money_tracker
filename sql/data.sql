 CREATE TABLE users (
id serial primary key,
full_name text not null,
email varchar(220) not null unique,
password varchar(200) NOT NULL,
created_at timestamp not null default current_timestamp);
