-- ============================================================
--  CRAVR — Dummy Data  (run after database.sql)
-- ============================================================

-- Users (password: password)
INSERT IGNORE INTO users (email,username,name,password_hash,bio) VALUES
('emma@cravr.com',   'emmafoodie',  'Emma Wilson',     '$2y$10$TKh8H1.PfbuNIcJHM18/uuFzJNpuBFPEkn4fxWMBCXr2FeHxODGYK', 'Food is my love language'),
('james@cravr.com',  'jameseats',   'James Chen',      '$2y$10$TKh8H1.PfbuNIcJHM18/uuFzJNpuBFPEkn4fxWMBCXr2FeHxODGYK', 'Chef by passion, eater by nature'),
('sofia@cravr.com',  'sofiabites',  'Sofia Martinez',  '$2y$10$TKh8H1.PfbuNIcJHM18/uuFzJNpuBFPEkn4fxWMBCXr2FeHxODGYK', 'Exploring one dish at a time 🌍'),
('ryan@cravr.com',   'ryangrills',  'Ryan Thompson',   '$2y$10$TKh8H1.PfbuNIcJHM18/uuFzJNpuBFPEkn4fxWMBCXr2FeHxODGYK', 'BBQ king Weekend grillmaster'),
('luna@cravr.com',   'lunakitchen', 'Luna Park',       '$2y$10$TKh8H1.PfbuNIcJHM18/uuFzJNpuBFPEkn4fxWMBCXr2FeHxODGYK', 'Korean & Japanese cuisine obsessed'),
('chloe@cravr.com',  'chloebakes',  'Chloe Anderson',  '$2y$10$TKh8H1.PfbuNIcJHM18/uuFzJNpuBFPEkn4fxWMBCXr2FeHxODGYK', 'Pastry chef in training'),
('marco@cravr.com',  'marcopasta',  'Marco Rossi',     '$2y$10$TKh8H1.PfbuNIcJHM18/uuFzJNpuBFPEkn4fxWMBCXr2FeHxODGYK', 'Nonna taught me everything'),
('yuki@cravr.com',   'yukisushi',   'Yuki Tanaka',     '$2y$10$TKh8H1.PfbuNIcJHM18/uuFzJNpuBFPEkn4fxWMBCXr2FeHxODGYK', 'Sushi & ramen addict- Tokyo born'),
('nadia@cravr.com',  'nadiaspice',  'Nadia Hassan',    '$2y$10$TKh8H1.PfbuNIcJHM18/uuFzJNpuBFPEkn4fxWMBCXr2FeHxODGYK', 'Middle Eastern spices & flavors '),
('ben@cravr.com',    'bencoffee',   'Ben Walker',      '$2y$10$TKh8H1.PfbuNIcJHM18/uuFzJNpuBFPEkn4fxWMBCXr2FeHxODGYK', 'Coffee nerd ☕ Latte art enthusiast'),
('mia@cravr.com',    'miavegan',    'Mia Johnson',     '$2y$10$TKh8H1.PfbuNIcJHM18/uuFzJNpuBFPEkn4fxWMBCXr2FeHxODGYK', 'Plant-based chef - Vegan life'),
('liam@cravr.com',   'liamburger',  'Liam Davis',      '$2y$10$TKh8H1.PfbuNIcJHM18/uuFzJNpuBFPEkn4fxWMBCXr2FeHxODGYK', 'Burger reviewer - Ate 300+ burgers'),
('grace@cravr.com',  'graceeats',   'Grace Kim',       '$2y$10$TKh8H1.PfbuNIcJHM18/uuFzJNpuBFPEkn4fxWMBCXr2FeHxODGYK', 'Seoul food - K-food is life'),
('alex@cravr.com',   'alexsnacks',  'Alex Rivera',     '$2y$10$TKh8H1.PfbuNIcJHM18/uuFzJNpuBFPEkn4fxWMBCXr2FeHxODGYK', 'Snack hunter - Street food addict');

