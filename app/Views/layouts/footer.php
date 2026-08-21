</div> <!-- نهاية الحاوية الرئيسية (container) -->

    <!-- الفوتر العصري الموحد -->
    <footer class="mt-auto border-top shadow-lg" style="background: linear-gradient(135deg, #1e242b 0%, #0f1317 100%); color: #e9ecef;">
        
        <!-- الجزء العلوي من الفوتر -->
        <div class="container py-4">
            <div class="row g-4 align-items-center">
                
                <!-- العمود الأول: الشعار والوصف -->
                <div class="col-lg-5 col-md-6">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="bg-white rounded-circle p-1 d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 45px; height: 45px; border: 2px solid #d4af37;">
                            <img src="http://localhost/field-training-system/public/images/logo.jpg" 
                                 alt="شعار جامعة الأقصى"
                                 style="max-height: 32px; width: auto;">
                        </div>
                        <div>
                            <h6 class="fw-bold text-white mb-0" style="letter-spacing: 0.3px;">جامعة الأقصى</h6>
                            <small style="color: #d4af37;" class="fw-semibold">نظام إدارة التدريب الميداني الذكي</small>
                        </div>
                    </div>
                    <p class="small text-white-50 mb-0 leading-relaxed" style="font-size: 0.85rem;">
                        منصة أوتوماتيكية موحدة لتسهيل متابعة الطلاب والمتدربين، وتقييم الأداء الميداني بين الكليات الأكاديمية والمؤسسات الشريكة.
                    </p>
                </div>

                <!-- العمود الثاني: روابط سريعة للوصول -->
                <div class="col-lg-3 col-md-6">
                    <h6 class="fw-bold mb-3 border-bottom pb-1 d-inline-block" style="color: #d4af37; border-color: rgba(212, 175, 55, 0.3) !important;">روابط هامة</h6>
                    <ul class="list-unstyled small mb-0 d-flex flex-column gap-1.5">
                        <li>
                            <a href="#" class="text-white-50 text-decoration-none transition-all hover-gold">
                                <i class="fa-solid fa-angle-left me-1 small" style="color: #d4af37;"></i> البوابة الأكاديمية
                            </a>
                        </li>
                        <li>
                            <a href="#" class="text-white-50 text-decoration-none transition-all hover-gold">
                                <i class="fa-solid fa-angle-left me-1 small" style="color: #d4af37;"></i> دليل التدريب الميداني
                            </a>
                        </li>
                        <li>
                            <a href="#" class="text-white-50 text-decoration-none transition-all hover-gold">
                                <i class="fa-solid fa-angle-left me-1 small" style="color: #d4af37;"></i> الدعم الفني والشكاوى
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- العمود الثالث: معلومات التواصل والتحديثات -->
                <div class="col-lg-4 col-md-12 text-lg-end">
                    <div class="p-3 rounded-3" style="background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.08);">
                        <div class="d-flex align-items-center justify-content-lg-end gap-2 mb-1">
                            <span class="badge bg-success bg-opacity-20 text-success border border-success border-opacity-20 px-2 py-1" style="font-size: 0.7rem;">
                                <i class="fa-solid fa-shield-halved me-1"></i> متصل وآمن
                            </span>
                            <span class="badge text-dark fw-bold px-2 py-1" style="background-color: #d4af37; font-size: 0.7rem;">v1.0.0</span>
                        </div>
                        <p class="extra-small text-white-50 mb-0" style="font-size: 0.78rem;">
                            <i class="fa-solid fa-headset me-1" style="color: #d4af37;"></i>MIS|| وحدة نظم المعلومات &copy; <?= date('Y') ?>
                        </p>
                    </div>
                </div>

            </div>
        </div>

        <!-- الشريط السفلي للحقوق -->
        <div class="py-2.5 text-center border-top" style="background-color: rgba(0, 0, 0, 0.3); border-color: rgba(255, 255, 255, 0.08) !important; font-size: 0.8rem;">
            <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 text-white-50">
                <span>جميع الحقوق محفوظة &copy; <?= date('Y') ?> - <strong>جامعة الأقصى</strong></span>
                <span class="small" style="color: #d4af37;"><i class="fa-solid fa-heart me-1 text-danger"></i> كلية الادارة والتمويل   </span>
            </div>
        </div>

    </footer>

    <!-- تأثيرات CSS مخصصة للفوتر -->
    <style>
        .hover-gold:hover {
            color: #d4af37 !important;
            padding-right: 4px;
        }
    </style>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>