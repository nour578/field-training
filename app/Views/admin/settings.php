<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<style>
    .dashboard-wrapper { display: flex; min-height: calc(100vh - 80px); }
    .main-content { flex: 1; padding: 2rem; background-color: #f4f6f9; }
</style>

<div class="dashboard-wrapper">
    <?php 
        $currentPage = 'settings';
        require_once __DIR__ . '/sidebar.php'; 
    ?>

    <main class="main-content">
        <div class="mb-4">
            <h4 class="fw-bold text-dark mb-1"><i class="fa-solid fa-sliders me-2 text-danger"></i>إعدادات النظام العامة</h4>
            <p class="text-muted small mb-0">تخصيص خيارات نظام التدريب الميداني بالجامعة.</p>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-4">
            <form>
                <h6 class="fw-bold text-danger mb-3"><i class="fa-solid fa-graduation-cap me-2"></i>معلومات الكلية والجامعة</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">اسم النظام</label>
                        <input type="text" class="form-control" value="نظام إدارة التدريب الميداني الذكي">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">الكلية المعنية</label>
                        <input type="text" class="form-control" value="كلية الادارة والتمويل  - جامعة الأقصى">
                    </div>
                </div>

                <h6 class="fw-bold text-danger mb-3"><i class="fa-solid fa-clock me-2"></i>شروط وساعات التدريب</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">حد أدنى لساعات التدريب المطلوبة</label>
                        <input type="number" class="form-control" value="120">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">السماح بتعدد طلبات الفرص للطالب</label>
                        <select class="form-select">
                            <option selected>نعم (حد أقصى 3 رغبات)</option>
                            <option>لا (رغبة واحدة فقط)</option>
                        </select>
                    </div>
                </div>

                <button type="button" class="btn text-white px-4 fw-bold" style="background-color: #800020;">
                    <i class="fa-solid fa-floppy-disk me-1"></i> حفظ جميع الإعدادات
                </button>
            </form>
        </div>
    </main>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>