-- Posts with categories
INSERT IGNORE INTO posts (user_id,caption,location_name,location_lat,location_lng,category_id,created_at) VALUES
((SELECT id FROM users WHERE username='jameseats'),'Wagyu beef don that literally melts in your mouth, Found this hidden gem tucked away in Shinjuku. The aged toro was unreal. Worth every yen! #wagyu #tokyo #finedining','Sukiyabashi Jiro, Tokyo',35.6762,139.7003,(SELECT id FROM food_categories WHERE name='Fine Dining'),NOW()-INTERVAL 2 HOUR),
((SELECT id FROM users WHERE username='marcopasta'),'Cacio e pepe — just 3 ingredients, infinite technique. Guanciale, pecorino romano, black pepper. Nonna''s recipe, zero cream, perfectly emulsified. This is the real thing #carbonara #italian #nonna','Trattoria da Enzo, Rome',41.8919,12.4750,(SELECT id FROM food_categories WHERE name='Italian'),NOW()-INTERVAL 5 HOUR),
((SELECT id FROM users WHERE username='lunakitchen'),'Tonkotsu ramen at midnight, 18-hour broth, soft boiled egg marinated 24h, house-made noodles. This bowl saved my soul tonight #ramen #tonkotsu #osaka','Ichiran Ramen, Osaka',34.6937,135.5023,(SELECT id FROM food_categories WHERE name='Ramen'),NOW()-INTERVAL 8 HOUR),
((SELECT id FROM users WHERE username='sofiabites'),'Al pastor tacos from my fav spot in Roma Norte. The pineapple + cilantro combo is non-negotiable. Changed my life forever #tacos #mexicocity #streetfood','El Huequito, Mexico City',19.4326,-99.1332,(SELECT id FROM food_categories WHERE name='Street Food'),NOW()-INTERVAL 1 DAY),
((SELECT id FROM users WHERE username='chloebakes'),'Finally nailed the croissant. 72-hour laminated dough, 81 layers, perfect honeycomb crumb. Three weeks of failed attempts paid off TODAY! #croissant #baking #pastry','Chloe''s Kitchen, Seattle',47.6062,-122.3321,(SELECT id FROM food_categories WHERE name='Bakery'),NOW()-INTERVAL 1 DAY),
((SELECT id FROM users WHERE username='ryangrills'),'6-hour cherry wood smoked baby back ribs. Memphis dry rub, no wrap, pure bark. The bone literally slid out. This is my best BBQ yet #bbq #ribs #smokedmeat','Ryan''s Backyard, Austin TX',30.2672,-97.7431,(SELECT id FROM food_categories WHERE name='BBQ'),NOW()-INTERVAL 2 DAY),
((SELECT id FROM users WHERE username='yukisushi'),'Omakase 18 courses — aged bluefin, live scallop, Hokkaido uni. When the chef says trust me, you trust him completely 🙏 #omakase #sushi #tokyo','Sushi Saito, Tokyo',35.6762,139.7003,(SELECT id FROM food_categories WHERE name='Japanese'),NOW()-INTERVAL 2 DAY),
((SELECT id FROM users WHERE username='nadiaspice'),'Homemade hummus from scratch. Egyptian chickpeas, tahini, lemon, garlic, olive oil pool. Store-bought is literally a crime after this #hummus #lebanese #middleeastern','Beirut, Lebanon',33.8938,35.5018,(SELECT id FROM food_categories WHERE name='Street Food'),NOW()-INTERVAL 3 DAY),
((SELECT id FROM users WHERE username='bencoffee'),'Best rosetta pour of my life. Single origin Ethiopian Yirgacheffe, 93°C, 28sec extraction. Blueberry & jasmine notes coming through loud #latteart #coffee #specialty','Stumptown Coffee, Portland',45.5231,-122.6765,(SELECT id FROM food_categories WHERE name='Coffee'),NOW()-INTERVAL 3 DAY),
((SELECT id FROM users WHERE username='emmafoodie'),'Sunday pasta vibes. Made this cacio e pepe from scratch and it turned out PERFECT. Minimal ingredients, maximum flavour #pasta #homecooking #italian','Home Kitchen, Brooklyn',40.6782,-73.9442,(SELECT id FROM food_categories WHERE name='Italian'),NOW()-INTERVAL 4 DAY),
((SELECT id FROM users WHERE username='graceeats'),'Injeolmi bingsu season is HERE. Toasted soybean powder, red bean, mochi on the softest shaved ice. Korean summers #bingsu #korean #dessert','Sulbing, Seoul',37.5172,127.0473,(SELECT id FROM food_categories WHERE name='Dessert'),NOW()-INTERVAL 4 DAY),
((SELECT id FROM users WHERE username='liamburger'),'Burger #312 — smashed double patty, aged cheddar, house pickles. Brioche bun toasted in beef tallow. 9.2/10. This might be the one. THE ONE. #smashburger #review','Shake Shack NYC, New York',40.7411,-73.9897,(SELECT id FROM food_categories WHERE name='Burgers'),NOW()-INTERVAL 5 DAY),
((SELECT id FROM users WHERE username='miavegan'),'Vegan ramen that genuinely SLAPS. Miso-tahini broth, roasted king oyster mushrooms, crispy tofu, nori. Prove this needs meat — you literally cannot #veganramen #plantbased','Ippudo Vegan, New York',40.7589,-73.9851,(SELECT id FROM food_categories WHERE name='Ramen'),NOW()-INTERVAL 5 DAY),
((SELECT id FROM users WHERE username='alexsnacks'),'Best elote in Chicago found. Cotija, mayo, chili powder, lime. Absolute flavour bomb on a stick for $3. Street food is the great equalizer #elote #chicago #streetfood','Maxwell Street Market, Chicago',41.8710,-87.6467,(SELECT id FROM food_categories WHERE name='Street Food'),NOW()-INTERVAL 6 DAY),
((SELECT id FROM users WHERE username='lunakitchen'),'Korean BBQ night. AYCE samgyeopsal, gopchang, galbi — 3 hours, zero regrets, one very happy tummy #kbbq #samgyeopsal #korean','Maple Tree House, Seoul',37.5245,127.0395,(SELECT id FROM food_categories WHERE name='Korean'),NOW()-INTERVAL 7 DAY);

