create database if not exists helpdesk
character set utf8mb4
collate utf8mb4_unicode_ci;

use helpdesk;

create table users (
    id int unsigned auto_increment primary key,
    firstname varchar(100) not null,
    lastname varchar(100) not null,
    email varchar(190) not null unique,
    password varchar(255) not null,
    role enum ('user', 'technician', 'admin') 
        not null default 'user',
    created_at datetime not null default current_timestamp
) engine = innodb;

create table tickets (
    id int unsigned auto_increment primary key,
    title varchar(180) not null,
    description text not null,
    priority enum ('low', 'normal', 'high', 'urgent') 
        not null default 'normal',
    status enum (
        'open', 
        'in_progress', 
        'resolved', 
        'closed'
    ) not null default 'open',
    user_id int unsigned not null,
    created_at datetime not null default current_timestamp,
    updated_at datetime not null default current_timestamp 
        on update current_timestamp,
    constraint fk_ticket_user 
        foreign key (user_id) 
        references users(id)
        on delete restrict
) engine = innodb;

create index idx_ticket_status on tickets(status);
create index idx_ticket_user on tickets(user_id);
create index idx_ticket_created on tickets(created_at);
