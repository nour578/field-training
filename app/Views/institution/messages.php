<?php 
$currentUri = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);

if (!function_exists('url')) {
    function url($path) {
        $cleanPath = ltrim($path, '/');
        return '/field-training-system/public/' . $cleanPath;
    }
}

$headerPath = __DIR__ . '/../layouts/header.php';
if (file_exists($headerPath)) include_once $headerPath;
?>

<style>
    :root {
        --primary-green: #2D5A27;
        --hover-green: #23471F;
        --light-green: #EBF2EC;
        --text-dark: #2c3e50;
        --burgundy: #6c1b2e;
    }

    body {
        background-color: #f8f9fa;
    }

    .sidebar-card {
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid #e9ecef;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }

    .sidebar-link {
        color: #555;
        font-weight: 600;
        padding: 10px 16px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        transition: all 0.2s ease-in-out;
        text-decoration: none;
        white-space: nowrap;
        font-size: 0.95rem;
    }

    .sidebar-link:hover {
        background-color: var(--light-green);
        color: var(--primary-green);
    }

    .sidebar-link.active {
        background-color: var(--primary-green) !important;
        color: #ffffff !important;
    }

    .content-card {
        background: #ffffff;
        border-radius: 12px;
        border: 1px solid #e9ecef;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
    }

    .card-header-burgundy {
        background-color: var(--burgundy);
        color: white;
    }

    .btn-custom-green {
        background-color: var(--primary-green);
        color: #ffffff;
        font-weight: 600;
        border-radius: 8px;
        padding: 8px 20px;
        border: none;
        transition: background-color 0.2s;
    }

    .btn-custom-green:hover {
        background-color: var(--hover-green);
        color: #ffffff;
    }
</style>

<div class="container-fluid py-4 px-4" dir="rtl">
    <div class="row g-4">
        
        <!-- ==================== 1. السايدبار الجانبي ==================== -->
        <div class="col-lg-3 col-xl-2">
            <div class="sidebar-card p-3 sticky-top" style="top: 20px;">
                <div class="d-flex align-items-center gap-2 mb-3 px-2 text-success">
                    <i class="fas fa-building fa-lg"></i>
                    <span class="fs-6 fw-bold">لوحة المؤسسة</span>
                </div>

                <hr class="my-2 opacity-25">

                <ul class="nav nav-pills flex-column mb-auto gap-1 pe-0">
                    <li class="nav-item">
                        <a href="<?= url('institution/dashboard') ?>" class="sidebar-link <?= str_contains($currentUri, 'institution/dashboard') ? 'active' : '' ?>">
                            <i class="fas fa-chart-line ms-2"></i> لوحة التحكم
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= url('institution/students') ?>" class="sidebar-link <?= str_contains($currentUri, 'institution/students') ? 'active' : '' ?>">
                            <i class="fas fa-user-graduate ms-2"></i> الطلاب المتدربون
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= url('institution/add-student') ?>" class="sidebar-link <?= str_contains($currentUri, 'institution/add-student') ? 'active' : '' ?>">
                            <i class="fas fa-user-plus ms-2"></i> إضافة متدرب جديد
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= url('institution/attendance') ?>" class="sidebar-link <?= str_contains($currentUri, 'institution/attendance') ? 'active' : '' ?>">
                            <i class="fas fa-calendar-check ms-2"></i> الحضور والغياب
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= url('institution/tasks') ?>" class="sidebar-link <?= str_contains($currentUri, 'institution/tasks') ? 'active' : '' ?>">
                            <i class="fas fa-tasks ms-2"></i> المهام الميدانية
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= url('institution/evaluations') ?>" class="sidebar-link <?= str_contains($currentUri, 'institution/evaluations') ? 'active' : '' ?>">
                            <i class="fas fa-star ms-2"></i> التقييمات
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= url('institution/reports') ?>" class="sidebar-link <?= str_contains($currentUri, 'institution/reports') ? 'active' : '' ?>">
                            <i class="fas fa-file-alt ms-2"></i> التقارير
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= url('institution/notifications') ?>" class="sidebar-link <?= str_contains($currentUri, 'institution/notifications') ? 'active' : '' ?>">
                            <i class="fas fa-bell ms-2"></i> التنبيهات
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= url('institution/messages') ?>" class="sidebar-link <?= str_contains($currentUri, 'institution/messages') ? 'active' : '' ?>">
                            <i class="fas fa-envelope-open-text ms-2"></i> البريد والكتب
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= url('institution/settings') ?>" class="sidebar-link <?= str_contains($currentUri, 'institution/settings') ? 'active' : '' ?>">
                            <i class="fas fa-cog ms-2"></i> الإعدادات
                        </a>
                    </li>
                </ul>

                <hr class="my-3 opacity-25">

                <div>
                    <a href="<?= url('logout') ?>" class="d-flex align-items-center text-danger text-decoration-none fw-bold p-2 rounded-3 hover-bg-light">
                        <i class="fas fa-sign-out-alt ms-2"></i> تسجيل الخروج
                    </a>
                </div>
            </div>
        </div>

        <!-- ==================== 2. المحتوى الرئيسي (المراسلات) ==================== -->
        <div class="col-lg-9 col-xl-10">

            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-envelope-open-text fa-lg text-success"></i>
                    <h4 class="fw-bold mb-0 text-dark">البريد والكتب الواردة</h4>
                </div>
            </div>

            <!-- رسائل النجاح والتنبيهات -->
            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?= $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i><?= $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>


            <!-- ==================== كتب التدريب الواردة من المشرف ==================== -->
            <div class="content-card mb-4 overflow-hidden">
                <div class="card-header bg-success text-white py-3 px-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-file-signature me-2"></i>
                            كتب التدريب الواردة من المشرف
                        </h5>

                        <?php
                            $pendingLettersCount = 0;
                            if (!empty($trainingLetters) && is_array($trainingLetters)) {
                                foreach ($trainingLetters as $letterCountItem) {
                                    if (($letterCountItem['status'] ?? '') === 'pending') {
                                        $pendingLettersCount++;
                                    }
                                }
                            }
                        ?>

                        <?php if ($pendingLettersCount > 0): ?>
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-2">
                                <?= $pendingLettersCount ?> بانتظار الاعتماد
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card-body p-4">
                    <?php $trainingLetters = $trainingLetters ?? []; ?>

                    <?php if (!empty($trainingLetters)): ?>
                        <div class="row g-4">
                            <?php foreach ($trainingLetters as $letter): ?>
                                <?php
                                    $letterStatus = $letter['status'] ?? 'pending';
                                    $isPending = $letterStatus === 'pending';
                                    $isActive = $letterStatus === 'active';

                                    $statusText = $isPending
                                        ? 'بانتظار اعتماد المؤسسة'
                                        : ($isActive ? 'تم الاعتماد والتسجيل' : $letterStatus);

                                    $statusClass = $isPending
                                        ? 'bg-warning text-dark'
                                        : ($isActive ? 'bg-success' : 'bg-secondary');

                                    $letterPath = trim((string)($letter['institution_letter_path'] ?? ''));
                                    $letterUrl = $letterPath !== ''
                                        ? '/field-training-system/public/' . ltrim($letterPath, '/')
                                        : '';
                                ?>

                                <div class="col-12">
                                    <div class="border rounded-4 p-4 shadow-sm bg-white">
                                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
                                            <div>
                                                <h5 class="fw-bold mb-2 text-dark">
                                                    <i class="fas fa-user-graduate text-success me-2"></i>
                                                    <?= htmlspecialchars($letter['student_name'] ?? 'طالب') ?>
                                                </h5>

                                                <span class="badge <?= $statusClass ?> px-3 py-2">
                                                    <?= htmlspecialchars($statusText) ?>
                                                </span>
                                            </div>

                                            <div class="text-muted small text-end">
                                                <div>
                                                    <i class="far fa-calendar-alt me-1"></i>
                                                    تاريخ الإرسال:
                                                    <?= !empty($letter['created_at']) ? date('Y-m-d H:i', strtotime($letter['created_at'])) : '-' ?>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3 mb-3">
                                            <div class="col-md-4">
                                                <div class="bg-light rounded-3 p-3 h-100">
                                                    <div class="text-muted small mb-1">الرقم الجامعي</div>
                                                    <div class="fw-bold">
                                                        <?= htmlspecialchars($letter['student_number'] ?? '-') ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="bg-light rounded-3 p-3 h-100">
                                                    <div class="text-muted small mb-1">التخصص</div>
                                                    <div class="fw-bold">
                                                        <?= htmlspecialchars($letter['specialization'] ?? 'غير محدد') ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="bg-light rounded-3 p-3 h-100">
                                                    <div class="text-muted small mb-1">المشرف الأكاديمي</div>
                                                    <div class="fw-bold">
                                                        <?= htmlspecialchars($letter['supervisor_name'] ?? 'المشرف الأكاديمي') ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="bg-light rounded-3 p-3 h-100">
                                                    <div class="text-muted small mb-1">تاريخ بدء التدريب</div>
                                                    <div class="fw-bold">
                                                        <?= htmlspecialchars($letter['training_start_date'] ?? '-') ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="bg-light rounded-3 p-3 h-100">
                                                    <div class="text-muted small mb-1">عدد الساعات</div>
                                                    <div class="fw-bold">
                                                        <?= (int)($letter['training_hours'] ?? 120) ?> ساعة
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="bg-light rounded-3 p-3 h-100">
                                                    <div class="text-muted small mb-1">الفرصة التدريبية</div>
                                                    <div class="fw-bold">
                                                        <?= htmlspecialchars($letter['opportunity_title'] ?? 'غير محددة') ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <?php if (!empty($letter['supervisor_message'])): ?>
                                            <div class="alert alert-light border rounded-3 mb-3">
                                                <div class="fw-bold mb-2">
                                                    <i class="fas fa-comment-dots text-success me-1"></i>
                                                    رسالة المشرف
                                                </div>
                                                <div style="white-space: pre-wrap;">
                                                    <?= nl2br(htmlspecialchars($letter['supervisor_message'])) ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>

                                        <div class="d-flex flex-wrap gap-2 justify-content-end">
                                            <?php if ($letterUrl !== ''): ?>
                                                <a
                                                    href="<?= htmlspecialchars($letterUrl) ?>"
                                                    target="_blank"
                                                    class="btn btn-outline-dark rounded-3"
                                                >
                                                    <i class="fas fa-file-pdf me-1"></i>
                                                    عرض الكتاب
                                                </a>
                                            <?php else: ?>
                                                <button class="btn btn-outline-secondary rounded-3" disabled>
                                                    <i class="fas fa-file me-1"></i>
                                                    لا يوجد ملف
                                                </button>
                                            <?php endif; ?>

                                            <?php if ($isPending): ?>
                                                <form
                                                    action="<?= url('institution/messages') ?>"
                                                    method="POST"
                                                    class="m-0"
                                                    onsubmit="return confirm('هل أنت متأكد من اعتماد الكتاب وتسجيل الطالب في المؤسسة؟');"
                                                >
                                                    <input type="hidden" name="registration_id" value="<?= (int)$letter['id'] ?>">
                                                    <input type="hidden" name="approve_training_letter" value="1">

                                                    <button type="submit" class="btn btn-success rounded-3 px-4">
                                                        <i class="fas fa-check-circle me-1"></i>
                                                        اعتماد وتسجيل الطالب
                                                    </button>
                                                </form>
                                            <?php elseif ($isActive): ?>
                                                <button class="btn btn-success rounded-3 px-4" disabled>
                                                    <i class="fas fa-check-double me-1"></i>
                                                    تم تسجيل الطالب
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3 opacity-50"></i>
                            <h6 class="fw-bold text-muted">لا توجد كتب تدريب واردة حالياً</h6>
                            <p class="text-muted mb-0">
                                عندما يرسل المشرف كتاب تدريب لطالب سيظهر هنا للمراجعة والاعتماد.
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- نموذج إرسال رسالة جديدة -->
            <div class="content-card mb-4 overflow-hidden">
                <div class="card-header card-header-burgundy py-3 px-4">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-paper-plane me-2"></i>إرسال رسالة جديدة لمتدرب</h5>
                </div>
                <div class="card-body p-4">
                    <form action="<?= url('institution/messages') ?>" method="POST">
                        <div class="row g-3 text-start">
                            
                            <div class="col-md-12">
                                <label class="form-label fw-bold">اختر المتدرب (المستلم):</label>
                                <select name="receiver_id" class="form-select rounded-3" required>
                                    <option value="">-- اختر طالباً من القائمة --</option>
                                    <?php if (!empty($students) && is_array($students)): ?>
                                        <?php foreach ($students as $student): ?>
                                            <option value="<?= $student['user_id'] ?>">
                                                <?= htmlspecialchars($student['full_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="" disabled>لا توجد حسابات طلاب متاحة للمراسلة</option>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold">نص الرسالة:</label>
                                <textarea name="message_content" class="form-control rounded-3" rows="4" placeholder="اكتب رسالتك أو توجيهاتك للمتدرب هنا..." required></textarea>
                            </div>

                            <div class="col-12 text-end mt-3">
                                <button type="submit" class="btn btn-custom-green px-4 shadow-sm">
                                    <i class="fas fa-paper-plane me-1"></i> إرسال الرسالة
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>

            <!-- صندوق الوارد / الرسائل المرسلة -->
            <div class="content-card overflow-hidden">
                <div class="card-header bg-dark text-white py-3 px-4">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-inbox me-2"></i>صندوق الوارد والرسائل السابقة</h5>
                </div>
                <div class="card-body p-0">
                    <?php $thread = $thread ?? []; ?>
                    <?php if (!empty($thread)): ?>
                        <div class="list-group list-group-flush text-start">
                            <?php foreach ($thread as $msg): ?>
                                <?php
                                    $isSent = ($msg['direction'] ?? '') === 'sent';
                                    $party = htmlspecialchars($msg['other_party_name'] ?? '');
                                    $body = htmlspecialchars($msg['message'] ?? '');
                                    $when = !empty($msg['created_at']) ? date('Y-m-d H:i', strtotime($msg['created_at'])) : '';
                                ?>
                                <div class="list-group-item px-4 py-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <div class="fw-bold">
                                            <?php if ($isSent): ?>
                                                <span class="badge bg-success me-1">مرسلة</span>
                                                إلى: <?= $party ?>
                                            <?php else: ?>
                                                <span class="badge bg-secondary me-1">واردة</span>
                                                من: <?= $party ?>
                                            <?php endif; ?>
                                        </div>
                                        <small class="text-muted"><?= $when ?></small>
                                    </div>
                                    <div class="text-muted" style="white-space: pre-wrap;"><?= nl2br($body) ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-envelope-open-text fa-3x text-muted mb-3 opacity-50"></i>
                            <p class="text-muted fs-6 mb-0">لا توجد رسائل سابقة مسجلة في النظام.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>

    </div>
</div>

<?php 
$footerPath = __DIR__ . '/../layouts/footer.php';
if (file_exists($footerPath)) include_once $footerPath;
?>