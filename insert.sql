-- members (15 rekord)
INSERT INTO members (name, email, birth_year, city, active) VALUES
('Kovacs Peter',    'kovacs.peter@gmail.com',    1998, 'Gyor',         1),
('Nagy Eszter',     'nagy.eszter@gmail.com',      2001, 'Budapest',     1),
('Toth Balazs',     'toth.balazs@freemail.hu',    1995, 'Pecs',         1),
('Horvath Anna',    'horvath.anna@gmail.com',      2000, 'Debrecen',     1),
('Varga Gabor',     'varga.gabor@citromail.hu',    1997, 'Miskolc',      1),
('Szabo Reka',      'szabo.reka@gmail.com',        2003, 'Szeged',       1),
('Molnar David',    'molnar.david@freemail.hu',    1999, 'Kecskemet',    0),
('Fekete Lilla',    'fekete.lilla@gmail.com',      2002, 'Nyiregyhaza',  1),
('Balogh Marton',   'balogh.marton@citromail.hu',  1996, 'Gyor',         0),
('Kiss Zsofia',     'kiss.zsofia@gmail.com',       2004, 'Budapest',     1),
('Papp Roland',     'papp.roland@freemail.hu',     1993, 'Eger',         1),
('Olah Nora',       'olah.nora@gmail.com',         2000, 'Debrecen',     0),
('Farkas Bence',    'farkas.bence@citromail.hu',   2001, 'Pecs',         1),
('Simon Krisztina', 'simon.krisztina@gmail.com',   1994, 'Szombathely',  1),
('Nemeth Akos',     'nemeth.akos@freemail.hu',     1999, 'Sopron',       1);

-- passes (15 rekord)
INSERT INTO passes (name, duration_days, price, entries) VALUES
('Alkalmi jegy',         1,   1200,  1),
('5 alkalmas berlet',    60,  5500,  5),
('10 alkalmas berlet',   90,  9800,  10),
('Havi berlet',          30,  8900,  30),
('Havi berlet Premium',  30,  12900, 30),
('Negyedeves berlet',    90,  23000, 90),
('Feleves berlet',       180, 42000, 180),
('Eves berlet',          365, 79000, 365),
('Eves berlet Premium',  365, 99000, 365),
('Diak havi berlet',     30,  5900,  30),
('Diak eves berlet',     365, 55000, 365),
('Reggeli berlet',       30,  6500,  30),
('Paros havi berlet',    30,  15900, 60),
('Nyugdijas berlet',     30,  4900,  30),
('Hetvegi berlet',       30,  4500,  8);

-- purchases (15 rekord)
INSERT INTO purchases (member_id, pass_id, purchase_date, expiry_date) VALUES
(1,  4,  '2025-01-05', '2025-02-05'),
(2,  10, '2025-01-10', '2025-02-10'),
(3,  6,  '2025-01-12', '2025-04-12'),
(4,  4,  '2025-01-15', '2025-02-15'),
(5,  3,  '2025-01-20', '2025-04-20'),
(6,  8,  '2025-02-01', '2026-02-01'),
(7,  1,  '2025-02-03', '2025-02-03'),
(8,  5,  '2025-02-07', '2025-03-07'),
(9,  2,  '2025-02-10', '2025-04-10'),
(10, 11, '2025-02-14', '2026-02-14'),
(11, 7,  '2025-02-20', '2025-08-20'),
(12, 15, '2025-03-01', '2025-03-31'),
(13, 4,  '2025-03-05', '2025-04-05'),
(14, 9,  '2025-03-10', '2026-03-10'),
(15, 12, '2025-03-15', '2025-04-15');