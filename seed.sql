-- Realistic demo data for the Habit Tracker.
-- Run ONCE on a freshly created schema:  sudo mysql cosc213 < seed.sql
-- All demo accounts use the password: HabitDemo2026
-- Check-in dates are relative to today, so the dashboard always has recent activity.

INSERT INTO users (fullname, email, phone, password_hash, role) VALUES
  ('Jordan Blake', 'admin@habittracker.example', '250-555-0142', '$2y$12$XzReKrUzgRRTYlIDvnkfZ.bUgw8zDxL9VHaF56D1pIQzcIhg0bmBS', 'admin'),
  ('Priya Nair', 'priya.nair@example.com', '250-555-0173', '$2y$12$drwGhPmyU4TkZqmYc7yeNeO452cLCqQZzKznDJQFRn4Ha7re4koOG', 'user'),
  ('Marcus Lee', 'marcus.lee@example.com', '778-555-0128', '$2y$12$e.TbNwaHXhaW2i3P8I3pr.8i33bpcLgbMJNldp7QOueJxsHXyKwIS', 'user'),
  ('Sofia Alvarez', 'sofia.alvarez@example.com', '250-555-0196', '$2y$12$A2n2VnacWKCGihra11VVbe0kHw4kbaCGjJ4RRMQiERZEOjjLeCnmW', 'user');

INSERT INTO habits (user_id, category_id, name, description, target_per_week) VALUES
  ((SELECT id FROM users WHERE email = 'priya.nair@example.com'), (SELECT id FROM categories WHERE name = 'Fitness'), 'Morning run', 'Easy 5 km loop before work.', 4),
  ((SELECT id FROM users WHERE email = 'priya.nair@example.com'), (SELECT id FROM categories WHERE name = 'Study'), 'Read 20 pages', 'Working through one non-fiction book a month.', 7),
  ((SELECT id FROM users WHERE email = 'priya.nair@example.com'), (SELECT id FROM categories WHERE name = 'Mindfulness'), 'Meditate for 10 minutes', 'Guided session before breakfast.', 5),
  ((SELECT id FROM users WHERE email = 'priya.nair@example.com'), (SELECT id FROM categories WHERE name = 'Health'), 'Drink 2 litres of water', 'Refill the bottle twice during the day.', 7),
  ((SELECT id FROM users WHERE email = 'marcus.lee@example.com'), (SELECT id FROM categories WHERE name = 'Fitness'), 'Strength training', 'Upper body, lower body, then full body.', 3),
  ((SELECT id FROM users WHERE email = 'marcus.lee@example.com'), (SELECT id FROM categories WHERE name = 'Study'), 'Practice guitar', '30 minutes on scales and one song.', 5),
  ((SELECT id FROM users WHERE email = 'marcus.lee@example.com'), (SELECT id FROM categories WHERE name = 'Social'), 'Call family or a friend', 'Catch up with someone I have not talked to lately.', 2),
  ((SELECT id FROM users WHERE email = 'marcus.lee@example.com'), NULL, 'Morning stretch', 'Ten minutes of stretching after waking up.', 6),
  ((SELECT id FROM users WHERE email = 'sofia.alvarez@example.com'), (SELECT id FROM categories WHERE name = 'Study'), 'Study session for exams', 'Two focused hours using the Pomodoro method.', 5),
  ((SELECT id FROM users WHERE email = 'sofia.alvarez@example.com'), (SELECT id FROM categories WHERE name = 'Mindfulness'), 'Journal before bed', 'Three lines about the day and one thing I am grateful for.', 4),
  ((SELECT id FROM users WHERE email = 'sofia.alvarez@example.com'), (SELECT id FROM categories WHERE name = 'Health'), 'Sunday meal prep', 'Cook lunches for the week.', 1),
  ((SELECT id FROM users WHERE email = 'sofia.alvarez@example.com'), (SELECT id FROM categories WHERE name = 'Productivity'), 'Plan tomorrow', 'Write the top three tasks for the next day.', 6),
  ((SELECT id FROM users WHERE email = 'admin@habittracker.example'), (SELECT id FROM categories WHERE name = 'Health'), 'Walk after lunch', 'Fifteen minutes outside, no phone.', 5),
  ((SELECT id FROM users WHERE email = 'admin@habittracker.example'), (SELECT id FROM categories WHERE name = 'Productivity'), 'Clear the inbox', 'Reply, file or delete before leaving for the day.', 5);

