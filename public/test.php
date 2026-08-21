<?php
// تفعيل عرض الأخطاء لسهولة اكتشاف المشاكل
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<div style='background: #111; color: #0f0; padding: 25px; font-family: monospace; direction: ltr; text-align: left; border-radius: 8px; margin: 20px;'>";
echo "<h2 style='color: #ff0;'>=== SYSTEM TEST PAGE (PUBLIC) ===</h2>";

echo "<h3>1. Request Method:</h3>";
echo "Method: " . $_SERVER['REQUEST_METHOD'] . "<br>";

echo "<h3>2. Received POST Data (\$_POST):</h3>";
if (!empty($_POST)) {
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
} else {
    echo "<span style='color: #ff5555;'>No POST data received yet. Submit a form pointing to this file to test.</span>";
}

echo "<h3>3. Received GET Data (\$_GET):</h3>";
if (!empty($_GET)) {
    echo "<pre>";
    print_r($_GET);
    echo "</pre>";
} else {
    echo "No GET data.<br>";
}

echo "<h3>4. Server Info:</h3>";
echo "REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? 'N/A') . "<br>";
echo "SCRIPT_NAME: " . ($_SERVER['SCRIPT_NAME'] ?? 'N/A') . "<br>";

echo "</div>";

// نموذج تجريبي بسيط للإرسال إلى نفس الملف للتأكد أن الخادم يستقبل POST بشكل صحيح
?>
<div style="font-family: Tahoma; direction: rtl; text-align: right; padding: 20px;">
    <h3>نموذج تجريبي فوري للإرسال (Test Form):</h3>
    <form method="POST" action="test_report.php" style="background: #f8f9fa; padding: 20px; border: 1px solid #ddd; border-radius: 8px; max-width: 400px;">
        <input type="hidden" name="report_id" value="7">
        <input type="hidden" name="id" value="7">
        <div style="margin-bottom: 10px;">
            <label>الحالة التجريبية:</label>
            <select name="status" style="width: 100%; padding: 8px;">
                <option value="reviewed">تمت المراجعة</option>
                <option value="rejected">مرفوض</option>
            </select>
        </div>
        <div style="margin-bottom: 10px;">
            <label>ملاحظات:</label>
            <textarea name="notes" style="width: 100%; padding: 8px;" rows="2">اختبار البيانات</textarea>
        </div>
        <button type="submit" style="background: #0a6b3d; color: #fff; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;">إرسال بيانات التجربة</button>
    </form>
</div>