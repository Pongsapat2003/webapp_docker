CREATE TABLE IF NOT EXISTS tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    price DECIMAL(10,2)
);

INSERT INTO tickets (name, price) VALUES
('Concert Ticket', 1200.00),
('Movie Ticket', 250.00),
('Theater Ticket', 800.00),
('Festival Ticket', 500.00),
('Sports Event Ticket', 1500.00),
('Exhibition Ticket', 350.00),
('Opera Ticket', 1800.00),
('Comedy Show Ticket', 400.00),
('Magic Show Ticket', 300.00),
('Workshop Ticket', 200.00),
('Lecture Ticket', 150.00),
('Art Gallery Ticket', 600.00),
('Theme Park Ticket', 900.00),
('Music Festival Ticket', 1300.00),
('Stand-up Comedy Ticket', 450.00)
ON DUPLICATE KEY UPDATE name=name;
