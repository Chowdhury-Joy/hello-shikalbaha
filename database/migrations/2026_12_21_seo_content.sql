-- SEO and new content pages: news (খবর), important phone numbers (জরুরি নম্বর).
SET NAMES utf8mb4;

-- News posts. Public address: /news/{id} (or /news/{id}-{slug} when an English slug is set).
-- Photo lives in storage/uploads/news/{photo}.
CREATE TABLE IF NOT EXISTS news (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(120) NULL,
  title VARCHAR(255) NOT NULL,
  summary VARCHAR(500) NULL,
  body MEDIUMTEXT NULL,
  photo VARCHAR(80) NULL,
  photo_alt VARCHAR(255) NULL,
  is_published TINYINT(1) NOT NULL DEFAULT 0,
  published_at DATETIME NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY public_list (is_published, published_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Phone numbers on the জরুরি নম্বর page. group_name: 'national' or 'local'.
CREATE TABLE IF NOT EXISTS phone_numbers (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  group_name VARCHAR(20) NOT NULL DEFAULT 'local',
  name VARCHAR(190) NOT NULL,
  number VARCHAR(30) NOT NULL,
  note VARCHAR(255) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY group_order (group_name, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- National hotlines, checked on 21 Dec 2026 against government lists (nsc.gov.bd, police.gov.bd)
-- and, for the fire service's 102, a June 2024 TBS News report. Local numbers are added from the admin.
INSERT INTO phone_numbers (group_name, name, number, note, sort_order) VALUES
('national', 'জাতীয় জরুরি সেবা (পুলিশ, ফায়ার সার্ভিস, অ্যাম্বুলেন্স)', '999', 'বিনা খরচে, ২৪ ঘণ্টা', 10),
('national', 'ফায়ার সার্ভিস ও সিভিল ডিফেন্স', '102', NULL, 20),
('national', 'নারী ও শিশু নির্যাতন প্রতিরোধ, বাল্যবিবাহ', '109', NULL, 30),
('national', 'শিশু সহায়তা (চাইল্ড হেল্পলাইন)', '1098', NULL, 40),
('national', 'স্বাস্থ্য বাতায়ন (ডাক্তারের পরামর্শ)', '16263', NULL, 50),
('national', 'জাতীয় তথ্য ও সেবা (সরকারি তথ্য, অভিযোগ)', '333', NULL, 60),
('national', 'দুর্যোগের আগাম বার্তা', '1090', NULL, 70),
('national', 'সরকারি আইনি সহায়তা', '16430', NULL, 80),
('national', 'দুর্নীতি দমন কমিশন', '106', NULL, 90),
('national', 'জাতীয় পরিচয়পত্র তথ্য', '105', NULL, 100),
('national', 'কৃষি পরামর্শ (কৃষি কল সেন্টার)', '16123', NULL, 110),
('national', 'বাংলাদেশ রেলওয়ে', '131', NULL, 120);

-- Starting news post, not published. An admin checks it and turns it on.
INSERT INTO news (slug, title, summary, body, is_published, published_at) VALUES
('hello-shikalbaha-website', 'চালু হলো হ্যালো শিকলবাহা ওয়েবসাইট', 'শিকলবাহা ইউনিয়নের মসজিদ, বিদ্যালয়, ইতিহাস, ছবি আর জরুরি নম্বর এখন এক ঠিকানায়: helloshikalbaha.com',
'কর্ণফুলী উপজেলার শিকলবাহা ইউনিয়নের মানুষের জন্য চালু হলো কমিউনিটি ওয়েবসাইট হ্যালো শিকলবাহা।

এখানে পাবেন ওয়ার্ডভিত্তিক মসজিদের তালিকা ও খতিব-ইমামের নম্বর, উচ্চ বিদ্যালয়ের তালিকা ও EIIN, ইউনিয়নের পরিচিতি, ড্রোনে তোলা ছবি ও ভিডিও, জরুরি ফোন নম্বর আর ইউনিয়ন পরিষদের সেবার তথ্য।

এলাকার কোনো সমস্যা ছবি সহ জানাতে পারবেন সমস্যা জানান পাতা থেকে। আপনার স্মৃতি, পুরোনো ছবি বা কোনো ভুল তথ্য সংশোধনের জন্য যোগাযোগ পাতা থেকে লিখুন।

এটি একটি স্বাধীন কমিউনিটি ওয়েবসাইট, কোনো সরকারি দপ্তর বা দলের নয়।', 0, NULL);
