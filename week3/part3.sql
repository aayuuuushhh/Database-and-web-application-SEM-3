-- 1. Explore the collection
-- Display every book title and publication year.
SELECT title, published_year
FROM books;

-- 2. Who wrote each book?
-- Display each book title alongside its author’s name. Use information from two tables.
SELECT b.title, a.name AS author_name
FROM books b
JOIN authors a ON b.author_id = a.author_id;

-- 3. Check upcoming returns
-- Display loans whose return date is later than today, including loan ID, member name, book title, loan date
-- and return date.

-- Using today's date (returns 0 rows because all sample return dates are in 2025)
SELECT l.loan_id, m.name AS member_name, b.title AS book_title, l.loan_date, l.return_date
FROM loans l
JOIN members m ON l.member_id = m.member_id
JOIN books b ON l.book_id = b.book_id
WHERE l.return_date > CURDATE();

-- Classroom demonstration using fixed comparison date '2025-09-25' (returns all 3 loans)
SELECT l.loan_id, m.name AS member_name, b.title AS book_title, l.loan_date, l.return_date
FROM loans l
JOIN members m ON l.member_id = m.member_id
JOIN books b ON l.book_id = b.book_id
WHERE l.return_date > '2025-09-25';

-- 4. Find frequent borrowers
-- Show the names of members who have borrowed more than one book and their number of loans.
SELECT m.name, COUNT(l.loan_id) AS total_loans
FROM members m
JOIN loans l ON m.member_id = l.member_id
GROUP BY m.member_id, m.name
HAVING COUNT(l.loan_id) > 1;

-- 5. Find modern books
-- Show titles and publication years for books published after 2000.
SELECT title, published_year
FROM books
WHERE published_year > 2000;

-- 6. Correct a book title
-- Change the title 1984 to Nineteen Eighty-Four. Check the result.
UPDATE books
SET title = 'Nineteen Eighty-Four'
WHERE book_id = 1;

SELECT * FROM books WHERE book_id = 1;

-- 7. Remove an unused membership
-- Carol White has never borrowed a book. Delete only her member record; check that no loan is affected.
DELETE FROM members
WHERE member_id = 3 AND name = 'Carol White';

SELECT * FROM members;
SELECT * FROM loans;