-- Taste tags on posts
INSERT IGNORE INTO post_taste_tags (post_id, tag_id)
SELECT p.id, tt.id FROM posts p, taste_tags tt WHERE p.user_id=(SELECT id FROM users WHERE username='jameseats') AND tt.name IN ('Umami','Savory','Rich');
INSERT IGNORE INTO post_taste_tags (post_id, tag_id)
SELECT p.id, tt.id FROM posts p JOIN users u ON u.id=p.user_id, taste_tags tt WHERE u.username='marcopasta' AND tt.name IN ('Savory','Creamy','Rich');
INSERT IGNORE INTO post_taste_tags (post_id, tag_id)
SELECT p.id, tt.id FROM posts p JOIN users u ON u.id=p.user_id, taste_tags tt WHERE u.username='lunakitchen' AND p.caption LIKE '%ramen%' AND tt.name IN ('Umami','Savory','Rich','Creamy');
INSERT IGNORE INTO post_taste_tags (post_id, tag_id)
SELECT p.id, tt.id FROM posts p JOIN users u ON u.id=p.user_id, taste_tags tt WHERE u.username='sofiabites' AND tt.name IN ('Spicy','Fresh','Savory');
INSERT IGNORE INTO post_taste_tags (post_id, tag_id)
SELECT p.id, tt.id FROM posts p JOIN users u ON u.id=p.user_id, taste_tags tt WHERE u.username='chloebakes' AND tt.name IN ('Creamy','Sweet','Rich');
INSERT IGNORE INTO post_taste_tags (post_id, tag_id)
SELECT p.id, tt.id FROM posts p JOIN users u ON u.id=p.user_id, taste_tags tt WHERE u.username='ryangrills' AND tt.name IN ('Smoky','Savory','Rich','Crispy');
INSERT IGNORE INTO post_taste_tags (post_id, tag_id)
SELECT p.id, tt.id FROM posts p JOIN users u ON u.id=p.user_id, taste_tags tt WHERE u.username='yukisushi' AND tt.name IN ('Umami','Fresh','Creamy');
INSERT IGNORE INTO post_taste_tags (post_id, tag_id)
SELECT p.id, tt.id FROM posts p JOIN users u ON u.id=p.user_id, taste_tags tt WHERE u.username='nadiaspice' AND tt.name IN ('Spicy','Creamy','Savory');
INSERT IGNORE INTO post_taste_tags (post_id, tag_id)
SELECT p.id, tt.id FROM posts p JOIN users u ON u.id=p.user_id, taste_tags tt WHERE u.username='bencoffee' AND tt.name IN ('Rich','Creamy','Sour');
INSERT IGNORE INTO post_taste_tags (post_id, tag_id)
SELECT p.id, tt.id FROM posts p JOIN users u ON u.id=p.user_id, taste_tags tt WHERE u.username='graceeats' AND tt.name IN ('Sweet','Creamy');
INSERT IGNORE INTO post_taste_tags (post_id, tag_id)
SELECT p.id, tt.id FROM posts p JOIN users u ON u.id=p.user_id, taste_tags tt WHERE u.username='liamburger' AND tt.name IN ('Savory','Crispy','Rich');

