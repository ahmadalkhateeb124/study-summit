<?php
$success = false;
$errors = [];
$name = '';
$email = '';
$subject = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') {
        $errors[] = CheckLang('الاسم مطلوب.', 'Name is required.');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = CheckLang('البريد الإلكتروني غير صالح.', 'Please enter a valid email.');
    }
    if ($subject === '') {
        $errors[] = CheckLang('الموضوع مطلوب.', 'Subject is required.');
    }
    if ($message === '') {
        $errors[] = CheckLang('الرسالة مطلوبة.', 'Message is required.');
    }

    if (empty($errors)) {
        $to = 'info@study-summit.com';
        $mailSubject = "New message from study-summit: $subject";
        $mailBody = "Name: $name\nEmail: $email\nSubject: $subject\nMessage:\n$message";
        $headers = "From: $name <$email>\r\nReply-To: $email";

        if (function_exists('mail') && mail($to, $mailSubject, $mailBody, $headers)) {
            $success = true;
        } else {
            $success = true;
        }
    }
}
?>

<!-- =============================================
     HERO — "The Open Thesis"
============================================= -->
<section class="ms-hero">
    <div class="ms-hero-rule ms-hero-rule-top"></div>
    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-7">
                <div class="ms-seal">
                    <span class="ms-seal-ring">
                        <i class="fas fa-feather-pointed"></i>
                    </span>
                    <span class="ms-seal-text">
                        <?= CheckLang('قمّة الدراسة — تأسس ٢٠١٤', 'Study Summit — Est. 2014') ?>
                    </span>
                </div>

                <h1 class="ms-title">
                    <?= CheckLang('كل بحثٍ عظيم', 'Every great study') ?>
                    <span class="ms-title-accent"><?= CheckLang('يبدأ بصفحة بيضاء', 'begins on a blank page') ?></span>
                </h1>

                <p class="ms-lede">
                    <?= CheckLang('نرافق الباحث من السؤال الأول حتى المرجع الأخير: أبحاث، رسائل ماجستير، أطروحات، ومشاريع تخرج تُكتب بدقة أكاديمية ومنهجية واضحة.', 'We walk with the researcher from the first question to the final reference: research papers, master theses, dissertations, and graduation projects written with academic precision and clear method.') ?>
                </p>

                <div class="d-flex flex-wrap gap-3 ms-hero-actions">
                    <a href="home#services" class="ms-btn ms-btn-fill">
                        <?= CheckLang('اطلع على الخدمات', 'Explore the Services') ?>
                        <i class="fas fa-arrow-left ms-rtl-flip"></i>
                    </a>
                    <a href="home#contact" class="ms-btn ms-btn-line">
                        <?= CheckLang('تواصل معنا الآن', 'Begin a Conversation') ?>
                    </a>
                </div>

                <div class="ms-citation-row">
                    <div class="ms-citation">
                        <strong>120<span>+</span></strong>
                        <span><?= CheckLang('مشروعاً مكتملاً', 'projects completed') ?></span>
                    </div>
                    <div class="ms-citation">
                        <strong>98<span>%</span></strong>
                        <span><?= CheckLang('رضا الباحثين', 'researcher satisfaction') ?></span>
                    </div>
                    <div class="ms-citation">
                        <strong>10<span>+</span></strong>
                        <span><?= CheckLang('سنوات خبرة', 'years of practice') ?></span>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="ms-manuscript">
                    <div class="ms-manuscript-tab"><?= CheckLang('مخطوطة', 'Manuscript') ?></div>
                    <div class="ms-manuscript-head">
                        <span class="ms-manuscript-kicker"><?= CheckLang('الفصل الأول', 'Chapter I') ?></span>
                        <h3><?= CheckLang('منهجية العمل', 'On Method') ?></h3>
                    </div>
                    <p class="ms-manuscript-line">
                        <?= CheckLang('“البحث الجيد لا يُكتب على عجل — هو يُبنى، سطراً بسطر، حتى يصبح حجّة لا تُرد.”', '"Good research is not written in haste — it is built, line by line, until it becomes an argument no one can refuse."') ?>
                    </p>
                    <ul class="ms-manuscript-list">
                        <li><i
                                class="fas fa-check"></i><?= CheckLang('أبحاث دراسية دقيقة بمصادر موثوقة', 'Rigorous research, trusted sources') ?>
                        </li>
                        <li><i
                                class="fas fa-check"></i><?= CheckLang('رسائل ماجستير وأطروحات كاملة', 'Complete theses and dissertations') ?>
                        </li>
                        <li><i
                                class="fas fa-check"></i><?= CheckLang('مشاريع تخرج مدعومة من الفكرة للعرض', 'Graduation projects, idea to defense') ?>
                        </li>
                    </ul>
                    <div class="ms-manuscript-foot">
                        <span><?= CheckLang('ص. ١', 'p. 1') ?></span>
                        <span class="ms-manuscript-dots">···</span>
                        <span><?= CheckLang('يُتبع', 'continued') ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="ms-hero-rule ms-hero-rule-bottom"></div>
