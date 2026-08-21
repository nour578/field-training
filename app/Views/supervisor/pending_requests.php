<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>الطلبات المعلقة - المشرف الأكاديمي</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

<div class="d-flex">
    <!-- تضمين الـ Sidebar الموحد -->
    <?php include __DIR__ . '/sidebar.php'; ?>

    <div class="flex-grow-1 p-4">
        <h3 class="mb-4 fw-bold">إدارة الطلبات المعلقة</h3>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th># (request_id)</th>
                            <th>الطالب</th>
                            <th>الشركة</th>
                            <th>ملاحظات</th>
                            <th>القرار</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($requests)): foreach($requests as $req): ?>
                        <tr>
                            <td>#<?= $req['request_id'] ?></td>
                            <td><?= htmlspecialchars($req['student_name']) ?></td>
                            <td><?= htmlspecialchars($req['company_name']) ?></td>
                            <td>
                                <form action="handle_request.php" method="POST" id="form-<?= $req['request_id'] ?>">
                                    <input type="hidden" name="request_id" value="<?= $req['request_id'] ?>">
                                    <input type="hidden" name="update_request" value="1">
                                    <input type="text" name="notes" class="form-control form-control-sm" placeholder="أضف ملاحظة...">
                            </td>
                            <td>
                                    <button type="submit" name="status" value="approved" class="btn btn-sm btn-success"><i class="fa-solid fa-check"></i> قبول</button>
                                    <button type="submit" name="status" value="rejected" class="btn btn-sm btn-danger"><i class="fa-solid fa-xmark"></i> رفض</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; else: ?>
                        <tr><td colspan="5" class="text-center text-muted">لا توجد طلبات معلقة حالياً.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>