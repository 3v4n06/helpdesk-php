use helpdesk;

insert into users (firstname, lastname, email, password, role) 
values ('Evan', 'Pulice', 'evan.pulice@example.com', 'password123', 'user');

insert into tickets (title, description, priority, user_id) 
values ('Test Ticket', 'Ticket créé pour testerle schema', 'normal', (select id from users where email = 'evan.pulice@example.com'));

select * from tickets;

insert into tickets (title, description, priority, user_id)
values ('Ticket user null', 'Ticket non créé', 'normal', 99);

insert into users (firstname, lastname, email, password, role)
values ('Steph', 'Curry', 'evan.pulice@example.com', 'password123', 'user');

delete from tickets where title = 'Test Ticket';
delete from users where email = 'evan.pulice@example.com';