INSERT INTO habit_logs (habit_id, log_date, note) VALUES
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Morning run'), DATE_SUB(CURDATE(), INTERVAL 0 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Morning run'), DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Felt strong today'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Morning run'), DATE_SUB(CURDATE(), INTERVAL 2 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Morning run'), DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'Rainy but did it'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Morning run'), DATE_SUB(CURDATE(), INTERVAL 4 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Morning run'), DATE_SUB(CURDATE(), INTERVAL 5 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Morning run'), DATE_SUB(CURDATE(), INTERVAL 6 DAY), 'New personal best pace'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Morning run'), DATE_SUB(CURDATE(), INTERVAL 7 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Morning run'), DATE_SUB(CURDATE(), INTERVAL 8 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Morning run'), DATE_SUB(CURDATE(), INTERVAL 9 DAY), 'Short 3 km only'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Morning run'), DATE_SUB(CURDATE(), INTERVAL 10 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Morning run'), DATE_SUB(CURDATE(), INTERVAL 11 DAY), 'Rainy but did it');

INSERT INTO habit_logs (habit_id, log_date, note) VALUES
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Read 20 pages'), DATE_SUB(CURDATE(), INTERVAL 0 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Read 20 pages'), DATE_SUB(CURDATE(), INTERVAL 2 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Read 20 pages'), DATE_SUB(CURDATE(), INTERVAL 3 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Read 20 pages'), DATE_SUB(CURDATE(), INTERVAL 4 DAY), 'Started a new book'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Read 20 pages'), DATE_SUB(CURDATE(), INTERVAL 5 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Read 20 pages'), DATE_SUB(CURDATE(), INTERVAL 6 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Read 20 pages'), DATE_SUB(CURDATE(), INTERVAL 7 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Read 20 pages'), DATE_SUB(CURDATE(), INTERVAL 8 DAY), 'Finished chapter 4'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Read 20 pages'), DATE_SUB(CURDATE(), INTERVAL 9 DAY), 'Finished chapter 4'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Read 20 pages'), DATE_SUB(CURDATE(), INTERVAL 10 DAY), 'Read on the bus'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Read 20 pages'), DATE_SUB(CURDATE(), INTERVAL 11 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Read 20 pages'), DATE_SUB(CURDATE(), INTERVAL 12 DAY), 'Read on the bus'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Read 20 pages'), DATE_SUB(CURDATE(), INTERVAL 13 DAY), NULL);

INSERT INTO habit_logs (habit_id, log_date, note) VALUES
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Meditate for 10 minutes'), DATE_SUB(CURDATE(), INTERVAL 1 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Meditate for 10 minutes'), DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'Calm start to the day'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Meditate for 10 minutes'), DATE_SUB(CURDATE(), INTERVAL 3 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Meditate for 10 minutes'), DATE_SUB(CURDATE(), INTERVAL 4 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Meditate for 10 minutes'), DATE_SUB(CURDATE(), INTERVAL 5 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Meditate for 10 minutes'), DATE_SUB(CURDATE(), INTERVAL 6 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Meditate for 10 minutes'), DATE_SUB(CURDATE(), INTERVAL 7 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Meditate for 10 minutes'), DATE_SUB(CURDATE(), INTERVAL 8 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Meditate for 10 minutes'), DATE_SUB(CURDATE(), INTERVAL 9 DAY), 'Distracted but stuck with it'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Meditate for 10 minutes'), DATE_SUB(CURDATE(), INTERVAL 10 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Meditate for 10 minutes'), DATE_SUB(CURDATE(), INTERVAL 12 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Meditate for 10 minutes'), DATE_SUB(CURDATE(), INTERVAL 13 DAY), 'Distracted but stuck with it');

