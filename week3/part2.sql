-- Insert authors
INSERT INTO authors (author_id, name, country) VALUES
(1, 'George Orwell', 'UK'),
(2, 'J.K. Rowling', 'UK'),
(3, 'Haruki Murakami', 'Japan');

-- Insert categories
INSERT INTO categories (category_id, category_name) VALUES
(1, 'Fiction'),
(2, 'Fantasy');

-- Insert members
INSERT INTO members (member_id, name, email) VALUES
(1, 'Alice Johnson', 'alice@example.com'),
(2, 'Bob Smith', 'bob@example.com'),
(3, 'Carol White', 'carol@example.com');

-- Insert books
INSERT INTO books (book_id, title, published_year, author_id, category_id) VALUES
(1, '1984', 1949, 1, 1),
(2, 'Animal Farm', 1945, 1, 1),
(3, 'Harry Potter and the Philosopher\'s Stone', 1997, 2, 2),
(4, 'Kafka on the Shore', 2002, 3, 1);

-- Insert loans
INSERT INTO loans (loan_id, book_id, member_id, loan_date, return_date) VALUES
(1, 1, 1, '2025-09-20', '2025-09-30'),
(2, 3, 2, '2025-09-22', '2025-09-29'),
(3, 2, 1, '2025-10-12', '2025-10-30');

-- Verify all inserted records
SELECT * FROM authors;
SELECT * FROM categories;
SELECT * FROM members;
SELECT * FROM books;
SELECT * FROM loans;