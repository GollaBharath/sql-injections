CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100),
  email VARCHAR(200),
  password VARCHAR(255),
  secret_flag VARCHAR(255)
);

INSERT INTO users (username, email, password, secret_flag) VALUES
('alice', 'alice@example.com', 'alicepass', '__FLAG_VALUE__'),
('bob', 'bob@example.com', 'bobpass', '__FLAG_VALUE__'),
('charlie', 'charlie@example.com', 'charliepass', '__FLAG_VALUE__'),
('dave', 'dave@example.com', 'davepass', '__FLAG_VALUE__'),
('eve', 'eve@example.com', 'evepass', '__FLAG_VALUE__');