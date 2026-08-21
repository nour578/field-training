<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'إدارة طلبات التدريب' ?> | جامعة الأقصى</title>
    <!-- FontAwesome للأيقونات -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- خط Tajawal -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --alaqsa-burgundy: #800020;
            --alaqsa-burgundy-light: #9e1b32;
            --alaqsa-gold: #d4af37;
            --bg-body: #f8fafc;
            --bg-card: #ffffff;
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --border-color: #e2e8f0;
            --sidebar-width: 260px;
            --radius-lg: 16px;
            --radius-md: 10px;
            --shadow-sm: 0 2px 4px rgba(0,0,0,0.02);
            --shadow-md: 0 10px 25px -5px rgba(0,0,0,0.05);
        }

        [data-theme="dark"] {
            --bg-body: #0f172a;
            --bg-card: #1e293b;
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --border-color: #334155;
        }

        * {
            box-sizing: border-box;
            margin: 0; padding: 0;
            font-family: 'Tajawal', sans-serif;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-primary);
            display: flex;
            min-height: 100vh;
        }

        /* السايدبار */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #1a0209 0%, #300511 100%);
            color: #ffffff; position: fixed;
            top: 0; right: 0; bottom: 0; z-index: 100;
            display: flex; flex-direction: column; padding: 24px 16px;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
        }

        .sidebar-brand {
            display: flex; align-items: center; gap: 12px;
            padding-bottom: 20px; border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }
        .sidebar-brand-text h3 { font-size: 0.95rem; font-weight: 700; color: #fff; }
        .sidebar-brand-text p { font-size: 0.75rem; color: var(--alaqsa-gold); font-weight: 500; }

        .sidebar-menu { list-style: none; display: flex; flex-direction: column; gap: 6px; flex: 1; }
        .sidebar-menu li a {
            display: flex; align-items: center; gap: 12px; padding: 11px 14px;
            color: #cbd5e1; text-decoration: none; border-radius: var(--radius-md);
            font-size: 0.9rem; font-weight: 500;
        }
        .sidebar-menu li a:hover, .sidebar-menu li.active a {
            background: linear-gradient(90deg, var(--alaqsa-burgundy-light) 0%, var(--alaqsa-burgundy) 100%);
            color: #ffffff; box-shadow: 0 4px 12px rgba(128, 0, 32, 0.3);
        }

        .sidebar-footer { padding-top: 16px; border-top: 1px solid rgba(255, 255, 255, 0.1); }
        .btn-logout {
            display: flex; align-items: center; gap: 10px; justify-content: center;
            width: 100%; padding: 12px; background: rgba(239, 68, 68, 0.15);
            color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2);
            border-radius: var(--radius-md); text-decoration: none; font-weight: 600; font-size: 0.9rem;
        }

        /* المحتوى الرئيسي */
        .main-wrapper {
            margin-right: var(--sidebar-width);
            flex: 1; display: flex; flex-direction: column; min-width: 0;
        }

        header.top-navbar {
            background: var(--bg-card); height: 70px; padding: 0 32px;
            display: flex; align-items: center; justify-content: space-between;
            border-bottom: 1px solid var(--border-color); position: sticky; top: 0; z-index: 90;
        }

        .page-content { padding: 32px; display: flex; flex-direction: column; gap: 24px; }

        .alert-message {
            padding: 14px 18px; border-radius: var(--radius-md); font-weight: 600; font-size: 0.9rem;
            display: flex; align-items: center; gap: 10px;
        }
        .alert-success { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .alert-danger { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }

        /* كروت الإحصائيات السريعة */
        .stats-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;
        }
        .stat-card {
            background: var(--bg-card); padding: 20px; border-radius: var(--radius-lg);
            border: 1px solid var(--border-color); display: flex; align-items: center; gap: 16px;
            box-shadow: var(--shadow-sm);
        }
        .stat-icon {
            width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
        }
        .stat-yellow { background: #fef3c7; color: #b45309; }
        .stat-green { background: #dcfce7; color: #15803d; }
        .stat-red { background: #fee2e2; color: #b91c1c; }

        /* الجدول */
        .table-card {
            background: var(--bg-card); border-radius: var(--radius-lg);
            border: 1px solid var(--border-color); padding: 24px; box-shadow: var(--shadow-sm);
        }
        .table-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; flex-wrap: wrap; gap: 12px; }
        .table-header h3 { font-size: 1.1rem; font-weight: 700; }

        .custom-table {
            width: 100%; border-collapse: collapse; text-align: right; font-size: 0.9rem;
        }
        .custom-table th, .custom-table td {
            padding: 14px 16px; border-bottom: 1px solid var(--border-color);
        }
        .custom-table th {
            background: var(--bg-body); color: var(--text-secondary); font-weight: 700;
        }

        .badge-status {
            padding: 4px 12px; border-radius: 20px; font-size: 0.78rem; font-weight: 700; display: inline-block;
        }
        .badge-pending { background: #fef3c7; color: #b45309; }
        .badge-approved { background: #dcfce7; color: #15803d; }
        .badge-rejected { background: #fee2e2; color: #b91c1c; }

        .btn-action {
            border: none; padding: 6px 12px; border-radius: var(--radius-md); font-weight: 600;
            font-size: 0.8rem; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;
        }
        .btn-approve { background: #10b981; color: #fff; }
        .btn-approve:hover { background: #059669; }
        .btn-reject { background: #ef4444; color: #fff; }
        .btn-reject:hover { background: #dc2626; }

        footer {
            margin-top: auto; background: var(--bg-card); padding: 16px 32px;
            border-top: 1px solid var(--border-color); text-align: center; color: var(--text-secondary); font-size: 0.85rem;
        }
    </style>
</head>
<body>

    <!-- السايدبار -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <img src="/field-training-system/public/images/logo.jpg" alt="شعار الجامعة" style="width: 42px; height: 42px; border-radius: 50%;">
            <div class="sidebar-brand-text">
                <h3>جامعة الأقصى</h3>
                <p>إدارة التدريب الميداني</p>
            </div>
        </div>

        <ul class="sidebar-menu">
            <li><a href="/field-training-system/public/supervisor/dashboard"><i class="fa-solid fa-house"></i><span>الرئيسية</span></a></li>
            <li class="active"><a href="/field-training-system/public/supervisor/requests"><i class="fa-solid fa-clipboard-check"></i><span>طلبات التدريب</span></a></li>
            <li><a href="/field-training-system/public/supervisor/students"><i class="fa-solid fa-user-graduate"></i><span>الطلاب المتدربين</span></a></li>
            <li><a href="/field-training-system/public/supervisor/reports"><i class="fa-solid fa-file-signature"></i><span>متابعة التقارير</span></a></li>
            <li><a href="/field-training-system/public/supervisor/evaluations"><i class="fa-solid fa-star"></i><span>التقييمات والدرجات</span></a></li>
            <li><a href="/field-training-system/public/supervisor/profile"><i class="fa-solid fa-user-gear"></i><span>الملف الشخصي</span></a></li>
        </ul>
 <div class="sidebar-footer">
    <a href="/field-training-system/public/logout" class="btn-logout">
        <i class="fa-solid fa-arrow-right-from-bracket"></i>
        <span>تسجيل الخروج</span>
    </a>
</div>
    </aside>

    <!-- المحتوى -->
    <div class="main-wrapper">
        <header class="top-navbar">
            <h3>إدارة واعتماد طلبات التدريب الميداني</h3>
            <div style="font-weight: 600; font-size: 0.9rem;">
                المشرف الأكاديمي: <?= htmlspecialchars($user['full_name'] ?? $user['name'] ?? 'دكتور المشرف') ?>
            </div>
        </header>

        <div class="page-content">

            <!-- رسائل النظام -->
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert-message alert-success">
                    <i class="fa-solid fa-circle-check"></i> <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert-message alert-danger">
                    <i class="fa-solid fa-circle-exclamation"></i> <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <!-- إحصائيات سريعة -->
            <div class="stats-grid">
                <?php 
                    $pendingCount = 0; $approvedCount = 0; $rejectedCount = 0;
                    if (!empty($requests)) {
                        foreach ($requests as $r) {
                            if ($r['status'] === 'pending') $pendingCount++;
                            elseif ($r['status'] === 'approved') $approvedCount++;
                            elseif ($r['status'] === 'rejected') $rejectedCount++;
                        }
                    }
                ?>
                <div class="stat-card">
                    <div class="stat-icon stat-yellow"><i class="fa-solid fa-hourglass-half"></i></div>
                    <div>
                        <h4 style="font-size: 1.3rem;"><?= $pendingCount ?></h4>
                        <p style="color: var(--text-secondary); font-size: 0.85rem;">طلبات قيد المراجعة</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon stat-green"><i class="fa-solid fa-circle-check"></i></div>
                    <div>
                        <h4 style="font-size: 1.3rem;"><?= $approvedCount ?></h4>
                        <p style="color: var(--text-secondary); font-size: 0.85rem;">طلبات معتمدة</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon stat-red"><i class="fa-solid fa-circle-xmark"></i></div>
                    <div>
                        <h4 style="font-size: 1.3rem;"><?= $rejectedCount ?></h4>
                        <p style="color: var(--text-secondary); font-size: 0.85rem;">طلبات مرفوضة</p>
                    </div>
                </div>
            </div>

            <!-- جدول الطلبات -->
            <div class="table-card">
                <div class="table-header">
                    <h3><i class="fa-solid fa-list me-2" style="color: var(--alaqsa-burgundy);"></i>قائمة الطلبات المقدمة من الطلاب</h3>
                </div>

                <div style="overflow-x: auto;">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>اسم الطالب</th>
                                <th>جهة التدريب (المؤسسة)</th>
                                <th>ملاحظات الطالب</th>
                                <th>تاريخ الطلب</th>
                                <th>الحالة</th>
                                <th>العمليات والإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($requests)): ?>
                                <?php foreach ($requests as $index => $req): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td class="fw-bold"><?= htmlspecialchars($req['student_name'] ?? 'غير محدد') ?></td>
                                        <td style="color: var(--alaqsa-burgundy); font-weight: 600;"><?= htmlspecialchars($req['company_name'] ?? 'غير محدد') ?></td>
                                        <td><?= htmlspecialchars($req['notes'] ?: 'لا توجد ملاحظات') ?></td>
                                        <td><?= date('Y-m-d', strtotime($req['created_at'] ?? 'now')) ?></td>
                                        <td>
                                            <?php if ($req['status'] === 'approved'): ?>
                                                <span class="badge-status badge-approved">معتمد</span>
                                            <?php elseif ($req['status'] === 'rejected'): ?>
                                                <span class="badge-status badge-rejected">مرفوض</span>
                                            <?php else: ?>
                                                <span class="badge-status badge-pending">قيد المراجعة</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($req['status'] === 'pending'): ?>
                                                <div style="display: flex; gap: 6px;">
                                                    <!-- نموذج القبول -->
                                                    <form action="/field-training-system/public/supervisor/requests/update" method="POST">
                                                        <input type="hidden" name="request_id" value="<?= $req['request_id'] ?>">
                                                        <input type="hidden" name="status" value="approved">
                                                        <button type="submit" class="btn-action btn-approve">
                                                            <i class="fa-solid fa-check"></i> اعتماد
                                                        </button>
                                                    </form>

                                                    <!-- نموذج الرفض -->
                                                    <form action="/field-training-system/public/supervisor/requests/update" method="POST">
                                                        <input type="hidden" name="request_id" value="<?= $req['request_id'] ?>">
                                                        <input type="hidden" name="status" value="rejected">
                                                        <button type="submit" class="btn-action btn-reject" onclick="return confirm('هل أنت تأكد من رفض الطلب؟')">
                                                            <i class="fa-solid fa-xmark"></i> رفض
                                                        </button>
                                                    </form>
                                                </div>
                                            <?php else: ?>
                                                <span style="color: var(--text-secondary); font-size: 0.8rem;">تم اتخاذ القرار</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 30px; color: var(--text-secondary);">
                                        لا توجد طلبات تدريب مقدمة حالياً.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <footer>جميع الحقوق محفوظة &copy; <?= date('Y'); ?> - <strong>جامعة الأقصى</strong></footer>
    </div>

</body>
</html>