INSERT INTO habit_logs (habit_id, log_date, note) VALUES
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Drink 2 litres of water'), DATE_SUB(CURDATE(), INTERVAL 0 DAY), 'Bottle refilled at lunch'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Drink 2 litres of water'), DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Bottle refilled at lunch'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Drink 2 litres of water'), DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'Bottle refilled at lunch'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Drink 2 litres of water'), DATE_SUB(CURDATE(), INTERVAL 3 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Drink 2 litres of water'), DATE_SUB(CURDATE(), INTERVAL 4 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Drink 2 litres of water'), DATE_SUB(CURDATE(), INTERVAL 5 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Drink 2 litres of water'), DATE_SUB(CURDATE(), INTERVAL 6 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Drink 2 litres of water'), DATE_SUB(CURDATE(), INTERVAL 8 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Drink 2 litres of water'), DATE_SUB(CURDATE(), INTERVAL 9 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Drink 2 litres of water'), DATE_SUB(CURDATE(), INTERVAL 10 DAY), 'Bottle refilled at lunch'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Drink 2 litres of water'), DATE_SUB(CURDATE(), INTERVAL 11 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'priya.nair@example.com' AND h.name = 'Drink 2 litres of water'), DATE_SUB(CURDATE(), INTERVAL 12 DAY), NULL);

INSERT INTO habit_logs (habit_id, log_date, note) VALUES
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Strength training'), DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Light day, focused on form'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Strength training'), DATE_SUB(CURDATE(), INTERVAL 3 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Strength training'), DATE_SUB(CURDATE(), INTERVAL 4 DAY), 'Shoulder day'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Strength training'), DATE_SUB(CURDATE(), INTERVAL 5 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Strength training'), DATE_SUB(CURDATE(), INTERVAL 7 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Strength training'), DATE_SUB(CURDATE(), INTERVAL 8 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Strength training'), DATE_SUB(CURDATE(), INTERVAL 9 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Strength training'), DATE_SUB(CURDATE(), INTERVAL 11 DAY), 'Light day, focused on form'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Strength training'), DATE_SUB(CURDATE(), INTERVAL 13 DAY), NULL);

INSERT INTO habit_logs (habit_id, log_date, note) VALUES
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Practice guitar'), DATE_SUB(CURDATE(), INTERVAL 1 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Practice guitar'), DATE_SUB(CURDATE(), INTERVAL 2 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Practice guitar'), DATE_SUB(CURDATE(), INTERVAL 3 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Practice guitar'), DATE_SUB(CURDATE(), INTERVAL 4 DAY), 'Worked on barre chords'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Practice guitar'), DATE_SUB(CURDATE(), INTERVAL 5 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Practice guitar'), DATE_SUB(CURDATE(), INTERVAL 6 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Practice guitar'), DATE_SUB(CURDATE(), INTERVAL 7 DAY), 'Learned the chorus'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Practice guitar'), DATE_SUB(CURDATE(), INTERVAL 8 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Practice guitar'), DATE_SUB(CURDATE(), INTERVAL 9 DAY), 'Worked on barre chords'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Practice guitar'), DATE_SUB(CURDATE(), INTERVAL 10 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Practice guitar'), DATE_SUB(CURDATE(), INTERVAL 11 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Practice guitar'), DATE_SUB(CURDATE(), INTERVAL 13 DAY), NULL);

INSERT INTO habit_logs (habit_id, log_date, note) VALUES
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Call family or a friend'), DATE_SUB(CURDATE(), INTERVAL 1 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Call family or a friend'), DATE_SUB(CURDATE(), INTERVAL 4 DAY), 'Long chat with an old roommate'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Call family or a friend'), DATE_SUB(CURDATE(), INTERVAL 8 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Call family or a friend'), DATE_SUB(CURDATE(), INTERVAL 9 DAY), 'Called my sister'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Call family or a friend'), DATE_SUB(CURDATE(), INTERVAL 10 DAY), NULL);