-- Ratings (this builds taste profiles and leaderboard)
INSERT IGNORE INTO ratings (user_id,post_id,score) SELECT u.id,p.id,5 FROM users u, posts p WHERE u.username='emmafoodie' AND p.user_id=(SELECT id FROM users WHERE username='jameseats');
INSERT IGNORE INTO ratings (user_id,post_id,score) SELECT u.id,p.id,5 FROM users u, posts p WHERE u.username='lunakitchen' AND p.user_id=(SELECT id FROM users WHERE username='jameseats');
INSERT IGNORE INTO ratings (user_id,post_id,score) SELECT u.id,p.id,4 FROM users u, posts p WHERE u.username='yukisushi' AND p.user_id=(SELECT id FROM users WHERE username='jameseats');
INSERT IGNORE INTO ratings (user_id,post_id,score) SELECT u.id,p.id,5 FROM users u, posts p WHERE u.username='nadiaspice' AND p.user_id=(SELECT id FROM users WHERE username='marcopasta');
INSERT IGNORE INTO ratings (user_id,post_id,score) SELECT u.id,p.id,5 FROM users u, posts p WHERE u.username='emmafoodie' AND p.user_id=(SELECT id FROM users WHERE username='marcopasta');
INSERT IGNORE INTO ratings (user_id,post_id,score) SELECT u.id,p.id,5 FROM users u, posts p WHERE u.username='jameseats' AND p.user_id=(SELECT id FROM users WHERE username='yukisushi');
INSERT IGNORE INTO ratings (user_id,post_id,score) SELECT u.id,p.id,5 FROM users u, posts p WHERE u.username='lunakitchen' AND p.user_id=(SELECT id FROM users WHERE username='yukisushi');
INSERT IGNORE INTO ratings (user_id,post_id,score) SELECT u.id,p.id,4 FROM users u, posts p WHERE u.username='emmafoodie' AND p.user_id=(SELECT id FROM users WHERE username='yukisushi');
INSERT IGNORE INTO ratings (user_id,post_id,score) SELECT u.id,p.id,5 FROM users u, posts p WHERE u.username='alexsnacks' AND p.user_id=(SELECT id FROM users WHERE username='sofiabites');
INSERT IGNORE INTO ratings (user_id,post_id,score) SELECT u.id,p.id,4 FROM users u, posts p WHERE u.username='nadiaspice' AND p.user_id=(SELECT id FROM users WHERE username='sofiabites');
INSERT IGNORE INTO ratings (user_id,post_id,score) SELECT u.id,p.id,5 FROM users u, posts p WHERE u.username='jameseats' AND p.user_id=(SELECT id FROM users WHERE username='chloebakes');
INSERT IGNORE INTO ratings (user_id,post_id,score) SELECT u.id,p.id,5 FROM users u, posts p WHERE u.username='emmafoodie' AND p.user_id=(SELECT id FROM users WHERE username='chloebakes');
INSERT IGNORE INTO ratings (user_id,post_id,score) SELECT u.id,p.id,4 FROM users u, posts p WHERE u.username='emmafoodie' AND p.user_id=(SELECT id FROM users WHERE username='ryangrills');
INSERT IGNORE INTO ratings (user_id,post_id,score) SELECT u.id,p.id,5 FROM users u, posts p WHERE u.username='liamburger' AND p.user_id=(SELECT id FROM users WHERE username='ryangrills');
INSERT IGNORE INTO ratings (user_id,post_id,score) SELECT u.id,p.id,5 FROM users u, posts p WHERE u.username='miavegan' AND p.user_id=(SELECT id FROM users WHERE username='bencoffee');
INSERT IGNORE INTO ratings (user_id,post_id,score) SELECT u.id,p.id,4 FROM users u, posts p WHERE u.username='emmafoodie' AND p.user_id=(SELECT id FROM users WHERE username='bencoffee');

