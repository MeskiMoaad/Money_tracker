
--Create database
CREATE DATABASE money_tracker;

-- 1 Create the categories table
CREATE TABLE categories (
    id SERIAL PRIMARY KEY,
    name TEXT NOT NULL,
    description TEXT NOT NULL,
    CONSTRAINT categories_name_unique UNIQUE (name),
    CONSTRAINT chk_name CHECK (LENGTH(TRIM(name)) > 0),
    CONSTRAINT chk_description CHECK (LENGTH(TRIM(description)) > 0)
);

-- 2 Create the transactions table
CREATE TABLE transactions (
    id SERIAL PRIMARY KEY,
    amount NUMERIC(10,2) NOT NULL CHECK (amount > 0),
    description TEXT NOT NULL CHECK (LENGTH(TRIM(description)) > 0),
    type TEXT NOT NULL CHECK (type IN ('income', 'expense')),
    transaction_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    category_id INT NOT NULL REFERENCES categories(id)
);
-- Modify a table;
ALTER TABLE categories
RENAME COLUMN categories to categories_table;

-- 3 Insert categories
INSERT INTO categories (name, description)
VALUES
('Food', 'Food and groceries'),
('Transport', 'Transport expenses'),
('Salary', 'Monthly salary'),
('Health', 'Medical expenses'),
('Entertainment', 'Netflix, Spotify and HBO subscriptions');

-- 4. Insert the Sport category
INSERT INTO categories (name, description)
VALUES
('Sport', 'Football club bills');

--5. Insert the monthly salary transaction
INSERT INTO transactions (amount, description, type, category_id)
VALUES
('3000', 'Monthly salary', 'income', 3);

-- 6 Insert a grocery shopping transaction
INSERT INTO transactions (amount, description, type, category_id)
VALUES
('150', 'Grocery shopping', 'expense', '1');

-- 7 Insert transactions
INSERT INTO transactions(amount, description, type, category_id)
VALUES
(120, 'Grocery shopping', 'expense', 1),
(45, 'Lunch at restaurant', 'expense', 1),
(80, 'Weekly groceries', 'expense', 1),
(25, 'Coffee and snacks', 'expense', 1),
(15, 'Bus ticket', 'expense', 2),
(100, 'Fuel', 'expense', 2),
(30, 'Taxi ride', 'expense', 2),
(500, 'Freelance project', 'income', 3),
(750, 'Part-time work', 'income', 3),
(150, 'Doctor appointment', 'expense', 4),
(60, 'Pharmacy', 'expense', 4),
(65, 'Netflix subscription', 'expense', 5),
(35, 'Spotify subscription', 'expense', 5),
(80, 'Cinema ticket', 'expense', 5),
(200, 'Football club membership', 'expense', 6),
(120, 'Football equipment', 'expense', 6),
(50, 'Sports event ticket', 'expense', 6),
(250, 'Freelance payment', 'income', 3),
(90, 'Restaurant dinner', 'expense', 1),
(40, 'Transport card recharge', 'expense', 2);

INSERT INTO transactions (amount, description, type, category_id)
VALUES
('802', 'Apple TV subscription', 'expense', '5'),
(180, 'Monthly internet bill', 'expense', 2),
(70, 'Breakfast', 'expense', 1),
(400, 'Freelance website project', 'income', 3),
(55, 'Medicine purchase', 'expense', 4),
(90, 'Football training fee', 'expense', 6),
(110, 'Clothing purchase', 'expense', 5),
(300, 'Extra freelance work', 'income', 3);

---Update the transactions date
UPDATE transactions SET transaction_date = '2026-08-13' WHERE id = 1;
UPDATE transactions SET transaction_date = '2026-08-18' WHERE id = 2;
UPDATE transactions SET transaction_date = '2026-08-25' WHERE id = 3;

-- update the amount
UPDATE transactions 
SET amount = 180  WHERE id = 2;

-- delete
DELETE FROM transactions
WHERE id = 17;

--8 Display the transactions;
SELECT * FROM transactions;

SELECT * FROM transactions
 WHERE TYPE = 'income';

SELECT * FROM transactions
 WHERE TYPE = 'expense';

SELECT * FROM transactions
WHERE AMOUNT > 500;

SELECT * FROM transactions
WHERE transaction_date BETWEEN
'2026-12-01'
AND
'2026-12-14 23:59:59';

SELECT * FROM transactions
WHERE category_id = 3;

SELECT * FROM transactions
WHERE description LIKE '%subscription%';

SELECT * FROM transactions
WHERE amount = 150
OR transaction_date = '2026-12-14 15:22:53.841245';

SELECT * FROM transactions
ORDER BY amount DESC 
LIMIT 5;

SELECT * FROM transactions
ORDER BY transaction_date DESC LIMIT 5;

-- STATISTICS
SELECT SUM(amount) AS total FROM transactions 
WHERE type = 'income';

SELECT SUM(amount) AS total FROM transactions
WHERE type = 'expense';

SELECT
(SELECT SUM(amount) FROM transactions WHERE type = 'income') -
(SELECT SUM(amount) FROM transactions WHERE type = 'expense') AS current_balance;


SELECT COUNT(id) AS number_of_transactions
FROM transactions;

SELECT AVG(amount) AS average_expense
FROM transactions
WHERE type = 'expense';

SELECT MAX(amount) AS max_expense
FROM transactions
WHERE type = 'expense';

SELECT MIN(amount) AS min_expense
FROM transactions
WHERE type = 'expense';

SELECT SUM(amount) AS total
FROM transactions
WHERE type = 'income'
AND transaction_date = '2026-08-13';

SELECT SUM(amount) AS total
FROM transactions
WHERE type = 'expense'
AND transaction_date = '2026-08-13';
--bonus  
SELECT t.amount, t.description, t.type, t.transactions, c.name
FROM categories AS c
JOIN transactions AS t ON c.id = t.category_id;

SELECT t.amount,t.description, t.type, t.transactions, c.name
FROM categories AS c
LEFT JOIN transactions AS t ON t.category_id = c.id;

 SELECT c.name, SUM(t.amount) as total from categories as c
JOIN transactions as t on t.category_id = c.id
where type = 'income' 
group by c.name;

select c.name, SUM(t.amount)
from categories as c
join transactions as t on c.id = category_id 
where type='expense' AND amount > 1000
group by c.name;

SELECT date_trunc('month', transaction_date), sum(amount) as total
from categories as c 
join transactions as t on c.id = category_id
where type = 'expense'
group by 1 
order by total desc
limit 1;
