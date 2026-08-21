<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<style>
    .dashboard-wrapper { 
        display: flex; 
        min-height: calc(100vh - 80px); 
        gap: 1.5rem;
        padding: 0 1.5rem;
    }
    .main-content { 
        flex: 1; 
        padding: 2rem; 
        background-color: #f4f6f9; 
        border-radius: 12px;
    }
</style>

<div class="dashboard-wrapper">
    <?php $currentPage = 'users'; require_once __DIR__ . '/sidebar.php'; ?>

    <main class="main-content">
        <!-- رأس الصفحة -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h4 class="fw-bold text-dark mb-1"><i class="fa-solid fa-users me-2 text-danger"></i>إدارة المستخدمين</h4>
                <p class="text-muted small mb-0">إضافة، تعديل، وحذف حسابات مستخدمي النظام بمختلف الصلاحيات.</p>
            </div>
            <button class="btn text-white rounded-3 px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#addUserModal" style="background-color: #800020;">
                <i class="fa-solid fa-user-plus me-1"></i> إضافة مستخدم جديد
            </button>
        </div>

        <!-- إشعارات النظام -->
        <?php if (isset($_SESSION['flash_success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i><?= $_SESSION['flash_success'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['flash_error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-circle-exclamation me-2"></i><?= $_SESSION['flash_error'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['flash_error']); ?>
        <?php endif; ?>

        <!-- شريط البحث الفوري -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 p-3">
            <div class="row g-2">
                <div class="col-md-9">
                    <input type="text" id="userSearchInput" class="form-control" placeholder="ابحث بالاسم، البريد الإلكتروني، رقم الجوال، أو الصفة...">
                </div>
                <div class="col-md-3">
                    <button type="button" onclick="filterUsers()" class="btn w-100 text-white fw-bold" style="background-color: #800020;">
                        <i class="fa-solid fa-magnifying-glass me-1"></i> استعلام وبحث
                    </button>
                </div>
            </div>
        </div>

        <!-- جدول عرض المستخدمين -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="usersTable">
                    <thead class="bg-light text-secondary text-center">
                        <tr>
                            <th class="py-3">#</th>
                            <th class="py-3 text-start">الاسم الكامل</th>
                            <th class="py-3">البريد الإلكتروني</th>
                            <th class="py-3">رقم الجوال</th>
                            <th class="py-3">الدور / الصفة</th>
                            <th class="py-3">تاريخ الإضافة</th>
                            <th class="py-3">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="7" class="py-5 text-muted">لا يوجد مستخدمون مسجلون حالياً.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($users as $index => $u): ?>
                                <tr class="user-row">
                                    <td class="fw-bold"><?= $index + 1 ?></td>
                                    <td class="text-start fw-semibold text-dark"><?= htmlspecialchars($u['full_name'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($u['email'] ?? '') ?></td>
                                    <td dir="ltr"><?= htmlspecialchars($u['phone'] ?? 'غير متوفر') ?></td>
                                    <td>
                                        <?php
                                        $role = trim($u['role'] ?? '');
                                        $roleLower = mb_strtolower($role);

                                        if ($roleLower === 'admin' || mb_strpos($role, 'مدير') !== false) {
                                            echo '<span class="badge bg-danger px-3 py-2">مدير النظام</span>';
                                        } elseif ($roleLower === 'registrar' || mb_strpos($role, 'قبول') !== false || mb_strpos($role, 'تسجيل') !== false) {
                                            echo '<span class="badge bg-danger bg-opacity-75 text-white px-3 py-2">موظف القبول والتسجيل</span>';
                                        } elseif ($roleLower === 'academic_supervisor' || $roleLower === 'supervisor' || $roleLower === 'academic' || mb_strpos($role, 'مشرف') !== false) {
                                            echo '<span class="badge bg-info text-dark px-3 py-2">مشرف أكاديمي</span>';
                                        } elseif ($roleLower === 'trainer' || $roleLower === 'field_supervisor' || mb_strpos($role, 'مدرب') !== false) {
                                            echo '<span class="badge bg-warning text-dark px-3 py-2">مدرب ميداني</span>';
                                        } elseif ($roleLower === 'institution' || $roleLower === 'company' || mb_strpos($role, 'مؤسسة') !== false) {
                                            echo '<span class="badge bg-secondary px-3 py-2">مؤسسة شريكة</span>';
                                        } elseif ($roleLower === 'student' || mb_strpos($role, 'طالب') !== false) {
                                            echo '<span class="badge px-3 py-2" style="background-color: #d4af37; color: #fff;">طالب تدريب</span>';
                                        } else {
                                            if (!empty($role)) {
                                                echo '<span class="badge bg-dark px-3 py-2">' . htmlspecialchars($role) . '</span>';
                                            } else {
                                                echo '<span class="badge bg-secondary px-3 py-2">غير محدد</span>';
                                            }
                                        }
                                        ?>
                                    </td>
                                    <td class="text-muted small"><?= date('Y-m-d', strtotime($u['created_at'] ?? 'now')) ?></td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-1">
                                            <button class="btn btn-sm btn-outline-primary px-3 edit-user-btn"
                                                    data-id="<?= $u['user_id'] ?? $u['id'] ?? '' ?>"
                                                    data-name="<?= htmlspecialchars($u['full_name'] ?? '') ?>"
                                                    data-email="<?= htmlspecialchars($u['email'] ?? '') ?>"
                                                    data-phone="<?= htmlspecialchars($u['phone'] ?? '') ?>"
                                                    data-role="<?= htmlspecialchars($u['role'] ?? '') ?>"
                                                    data-student-number="<?= htmlspecialchars($u['student_number'] ?? '') ?>"
                                                    data-specialization="<?= htmlspecialchars($u['specialization_id'] ?? '1') ?>">
                                                <i class="fa-solid fa-pen-to-square me-1"></i> تعديل
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger px-3 delete-user-btn"
                                                    data-id="<?= $u['user_id'] ?? $u['id'] ?? '' ?>"
                                                    data-name="<?= htmlspecialchars($u['full_name'] ?? '') ?>">
                                                <i class="fa-solid fa-trash me-1"></i> حذف
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- 1. مودال إضافة مستخدم جديد -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="http://localhost/field-training-system/public/admin/users/create" method="POST" class="modal-content rounded-4 border-0">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-user-plus me-2 text-warning"></i>إضافة مستخدم جديد</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">الاسم الكامل</label>
                    <input type="text" name="full_name" class="form-control" placeholder="مثال: م. أحمد علي" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-control" placeholder="example@alaqsa.edu.ps" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">رقم الجوال</label>
                    <input type="text" name="phone" class="form-control phone-input" placeholder="059XXXXXXX أو 056XXXXXXX" 
                           pattern="^(059|056)[0-9]{7}$" 
                           maxlength="10" 
                           title="يجب أن يبدأ الرقم بـ 059 أو 056 ويتكون من 10 أرقام فقط" required>
                    <div class="form-text text-muted">أدخل 10 أرقام تبدأ بـ 059 أو 056.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">كلمة المرور</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">الدور / الصفة</label>
                    <select name="role" id="addUserRole" class="form-select" required>
                        <option value="admin">مدير النظام</option>
                        <option value="registrar">موظف القبول والتسجيل</option>
                        <option value="supervisor">مشرف أكاديمي</option>
                        <option value="trainer">مدرب ميداني</option>
                        <option value="institution">مؤسسة شريكة</option>
                        <option value="student">طالب تدريب</option>
                    </select>
                </div>

                <!-- حقول خاصة بالطالب تظهر فقط إذا كان الدور طالب -->
                <div id="studentExtraFields" class="d-none">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-danger">الرقم الجامعي للطالب</label>
                        <input type="text" name="student_number" id="studentNumberInput" class="form-control" placeholder="أدخل الرقم الجامعي">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-danger">التخصص الأكاديمي</label>
                        <select name="specialization_id" id="specializationSelect" class="form-select">
                            <option value="1">نظم معلومات إدارية</option>
                            <option value="2">إدارة أعمال</option>
                            <option value="3">محاسبة</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="submit" class="btn text-white fw-bold" style="background-color: #800020;">إضافة المستخدم</button>
            </div>
        </form>
    </div>
</div>

<!-- 2. مودال تعديل بيانات المستخدم -->
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="http://localhost/field-training-system/public/admin/users/update" method="POST" class="modal-content rounded-4 border-0">
            <input type="hidden" name="user_id" id="edit_user_id">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-user-pen me-2"></i>تعديل بيانات المستخدم</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">الاسم الكامل</label>
                    <input type="text" name="full_name" id="edit_full_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">البريد الإلكتروني</label>
                    <input type="email" name="email" id="edit_email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">رقم الجوال</label>
                    <input type="text" name="phone" id="edit_phone" class="form-control phone-input" placeholder="059XXXXXXX أو 056XXXXXXX" 
                           pattern="^(059|056)[0-9]{7}$" 
                           maxlength="10" 
                           title="يجب أن يبدأ الرقم بـ 059 أو 056 ويتكون من 10 أرقام فقط" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">كلمة المرور الجديدة (أتركيها فارغة للحفاظ على الحالية)</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">الدور / الصفة</label>
                    <select name="role" id="edit_role" class="form-select" required>
                        <option value="admin">مدير النظام</option>
                        <option value="registrar">موظف القبول والتسجيل</option>
                        <option value="supervisor">مشرف أكاديمي</option>
                        <option value="trainer">مدرب ميداني</option>
                        <option value="institution">مؤسسة شريكة</option>
                        <option value="student">طالب تدريب</option>
                    </select>
                </div>

                <!-- حقول خاصة بالطالب في التعديل -->
                <div id="editStudentExtraFields" class="d-none">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-danger">الرقم الجامعي للطالب</label>
                        <input type="text" name="student_number" id="edit_student_number" class="form-control" placeholder="أدخل الرقم الجامعي">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-danger">التخصص الأكاديمي</label>
                        <select name="specialization_id" id="edit_specialization_id" class="form-select">
                            <option value="1">نظم معلومات إدارية</option>
                            <option value="2">إدارة أعمال</option>
                            <option value="3">محاسبة</option>
                        </select>
                    </div>
                </div>

            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="submit" class="btn btn-primary fw-bold">حفظ التعديلات</button>
            </div>
        </form>
    </div>
</div>

<!-- 3. مودال حذف المستخدم -->
<div class="modal fade" id="deleteUserModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="http://localhost/field-training-system/public/admin/users/delete" method="POST" class="modal-content rounded-4 border-0">
            <input type="hidden" name="user_id" id="delete_user_id">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-user-xmark me-2"></i>حذف حساب المستخدم</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <p class="fs-5 mb-1">هل أنتِ متأكدة من حذف هذا المستخدم نهائياً؟</p>
                <strong id="delete_user_name" class="text-danger fs-6"></strong>
            </div>
            <div class="modal-footer bg-light justify-content-center">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">إلغاء</button>
                <button type="submit" class="btn btn-danger px-4 fw-bold">تأكيد الحذف</button>
            </div>
        </form>
    </div>
</div>

<script>
// تصفية واستعلام البحث الفوري
function filterUsers() {
    let query = document.getElementById('userSearchInput').value.toLowerCase().trim();
    document.querySelectorAll('.user-row').forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(query) ? '' : 'none';
    });
}
document.getElementById('userSearchInput').addEventListener('keyup', filterUsers);

// إظهار وإخفاء حقول الطالب الإضافية في مودال الإضافة
document.getElementById('addUserRole').addEventListener('change', function() {
    let studentExtraFields = document.getElementById('studentExtraFields');
    let studentInput = document.getElementById('studentNumberInput');
    
    if (this.value === 'student') {
        studentExtraFields.classList.remove('d-none');
        studentInput.setAttribute('required', 'required');
    } else {
        studentExtraFields.classList.add('d-none');
        studentInput.removeAttribute('required');
        studentInput.value = '';
    }
});

// دالة مسؤولة عن إظهار أو إخفاء حقول الطالب في نافذة التعديل
function toggleEditStudentFields(roleValue) {
    let editStudentFields = document.getElementById('editStudentExtraFields');
    let editStudentInput = document.getElementById('edit_student_number');
    
    if (roleValue === 'student' || roleValue.toLowerCase().includes('طالب')) {
        editStudentFields.classList.remove('d-none');
        editStudentInput.setAttribute('required', 'required');
    } else {
        editStudentFields.classList.add('d-none');
        editStudentInput.removeAttribute('required');
        editStudentInput.value = '';
    }
}

// مراقبة تغيير الدور يدويًا داخل مودال التعديل
document.getElementById('edit_role').addEventListener('change', function() {
    toggleEditStudentFields(this.value);
});

// منع كتابة أي رموز غير الأرقام حركياً في حقول الجوال
document.querySelectorAll('.phone-input').forEach(input => {
    input.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
});

// ربط قيم التعديل والحذف وتعبئة الحقول بالـ Modals
document.addEventListener('DOMContentLoaded', function () {
    // زر التعديل
    document.querySelectorAll('.edit-user-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('edit_user_id').value = this.dataset.id;
            document.getElementById('edit_full_name').value = this.dataset.name;
            document.getElementById('edit_email').value = this.dataset.email;
            document.getElementById('edit_phone').value = this.dataset.phone;
            
            let role = this.dataset.role;
            document.getElementById('edit_role').value = role;

            // إظهار الحقول وتعبئتها إذا كان المستخدم طالباً
            toggleEditStudentFields(role);

            if (role === 'student' || role.toLowerCase().includes('طالب')) {
                document.getElementById('edit_student_number').value = this.dataset.studentNumber || '';
                document.getElementById('edit_specialization_id').value = this.dataset.specialization || '1';
            }

            new bootstrap.Modal(document.getElementById('editUserModal')).show();
        });
    });

    // زر الحذف
    document.querySelectorAll('.delete-user-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('delete_user_id').value = this.dataset.id;
            document.getElementById('delete_user_name').textContent = this.dataset.name;

            new bootstrap.Modal(document.getElementById('deleteUserModal')).show();
        });
    });
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>