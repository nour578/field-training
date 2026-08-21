-- مسار إرسال التقييمات: مسودة → للمشرف → للقبول والتسجيل
-- تشغيل مرة واحدة على قاعدة field_training_system
-- ملاحظة: إذا ظهر خطأ "Duplicate column" فالأعمدة موجودة مسبقاً ويمكن تجاهله.

ALTER TABLE `evaluations`
  ADD COLUMN `workflow_status` ENUM('draft','sent_to_supervisor','sent_to_admission')
    NOT NULL DEFAULT 'draft'
    COMMENT 'draft=مسودة | sent_to_supervisor=أُرسل للمشرف | sent_to_admission=أُرسل للقبول'
    AFTER `created_at`;

ALTER TABLE `evaluations`
  ADD COLUMN `sent_to_supervisor_at` DATETIME NULL DEFAULT NULL
    AFTER `workflow_status`;

ALTER TABLE `evaluations`
  ADD COLUMN `sent_to_admission_at` DATETIME NULL DEFAULT NULL
    AFTER `sent_to_supervisor_at`;

ALTER TABLE `evaluations`
  ADD INDEX `idx_evaluations_workflow_status` (`workflow_status`);
