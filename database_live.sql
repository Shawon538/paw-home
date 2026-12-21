-- PawHome Pet Adoption Database
-- Import this file in phpMyAdmin


-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    profile_image VARCHAR(255) DEFAULT 'default.png',
    role ENUM('user','admin') DEFAULT 'user',
    reset_token VARCHAR(255),
    reset_expires DATETIME,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Pets Table
CREATE TABLE pets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    species ENUM('dog','cat','bird','rabbit','other') NOT NULL,
    breed VARCHAR(100),
    age_years INT DEFAULT 0,
    age_months INT DEFAULT 0,
    gender ENUM('male','female') NOT NULL,
    size ENUM('small','medium','large') DEFAULT 'medium',
    color VARCHAR(100),
    description TEXT,
    location VARCHAR(150),
    vaccinated TINYINT(1) DEFAULT 0,
    neutered TINYINT(1) DEFAULT 0,
    status ENUM('available','pending','adopted') DEFAULT 'available',
    featured TINYINT(1) DEFAULT 0,
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Pet Images Table
CREATE TABLE pet_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pet_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    is_primary TINYINT(1) DEFAULT 0,
    FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE CASCADE
);

-- Adoption Requests Table
CREATE TABLE adoption_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    pet_id INT NOT NULL,
    reason TEXT,
    living_situation VARCHAR(100),
    has_other_pets TINYINT(1) DEFAULT 0,
    has_children TINYINT(1) DEFAULT 0,
    status ENUM('pending','approved','rejected') DEFAULT 'pending',
    admin_note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (pet_id) REFERENCES pets(id)
);

-- Favorites Table
CREATE TABLE favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    pet_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_fav (user_id, pet_id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE CASCADE
);

-- Reviews & Ratings Table
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    rating INT CHECK(rating BETWEEN 1 AND 5),
    comment TEXT,
    is_approved TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Success Stories Table
CREATE TABLE success_stories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    pet_name VARCHAR(100),
    title VARCHAR(200),
    story TEXT,
    image VARCHAR(255),
    is_approved TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Blog Posts Table
CREATE TABLE blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE,
    content LONGTEXT,
    image VARCHAR(255),
    category VARCHAR(100),
    author_id INT,
    views INT DEFAULT 0,
    is_published TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id)
);

-- FAQ Table
CREATE TABLE faqs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question TEXT NOT NULL,
    answer TEXT NOT NULL,
    category VARCHAR(100),
    sort_order INT DEFAULT 0
);

-- Messages Table
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id),
    FOREIGN KEY (receiver_id) REFERENCES users(id)
);

-- Notifications Table
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200),
    message TEXT,
    type VARCHAR(50) DEFAULT 'info',
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Activity Logs Table
CREATE TABLE activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(200),
    details TEXT,
    ip_address VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE messages 
ADD COLUMN file_path VARCHAR(255) NULL AFTER message,
ADD COLUMN file_type ENUM('image','file') NULL AFTER file_path;

-- ========== SAMPLE DATA ==========

-- Admin User (password: admin123)
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'shawon.nil2004@gmail.com', 'Shawon_538', 'admin');

