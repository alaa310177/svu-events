-- قاعدة البيانات
CREATE DATABASE IF NOT EXISTS city_events CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE city_events;

-- جدول المشرفين
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- جدول الفعاليات
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(100),
    location VARCHAR(255),
    event_date DATE,
    image VARCHAR(255)
);

-- إضافة مشرف افتراضي (admin/admin)
INSERT INTO users (username, password) VALUES ('admin', MD5('admin'))
ON DUPLICATE KEY UPDATE username=username;

-- بيانات تجريبية
INSERT INTO events (title, description, category, location, event_date, image) VALUES
('مهرجان الربيع الثقافي', 'احتفالية ثقافية كبرى تضم معارض فنية وأمسيات شعرية ومحاضرات أدبية في رحاب الجامعة الافتراضية.', 'ثقافة', 'القاعة الافتراضية الكبرى', '2026-05-10', 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=600'),
('بطولة كرة القدم الجامعية', 'منافسات رياضية بين أقسام الجامعة في كرة القدم، تُقام على مدار أسبوعين كاملين.', 'رياضة', 'ملعب الجامعة الرقمي', '2026-05-15', 'https://images.unsplash.com/photo-1579952363873-27f3bade9f55?w=600'),
('حفل الموسيقى الكلاسيكية', 'ليلة موسيقية راقية تقدمها فرقة الجامعة السيمفونية بأعمال عالمية مختارة.', 'موسيقى', 'المسرح الافتراضي', '2026-05-20', 'https://images.unsplash.com/photo-1507838153414-b4b713384a76?w=600'),
('يوم العائلة الجامعي', 'يوم مفتوح للعائلات مع أنشطة ترفيهية وتعليمية للأطفال والكبار على حد سواء.', 'عائلي', 'الحرم الجامعي الافتراضي', '2026-05-25', 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?w=600'),
('ندوة التكنولوجيا والمستقبل', 'ندوة متخصصة تناقش أثر الذكاء الاصطناعي على مستقبل التعليم والعمل.', 'ثقافة', 'قاعة المؤتمرات الرقمية', '2026-06-01', 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=600'),
('مباراة كرة السلة النهائية', 'المباراة النهائية لبطولة كرة السلة بين الفرق المتأهلة من مختلف الأقسام.', 'رياضة', 'صالة الجامعة الرياضية', '2026-06-05', 'https://images.unsplash.com/photo-1546519638-68e109498ffc?w=600'),
('معرض الفنون التشكيلية', 'معرض يضم أعمال طلاب قسم الفنون ويشمل لوحات ومنحوتات ورقمية إبداعية.', 'ثقافة', 'غاليري الجامعة الافتراضي', '2026-06-10', 'https://images.unsplash.com/photo-1547826039-bde9b4bf5657?w=600'),
('حفل التخرج السنوي', 'الاحتفال السنوي بتخريج دفعة جديدة من طلاب الجامعة الافتراضية السورية.', 'عائلي', 'القاعة الرئيسية الافتراضية', '2026-06-20', 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=600');