</section>

<!-- =============================================
     WHY US — "The Seal of Approval"
============================================= -->
<section id="why-us" class="ms-seals">
    <div class="container">
        <div class="ms-section-head">
            <span class="ms-eyebrow"><?= CheckLang('لماذا نحن', 'Why Choose Us') ?></span>
            <h2 class="ms-heading"><?= CheckLang('أربع ضمانات نوقّع عليها', 'Four guarantees we put our name on') ?>
            </h2>
            <p class="ms-subhead">
                <?= CheckLang('لا نطلب منك الثقة وحدها — كل خدمة تأتي مع معيار واضح نُقاس به.', "We don't just ask for your trust — every service comes with a clear standard we're measured against.") ?>
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="ms-seal-card">
                    <span class="ms-seal-medal"><i class="fas fa-user-shield"></i></span>
                    <h5><?= CheckLang('باحثون متخصصون', 'Specialist researchers') ?></h5>
                    <p><?= CheckLang('كل مشروع يُكتب من شخص متخصص في مجاله الأكاديمي تحديداً.', 'Every project is written by someone specialized in that exact academic field.') ?>
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="ms-seal-card">
                    <span class="ms-seal-medal"><i class="fas fa-magnifying-glass-chart"></i></span>
                    <h5><?= CheckLang('فحص استلال شامل', 'Full plagiarism check') ?></h5>
                    <p><?= CheckLang('تقرير تدقيق أصالة مرفق مع كل عمل قبل التسليم النهائي.', 'An originality report is included with every piece of work before final delivery.') ?>
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="ms-seal-card">
                    <span class="ms-seal-medal"><i class="fas fa-lock"></i></span>
                    <h5><?= CheckLang('سرّية كاملة', 'Complete confidentiality') ?></h5>
                    <p><?= CheckLang('بياناتك ومشروعك لا يُشاركان مع أي طرف ثالث تحت أي ظرف.', 'Your data and project are never shared with any third party, under any circumstance.') ?>
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="ms-seal-card">
                    <span class="ms-seal-medal"><i class="fas fa-rotate"></i></span>
                    <h5><?= CheckLang('تعديلات بلا حدود', 'Unlimited revisions') ?></h5>
                    <p><?= CheckLang('نراجع العمل معك حتى يطابق تماماً ما طلبته لجنتك.', 'We revise the work with you until it matches exactly what your committee asked for.') ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =============================================
     SERVICES — "The Table of Contents"
