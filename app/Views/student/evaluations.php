<?php
// 1. تفعيل الأخطاء أثناء التطوير
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 2. دالة مساعدة للروابط
if (!function_exists('url')) {
    function url($path) {
        return '/field-training-system/public' . $path;
    }
}

// استلام التقييمات من الكنترولر
$evaluations = $evaluations ?? [];
$companyEval  = $evaluations['company'] ?? null;
$academicEval = $evaluations['academic'] ?? null;

/**
 * نسبة معيار التقييم (من 25) لشريط التقدم.
 */
function evalCriterionPercent($score, $max = 25): float {
    $score = (float) $score;
    if ($max <= 0) {
        return 0;
    }
    return max(0, min(100, round(($score / $max) * 100, 1)));
}

/**
 * نجوم تقريبية من الدرجة الكلية (من 100).
 */
function evalStarsHtml(float $score): string {
    $filled = (int) round(max(0, min(5, $score / 20)));
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        $html .= $i <= $filled
            ? '<i class="fa-solid fa-star"></i>'
            : '<i class="fa-regular fa-star"></i>';
    }
    return $html;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التقييمات - نظام التدريب الميداني</title>
    <!-- Bootstrap 5 RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts (Cairo) -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --burgundy-main: #800020;
            --burgundy-dark: #580016;
            --burgundy-soft: #fbf2f4;
            --bg-color: #f8f9fa;
            --text-dark: #2c3e50;
        }

        body { 
            background-color: var(--bg-color); 
            font-family: 'Cairo', sans-serif;
            margin: 0;
            color: var(--text-dark);
        }

        .dashboard-container { 
            display: flex; 
            min-height: 100vh; 
        }

        .main-content { 
            flex-grow: 1; 
            padding: 30px; 
        }

        .custom-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(128, 0, 32, 0.08);
            margin-bottom: 25px;
        }

        .score-circle {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: var(--burgundy-soft);
            border: 4px solid var(--burgundy-main);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
        }

        .text-burgundy { color: var(--burgundy-main) !important; }
        .bg-burgundy-soft { background-color: var(--burgundy-soft) !important; }

        .progress {
            height: 10px;
            border-radius: 5px;
            background-color: #e9ecef;
        }
        .progress-bar {
            background-color: var(--burgundy-main);
        }

        .star-rating {
            color: #ffc107;
        }

        .eval-meta {
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    
    <!-- تضمين القائمة الجانبية -->
    <?php 
    if (file_exists(__DIR__ . '/sidebar.php')) {
        include __DIR__ . '/sidebar.php';
    }
    ?>

    <main class="main-content">
        
        <!-- الهيدر العلوي -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-1">
                    <i class="fa-solid fa-star text-burgundy me-2"></i> تقييمات التدريب الميداني
                </h3>
                <p class="text-muted small mb-0">استعراض تقييم جهة التدريب/المؤسسة وتقييم المشرف الأكاديمي الخاص بك فقط.</p>
            </div>
            <a href="<?= url('/student/dashboard') ?>" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="fa-solid fa-arrow-right me-1"></i> العودة للرئيسية
            </a>
        </div>

        <div class="row g-4">
            
            <!-- 1. تقييم جهة التدريب / المؤسسة -->
            <div class="col-lg-6">
                <div class="custom-card h-100">
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-4 border-bottom">
                        <div class="d-flex align-items-center">
                            <div class="bg-burgundy-soft text-burgundy p-3 rounded-circle me-3">
                                <i class="fa-solid fa-building fa-xl"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0">تقييم جهة التدريب</h5>
                                <span class="text-muted small">المؤسسة / الشركة</span>
                            </div>
                        </div>
                        <?php if ($companyEval): ?>
                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">مكتمل</span>
                        <?php else: ?>
                            <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill">قيد الانتظار</span>
                        <?php endif; ?>
                    </div>

                    <?php if ($companyEval): ?>
                        <?php if (!empty($companyEval['institution_name'])): ?>
                            <p class="eval-meta text-muted mb-3">
                                <i class="fa-solid fa-building me-1"></i>
                                <?= htmlspecialchars($companyEval['institution_name']) ?>
                                <?php if (!empty($companyEval['evaluation_date'])): ?>
                                    <span class="mx-1">|</span>
                                    <i class="fa-regular fa-calendar me-1"></i>
                                    <?= htmlspecialchars($companyEval['evaluation_date']) ?>
                                <?php endif; ?>
                            </p>
                        <?php elseif (!empty($companyEval['evaluation_date'])): ?>
                            <p class="eval-meta text-muted mb-3">
                                <i class="fa-regular fa-calendar me-1"></i>
                                تاريخ التقييم: <?= htmlspecialchars($companyEval['evaluation_date']) ?>
                            </p>
                        <?php endif; ?>

                        <div class="text-center mb-4">
                            <div class="score-circle mb-2">
                                <span class="fs-3 fw-bold text-burgundy"><?= htmlspecialchars((string) $companyEval['score']) ?></span>
                                <span class="small text-muted" style="font-size: 11px;">من 100</span>
                            </div>
                            <div class="star-rating fs-5 mt-1">
                                <?= evalStarsHtml((float) $companyEval['score']) ?>
                            </div>
                        </div>

                        <?php if (!empty($companyEval['has_criteria'])): ?>
                            <?php
                                $criteria = [
                                    ['label' => 'الحضور والانضباط', 'score' => $companyEval['attendance']],
                                    ['label' => 'الأداء العملي', 'score' => $companyEval['performance']],
                                    ['label' => 'المهارات التقنية', 'score' => $companyEval['skills']],
                                    ['label' => 'الالتزام والتعاون', 'score' => $companyEval['commitment']],
                                ];
                            ?>
                            <?php foreach ($criteria as $item): ?>
                                <?php $pct = evalCriterionPercent($item['score']); ?>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                                        <span><?= $item['label'] ?></span>
                                        <span><?= htmlspecialchars((string) $item['score']) ?> / 25</span>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar" style="width: <?= $pct ?>%;"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <div class="bg-light p-3 rounded-3 border-start border-4 border-danger mt-3">
                            <h6 class="fw-bold text-dark mb-1"><i class="fa-solid fa-comment-dots me-1 text-burgundy"></i> ملاحظات جهة التدريب:</h6>
                            <?php if (trim((string) ($companyEval['notes'] ?? '')) !== ''): ?>
                                <p class="text-muted small mb-0"><?= nl2br(htmlspecialchars($companyEval['notes'])) ?></p>
                            <?php else: ?>
                                <p class="text-muted small mb-0">لا توجد ملاحظات مرفقة مع هذا التقييم.</p>
                            <?php endif; ?>
                        </div>

                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fa-solid fa-clock-rotate-left fa-3x text-muted opacity-50 mb-3"></i>
                            <h6 class="fw-bold text-dark">لا يوجد تقييم من جهة التدريب بعد</h6>
                            <p class="text-muted small mb-0">سيظهر تقييم المؤسسة/الشركة هنا فور إدخاله من لوحة جهة التدريب.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- 2. تقييم المشرف الأكاديمي -->
            <div class="col-lg-6">
                <div class="custom-card h-100">
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-4 border-bottom">
                        <div class="d-flex align-items-center">
                            <div class="bg-burgundy-soft text-burgundy p-3 rounded-circle me-3">
                                <i class="fa-solid fa-user-graduate fa-xl"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0">تقييم المشرف الأكاديمي</h5>
                                <span class="text-muted small">من المشرف المعيّن لك عبر الإدارة</span>
                            </div>
                        </div>
                        <?php if ($academicEval): ?>
                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">مكتمل</span>
                        <?php else: ?>
                            <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill">قيد الانتظار</span>
                        <?php endif; ?>
                    </div>

                    <?php if ($academicEval): ?>
                        <?php if (!empty($academicEval['supervisor_name']) || !empty($academicEval['evaluation_date'])): ?>
                            <p class="eval-meta text-muted mb-3">
                                <?php if (!empty($academicEval['supervisor_name'])): ?>
                                    <i class="fa-solid fa-chalkboard-user me-1"></i>
                                    <?= htmlspecialchars($academicEval['supervisor_name']) ?>
                                <?php endif; ?>
                                <?php if (!empty($academicEval['evaluation_date'])): ?>
                                    <?php if (!empty($academicEval['supervisor_name'])): ?><span class="mx-1">|</span><?php endif; ?>
                                    <i class="fa-regular fa-calendar me-1"></i>
                                    <?= htmlspecialchars($academicEval['evaluation_date']) ?>
                                <?php endif; ?>
                            </p>
                        <?php endif; ?>

                        <div class="text-center mb-4">
                            <div class="score-circle mb-2">
                                <span class="fs-3 fw-bold text-burgundy"><?= htmlspecialchars((string) $academicEval['score']) ?></span>
                                <span class="small text-muted" style="font-size: 11px;">من 100</span>
                            </div>
                            <div class="star-rating fs-5 mt-1">
                                <?= evalStarsHtml((float) $academicEval['score']) ?>
                            </div>
                        </div>

                        <?php if (!empty($academicEval['has_criteria'])): ?>
                            <?php
                                $criteria = [
                                    ['label' => 'الحضور والانضباط', 'score' => $academicEval['attendance']],
                                    ['label' => 'الأداء العملي', 'score' => $academicEval['performance']],
                                    ['label' => 'المهارات التقنية', 'score' => $academicEval['skills']],
                                    ['label' => 'الالتزام والتعاون', 'score' => $academicEval['commitment']],
                                ];
                            ?>
                            <?php foreach ($criteria as $item): ?>
                                <?php $pct = evalCriterionPercent($item['score']); ?>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                                        <span><?= $item['label'] ?></span>
                                        <span><?= htmlspecialchars((string) $item['score']) ?> / 25</span>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar" style="width: <?= $pct ?>%;"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="alert alert-light border small text-muted mb-3">
                                تم رصد الدرجة الكلية من المشرف. لم تُدخل معايير تفصيلية لهذا التقييم.
                            </div>
                        <?php endif; ?>

                        <div class="bg-light p-3 rounded-3 border-start border-4 border-danger mt-3">
                            <h6 class="fw-bold text-dark mb-1"><i class="fa-solid fa-comment-dots me-1 text-burgundy"></i> ملاحظات المشرف:</h6>
                            <?php if (trim((string) ($academicEval['notes'] ?? '')) !== ''): ?>
                                <p class="text-muted small mb-0"><?= nl2br(htmlspecialchars($academicEval['notes'])) ?></p>
                            <?php else: ?>
                                <p class="text-muted small mb-0">لا توجد ملاحظات مرفقة مع هذا التقييم.</p>
                            <?php endif; ?>
                        </div>

                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fa-solid fa-clock-rotate-left fa-3x text-muted opacity-50 mb-3"></i>
                            <h6 class="fw-bold text-dark">لا يوجد تقييم من المشرف بعد</h6>
                            <p class="text-muted small mb-0">سيظهر تقييم المشرف الأكاديمي هنا فور إدخاله من لوحة المشرف.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <?php if (!$companyEval && !$academicEval): ?>
            <div class="custom-card text-center mt-2">
                <i class="fa-regular fa-folder-open fa-2x text-muted mb-2"></i>
                <p class="text-muted mb-0">لا توجد أي تقييمات مسجّلة لحسابك حالياً. راجع الصفحة لاحقاً بعد تقييمك من جهة التدريب أو المشرف.</p>
            </div>
        <?php endif; ?>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