INSERT INTO habit_logs (habit_id, log_date, note) VALUES
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Morning stretch'), DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Hips felt tight'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Morning stretch'), DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'Hips felt tight'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Morning stretch'), DATE_SUB(CURDATE(), INTERVAL 3 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Morning stretch'), DATE_SUB(CURDATE(), INTERVAL 4 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Morning stretch'), DATE_SUB(CURDATE(), INTERVAL 5 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Morning stretch'), DATE_SUB(CURDATE(), INTERVAL 6 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Morning stretch'), DATE_SUB(CURDATE(), INTERVAL 7 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Morning stretch'), DATE_SUB(CURDATE(), INTERVAL 8 DAY), 'Hips felt tight'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Morning stretch'), DATE_SUB(CURDATE(), INTERVAL 9 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Morning stretch'), DATE_SUB(CURDATE(), INTERVAL 10 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Morning stretch'), DATE_SUB(CURDATE(), INTERVAL 11 DAY), 'Hips felt tight'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Morning stretch'), DATE_SUB(CURDATE(), INTERVAL 12 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'marcus.lee@example.com' AND h.name = 'Morning stretch'), DATE_SUB(CURDATE(), INTERVAL 13 DAY), 'Hips felt tight');

INSERT INTO habit_logs (habit_id, log_date, note) VALUES
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Study session for exams'), DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Practice midterm'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Study session for exams'), DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'Reviewed data structures'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Study session for exams'), DATE_SUB(CURDATE(), INTERVAL 3 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Study session for exams'), DATE_SUB(CURDATE(), INTERVAL 4 DAY), 'Reviewed data structures'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Study session for exams'), DATE_SUB(CURDATE(), INTERVAL 6 DAY), 'Flashcards for networking'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Study session for exams'), DATE_SUB(CURDATE(), INTERVAL 7 DAY), 'Reviewed data structures'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Study session for exams'), DATE_SUB(CURDATE(), INTERVAL 8 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Study session for exams'), DATE_SUB(CURDATE(), INTERVAL 9 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Study session for exams'), DATE_SUB(CURDATE(), INTERVAL 10 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Study session for exams'), DATE_SUB(CURDATE(), INTERVAL 12 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Study session for exams'), DATE_SUB(CURDATE(), INTERVAL 13 DAY), 'Flashcards for networking');

INSERT INTO habit_logs (habit_id, log_date, note) VALUES
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Journal before bed'), DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Stressful deadline, wrote it out'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Journal before bed'), DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'Stressful deadline, wrote it out'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Journal before bed'), DATE_SUB(CURDATE(), INTERVAL 3 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Journal before bed'), DATE_SUB(CURDATE(), INTERVAL 4 DAY), 'Good day overall'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Journal before bed'), DATE_SUB(CURDATE(), INTERVAL 5 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Journal before bed'), DATE_SUB(CURDATE(), INTERVAL 7 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Journal before bed'), DATE_SUB(CURDATE(), INTERVAL 9 DAY), 'Good day overall'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Journal before bed'), DATE_SUB(CURDATE(), INTERVAL 10 DAY), 'Stressful deadline, wrote it out'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Journal before bed'), DATE_SUB(CURDATE(), INTERVAL 12 DAY), 'Good day overall'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Journal before bed'), DATE_SUB(CURDATE(), INTERVAL 13 DAY), 'Good day overall');

INSERT INTO habit_logs (habit_id, log_date, note) VALUES
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Sunday meal prep'), DATE_SUB(CURDATE(), INTERVAL 3 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Sunday meal prep'), DATE_SUB(CURDATE(), INTERVAL 6 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Sunday meal prep'), DATE_SUB(CURDATE(), INTERVAL 7 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Sunday meal prep'), DATE_SUB(CURDATE(), INTERVAL 8 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Sunday meal prep'), DATE_SUB(CURDATE(), INTERVAL 9 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Sunday meal prep'), DATE_SUB(CURDATE(), INTERVAL 11 DAY), 'Chicken and rice bowls'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Sunday meal prep'), DATE_SUB(CURDATE(), INTERVAL 12 DAY), NULL);