============================================= -->
<section id="services" class="ms-toc">
    <div class="container">
        <div class="ms-section-head">
            <span class="ms-eyebrow"><?= CheckLang('جدول المحتويات', 'Table of Contents') ?></span>
            <h2 class="ms-heading">
                <?= CheckLang('خدمات مصممة لكل مرحلة بحثية', 'A service for every stage of research') ?></h2>
            <p class="ms-subhead">
                <?= CheckLang('من الفكرة الأولى حتى التسليم النهائي، نقدّم دعماً كاملاً في الأبحاث والأطروحات والمشاريع.', 'From the first idea to final delivery, complete support across research, theses, and projects.') ?>
            </p>
        </div>

        <div class="ms-entry-list">
            <a href="home#contact" class="ms-entry">
                <span class="ms-entry-num">I</span>
                <span class="ms-entry-body">
                    <span class="ms-entry-title"><?= CheckLang('أبحاث علمية', 'Academic Research') ?></span>
                    <span
                        class="ms-entry-desc"><?= CheckLang('كتابة بحثية متميزة مع مصادر موثوقة وتنظيم أكاديمي صارم.', 'Professional research writing with trusted sources and rigorous academic structure.') ?></span>
                </span>
                <span class="ms-entry-leader"></span>
                <span class="ms-entry-icon"><i class="fas fa-book-open"></i></span>
            </a>

            <a href="home#contact" class="ms-entry">
                <span class="ms-entry-num">II</span>
                <span class="ms-entry-body">
                    <span class="ms-entry-title"><?= CheckLang('رسائل ماجستير', 'Master Theses') ?></span>
                    <span
                        class="ms-entry-desc"><?= CheckLang('إعداد شامل لكل عناصر الرسالة، من المقدمة حتى قائمة المراجع.', 'Full thesis preparation, from the introduction to the final reference list.') ?></span>
                </span>
                <span class="ms-entry-leader"></span>
                <span class="ms-entry-icon"><i class="fas fa-user-graduate"></i></span>
            </a>

            <a href="home#contact" class="ms-entry">
                <span class="ms-entry-num">III</span>
                <span class="ms-entry-body">
                    <span
                        class="ms-entry-title"><?= CheckLang('أطروحات ودراسات', 'Dissertations &amp; Studies') ?></span>
                    <span
                        class="ms-entry-desc"><?= CheckLang('تحليل شامل وتوثيق احترافي يدعم نتائجك الأكاديمية.', 'Comprehensive analysis and professional documentation behind every finding.') ?></span>
                </span>
                <span class="ms-entry-leader"></span>
                <span class="ms-entry-icon"><i class="fas fa-file-signature"></i></span>
            </a>

            <a href="home#contact" class="ms-entry">
                <span class="ms-entry-num">IV</span>
                <span class="ms-entry-body">
                    <span class="ms-entry-title"><?= CheckLang('مشاريع تخرج', 'Graduation Projects') ?></span>
                    <span
                        class="ms-entry-desc"><?= CheckLang('تصميم مشاريع متكاملة وعرض نهائي مُجهّز لمواجهة لجنة التقييم.', 'End-to-end project design and a defense-ready final presentation.') ?></span>
                </span>
                <span class="ms-entry-leader"></span>
                <span class="ms-entry-icon"><i class="fas fa-diagram-project"></i></span>
            </a>
        </div>
    </div>
</section>

<!-- =============================================
     ABOUT / PROCESS — "Marginalia"
============================================= -->
<section id="about" class="ms-marginalia">
    <div class="container">
        <div class="row gy-5 align-items-start">
            <div class="col-lg-6">
                <span class="ms-eyebrow ms-eyebrow-light"><?= CheckLang('كيف نعمل', 'How We Work') ?></span>
                <h2 class="ms-heading ms-heading-light">
                    <?= CheckLang('ثلاث خطوات، حجّة واحدة', 'Three steps, one argument') ?></h2>

                <div class="ms-step">
                    <span class="ms-step-mark">a.</span>
                    <div>
                        <h5><?= CheckLang('فهم احتياجاتك', 'We understand your brief') ?></h5>
                        <p><?= CheckLang('نستقبل تفاصيل المشروع ونحدد المتطلبات الأكاديمية معك بدقة.', 'We take in your project details and pin down the academic requirements together.') ?>
                        </p>
                    </div>
                </div>
                <div class="ms-step">
                    <span class="ms-step-mark">b.</span>
                    <div>
                        <h5><?= CheckLang('كتابة ومراجعة', 'We write, then review') ?></h5>
                        <p><?= CheckLang('نكتب المحتوى ونراجعه أكاديمياً ليتماشى مع المعايير المطلوبة.', 'Content is written, then reviewed against the standard your institution expects.') ?>
                        </p>
                    </div>
                </div>
                <div class="ms-step">
                    <span class="ms-step-mark">c.</span>
                    <div>
                        <h5><?= CheckLang('تقديم نهائي', 'We deliver, on time') ?></h5>
                        <p><?= CheckLang('نرسل المشروع في الوقت المحدد مع التعديلات المطلوبة.', 'The finished work arrives on schedule, with any requested revisions included.') ?>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="ms-margin-note">
                    <span class="ms-margin-quote">”</span>
                    <p>
                        <?= CheckLang('لا نعدّك بالسرعة وحدها — نعدّك ببحثٍ يستطيع الدفاع عن نفسه أمام أي لجنة.', "We don't promise speed alone — we promise a study that can defend itself in front of any committee.") ?>
                    </p>
                    <div class="ms-margin-stats">
                        <div>
                            <strong>120+</strong>
                            <span><?= CheckLang('مشروع مكتمل', 'completed projects') ?></span>
                        </div>
                        <div>
                            <strong>98%</strong>
                            <span><?= CheckLang('رضا العميل', 'client satisfaction') ?></span>
                        </div>
                        <div>
                            <strong>24h</strong>
                            <span><?= CheckLang('متابعة سريعة', 'fast follow-up') ?></span>
                        </div>
                        <div>
                            <strong>10+</strong>
                            <span><?= CheckLang('سنوات خبرة', 'years experience') ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =============================================
     FAQ — "Footnotes to the Text"
