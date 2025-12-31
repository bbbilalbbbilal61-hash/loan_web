<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <?php
                // Get footer text from settings
                $footerTextEn = Database::fetchOne("SELECT setting_value FROM settings WHERE setting_key = 'footer_text_en'");
                $footerTextUr = Database::fetchOne("SELECT setting_value FROM settings WHERE setting_key = 'footer_text_ur'");

                if (lang() === 'en') {
                    echo '<p>' . e($footerTextEn->setting_value ?? '© 2025 S.P Foundation. All rights reserved.') . '</p>';
                } else {
                    echo '<p>' . e($footerTextUr->setting_value ?? '© ۲۰۲۵ ایس پی فاؤنڈیشن۔ تمام حقوق محفوظ ہیں۔') . '</p>';
                }
                ?>

                <p class="mt-2">
                    <?php if (lang() === 'en'): ?>
                        <a href="<?php echo baseUrl('/#about'); ?>">About</a> |
                        <a href="<?php echo baseUrl('/#categories'); ?>">Loan Categories</a> |
                        <a href="<?php echo baseUrl('/contact'); ?>">Contact</a> |
                        <a href="<?php echo baseUrl('/privacy'); ?>">Privacy Policy</a>
                    <?php else: ?>
                        <a href="<?php echo baseUrl('/#about'); ?>">کے بارے میں</a> |
                        <a href="<?php echo baseUrl('/#categories'); ?>">قرض کی اقسام</a> |
                        <a href="<?php echo baseUrl('/contact'); ?>">رابطہ</a> |
                        <a href="<?php echo baseUrl('/privacy'); ?>">رازداری کی پالیسی</a>
                    <?php endif; ?>
                </p>

                <p class="mt-3">
                    <small>
                        <?php if (lang() === 'en'): ?>
                            Powered by S.P Foundation Loan Management System
                        <?php else: ?>
                            ایس پی فاؤنڈیشن قرضہ انتظامی نظام کی طرف سے تقویت یافتہ
                        <?php endif; ?>
                    </small>
                </p>
            </div>
        </div>
    </div>
</footer>
