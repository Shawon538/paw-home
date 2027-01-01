# 🐾 PawHome - Pet Adoption Website

## ✅ Features
- User Register / Login / Forgot Password
- Profile image upload & edit
- Browse & filter pets (species, breed, age, location, vaccinated)
- Pet gallery slider & multiple images
- Heart/Favorite pets
- Adoption request tracking
- Notifications & Messages (User ↔ Admin)
- Community reviews, success stories, blog, FAQ
- Admin Dashboard (users, pets, requests, reports, logs)
- Dark / Light mode
- Fully responsive mobile design
- Animated cards & colorful theme

---

## 📁 Folder Structure
```
pawhome/
├── index.php               ← Homepage
├── pets.php                ← Browse & filter pets
├── pet-detail.php          ← Pet detail + adoption form
├── register.php            ← User registration
├── login.php               ← User login
├── logout.php
├── forgot-password.php
├── reset-password.php
├── profile.php             ← Edit profile + image upload
├── favorites.php           ← Saved pets
├── my-adoptions.php        ← Adoption request tracking
├── notifications.php
├── messages.php            ← User ↔ Admin chat
├── blog.php / blog-post.php
├── stories.php             ← Success stories
├── faq.php
├── admin/
│   ├── index.php           ← Dashboard
│   ├── users.php
│   ├── pets.php / add-pet.php / edit-pet.php
│   ├── requests.php        ← Approve/reject adoptions
│   ├── messages.php
│   ├── reports.php
│   ├── logs.php
│   ├── reviews.php
│   ├── stories.php
│   ├── blog.php
│   └── faqs.php
├── includes/
│   ├── config.php          ← DB config + helpers
│   ├── header.php
│   ├── footer.php
│   └── pet_placeholder.php
├── ajax/
│   └── toggle_favorite.php
├── assets/
│   ├── css/style.css
│   ├── js/main.js
│   └── images/
├── uploads/
│   ├── pets/
│   ├── profiles/
│   └── stories/
└── database.sql            ← Import this first!
```