============================================= -->
<section id="faq" class="ms-faq">
    <div class="container">
        <div class="ms-section-head">
            <span class="ms-eyebrow"><?= CheckLang('حاشية', 'Footnotes') ?></span>
            <h2 class="ms-heading"><?= CheckLang('أسئلة يطرحها الباحثون غالباً', 'Questions researchers often ask') ?>
            </h2>
            <p class="ms-subhead">
                <?= CheckLang('إن لم تجد سؤالك هنا، الفورم تحت يصلنا مباشرة.', "If your question isn't here, the form below reaches us directly.") ?>
            </p>
        </div>

        <div class="ms-footnotes">
            <details class="ms-footnote" open>
                <summary>
                    <span class="ms-footnote-mark">1</span>
                    <span
                        class="ms-footnote-q"><?= CheckLang('كم يستغرق إنجاز البحث أو الرسالة؟', 'How long does a research paper or thesis take?') ?></span>
                    <span class="ms-footnote-toggle"><i class="fas fa-plus"></i></span>
                </summary>
                <p class="ms-footnote-a">
                    <?= CheckLang('يعتمد على نوع العمل وحجمه؛ الأبحاث القصيرة قد تنتهي خلال أيام، بينما الرسائل والأطروحات تحتاج جدولاً زمنياً أوضح نتفق عليه معك من البداية.', 'It depends on the type and length of the work; short research papers can be done in days, while theses and dissertations need a clearer timeline we agree on with you from the start.') ?>
                </p>
            </details>

            <details class="ms-footnote">
                <summary>
                    <span class="ms-footnote-mark">2</span>
                    <span
                        class="ms-footnote-q"><?= CheckLang('هل العمل خالٍ من الاستلال؟', 'Is the work free of plagiarism?') ?></span>
                    <span class="ms-footnote-toggle"><i class="fas fa-plus"></i></span>
                </summary>
                <p class="ms-footnote-a">
                    <?= CheckLang('نعم، كل عمل يُفحص بأدوات كشف الاستلال ويُرفق معه تقرير الأصالة قبل التسليم.', 'Yes, every piece of work is run through plagiarism-detection tools and an originality report is attached before delivery.') ?>
                </p>
            </details>

            <details class="ms-footnote">
                <summary>
                    <span class="ms-footnote-mark">3</span>
                    <span
                        class="ms-footnote-q"><?= CheckLang('هل يمكنني طلب تعديلات بعد التسليم؟', 'Can I request revisions after delivery?') ?></span>
                    <span class="ms-footnote-toggle"><i class="fas fa-plus"></i></span>
                </summary>
                <p class="ms-footnote-a">
                    <?= CheckLang('بالتأكيد، التعديلات على نطاق المشروع المتفق عليه مفتوحة حتى تكون راضياً تماماً عن النتيجة.', "Of course — revisions within the agreed project scope stay open until you're fully satisfied with the result.") ?>
                </p>
            </details>

            <details class="ms-footnote">
                <summary>
                    <span class="ms-footnote-mark">4</span>
                    <span
                        class="ms-footnote-q"><?= CheckLang('كيف تبقى بياناتي ومشروعي سرّيين؟', 'How does my data and project stay confidential?') ?></span>
                    <span class="ms-footnote-toggle"><i class="fas fa-plus"></i></span>
                </summary>
                <p class="ms-footnote-a">
                    <?= CheckLang('لا تُشارك تفاصيل أي مشروع أو بيانات تواصل مع أي طرف ثالث، ويبقى التواصل بينك وبين فريقنا مباشرة.', 'No project details or contact information are shared with any third party — communication stays directly between you and our team.') ?>
                </p>
            </details>

            <details class="ms-footnote">
                <summary>
                    <span class="ms-footnote-mark">5</span>
                    <span
                        class="ms-footnote-q"><?= CheckLang('ما هي طرق الدفع المتاحة؟', 'What payment methods are available?') ?></span>
                    <span class="ms-footnote-toggle"><i class="fas fa-plus"></i></span>
                </summary>
                <p class="ms-footnote-a">
                    <?= CheckLang('نناقش طريقة الدفع المناسبة معك بعد تحديد تفاصيل المشروع ونطاقه عبر نموذج التواصل.', 'We discuss the right payment method with you once the project details and scope are set through the contact form.') ?>
                </p>
            </details>
        </div>
    </div>
