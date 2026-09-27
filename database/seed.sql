-- Sample catalog and a demo manager account for local development and demos.
-- Demo sign-in: demo@culinaryknives.com / sharpknives  (change or delete this account on a real deployment)

INSERT INTO CulinaryKnifeCategories (CategoryID, CategoryCode, CategoryName, AisleNumber, DateCreated) VALUES
(100, 'CHEF',    'Chef''s Knives',     5, '2026-03-02 09:15:00'),
(200, 'PARING',  'Paring Knives',      3, '2026-03-02 09:18:00'),
(300, 'BREAD',   'Bread Knives',       4, '2026-03-02 09:20:00'),
(400, 'STEAK',   'Steak Knives',       6, '2026-03-02 09:24:00'),
(500, 'SANTOKU', 'Santoku & Nakiri',   5, '2026-03-09 10:02:00'),
(600, 'CLEAVER', 'Cleavers',           7, '2026-03-09 10:05:00'),
(700, 'BONING',  'Boning & Fillet',    7, '2026-04-14 14:30:00'),
(800, 'UTILITY', 'Utility Knives',     3, '2026-04-14 14:33:00'),
(900, 'CARE',    'Sharpeners & Care',  1, '2026-05-20 11:45:00');

INSERT INTO CulinaryKnifeProducts
    (ProductID, ProductCode, ProductName, Description, BladeMaterial, CategoryID, WholesalePrice, ListPrice, DateCreated) VALUES
(1000, 'CHF8',    '8-inch Chef''s Knife',              'Professional-grade chef''s knife with a full tang and ergonomic handle.',            'Stainless Steel',   100,  49.99,  79.99, '2026-03-02 10:00:00'),
(1001, 'CHF10',   '10-inch Chef''s Knife',             'A longer blade for breaking down large produce and roasts.',                          'High Carbon Steel', 100,  62.00,  99.99, '2026-03-16 13:20:00'),
(1002, 'CHFDAM',  '8-inch Damascus Chef''s Knife',     '67-layer Damascus blade around a VG-10 core, with a stabilized pakkawood handle.',     'Damascus Steel',    100, 118.00, 189.99, '2026-06-03 15:10:00'),
(1003, 'GYU210',  'Gyuto 210mm',                       'Japanese-style chef''s knife with a thin, hard edge for precise slicing.',            'VG-10 Steel',       100,  89.00, 149.99, '2026-08-21 09:40:00'),
(2000, 'PAR4',    '4-inch Paring Knife',               'Precision blade for peeling, trimming and small cuts.',                               'High Carbon Steel', 200,  19.99,  29.99, '2026-03-02 10:05:00'),
(2001, 'PARBRD',  'Bird''s Beak Paring Knife',         'Curved tourné blade for peeling and shaping round fruit and vegetables.',             'Stainless Steel',   200,  14.50,  24.99, '2026-05-11 16:25:00'),
(2002, 'PARCER',  'Ceramic Paring Knife',              'Lightweight zirconia blade that holds its edge and never rusts.',                     'Ceramic',           200,  11.00,  21.99, '2026-07-07 12:00:00'),
(3000, 'BRD10',   '10-inch Bread Knife',               'Serrated knife that slices crusty loaves without crushing them.',                     'Stainless Steel',   300,  24.99,  39.99, '2026-03-02 10:10:00'),
(3001, 'BRDOFF',  'Offset Bread Knife',                'An offset handle keeps knuckles clear of the board on wide loaves.',                  'Stainless Steel',   300,  27.00,  44.99, '2026-06-18 11:30:00'),
(4000, 'STKSET4', 'Premium Steak Knife Set (4)',       'Set of four serrated steak knives with riveted handles.',                             'Surgical Steel',    400,  39.99,  59.99, '2026-03-02 10:15:00'),
(4001, 'STKSET6', 'Straight-Edge Steak Set (6)',       'Six straight-edge steak knives with walnut handles and a gift box.',                  'High Carbon Steel', 400,  64.00, 109.99, '2026-09-08 14:50:00'),
(5000, 'SAN7',    '7-inch Santoku',                    'Granton-edge santoku for fast chopping, slicing and dicing.',                         'Stainless Steel',   500,  42.00,  69.99, '2026-03-09 11:00:00'),
(5001, 'SAN5',    '5-inch Mini Santoku',               'A compact santoku for smaller hands and quick prep work.',                            'Stainless Steel',   500,  24.00,  39.99, '2026-05-26 10:15:00'),
(5002, 'NAKIRI',  'Nakiri Vegetable Knife',            'Flat-edged Japanese vegetable knife for clean push cuts.',                            'VG-10 Steel',       500,  58.00,  94.99, '2026-09-15 16:05:00'),
(6000, 'CLVR',    'Meat Cleaver',                      'The butcher''s favorite: a heavy cleaver for bone and joints.',                       'Carbon Steel',      600,  45.00,  74.99, '2026-03-09 11:10:00'),
(6001, 'CLVRVEG', 'Chinese Vegetable Cleaver',         'Thin, wide blade for slicing, smashing and scooping ingredients.',                    'Carbon Steel',      600,  33.00,  54.99, '2026-07-22 13:35:00'),
(7000, 'BON6',    '6-inch Flexible Boning Knife',      'A flexible blade that follows the bone for clean trimming.',                          'High Carbon Steel', 700,  27.00,  44.99, '2026-04-14 15:00:00'),
(7001, 'FIL7',    '7-inch Fillet Knife',               'Thin, flexible fillet knife for fish, with a non-slip grip.',                         'Stainless Steel',   700,  23.50,  38.99, '2026-08-04 09:20:00'),
(8000, 'UTL5',    '5-inch Serrated Utility Knife',     'Everyday knife for tomatoes, sandwiches and citrus.',                                 'Stainless Steel',   800,  15.00,  26.99, '2026-04-14 15:05:00'),
(8001, 'UTL6',    '6-inch Utility Knife',              'Mid-size knife for trimming and slicing smaller cuts.',                               'High Carbon Steel', 800,  18.00,  32.99, '2026-06-29 10:45:00'),
(8002, 'BUTKN',   'Stainless Steel Butter Knife',      'Elegant stainless steel butter knife for smooth spreading.',                          'Stainless Steel',   800,   9.99,  19.99, '2026-04-14 15:10:00'),
(9000, 'HONE10',  '10-inch Honing Steel',              'Realigns the edge between sharpenings to keep knives cutting cleanly.',               'Carbon Steel',      900,  16.00,  29.99, '2026-05-20 12:00:00'),
(9001, 'WHET1K',  'Whetstone 1000/6000',               'Two-sided water stone for sharpening and polishing, with a bamboo base.',             'Aluminum Oxide',    900,  21.00,  39.99, '2026-09-22 11:15:00'),
(9002, 'GUARD8',  '8-inch Blade Guard (Clearance)',    'Felt-lined sheath that protects an edge in the drawer. Discontinued style.',          'ABS Plastic',       900,   6.50,   4.99, '2026-09-24 17:30:00');

INSERT INTO CulinaryKnifeSetManagers (emailAddress, password, pronouns, firstName, lastName, dateCreated) VALUES
('demo@culinaryknives.com', '$2y$10$2va6f.XgJFEhwGNO9lE72ey9WY93bK2q64Jgyr6mFB1hEZErlwIRa', '', 'Alex', 'Morgan', '2026-03-01 08:00:00');
