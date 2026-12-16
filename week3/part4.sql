-- 1. Insert a new category
INSERT INTO categories (category_id, category_name) VALUES
(3, 'Dystopian');

-- 2. Insert a book in that category linked to an existing author (George Orwell, author_id = 1)
INSERT INTO books (book_id, title, published_year, author_id, category_id) VALUES
(5, 'Coming Up for Air', 1939, 1, 3);

-- 3. Display each category name with its book titles, sorted alphabetically by category and then by book title
SELECT c.category_name, b.title
FROM categories c
JOIN books b ON c.category_id = b.category_id
ORDER BY c.category_name ASC, b.title ASC;

-- Bonus: Add another author and two more books, then retrieve their titles
INSERT INTO authors (author_id, name, country) VALUES
(4, 'Brandon Sanderson', 'USA');

INSERT INTO books (book_id, title, published_year, author_id, category_id) VALUES
(6, 'Mistborn: The Final Empire', 2006, 4, 2),
(7, 'The Way of Kings', 2010, 4, 2);

SELECT a.name AS author_name, b.title, b.published_year
FROM books b
JOIN authors a ON b.author_id = a.author_id
WHERE a.author_id = 4;