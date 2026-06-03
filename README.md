# 🍽️ Cravr — Food Discovery Platform

**Truffle Black Edition** · PHP + MySQL · Dark-first design

---

## ✅ Features

| Feature | Detail |
|---|---|
| 🔐 Auth | Register, login, logout · Profile with photo |
| 📸 Posts | Up to 3 photos · caption · @mention · #hashtag |
| ⭐ Ratings | 1–5 star rating per post · builds Taste Profile |
| 🌶️ Taste Tags | Spicy, Sweet, Savory, Umami, Crispy, Creamy… |
| 🍽️ Categories | Japanese, Italian, BBQ, Dessert, Coffee… 16 total |
| 📰 Feed | 3 tabs: Recent · Trending · For You |
| 🏆 Leaderboard | Top rated dishes this week |
| 🗺️ Food Map | All locations on interactive Leaflet map |
| 🔍 Search | Posts + People · filter by category |
| 🎯 Taste Profile | Flavor DNA bars + auto badges |
| ❤️ Like / Comment / Share | AJAX, no reload |
| 👥 Follow / Unfollow | Follow system |
| 🌙 Dark Mode | Auto-detects system + manual toggle |

---

## 🚀 Installation (Mac/XAMPP)

### 1. Place files
```
/Applications/XAMPP/xamppfiles/htdocs/cravr/
```

### 2. Create database
```bash
/Applications/XAMPP/xamppfiles/bin/mysql -u root -p
```
```sql
source /Applications/XAMPP/xamppfiles/htdocs/cravr/database.sql
```

### 3. Add dummy data
```sql
source /Applications/XAMPP/xamppfiles/htdocs/cravr/dummy_data.sql
```

### 4. Edit config
Open `config/db.php` → set `DB_NAME = 'cravr'`

### 5. Open
```
http://localhost/cravr/
```

**Demo accounts** (password: `password`)
| Username | Character |
|---|---|
| `foodie_demo` | General foodie |
| `jameseats` | Fine dining |
| `emmafoodie` | Home cook |
| `yukisushi` | Japanese food |
| `chloebakes` | Pastry |

---

## 📁 Structure
```
cravr/
├── database.sql        ← Schema (run first)
├── dummy_data.sql      ← Sample data (run second)
├── config/db.php       ← DB credentials ← EDIT THIS
├── includes/           ← Shared PHP includes
├── api/                ← AJAX endpoints
│   ├── like.php
│   ├── comment.php
│   ├── follow.php
│   ├── rate.php        ← NEW: star ratings
│   ├── share.php
│   ├── delete_post.php
│   └── users_search.php
├── assets/css/style.css    ← Truffle Black theme
├── assets/js/app.js        ← All interactions
├── uploads/                ← Uploaded images
├── feed.php            ← Main feed (Recent/Trending/For You)
├── create.php          ← New post (photos + category + tags)
├── post.php            ← Post detail + ratings + map
├── profile.php         ← Profile + Taste Profile tab
├── leaderboard.php     ← Weekly top dishes 🏆
├── explore.php         ← Food map
├── search.php          ← Search posts + people
├── login.php / register.php / logout.php
└── README.md
```

---

## 🎨 Design System

| Token | Value |
|---|---|
| Gold | `#D4A017` |
| Dark bg | `#0D0D0D` |
| Card dark | `#1C1C1C` |
| Light bg | `#F5F0E8` |
| Font | Playfair Display + DM Sans |

