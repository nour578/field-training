<?php 
require_once __DIR__ . '/../layouts/header.php'; 

// تحديد وقت اليوم لعرض التحية المناسبة (صباح الخير / مساء الخير)
date_default_timezone_set('Asia/Gaza'); // أو ضبط المنطقة الزمنية حسب رغبتك
$currentHour = (int)date('G');
$greeting = ($currentHour >= 4 && $currentHour < 12) ? 'صباح الخير' : 'مساء الخير';

// جلب اسم الأدمن من جلسة المصادقة أو المتغيرات القادمة من الـ Controller
$adminName = \App\Core\Auth::user()['full_name'] ?? \App\Core\Auth::user()['name'] ?? 'مدير النظام';
?>

<style>
    :root {
        --primary-color: #800020;
        --primary-hover: #600018;
        --accent-gold: #d4af37;
        --bg-light: #f4f6f9;
    }

    body { background-color: var(--bg-light); }

    .dashboard-wrapper { display: flex; min-height: calc(100vh - 80px); }

    .main-content { flex: 1; padding: 2rem; overflow-y: auto; }

    .stat-card {
        border-radius: 1rem;
        border: none;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.04);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    }

    .stat-icon {
        width: 55px;
        height: 55px;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    
    .idea-box {
        background: #fff;
        border-right: 4px solid var(--accent-gold);
        border-radius: 0.75rem;
        padding: 1rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        height: 100%;
        transition: all 0.3s ease;
    }
    
    .idea-box:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
</style>

<div class="dashboard-wrapper">

    <!-- القائمة الجانبية -->
    <?php 
        $currentPage = 'dashboard';
        require_once __DIR__ . '/sidebar.php'; 
    ?>

    <!-- المحتوى الرئيسي -->
    <main class="main-content">

        <!-- ترويسة الترحيب -->
        <div class="card border-0 text-white mb-4 rounded-4 shadow-sm" style="background: linear-gradient(135deg, #2b2b2b 0%, #1a1a1a 100%);">
            <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <span class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold"><i class="fa-solid fa-shield-halved me-1"></i> صلاحية مدير</span>
                    <h3 class="fw-bold mb-1"><?= $greeting ?>, <?= htmlspecialchars($adminName) ?>!</h3>
                    <p class="text-white-50 mb-0">مرحباً بك، إدارة نظام التدريب الميداني والتحكم الكامل بالصلاحيات بين يديك.</p>
                </div>
                <a href="http://localhost/field-training-system/public/admin/settings" class="btn btn-outline-light rounded-pill px-4 py-2">
                    <i class="fa-solid fa-gear me-1"></i> ضبط الإعدادات
                </a>
            </div>
        </div>

        <!-- بطاقات الإحصائيات -->
        <div class="row g-3 mb-4">
            
            <!-- الطلاب المسجلون -->
            <div class="col-md-6 col-xl-3">
                <div class="card stat-card border-start border-primary border-4 p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold">الطلاب المسجلون</span>
                            <h2 class="fw-bold text-dark my-1"><?= $students_count ?? 0 ?></h2>
                        </div>
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- المشرفون الأكاديميون -->
            <div class="col-md-6 col-xl-3">
                <div class="card stat-card border-start border-info border-4 p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold">المشرفون الأكاديميون</span>
                            <h2 class="fw-bold text-dark my-1"><?= $supervisors_count ?? 0 ?></h2>
                        </div>
                        <div class="stat-icon bg-info bg-opacity-10 text-info">
                            <i class="fa-solid fa-chalkboard-user"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- المؤسسات الشريكة -->
            <div class="col-md-6 col-xl-3">
                <div class="card stat-card border-start border-success border-4 p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold">المؤسسات الشريكة</span>
                            <h2 class="fw-bold text-dark my-1"><?= $companies_count ?? 0 ?></h2>
                        </div>
                        <div class="stat-icon bg-success bg-opacity-10 text-success">
                            <i class="fa-solid fa-building"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- موظفو القبول والتسجيل -->
            <div class="col-md-6 col-xl-3">
                <div class="card stat-card border-start border-danger border-4 p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold">موظفو القبول والتسجيل</span>
                            <h2 class="fw-bold text-dark my-1"><?= $registrars_count ?? 0 ?></h2>
                        </div>
                        <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                            <i class="fa-solid fa-user-pen"></i>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- قسم مخطط البيانات والأفكار التطويرية -->
        <div class="row g-4 mb-4">
            <!-- مخطط البيانات التحليلي (مظهر مرئي لتدفق العمليات) -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-chart-line text-primary me-2"></i>مخطط تدفق العمليات الأكاديمية</h5>
                        <span class="badge bg-light text-muted border">تحديث لحظي</span>
                    </div>
                    <p class="text-muted small mb-4">يعرض هذا المخطط الحالة التبادلية لتوزيع الكوادر والربط بين أطراف العملية التدريبية:</p>
                    
                    <div class="d-flex flex-column gap-3">
                        <div class="p-3 rounded-3 bg-light d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-primary text-white rounded-circle p-2 px-3 fw-bold">1</div>
                                <div>
                                    <h6 class="fw-bold mb-1 text-dark">تسجيل الحسابات والبيانات الأساسية</h6>
                                    <span class="text-muted small">تهيئة حسابات الطلاب والمشرفين وربط الأرقام الجامعية.</span>
                                </div>
                            </div>
                            <i class="fa-solid fa-check-circle text-success fs-5"></i>
                        </div>

                        <div class="p-3 rounded-3 bg-light d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-info text-white rounded-circle p-2 px-3 fw-bold">2</div>
                                <div>
                                    <h6 class="fw-bold mb-1 text-dark">اعتماد المؤسسات وطرح الفرص</h6>
                                    <span class="text-muted small">إضافة الشركات الشريكة وتحديد الشغر المتاحة للتدريب.</span>
                                </div>
                            </div>
                            <i class="fa-solid fa-check-circle text-success fs-5"></i>
                        </div>

                        <div class="p-3 rounded-3 bg-light d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-warning text-dark rounded-circle p-2 px-3 fw-bold">3</div>
                                <div>
                                    <h6 class="fw-bold mb-1 text-dark">التنسيب والربط الميداني</h6>
                                    <span class="text-muted small">تعيين المشرف الأكاديمي لكل طالب وربطه بجهة التدريب.</span>
                                </div>
                            </div>
                            <i class="fa-solid fa-clock text-warning fs-5"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- أفكار جميلة وتطويرية للنظام -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100" style="background: linear-gradient(to bottom, #ffffff, #fcfcfc);">
                    <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-lightbulb text-warning me-2"></i>أفكار مقترحة لتطوير المنصة</h5>
                    <p class="text-muted small mb-3">مقترحات ذكية لرفع كفاءة إدارة التدريب الميداني:</p>
                    
                    <div class="d-flex flex-column gap-3">
                        <div class="idea-box">
                            <h6 class="fw-bold text-dark mb-1 font-sm"><i class="fa-solid fa-qrcode text-secondary me-1"></i> نظام الحضور الـ QR Code</h6>
                            <p class="text-muted small mb-0">تمكين الطالب من تسجيل حضوره اليومي في المؤسسة عبر مسح رمز QR معتمد ومقيد جغرافياً.</p>
                        </div>

                        <div class="idea-box">
                            <h6 class="fw-bold text-dark mb-1 font-sm"><i class="fa-solid fa-file-pdf text-danger me-1"></i> التقرير الآلي الموحد</h6>
                            <p class="text-muted small mb-0">إمكانية تصدير سجل التدريب كاملاً بضغطة زر واحدة كملف PDF معتمد ومختوم إلكترونياً للخريجين.</p>
                        </div>

                        <div class="idea-box">
                            <h6 class="fw-bold text-dark mb-1 font-sm"><i class="fa-solid fa-star text-warning me-1"></i> تقييم المؤسسات الذكي</h6>
                            <p class="text-muted small mb-0">تفعيل نظام تقييم تبادلي بنهاية الفصل بين المشرف والمؤسسة لتحسين جودة الفرص المستقبلية.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>