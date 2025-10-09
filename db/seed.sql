CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100),
  email VARCHAR(200),
  password VARCHAR(255),
  secret_flag VARCHAR(255)
);

INSERT INTO users (username, email, password, secret_flag) VALUES
('alice', 'alice@example.com', 'alicepass', 'FLAG-PLACEHOLDER'),
('bob', 'bob@example.com', 'bobpass', 'FLAG-PLACEHOLDER'),
('charlie', 'charlie@example.com', 'charliepass', 'FLAG-PLACEHOLDER'),
('dave', 'dave@example.com', 'davepass', 'FLAG-PLACEHOLDER'),
('eve', 'eve@example.com', 'evepass', 'FLAG-PLACEHOLDER');