INSERT INTO users (name, email, password, role) 
VALUES ('Admin', 'shawon.nil2004@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Sample Users (password: password)
INSERT INTO users (name, email, password, phone, address) VALUES
('Rahim Uddin', 'rahim@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '01711111111', 'Dhaka, Bangladesh'),
('Karim Hossain', 'karim@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '01822222222', 'Chittagong, Bangladesh'),
('Nasrin Akter', 'nasrin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '01933333333', 'Rajshahi, Bangladesh');

-- Sample Pets
INSERT INTO pets (name, species, breed, age_years, age_months, gender, size, color, description, location, vaccinated, neutered, featured) VALUES
('Buddy', 'dog', 'Golden Retriever', 2, 3, 'male', 'large', 'Golden', 'Buddy is a friendly and energetic Golden Retriever who loves to play fetch and cuddle. He is great with kids and other pets!', 'Dhaka', 1, 1, 1),
('Whiskers', 'cat', 'Persian', 1, 6, 'female', 'medium', 'White', 'Whiskers is a gentle Persian cat who loves to be pampered. She enjoys sitting by the window and watching birds.', 'Chittagong', 1, 0, 1),
('Max', 'dog', 'German Shepherd', 3, 0, 'male', 'large', 'Black & Tan', 'Max is an intelligent and loyal German Shepherd. He is well-trained and loves outdoor activities.', 'Rajshahi', 1, 0, 1),
('Luna', 'cat', 'Siamese', 0, 8, 'female', 'small', 'Cream & Brown', 'Luna is a playful Siamese kitten full of energy. She loves interactive toys and belly rubs.', 'Dhaka', 1, 0, 1),
('Charlie', 'dog', 'Labrador', 1, 2, 'male', 'large', 'Black', 'Charlie is a young Labrador with boundless energy. He loves swimming and going for long walks.', 'Sylhet', 0, 0, 0),
('Bella', 'cat', 'Maine Coon', 2, 0, 'female', 'large', 'Tabby', 'Bella is a magnificent Maine Coon with a fluffy coat. She is calm, affectionate and loves to be brushed.', 'Dhaka', 1, 1, 0),
('Rocky', 'dog', 'Beagle', 4, 1, 'male', 'medium', 'Tri-color', 'Rocky is a curious Beagle who loves sniffing around. He is great with families and children.', 'Comilla', 1, 0, 0),
('Mimi', 'rabbit', 'Holland Lop', 0, 6, 'female', 'small', 'White & Gray', 'Mimi is the most adorable Holland Lop rabbit. She loves munching on vegetables and getting gentle pets.', 'Dhaka', 0, 0, 0),
('Tiger', 'cat', 'Bengal', 1, 4, 'male', 'medium', 'Orange Striped', 'Tiger is a wild-looking Bengal cat with a playful personality. He loves climbing and exploring.', 'Khulna', 1, 0, 0),
('Coco', 'bird', 'Cockatiel', 1, 0, 'male', 'small', 'Yellow & Gray', 'Coco is a cheerful Cockatiel who loves to sing. He can mimic simple tunes and enjoys human company.', 'Dhaka', 0, 0, 0);

-- Pet Images (using placeholder)
INSERT INTO pet_images (pet_id, image_path, is_primary) VALUES
(1, 'pet_1_main.jpg', 1),(2, 'pet_2_main.jpg', 1),(3, 'pet_3_main.jpg', 1),
(4, 'pet_4_main.jpg', 1),(5, 'pet_5_main.jpg', 1),(6, 'pet_6_main.jpg', 1),
(7, 'pet_7_main.jpg', 1),(8, 'pet_8_main.jpg', 1),(9, 'pet_9_main.jpg', 1),(10, 'pet_10_main.jpg', 1);

-- Sample FAQs
INSERT INTO faqs (question, answer, category, sort_order) VALUES
('How do I adopt a pet?', 'Simply browse our available pets, click on one you love, and submit an adoption request. Our team will review your application and get back to you within 2-3 business days.', 'Adoption Process', 1),
('Is there an adoption fee?', 'Yes, there is a small adoption fee to cover veterinary care, vaccinations, and spaying/neutering. The fee varies by pet type and age.', 'Fees', 2),
('What documents do I need?', 'You need a valid National ID, proof of address, and a completed adoption application form. We may also conduct a home visit.', 'Requirements', 3),
('Can I return a pet if it does not work out?', 'We understand that sometimes things don\'t work out. Please contact us and we will work with you to find the best solution for both you and the pet.', 'Policies', 4),
('Are the pets vaccinated?', 'Most of our pets are vaccinated. You can check each pet\'s profile for their vaccination status. We always recommend follow-up vet visits.', 'Health', 5),
('How long does the adoption process take?', 'The process typically takes 5-7 business days from application to approval, including background checks and a home visit if required.', 'Adoption Process', 6);

-- Sample Reviews
INSERT INTO reviews (user_id, rating, comment) VALUES
(2, 5, 'Amazing service! Adopted my dog Buddy and the process was smooth and transparent. The team was very helpful throughout.'),
(3, 5, 'PawHome is doing incredible work for animals. I adopted Whiskers and she has brought so much joy to my home!'),
(4, 4, 'Great platform for finding pets. The filters make it easy to find exactly what you are looking for. Highly recommended!');

-- Sample Blog Posts
INSERT INTO blog_posts (title, slug, content, category, author_id, is_published) VALUES
('10 Tips for First-Time Pet Owners', '10-tips-first-time-pet-owners', '<p>Bringing a new pet home is exciting but can be overwhelming. Here are our top 10 tips to make the transition smooth...</p><p>1. <strong>Prepare your home</strong> before bringing your pet home. Remove hazards and create a safe space.</p><p>2. <strong>Be patient</strong> - it takes time for pets to adjust to new environments.</p><p>3. <strong>Establish a routine</strong> for feeding, exercise, and sleep.</p><p>4. <strong>Visit the vet</strong> within the first week for a health checkup.</p><p>5. <strong>Socialize your pet</strong> gradually with family members and other pets.</p>', 'Pet Care', 1, 1),
('How to Choose the Right Pet for Your Lifestyle', 'choose-right-pet-lifestyle', '<p>Choosing a pet is a big decision that affects both you and the animal. Consider these important factors...</p><p><strong>Activity Level:</strong> Dogs generally need more exercise than cats. If you are active, a dog might be perfect. If you prefer a calmer companion, consider a cat.</p><p><strong>Living Space:</strong> Large dogs need more space. If you live in an apartment, consider smaller breeds or cats.</p><p><strong>Time Commitment:</strong> Some pets need more attention and care than others.</p>', 'Adoption Guide', 1, 1),
('Understanding Pet Nutrition: What to Feed Your New Companion', 'understanding-pet-nutrition', '<p>Proper nutrition is essential for your pet\'s health and happiness. Learn what to feed different types of pets...</p><p>Every pet has unique nutritional needs based on their species, age, size, and health condition. Always consult with your veterinarian to create the best diet plan for your pet.</p>', 'Health & Wellness', 1, 1);

-- Sample Success Stories
INSERT INTO success_stories (user_id, pet_name, title, story, is_approved) VALUES
(2, 'Buddy', 'Buddy Changed My Life!', 'I was going through a tough time when I decided to adopt Buddy from PawHome. That was the best decision I ever made! Buddy brings so much joy and love every single day. He greets me at the door with his wagging tail and makes every morning better. Thank you PawHome for connecting us!', 1),
(3, 'Luna', 'Our Little Luna', 'We adopted Luna for our daughter who was feeling lonely. Luna instantly became her best friend! They play together, sleep together, and our daughter has become so much more responsible taking care of her. PawHome made the adoption process easy and the team was very supportive.', 1);

-- Sample Notifications
INSERT INTO notifications (user_id, title, message, type) VALUES
(2, 'Welcome to PawHome!', 'Thank you for joining PawHome. Start exploring pets looking for their forever home!', 'welcome'),
(3, 'Welcome to PawHome!', 'Thank you for joining PawHome. Start exploring pets looking for their forever home!', 'welcome');