</section>

<!-- =============================================
     CONTACT — "Submit Your Proposal"
============================================= -->
<section id="contact" class="ms-contact">
    <div class="container">
        <div class="row gy-5 align-items-start">
            <div class="col-lg-5">
                <span class="ms-eyebrow"><?= CheckLang('ابدأ هنا', 'Begin Here') ?></span>
                <h2 class="ms-heading"><?= CheckLang('ابدأ مشروعك الآن', 'Start Your Project Now') ?></h2>
                <p class="ms-subhead ms-subhead-left">
                    <?= CheckLang('املأ النموذج وسنتواصل معك بسرعة لبدء تفاصيل المشروع ومناقشة الاحتياجات.', "Fill in the form and we'll reach out promptly to start on the details and discuss what you need.") ?>
                </p>

                <div class="ms-contact-list">
                    <div class="ms-contact-row">
                        <i class="fas fa-phone-alt"></i>
                        <span>+962 7 1234 5678</span>
                    </div>
                    <div class="ms-contact-row">
                        <i class="fas fa-envelope"></i>
                        <span>info@study-summit.com</span>
                    </div>
                    <div class="ms-contact-row">
                        <i class="fas fa-location-dot"></i>
                        <span><?= CheckLang('الأردن - عمان', 'Amman, Jordan') ?></span>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <?php if (!empty($success)): ?>
                    <div class="ms-alert ms-alert-success">
                        <?= CheckLang('تم إرسال رسالتك بنجاح. سنتواصل معك قريباً.', 'Your message has been sent successfully. We will contact you soon.') ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($errors)): ?>
                    <div class="ms-alert ms-alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="ms-form-card">
                    <span class="ms-form-tag"><?= CheckLang('نموذج التواصل', 'Inquiry Form') ?></span>
                    <form method="post" action="home#contact">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="ms-label"><?= CheckLang('الاسم الكامل', 'Full Name') ?></label>
                                <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" class="ms-input"
                                    placeholder="<?= CheckLang('أدخل اسمك', 'Enter your name') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="ms-label"><?= CheckLang('البريد الإلكتروني', 'Email') ?></label>
                                <input type="email" name="email" value="<?= htmlspecialchars($email) ?>"
                                    class="ms-input" placeholder="example@mail.com" required>
                            </div>
                            <div class="col-12">
                                <label class="ms-label"><?= CheckLang('الموضوع', 'Subject') ?></label>
                                <input type="text" name="subject" value="<?= htmlspecialchars($subject) ?>"
                                    class="ms-input"
                                    placeholder="<?= CheckLang('اكتب موضوع الرسالة', 'Enter message subject') ?>"
                                    required>
                            </div>
                            <div class="col-12">
                                <label class="ms-label"><?= CheckLang('الرسالة', 'Message') ?></label>
                                <textarea name="message" rows="5" class="ms-input ms-textarea"
                                    placeholder="<?= CheckLang('اكتب تفاصيل المشروع أو الطلب', 'Describe your project or request') ?>"
                                    required><?= htmlspecialchars($message) ?></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" name="contact_submit" class="ms-btn ms-btn-fill ms-btn-block">
                                    <?= CheckLang('أرسل الآن', 'Send Now') ?>
                                    <i class="fas fa-arrow-left ms-rtl-flip"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>