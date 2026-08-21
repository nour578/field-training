<style>
    .sidebar { width: 260px; background: #ffffff; box-shadow: 2px 0 15px rgba(0,0,0,0.05); display: flex; flex-direction: column; min-height: 100vh; }
    .sidebar-header { padding: 1.5rem 1rem; background: linear-gradient(135deg, #800020 0%, #4a0013 100%); color: #fff; text-align: center; }
    .sidebar-menu { list-style: none; padding: 1rem 0; margin: 0; }
    .sidebar-menu .menu-header { font-size: 0.75rem; text-transform: uppercase; color: #adb5bd; font-weight: 700; padding: 0.75rem 1.5rem 0.25rem; }
    .sidebar-menu li a { display: flex; align-items: center; padding: 0.85rem 1.5rem; color: #495057; text-decoration: none; font-weight: 600; font-size: 0.92rem; border-right: 4px solid transparent; transition: all 0.2s ease; }
    .sidebar-menu li a i { width: 25px; font-size: 1.1rem; margin-left: 10px; color: #6c757d; }
    .sidebar-menu li.active a, .sidebar-menu li a:hover { color: #800020; background-color: rgba(128, 0, 32, 0.05); border-right-color: #800020; }
    .sidebar-menu li.active a i, .sidebar-menu li a:hover i { color: #800020; }
</style>

<aside class="sidebar">
    <div class="sidebar-header">
        <h6 class="fw-bold mb-0"><i class="fa-solid fa-user-shield me-1 text-warning"></i> لوحة الإدارة</h6>
        <small class="text-white-50">إدارة التدريب الميداني</small>
    </div>
    <ul class="sidebar-menu">
        <li class="menu-header">الرئيسية</li>
        <li class="<?= ($currentPage ?? '') === 'dashboard' ? 'active' : '' ?>">
            <a href="http://localhost/field-training-system/public/admin/dashboard"><i class="fa-solid fa-chart-pie"></i> لوحة التحكم</a>
        </li>
        
        <li class="menu-header">إدارة النظام</li>
        <li class="<?= ($currentPage ?? '') === 'users' ? 'active' : '' ?>">
            <a href="http://localhost/field-training-system/public/admin/users"><i class="fa-solid fa-users"></i> إدارة المستخدمين</a>
        </li>
        <!-- زر توزيع الطلاب المضاف حديثاً -->
        <li class="<?= ($currentPage ?? '') === 'assignments' ? 'active' : '' ?>">
            <a href="http://localhost/field-training-system/public/admin/assignments"><i class="fa-solid fa-chalkboard-user"></i> تعيين المشرف الأكاديمي</a>
        </li>
        <li class="<?= ($currentPage ?? '') === 'companies' ? 'active' : '' ?>">
            <a href="http://localhost/field-training-system/public/admin/companies"><i class="fa-solid fa-building"></i> المؤسسات الشريكة</a>
        </li>
        <li class="<?= ($currentPage ?? '') === 'opportunities' ? 'active' : '' ?>">
            <a href="http://localhost/field-training-system/public/admin/opportunities"><i class="fa-solid fa-briefcase"></i> الفرص التدريبية</a>
        </li>
        <li class="<?= ($currentPage ?? '') === 'semesters' ? 'active' : '' ?>">
            <a href="http://localhost/field-training-system/public/admin/semesters"><i class="fa-solid fa-calendar-days"></i> الفصول الدراسية</a>
        </li>
        <li class="<?= ($currentPage ?? '') === 'settings' ? 'active' : '' ?>">
            <a href="http://localhost/field-training-system/public/admin/settings"><i class="fa-solid fa-sliders"></i> إعدادات النظام</a>
        </li>
        
        <li class="menu-header">الحساب</li>
        <li><a href="http://localhost/field-training-system/public/logout" class="text-danger"><i class="fa-solid fa-right-from-bracket text-danger"></i> تسجيل الخروج</a></li>
    </ul>
</aside>