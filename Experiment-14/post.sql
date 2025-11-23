CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    content TEXT,
    author_id INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id)
);

INSERT INTO posts (title, content, author_id) VALUES
('Welcome', 'Test,test blog test.', 1),
('I am Groot', 'I AM GROOT.', 2),
('The Snow Goose need not bathe to make itself white', 'neither do you but be yourself.', 1);
