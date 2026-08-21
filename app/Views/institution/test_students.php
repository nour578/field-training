<?php
// إعداد الهيدر والقوالب الأساسية
$headerPath = __DIR__ . '/../layouts/header.php';
if (file_exists($headerPath)) include_once $headerPath;
?>

<div class="container py-5" dir="rtl">
    <div class="card shadow-sm border-0 rounded-4 p-4">
        <h3 class="fw-bold text-success mb-4"><i class="fas fa-vial ms-2"></i>صفحة اختبار جلب بيانات الطلاب</h3>

        <!-- 1. اختبار استقبال المصفوفة -->
        <div class="alert alert-info">
            <strong>حالة مصفوفة الطلاب ($students):</strong> 
            <?php if (isset($students)): ?>
                <span class="badge bg-success fs-6">المصفوفة معرفة</span> - تحتوي على <strong><?= count($students) ?></strong> عنصر/طالب.
            <?php else: ?>
                <span class="badge bg-danger fs-6">المصفوفة $students غير معرفة!</span> (تأكدي من إرسالها من الـ Controller)
            <?php endif; ?>
        </div>

        <!-- 2. عرض شكل البيانات القادمة من قاعدة البيانات (Raw Data) -->
        <div class="mb-4">
            <h5 class="fw-bold text-secondary">هيكل البيانات الفعلي القادم من قاعدة البيانات:</h5>
            <pre class="bg-dark text-warning p-3 rounded-3 dir-ltr" style="max-height: 200px; overflow-y: auto;">
<?php print_r($students ?? 'لا توجد بيانات لعرضها'); ?>
            </pre>
        </div>

        <!-- 3. اختبار خيارات القائمة المنسدلة الذكية -->
        <div class="mb-4">
            <h5 class="fw-bold mb-3">شكل القائمة المنسدلة (اختبار العرض):</h5>
            <div class="col-md-6">
                <select class="form-select form-select-lg rounded-3">
                    <option value="">-- اختر الطالب المتدرب --</option>
                    <?php if (!empty($students) && is_iterable($students)): ?>
                        <?php foreach ($students as $st): ?>
                            <?php 
                                // تحويل العنصر إلى مصفوفة إذا كان كائن Object
                                $studentData = (array) $st;

                                // البحث الذكي عن الاسم بأي مسمى محتمل في قاعدة البيانات
                                $name = $studentData['full_name'] 
                                     ?? $studentData['name'] 
                                     ?? $studentData['student_name'] 
                                     ?? $studentData['first_name'] 
                                     ?? null;

                                // البحث عن ID بالطرق المختلفة
                                $id = $studentData['student_id'] 
                                   ?? $studentData['id'] 
                                   ?? $studentData['user_id'] 
                                   ?? '';

                                // الرقم الجامعي إن وجد
                                $number = $studentData['student_number'] 
                                       ?? $studentData['academic_id'] 
                                       ?? '';
                            ?>
                            <option value="<?= htmlspecialchars($id) ?>">
                                <?= htmlspecialchars($name ?? ('طالب رقم ' . $id)) ?> 
                                <?= $number ? '(' . htmlspecialchars($number) . ')' : '' ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="">⚠️ لم يتم العثور على طلاب في القائمة</option>
                    <?php endif; ?>
                </select>
            </div>
        </div>

        <!-- 4. جدول توضيحي للمفاتيح المسحوبة من قاعدة البيانات -->
        <h5 class="fw-bold mb-3">تفاصيل الحقول المتوفرة لكل طالب:</h5>
        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>المعرف (ID)</th>
                        <th>الاسم الناتِج</th>
                        <th>البيانات الخام المسجلة</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($students) && is_iterable($students)): ?>
                        <?php foreach ($students as $index => $st): ?>
                            <?php 
                                $studentData = (array) $st;
                                $name = $studentData['full_name'] ?? $studentData['name'] ?? $studentData['student_name'] ?? 'غير معروف';
                                $id = $studentData['student_id'] ?? $studentData['id'] ?? 'بلا ID';
                            ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><span class="badge bg-secondary"><?= htmlspecialchars($id) ?></span></td>
                                <td class="fw-bold text-success"><?= htmlspecialchars($name) ?></td>
                                <td class="text-start"><small><code><?= json_encode($studentData, JSON_UNESCAPED_UNICODE) ?></code></small></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-danger">لا توجد بيانات طلاب لعرضها في الجدول.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?php 
$footerPath = __DIR__ . '/../layouts/footer.php';
if (file_exists($footerPath)) include_once $footerPath;
?>