INSERT INTO habit_logs (habit_id, log_date, note) VALUES
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Plan tomorrow'), DATE_SUB(CURDATE(), INTERVAL 0 DAY), 'Blocked out study time'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Plan tomorrow'), DATE_SUB(CURDATE(), INTERVAL 1 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Plan tomorrow'), DATE_SUB(CURDATE(), INTERVAL 2 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Plan tomorrow'), DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'Blocked out study time'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Plan tomorrow'), DATE_SUB(CURDATE(), INTERVAL 4 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Plan tomorrow'), DATE_SUB(CURDATE(), INTERVAL 5 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Plan tomorrow'), DATE_SUB(CURDATE(), INTERVAL 6 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Plan tomorrow'), DATE_SUB(CURDATE(), INTERVAL 7 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Plan tomorrow'), DATE_SUB(CURDATE(), INTERVAL 8 DAY), 'Blocked out study time'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Plan tomorrow'), DATE_SUB(CURDATE(), INTERVAL 9 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Plan tomorrow'), DATE_SUB(CURDATE(), INTERVAL 10 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Plan tomorrow'), DATE_SUB(CURDATE(), INTERVAL 11 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Plan tomorrow'), DATE_SUB(CURDATE(), INTERVAL 12 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'sofia.alvarez@example.com' AND h.name = 'Plan tomorrow'), DATE_SUB(CURDATE(), INTERVAL 13 DAY), 'Three priorities set');

INSERT INTO habit_logs (habit_id, log_date, note) VALUES
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'admin@habittracker.example' AND h.name = 'Walk after lunch'), DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'Sunny walk by the lake'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'admin@habittracker.example' AND h.name = 'Walk after lunch'), DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'Sunny walk by the lake'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'admin@habittracker.example' AND h.name = 'Walk after lunch'), DATE_SUB(CURDATE(), INTERVAL 4 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'admin@habittracker.example' AND h.name = 'Walk after lunch'), DATE_SUB(CURDATE(), INTERVAL 5 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'admin@habittracker.example' AND h.name = 'Walk after lunch'), DATE_SUB(CURDATE(), INTERVAL 6 DAY), 'Quick lap around the block'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'admin@habittracker.example' AND h.name = 'Walk after lunch'), DATE_SUB(CURDATE(), INTERVAL 7 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'admin@habittracker.example' AND h.name = 'Walk after lunch'), DATE_SUB(CURDATE(), INTERVAL 8 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'admin@habittracker.example' AND h.name = 'Walk after lunch'), DATE_SUB(CURDATE(), INTERVAL 9 DAY), 'Quick lap around the block'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'admin@habittracker.example' AND h.name = 'Walk after lunch'), DATE_SUB(CURDATE(), INTERVAL 10 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'admin@habittracker.example' AND h.name = 'Walk after lunch'), DATE_SUB(CURDATE(), INTERVAL 11 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'admin@habittracker.example' AND h.name = 'Walk after lunch'), DATE_SUB(CURDATE(), INTERVAL 12 DAY), 'Sunny walk by the lake');

INSERT INTO habit_logs (habit_id, log_date, note) VALUES
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'admin@habittracker.example' AND h.name = 'Clear the inbox'), DATE_SUB(CURDATE(), INTERVAL 1 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'admin@habittracker.example' AND h.name = 'Clear the inbox'), DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'Left three for tomorrow'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'admin@habittracker.example' AND h.name = 'Clear the inbox'), DATE_SUB(CURDATE(), INTERVAL 4 DAY), 'Left three for tomorrow'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'admin@habittracker.example' AND h.name = 'Clear the inbox'), DATE_SUB(CURDATE(), INTERVAL 5 DAY), 'Left three for tomorrow'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'admin@habittracker.example' AND h.name = 'Clear the inbox'), DATE_SUB(CURDATE(), INTERVAL 6 DAY), 'Inbox at zero'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'admin@habittracker.example' AND h.name = 'Clear the inbox'), DATE_SUB(CURDATE(), INTERVAL 7 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'admin@habittracker.example' AND h.name = 'Clear the inbox'), DATE_SUB(CURDATE(), INTERVAL 10 DAY), 'Inbox at zero'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'admin@habittracker.example' AND h.name = 'Clear the inbox'), DATE_SUB(CURDATE(), INTERVAL 11 DAY), NULL),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'admin@habittracker.example' AND h.name = 'Clear the inbox'), DATE_SUB(CURDATE(), INTERVAL 12 DAY), 'Inbox at zero'),
  ((SELECT h.id FROM habits h JOIN users u ON h.user_id = u.id WHERE u.email = 'admin@habittracker.example' AND h.name = 'Clear the inbox'), DATE_SUB(CURDATE(), INTERVAL 13 DAY), NULL);