-- Likes
INSERT IGNORE INTO likes (user_id,post_id)
SELECT u.id, p.id FROM users u CROSS JOIN posts p WHERE RAND() < 0.55 AND u.id != p.user_id;

-- Comments
INSERT IGNORE INTO comments (user_id,post_id,content,created_at) VALUES
((SELECT id FROM users WHERE username='emmafoodie'),(SELECT id FROM posts WHERE user_id=(SELECT id FROM users WHERE username='jameseats') LIMIT 1),'This wagyu don is on my Tokyo bucket list!! How long was the reservation wait? 🥩',NOW()-INTERVAL 1 HOUR),
((SELECT id FROM users WHERE username='lunakitchen'),(SELECT id FROM posts WHERE user_id=(SELECT id FROM users WHERE username='jameseats') LIMIT 1),'Sukiyabashi Jiro!! Did you do the omakase?? SO jealous 😭',NOW()-INTERVAL 30 MINUTE),
((SELECT id FROM users WHERE username='nadiaspice'),(SELECT id FROM posts WHERE user_id=(SELECT id FROM users WHERE username='marcopasta') LIMIT 1),'REAL carbonara appreciation!! No cream gang rise up 🍝😤',NOW()-INTERVAL 2 HOUR),
((SELECT id FROM users WHERE username='emmafoodie'),(SELECT id FROM posts WHERE user_id=(SELECT id FROM users WHERE username='marcopasta') LIMIT 1),'Marco this is goals 😭 Guanciale is so hard to find here tho',NOW()-INTERVAL 1 HOUR),
((SELECT id FROM users WHERE username='jameseats'),(SELECT id FROM posts WHERE user_id=(SELECT id FROM users WHERE username='chloebakes') LIMIT 1),'That croissant interior is GOALS 😭 72 hours of work clearly worth it!!',NOW()-INTERVAL 45 MINUTE),
((SELECT id FROM users WHERE username='alexsnacks'),(SELECT id FROM posts WHERE user_id=(SELECT id FROM users WHERE username='sofiabites') LIMIT 1),'El Huequito is the BEST!! Al pastor forever 🌮🔥',NOW()-INTERVAL 20 HOUR),
((SELECT id FROM users WHERE username='liamburger'),(SELECT id FROM posts WHERE user_id=(SELECT id FROM users WHERE username='ryangrills') LIMIT 1),'Cherry wood + Memphis rub = absolute perfection 💯 What internal temp do you pull at?',NOW()-INTERVAL 1 DAY),
((SELECT id FROM users WHERE username='graceeats'),(SELECT id FROM posts WHERE user_id=(SELECT id FROM users WHERE username='yukisushi') LIMIT 1),'Sushi Saito omakase is life changing 🙏 Did you get the aged tuna nigiri?',NOW()-INTERVAL 2 DAY);

