-- ورش التدريب الميداني التعليمية + تسجيل الطلاب
USE field_training_system;

CREATE TABLE IF NOT EXISTS workshops (
  workshop_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  title VARCHAR(200) NOT NULL,
  description TEXT NULL,
  category VARCHAR(80) NOT NULL DEFAULT 'عام',
  major_filter VARCHAR(80) NOT NULL DEFAULT 'all',
  workshop_date DATE NOT NULL,
  start_time TIME NOT NULL DEFAULT '10:00:00',
  end_time TIME NOT NULL DEFAULT '12:00:00',
  location VARCHAR(200) NOT NULL DEFAULT 'قاعة التدريب - جامعة الأقصى',
  capacity INT UNSIGNED NOT NULL DEFAULT 40,
  instructor_name VARCHAR(120) NULL,
  materials_url VARCHAR(500) NULL,
  meeting_link VARCHAR(500) NULL,
  status ENUM('open','closed','cancelled') NOT NULL DEFAULT 'open',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (workshop_id),
  KEY idx_workshops_date (workshop_date),
  KEY idx_workshops_major (major_filter),
  KEY idx_workshops_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS workshop_registrations (
  registration_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  workshop_id INT UNSIGNED NOT NULL,
  student_id INT NOT NULL,
  status ENUM('registered','attended','completed','cancelled') NOT NULL DEFAULT 'registered',
  registered_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  attended_at DATETIME NULL,
  completed_at DATETIME NULL,
  certificate_code VARCHAR(40) NULL,
  PRIMARY KEY (registration_id),
  UNIQUE KEY uk_workshop_student (workshop_id, student_id),
  KEY idx_reg_student (student_id),
  KEY idx_reg_status (status),
  CONSTRAINT fk_wr_workshop
    FOREIGN KEY (workshop_id) REFERENCES workshops(workshop_id)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- بيانات أولية للتجربة (تُدرج فقط إن كان الجدول فارغاً)
INSERT INTO workshops (
  title, description, category, major_filter,
  workshop_date, start_time, end_time, location, capacity,
  instructor_name, materials_url, meeting_link, status
)
SELECT * FROM (
  SELECT
    'أساسيات التدريب الميداني والسلوك المهني' AS title,
    'ورشة تعريفية بحقوق وواجبات المتدرب، آداب التواصل في بيئة العمل، وكيفية الاستفادة القصوى من فترة التدريب.' AS description,
    'تهيئة' AS category,
    'all' AS major_filter,
    DATE_ADD(CURDATE(), INTERVAL 5 DAY) AS workshop_date,
    '10:00:00' AS start_time,
    '12:00:00' AS end_time,
    'قاعة المؤتمرات - مبنى كلية تكنولوجيا المعلومات' AS location,
    60 AS capacity,
    'د. سارة أبو عودة' AS instructor_name,
    'https://www.alaqsa.edu.ps' AS materials_url,
    NULL AS meeting_link,
    'open' AS status
  UNION ALL
  SELECT
    'كتابة التقارير الأسبوعية باحتراف',
    'خطوات عملية لصياغة التقرير الأسبوعي: توثيق المهام، الإنجازات، التحديات، والدروس المستفادة بما يوافق متطلبات الجامعة.',
    'مهارات أكاديمية',
    'all',
    DATE_ADD(CURDATE(), INTERVAL 12 DAY),
    '11:00:00',
    '13:00:00',
    'مختبر الحاسوب 2',
    45,
    'أ. محمد النجار',
    'https://www.alaqsa.edu.ps',
    NULL,
    'open'
  UNION ALL
  SELECT
    'أدوات المطوّر في بيئة العمل الحقيقية',
    'ورشة تخصصية لطلاب تكنولوجيا المعلومات: Git، التعاون على المشاريع، وأساسيات الجودة في تسليم المهام البرمجية.',
    'تخصصي',
    'IT',
    DATE_ADD(CURDATE(), INTERVAL 8 DAY),
    '09:30:00',
    '11:30:00',
    'مختبر البرمجة - كلية تكنولوجيا المعلومات',
    35,
    'م. أحمد دحلان',
    'https://git-scm.com/doc',
    'https://meet.google.com/',
    'open'
  UNION ALL
  SELECT
    'المحاسبة العملية في المؤسسات',
    'تطبيقات عملية على الدورة المستندية، القيود اليومية، والتقارير المالية السريعة لمتدربي المحاسبة.',
    'تخصصي',
    'Accounting',
    DATE_ADD(CURDATE(), INTERVAL 10 DAY),
    '10:00:00',
    '12:30:00',
    'قاعة الاقتصاد 1',
    40,
    'أ. ليلى منصور',
    'https://www.alaqsa.edu.ps',
    NULL,
    'open'
  UNION ALL
  SELECT
    'مهارات القيادة والتواصل في فرق العمل',
    'لمتدربي إدارة الأعمال: إدارة الوقت، العمل الجماعي، وحل المشكلات داخل جهة التدريب.',
    'تخصصي',
    'Management',
    DATE_ADD(CURDATE(), INTERVAL 14 DAY),
    '12:00:00',
    '14:00:00',
    'قاعة الإدارة 3',
    40,
    'د. خالد الشرفا',
    'https://www.alaqsa.edu.ps',
    NULL,
    'open'
  UNION ALL
  SELECT
    'ورشة السلامة المهنية وأخلاقيات العمل',
    'ورشة سابقة يمكن تأكيد حضورها وإكمالها للحصول على شهادة إتمام ضمن سجل الورش.',
    'تهيئة',
    'all',
    DATE_SUB(CURDATE(), INTERVAL 3 DAY),
    '10:00:00',
    '11:30:00',
    'عن بُعد عبر Google Meet',
    80,
    'وحدة التدريب الميداني',
    'https://www.alaqsa.edu.ps',
    'https://meet.google.com/',
    'open'
) AS seed
WHERE (SELECT COUNT(*) FROM workshops) = 0;
