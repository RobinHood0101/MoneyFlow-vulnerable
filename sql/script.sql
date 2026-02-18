CREATE DATABASE MoneyFlow;

USE MoneyFlow;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT NOT NULL,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(100) NOT NULL,
    admin BOOLEAN NOT NULL DEFAULT 0,
    PRIMARY KEY (user_id)
);

CREATE TABLE login_attempts (
    attempt_id INT AUTO_INCREMENT NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    attempt_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    PRIMARY KEY (attempt_id)
);

CREATE TABLE accounts (
    account_id INT AUTO_INCREMENT NOT NULL,
    name VARCHAR(100) NOT NULL,
    balance FLOAT NOT NULL,
    user_id INT NOT NULL,
    PRIMARY KEY (account_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

CREATE TABLE categories (
    category_id INT AUTO_INCREMENT NOT NULL,
    name VARCHAR(50) NOT NULL,
    user_id INT NOT NULL,
    PRIMARY KEY (category_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

CREATE TABLE transactions (
    transaction_id INT AUTO_INCREMENT NOT NULL,
    isExpense BOOLEAN NOT NULL DEFAULT TRUE,
    value FLOAT NOT NULL,
    description VARCHAR(255) NOT NULL,
    account_id INT NOT NULL,
    category_id INT NOT NULL,
    date TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    PRIMARY KEY (transaction_id),
    FOREIGN KEY (account_id) REFERENCES accounts(account_id),
    FOREIGN KEY (category_id) REFERENCES categories(category_id)
);



INSERT INTO categories (name) VALUES ("Freetime"), ("Sport"), ("Food"), ("Clothing");

INSERT INTO accounts (name, balance, user_id) VALUES ("Main", 100.0, 1);

INSERT INTO transactions (value, account_id, category_id) VALUES (5.0, 1, 2);

ALTER TABLE categories ADD user_id INT NOT NULL;
ALTER TABLE categories ADD FOREIGN KEY (user_id) REFERENCES users(user_id);