-- Follows
INSERT IGNORE INTO follows (follower_id,following_id) VALUES
((SELECT id FROM users WHERE username='emmafoodie'),(SELECT id FROM users WHERE username='jameseats')),
((SELECT id FROM users WHERE username='emmafoodie'),(SELECT id FROM users WHERE username='marcopasta')),
((SELECT id FROM users WHERE username='emmafoodie'),(SELECT id FROM users WHERE username='lunakitchen')),
((SELECT id FROM users WHERE username='emmafoodie'),(SELECT id FROM users WHERE username='chloebakes')),
((SELECT id FROM users WHERE username='jameseats'),(SELECT id FROM users WHERE username='yukisushi')),
((SELECT id FROM users WHERE username='jameseats'),(SELECT id FROM users WHERE username='emmafoodie')),
((SELECT id FROM users WHERE username='lunakitchen'),(SELECT id FROM users WHERE username='graceeats')),
((SELECT id FROM users WHERE username='lunakitchen'),(SELECT id FROM users WHERE username='yukisushi')),
((SELECT id FROM users WHERE username='yukisushi'),(SELECT id FROM users WHERE username='jameseats')),
((SELECT id FROM users WHERE username='yukisushi'),(SELECT id FROM users WHERE username='lunakitchen')),
((SELECT id FROM users WHERE username='marcopasta'),(SELECT id FROM users WHERE username='emmafoodie')),
((SELECT id FROM users WHERE username='marcopasta'),(SELECT id FROM users WHERE username='nadiaspice')),
((SELECT id FROM users WHERE username='ryangrills'),(SELECT id FROM users WHERE username='liamburger')),
((SELECT id FROM users WHERE username='liamburger'),(SELECT id FROM users WHERE username='ryangrills')),
((SELECT id FROM users WHERE username='sofiabites'),(SELECT id FROM users WHERE username='nadiaspice')),
((SELECT id FROM users WHERE username='miavegan'),(SELECT id FROM users WHERE username='chloebakes')),
((SELECT id FROM users WHERE username='bencoffee'),(SELECT id FROM users WHERE username='miavegan')),
((SELECT id FROM users WHERE username='alexsnacks'),(SELECT id FROM users WHERE username='sofiabites')),
((SELECT id FROM users WHERE username='graceeats'),(SELECT id FROM users WHERE username='lunakitchen')),
((SELECT id FROM users WHERE username='nadiaspice'),(SELECT id FROM users WHERE username='marcopasta'));

-- Update taste prefs from ratings
INSERT INTO user_taste_prefs (user_id, tag_id, score)
SELECT r.user_id, ptt.tag_id, SUM(r.score) FROM ratings r JOIN post_taste_tags ptt ON ptt.post_id = r.post_id GROUP BY r.user_id, ptt.tag_id
ON DUPLICATE KEY UPDATE score = score + VALUES(score);

-- Summary
SELECT CONCAT('Users: ',   COUNT(*)) FROM users
UNION ALL SELECT CONCAT('Posts: ',   COUNT(*)) FROM posts
UNION ALL SELECT CONCAT('Ratings: ', COUNT(*)) FROM ratings
UNION ALL SELECT CONCAT('Likes: ',   COUNT(*)) FROM likes
UNION ALL SELECT CONCAT('Comments: ',COUNT(*)) FROM comments
UNION ALL SELECT CONCAT('Follows: ', COUNT(*)) FROM follows;