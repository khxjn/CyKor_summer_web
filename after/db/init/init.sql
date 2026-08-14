CREATE TABLE users (
    username VARCHAR(50) NOT NULL PRIMARY KEY,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE friends (
    username VARCHAR(50) NOT NULL,
    friend_username VARCHAR(50) NOT NULL,
    PRIMARY KEY (username, friend_username)
);
