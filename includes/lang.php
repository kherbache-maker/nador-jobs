<?php
/**
 * Nador Jobs - Trilingual Dictionary (FR default, AR RTL, EN)
 */

$NJ_SUPPORTED_LANGS = ['fr', 'ar', 'en'];

function nj_detect_lang(): string {
    global $NJ_SUPPORTED_LANGS;

    if (isset($_GET['lang']) && in_array($_GET['lang'], $NJ_SUPPORTED_LANGS, true)) {
        $lang = $_GET['lang'];
        $_SESSION['lang'] = $lang;
        if (!headers_sent()) {
            setcookie('nj_lang', $lang, [
                'expires'  => time() + 60 * 60 * 24 * 365,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }
        return $lang;
    }

    if (isset($_SESSION['lang']) && in_array($_SESSION['lang'], $NJ_SUPPORTED_LANGS, true)) {
        return $_SESSION['lang'];
    }

    if (isset($_COOKIE['nj_lang']) && in_array($_COOKIE['nj_lang'], $NJ_SUPPORTED_LANGS, true)) {
        $_SESSION['lang'] = $_COOKIE['nj_lang'];
        return $_COOKIE['nj_lang'];
    }

    return 'fr';
}

function nj_lang(): string {
    static $lang = null;
    if ($lang === null) {
        $lang = nj_detect_lang();
    }
    return $lang;
}

function nj_dir(): string {
    return nj_lang() === 'ar' ? 'rtl' : 'ltr';
}

function nj_lang_url(string $code): string {
    $params = $_GET;
    $params['lang'] = $code;
    $path = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    return htmlspecialchars($path . '?' . http_build_query($params), ENT_QUOTES, 'UTF-8');
}

function nj_translations(): array {
    static $dict = null;
    if ($dict !== null) {
        return $dict;
    }

    $dict = [
        // General / Brand
        'brand_name' => [
            'fr' => 'Nador Jobs',
            'ar' => 'ناظور جوبز',
            'en' => 'Nador Jobs',
        ],
        'brand_tagline' => [
            'fr' => 'La plateforme locale qui connecte les étudiants aux entreprises de Nador.',
            'ar' => 'المنصة المحلية التي تربط الطلبة بالشركات والمقاولات في الناظور.',
            'en' => 'The local platform connecting students with companies in Nador.',
        ],
        'nav_home' => ['fr' => 'Accueil', 'ar' => 'الرئيسية', 'en' => 'Home'],
        'nav_offers' => ['fr' => 'Offres', 'ar' => 'العروض', 'en' => 'Offers'],
        'nav_my_cv' => ['fr' => 'Mon CV', 'ar' => 'سيرتي الذاتية', 'en' => 'My CV'],
        'nav_my_apps' => ['fr' => 'Mes candidatures', 'ar' => 'ترشيحاتي', 'en' => 'My applications'],
        'nav_publish' => ['fr' => 'Publier une offre', 'ar' => 'نشر عرض', 'en' => 'Post offer'],
        'nav_my_offers' => ['fr' => 'Mes offres', 'ar' => 'عروضي', 'en' => 'My offers'],
        'nav_apps' => ['fr' => 'Candidatures', 'ar' => 'الترشيحات', 'en' => 'Applications'],
        'nav_dashboard' => ['fr' => 'Tableau de bord', 'ar' => 'لوحة التحكم', 'en' => 'Dashboard'],
        'nav_login' => ['fr' => 'Connexion', 'ar' => 'تسجيل الدخول', 'en' => 'Sign in'],
        'nav_reg_student' => ['fr' => 'Étudiant', 'ar' => 'طالب', 'en' => 'Student'],
        'nav_reg_company' => ['fr' => 'Entreprise', 'ar' => 'شركة', 'en' => 'Company'],
        'nav_logout' => ['fr' => 'Déconnexion', 'ar' => 'تسجيل الخروج', 'en' => 'Log out'],
        'toggle_theme' => ['fr' => 'Changer de thème', 'ar' => 'تغيير المظهر', 'en' => 'Toggle theme'],
        'back' => ['fr' => 'Retour', 'ar' => 'رجوع', 'en' => 'Back'],
        'cancel' => ['fr' => 'Annuler', 'ar' => 'إلغاء', 'en' => 'Cancel'],
        'confirm' => ['fr' => 'Confirmer', 'ar' => 'تأكيد', 'en' => 'Confirm'],
        'close' => ['fr' => 'Fermer', 'ar' => 'إغلاق', 'en' => 'Close'],
        'save' => ['fr' => 'Enregistrer', 'ar' => 'حفظ التغييرات', 'en' => 'Save changes'],
        'edit' => ['fr' => 'Modifier', 'ar' => 'تعديل', 'en' => 'Edit'],
        'delete' => ['fr' => 'Supprimer', 'ar' => 'حذف', 'en' => 'Delete'],
        'view_all' => ['fr' => 'Voir tout', 'ar' => 'عرض الكل', 'en' => 'View all'],
        'view_details' => ['fr' => 'Voir détails', 'ar' => 'عرض التفاصيل', 'en' => 'View details'],
        'not_specified' => ['fr' => 'Non précisé', 'ar' => 'غير محدد', 'en' => 'Not specified'],
        'csrf_error' => [
            'fr' => 'Session expirée ou requête invalide. Veuillez réessayer.',
            'ar' => 'انتهت صلاحية الجلسة أو الطلب غير صالح. يرجى المحاولة مرة أخرى.',
            'en' => 'Session expired or invalid request. Please try again.',
        ],
        'db_error' => [
            'fr' => 'Service temporairement indisponible. Veuillez réessayer dans quelques instants.',
            'ar' => 'الخدمة غير متوفرة مؤقتاً. يرجى المحاولة بعد قليل.',
            'en' => 'Service temporarily unavailable. Please try again shortly.',
        ],
        'footer_rights' => [
            'fr' => 'Tous droits réservés.',
            'ar' => 'جميع الحقوق محفوظة.',
            'en' => 'All rights reserved.',
        ],
        'footer_made' => [
            'fr' => 'Conçu pour les étudiants et entreprises de Nador & l\'Oriental',
            'ar' => 'صُممت لطلبة وشركات الناظور والجهة الشرقية',
            'en' => 'Built for students & companies in Nador & Oriental region',
        ],
        'footer_links' => ['fr' => 'Navigation', 'ar' => 'روابط سريعة', 'en' => 'Quick links'],
        'footer_accounts' => ['fr' => 'Comptes', 'ar' => 'الحسابات', 'en' => 'Accounts'],

        // Statuses
        'status_en_attente' => ['fr' => 'En attente', 'ar' => 'قيد الانتظار', 'en' => 'Pending'],
        'status_accepte' => ['fr' => 'Acceptée', 'ar' => 'مقبول', 'en' => 'Accepted'],
        'status_refuse' => ['fr' => 'Refusée', 'ar' => 'مرفوض', 'en' => 'Rejected'],
        'status_all' => ['fr' => 'Toutes', 'ar' => 'الكل', 'en' => 'All'],

        // Landing Page
        'hero_badge' => [
            'fr' => 'Stages & Opportunités à Nador',
            'ar' => 'تداريب وفرص عمل في الناظور',
            'en' => 'Internships & Opportunities in Nador',
        ],
        'hero_title_1' => [
            'fr' => 'Lancez votre carrière',
            'ar' => 'ابدأ مسارك المهني',
            'en' => 'Launch your career',
        ],
        'hero_title_highlight' => [
            'fr' => 'au cœur de Nador',
            'ar' => 'في قلب الناظور',
            'en' => 'in the heart of Nador',
        ],
        'hero_subtitle' => [
            'fr' => 'Découvrez des stages et opportunités locales, postulez en un clic avec votre CV PDF et suivez vos candidatures en temps réel.',
            'ar' => 'اكتشف فرص التدريب والعمل المحلية، قدّم ترشيحك بنقرة واحدة مع سيرتك الذاتية بصيغة PDF وتابع حالة طلباتك مباشرة.',
            'en' => 'Discover local internships and opportunities, apply in one click with your PDF resume, and track applications in real time.',
        ],
        'hero_cta_student' => [
            'fr' => 'Je suis étudiant',
            'ar' => 'أنا طالب',
            'en' => 'I am a student',
        ],
        'hero_cta_company' => [
            'fr' => 'Je suis une entreprise',
            'ar' => 'أنا شركة',
            'en' => 'I am a company',
        ],
        'hero_cta_dash' => [
            'fr' => 'Accéder à mon espace',
            'ar' => 'الدخول إلى حسابي',
            'en' => 'Go to my workspace',
        ],
        'stat_offers' => ['fr' => 'Offres publiées', 'ar' => 'عروض منشورة', 'en' => 'Published offers'],
        'stat_companies' => ['fr' => 'Entreprises', 'ar' => 'شركات مسجلة', 'en' => 'Companies'],
        'stat_students' => ['fr' => 'Étudiants', 'ar' => 'طلبة مسجلين', 'en' => 'Students'],
        'stat_apps' => ['fr' => 'Candidatures', 'ar' => 'ترشيحات', 'en' => 'Applications'],
        'how_title' => ['fr' => 'Comment ça marche ?', 'ar' => 'كيف تعمل المنصة؟', 'en' => 'How it works'],
        'how_subtitle' => [
            'fr' => 'Une expérience simple, rapide et fluide pour les étudiants comme pour les recruteurs.',
            'ar' => 'تجربة بسيطة وسريعة وسلسة للطلبة وللشركات على حد سواء.',
            'en' => 'A simple, fast, and smooth experience for both students and recruiters.',
        ],
        'step1_title' => ['fr' => '1. Créez votre profil', 'ar' => '1. أنشئ حسابك', 'en' => '1. Create your profile'],
        'step1_desc' => [
            'fr' => 'Inscrivez-vous en quelques secondes en tant qu\'étudiant ou entreprise locale.',
            'ar' => 'سجّل خلال ثوانٍ كطالب أو كشركة محلية في الناظور.',
            'en' => 'Sign up in seconds as a student or a local company.',
        ],
        'step2_title' => ['fr' => '2. Publiez ou postulez', 'ar' => '2. انشر أو قدّم ترشيحك', 'en' => '2. Post or apply'],
        'step2_desc' => [
            'fr' => 'Ajoutez votre CV PDF ou publiez vos offres de stage avec tous les détails.',
            'ar' => 'أضف سيرتك الذاتية بصيغة PDF أو انشر عروض التدريب بكامل التفاصيل.',
            'en' => 'Upload your PDF resume or publish internship offers with full details.',
        ],
        'step3_title' => ['fr' => '3. Suivez vos réponses', 'ar' => '3. تابع الردود مباشرة', 'en' => '3. Track responses'],
        'step3_desc' => [
            'fr' => 'Recevez des candidatures qualifiées et consultez l\'avancement en temps réel.',
            'ar' => 'استقبل ترشيحات مناسبة وتابع حالة كل طلب بكل سهولة ووضوح.',
            'en' => 'Review qualified candidates and track every application status live.',
        ],
        'latest_offers_title' => ['fr' => 'Dernières offres publiées', 'ar' => 'أحدث العروض المنشورة', 'en' => 'Latest published offers'],
        'latest_offers_sub' => [
            'fr' => 'Aperçu des opportunités récentes proposées par nos entreprises partenaires.',
            'ar' => 'نظرة على أحدث الفرص المتاحة من طرف الشركات الشريكة.',
            'en' => 'Preview of recent opportunities shared by partner companies.',
        ],
        'no_offers_yet' => [
            'fr' => 'Aucune offre publiée pour le moment. Revenez bientôt !',
            'ar' => 'لا توجد عروض منشورة حالياً. عُد قريباً!',
            'en' => 'No offers published yet. Check back soon!',
        ],
        'cta_title' => [
            'fr' => 'Prêt à trouver votre prochain stage ?',
            'ar' => 'مستعد للعثور على فرصتك القادمة؟',
            'en' => 'Ready to find your next internship?',
        ],
        'cta_sub' => [
            'fr' => 'Rejoignez la communauté Nador Jobs gratuitement et démarrez dès aujourd\'hui.',
            'ar' => 'انضم إلى مجتمع ناظور جوبز مجاناً وابدأ رحلتك اليوم.',
            'en' => 'Join the Nador Jobs community for free and get started today.',
        ],
        'preview_card_1' => ['fr' => 'CV PDF vérifié', 'ar' => 'سيرة ذاتية PDF آمنة', 'en' => 'Verified PDF CV'],
        'preview_card_2' => ['fr' => 'Suivi en temps réel', 'ar' => 'تتبع مباشر', 'en' => 'Real-time tracking'],
        'preview_card_3' => ['fr' => '100% Gratuit', 'ar' => 'مجاني 100%', 'en' => '100% Free'],
        'preview_mock_title' => ['fr' => 'Développeur Web Full-Stack', 'ar' => 'مطور ويب متكامل', 'en' => 'Full-Stack Web Developer'],
        'preview_mock_co' => ['fr' => 'Nador Digital Lab', 'ar' => 'مختبر الناظور الرقمي', 'en' => 'Nador Digital Lab'],
        'preview_mock_dur' => ['fr' => '2 mois', 'ar' => 'شهران', 'en' => '2 months'],
        'preview_mock_city' => ['fr' => 'Nador', 'ar' => 'الناظور', 'en' => 'Nador'],
        'preview_mock_tag' => ['fr' => 'Nouveau', 'ar' => 'جديد', 'en' => 'New'],

        // Auth
        'login_title' => ['fr' => 'Connexion', 'ar' => 'تسجيل الدخول', 'en' => 'Sign in'],
        'login_subtitle' => [
            'fr' => 'Heureux de vous revoir sur Nador Jobs.',
            'ar' => 'مرحباً بعودتك إلى ناظور جوبز.',
            'en' => 'Welcome back to Nador Jobs.',
        ],
        'auth_aside_title' => [
            'fr' => 'Votre passerelle vers les talents et opportunités de Nador.',
            'ar' => 'بوابتك نحو الكفاءات وفرص التدريب في الناظور.',
            'en' => 'Your gateway to talent and opportunities in Nador.',
        ],
        'auth_aside_desc' => [
            'fr' => 'Connectez-vous pour gérer vos offres, déposer votre CV et suivre chaque candidature en un seul endroit.',
            'ar' => 'سجّل الدخول لإدارة عروضك، رفع سيرتك الذاتية، ومتابعة جميع الترشيحات في مكان واحد.',
            'en' => 'Sign in to manage offers, upload your CV, and track every application in one place.',
        ],
        'email' => ['fr' => 'Adresse email', 'ar' => 'البريد الإلكتروني', 'en' => 'Email address'],
        'email_ph' => ['fr' => 'exemple@email.com', 'ar' => 'example@email.com', 'en' => 'example@email.com'],
        'password' => ['fr' => 'Mot de passe', 'ar' => 'كلمة المرور', 'en' => 'Password'],
        'password_ph' => ['fr' => '••••••••', 'ar' => '••••••••', 'en' => '••••••••'],
        'login_btn' => ['fr' => 'Se connecter', 'ar' => 'دخول', 'en' => 'Sign in'],
        'login_error' => [
            'fr' => 'Email ou mot de passe incorrect.',
            'ar' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.',
            'en' => 'Invalid email or password.',
        ],
        'no_account' => ['fr' => 'Pas encore de compte ?', 'ar' => 'ليس لديك حساب بعد؟', 'en' => 'Don\'t have an account?'],
        'have_account' => ['fr' => 'Vous avez déjà un compte ?', 'ar' => 'لديك حساب بالفعل؟', 'en' => 'Already have an account?'],
        'reg_student_title' => ['fr' => 'Inscription Étudiant', 'ar' => 'تسجيل حساب طالب', 'en' => 'Student Registration'],
        'reg_student_sub' => [
            'fr' => 'Créez votre compte pour postuler aux meilleurs stages à Nador.',
            'ar' => 'أنشئ حسابك للتقديم على أفضل فرص التدريب في الناظور.',
            'en' => 'Create your account to apply to the best internships in Nador.',
        ],
        'reg_company_title' => ['fr' => 'Inscription Entreprise', 'ar' => 'تسجيل حساب شركة', 'en' => 'Company Registration'],
        'reg_company_sub' => [
            'fr' => 'Publiez vos offres et trouvez les meilleurs étudiants locaux.',
            'ar' => 'انشر عروضك واعثر على أفضل الطلبة والمواهب المحلية.',
            'en' => 'Post your offers and discover top local student talent.',
        ],
        'full_name' => ['fr' => 'Nom complet', 'ar' => 'الاسم الكامل', 'en' => 'Full name'],
        'full_name_ph' => ['fr' => 'Ex : Youssef Kherbache', 'ar' => 'مثال: يوسف خرباش', 'en' => 'e.g. Youssef Kherbache'],
        'field_study' => ['fr' => 'Filière / Domaine', 'ar' => 'التخصص / الشعبة', 'en' => 'Field of study'],
        'field_study_ph' => ['fr' => 'Ex : Développement Digital', 'ar' => 'مثال: التطوير الرقمي', 'en' => 'e.g. Digital Development'],
        'company_name' => ['fr' => 'Nom de l\'entreprise', 'ar' => 'اسم الشركة', 'en' => 'Company name'],
        'company_name_ph' => ['fr' => 'Ex : Nador Tech SARL', 'ar' => 'مثال: ناظور تيك', 'en' => 'e.g. Nador Tech Ltd'],
        'sector' => ['fr' => 'Secteur d\'activité', 'ar' => 'قطاع النشاط', 'en' => 'Industry sector'],
        'sector_ph' => ['fr' => 'Ex : Informatique, Commerce...', 'ar' => 'مثال: المعلوميات، التجارة...', 'en' => 'e.g. IT, Commerce...'],
        'city' => ['fr' => 'Ville', 'ar' => 'المدينة', 'en' => 'City'],
        'city_ph' => ['fr' => 'Ex : Nador', 'ar' => 'مثال: الناظور', 'en' => 'e.g. Nador'],
        'signup_btn' => ['fr' => 'Créer mon compte', 'ar' => 'إنشاء الحساب', 'en' => 'Create account'],
        'show_pw' => ['fr' => 'Afficher', 'ar' => 'إظهار', 'en' => 'Show'],
        'hide_pw' => ['fr' => 'Masquer', 'ar' => 'إخفاء', 'en' => 'Hide'],
        'pw_hint' => ['fr' => 'Minimum 8 caractères', 'ar' => '8 أحرف على الأقل', 'en' => 'At least 8 characters'],
        'pw_weak' => ['fr' => 'Faible', 'ar' => 'ضعيفة', 'en' => 'Weak'],
        'pw_medium' => ['fr' => 'Moyenne', 'ar' => 'متوسطة', 'en' => 'Medium'],
        'pw_strong' => ['fr' => 'Forte', 'ar' => 'قوية', 'en' => 'Strong'],
        'err_name_req' => ['fr' => 'Le nom est obligatoire.', 'ar' => 'الاسم إجباري.', 'en' => 'Name is required.'],
        'err_company_req' => [
            'fr' => 'Le nom de l\'entreprise est obligatoire.',
            'ar' => 'اسم الشركة إجباري.',
            'en' => 'Company name is required.',
        ],
        'err_email_invalid' => [
            'fr' => 'Veuillez saisir une adresse email valide.',
            'ar' => 'يرجى إدخال بريد إلكتروني صحيح.',
            'en' => 'Please enter a valid email address.',
        ],
        'err_pw_short' => [
            'fr' => 'Mot de passe trop court (8 caractères minimum).',
            'ar' => 'كلمة المرور قصيرة جداً (8 أحرف على الأقل).',
            'en' => 'Password is too short (minimum 8 characters).',
        ],
        'err_email_exists' => [
            'fr' => 'Cet email est déjà utilisé.',
            'ar' => 'هذا البريد الإلكتروني مسجل مسبقاً.',
            'en' => 'This email is already registered.',
        ],
        'account_created' => [
            'fr' => 'Compte créé avec succès ! Vous pouvez maintenant vous connecter.',
            'ar' => 'تم إنشاء الحساب بنجاح! يمكنك الآن تسجيل الدخول.',
            'en' => 'Account created successfully! You can now sign in.',
        ],
        'admin_unavailable' => [
            'fr' => 'L\'espace administrateur n\'est pas encore disponible.',
            'ar' => 'لوحة الإدارة غير متوفرة حالياً.',
            'en' => 'The admin panel is not available yet.',
        ],

        // Student Dashboard & Pages
        'student_space' => ['fr' => 'Espace étudiant', 'ar' => 'فضاء الطالب', 'en' => 'Student workspace'],
        'welcome_user' => ['fr' => 'Bonjour', 'ar' => 'مرحباً', 'en' => 'Welcome back'],
        'student_dash_sub' => [
            'fr' => 'Suivez vos candidatures, mettez à jour votre CV et explorez les nouvelles offres.',
            'ar' => 'تابع ترشيحاتك، حدّث سيرتك الذاتية واكتشف العروض الجديدة.',
            'en' => 'Track your applications, update your CV, and explore new offers.',
        ],
        'kpi_available_offers' => ['fr' => 'Offres disponibles', 'ar' => 'العروض المتاحة', 'en' => 'Available offers'],
        'kpi_total_apps' => ['fr' => 'Mes candidatures', 'ar' => 'مجموع ترشيحاتي', 'en' => 'My applications'],
        'kpi_accepted' => ['fr' => 'Acceptées', 'ar' => 'مقبولة', 'en' => 'Accepted'],
        'kpi_pending' => ['fr' => 'En attente', 'ar' => 'قيد الانتظار', 'en' => 'Pending'],
        'kpi_rejected' => ['fr' => 'Refusées', 'ar' => 'مرفوضة', 'en' => 'Rejected'],
        'cv_status_title' => ['fr' => 'Mon CV', 'ar' => 'حالة السيرة الذاتية', 'en' => 'CV Status'],
        'cv_uploaded' => ['fr' => 'CV ajouté', 'ar' => 'تم رفع السيرة', 'en' => 'CV uploaded'],
        'cv_missing' => ['fr' => 'Aucun CV', 'ar' => 'بدون سيرة', 'en' => 'No CV yet'],
        'cv_missing_tip' => [
            'fr' => 'Ajoutez votre CV PDF pour augmenter vos chances d\'être accepté !',
            'ar' => 'أضف سيرتك الذاتية بصيغة PDF لرفع حظوظك في القبول!',
            'en' => 'Upload your PDF resume to boost your chances of getting accepted!',
        ],
        'quick_actions' => ['fr' => 'Actions rapides', 'ar' => 'إجراءات سريعة', 'en' => 'Quick actions'],
        'action_browse_desc' => [
            'fr' => 'Parcourez et filtrez les offres par titre ou ville.',
            'ar' => 'تصفح وابحث في العروض حسب العنوان أو المدينة.',
            'en' => 'Browse and filter offers by title or city.',
        ],
        'action_cv_desc' => [
            'fr' => 'Téléversez ou remplacez votre CV au format PDF.',
            'ar' => 'ارفع أو استبدل سيرتك الذاتية بصيغة PDF.',
            'en' => 'Upload or replace your resume in PDF format.',
        ],
        'action_apps_desc' => [
            'fr' => 'Consultez le statut de toutes vos candidatures.',
            'ar' => 'اطّلع على حالة جميع ترشيحاتك بوضوح.',
            'en' => 'Check the status of all your applications.',
        ],
        'recent_apps' => ['fr' => 'Dernières candidatures', 'ar' => 'آخر الترشيحات', 'en' => 'Recent applications'],

        // Student Offers
        'offers_title' => ['fr' => 'Offres de stage & emploi', 'ar' => 'عروض التدريب والعمل', 'en' => 'Internship & job offers'],
        'offers_sub' => [
            'fr' => 'Trouvez l\'opportunité idéale près de chez vous et postulez en un clic.',
            'ar' => 'اعثر على الفرصة المناسبة لك وقدّم ترشيحك بنقرة واحدة.',
            'en' => 'Find the right opportunity near you and apply in one click.',
        ],
        'search_placeholder' => ['fr' => 'Rechercher un titre, entreprise...', 'ar' => 'ابحث عن عنوان أو شركة...', 'en' => 'Search title, company...'],
        'search_btn' => ['fr' => 'Rechercher', 'ar' => 'بحث', 'en' => 'Search'],
        'reset_filters' => ['fr' => 'Réinitialiser', 'ar' => 'إعادة ضبط', 'en' => 'Reset'],
        'all_cities' => ['fr' => 'Toutes les villes', 'ar' => 'جميع المدن', 'en' => 'All cities'],
        'apply_btn' => ['fr' => 'Postuler', 'ar' => 'قدّم الآن', 'en' => 'Apply now'],
        'already_applied' => ['fr' => 'Déjà postulé', 'ar' => 'تم التقديم', 'en' => 'Already applied'],
        'apply_success' => [
            'fr' => 'Candidature envoyée avec succès !',
            'ar' => 'تم إرسال ترشيحك بنجاح!',
            'en' => 'Application submitted successfully!',
        ],
        'apply_duplicate' => [
            'fr' => 'Vous avez déjà postulé à cette offre.',
            'ar' => 'لقد قمت بالتقديم على هذا العرض من قبل.',
            'en' => 'You have already applied to this offer.',
        ],
        'apply_not_found' => [
            'fr' => 'Cette offre n\'existe plus.',
            'ar' => 'هذا العرض لم يعد متوفراً.',
            'en' => 'This offer no longer exists.',
        ],
        'offers_count_label' => ['fr' => 'offre(s) trouvée(s)', 'ar' => 'عرض متاح', 'en' => 'offer(s) found'],
        'no_offers_search' => [
            'fr' => 'Aucune offre ne correspond à votre recherche.',
            'ar' => 'لا توجد عروض مطابقة لبحثك.',
            'en' => 'No offers match your search.',
        ],
        'published_on' => ['fr' => 'Publiée le', 'ar' => 'نُشر بتاريخ', 'en' => 'Posted on'],
        'confirm_apply_title' => ['fr' => 'Confirmer la candidature', 'ar' => 'تأكيد التقديم', 'en' => 'Confirm application'],
        'confirm_apply_msg' => [
            'fr' => 'Souhaitez-vous envoyer votre candidature pour cette offre ?',
            'ar' => 'هل تريد إرسال ترشيحك لهذا العرض؟',
            'en' => 'Do you want to submit your application for this offer?',
        ],

        // Student My Candidatures
        'my_apps_title' => ['fr' => 'Mes candidatures', 'ar' => 'ترشيحاتي', 'en' => 'My applications'],
        'my_apps_sub' => [
            'fr' => 'Suivez en un coup d\'œil l\'avancement de vos demandes de stage.',
            'ar' => 'تابع تطور جميع طلبات التدريب الخاصة بك في لمحة واحدة.',
            'en' => 'Track the progress of all your internship requests at a glance.',
        ],
        'no_apps_yet' => [
            'fr' => 'Vous n\'avez encore postulé à aucune offre.',
            'ar' => 'لم تقم بالتقديم على أي عرض بعد.',
            'en' => 'You haven\'t applied to any offers yet.',
        ],
        'sent_on' => ['fr' => 'Envoyée le', 'ar' => 'أُرسل بتاريخ', 'en' => 'Sent on'],
        'browse_offers_cta' => ['fr' => 'Découvrir les offres', 'ar' => 'تصفح العروض', 'en' => 'Explore offers'],

        // Student Upload CV
        'upload_cv_title' => ['fr' => 'Mon CV (PDF)', 'ar' => 'سيرتي الذاتية (PDF)', 'en' => 'My CV (PDF)'],
        'upload_cv_sub' => [
            'fr' => 'Téléversez votre CV pour qu\'il soit accessible aux entreprises lors de vos candidatures.',
            'ar' => 'ارفع سيرتك الذاتية لتتمكن الشركات من الاطلاع عليها عند التقديم.',
            'en' => 'Upload your resume so companies can review it when you apply.',
        ],
        'current_cv' => ['fr' => 'CV actuel enregistré', 'ar' => 'السيرة الذاتية الحالية', 'en' => 'Current saved CV'],
        'view_cv' => ['fr' => 'Consulter mon CV', 'ar' => 'عرض سيرتي الذاتية', 'en' => 'View my CV'],
        'dropzone_title' => [
            'fr' => 'Glissez-déposez votre fichier PDF ici',
            'ar' => 'اسحب وأفلت ملف PDF هنا',
            'en' => 'Drag & drop your PDF file here',
        ],
        'dropzone_sub' => [
            'fr' => 'ou cliquez pour parcourir votre appareil (max 2 Mo)',
            'ar' => 'أو انقر لاختيار ملف من جهازك (الحد الأقصى 2 ميجابايت)',
            'en' => 'or click to browse your device (max 2 MB)',
        ],
        'upload_btn' => ['fr' => 'Enregistrer mon CV', 'ar' => 'حفظ السيرة الذاتية', 'en' => 'Upload CV'],
        'cv_success' => ['fr' => 'CV enregistré avec succès !', 'ar' => 'تم حفظ السيرة الذاتية بنجاح!', 'en' => 'CV uploaded successfully!'],
        'cv_err_none' => ['fr' => 'Aucun fichier reçu.', 'ar' => 'لم يتم اختيار أي ملف.', 'en' => 'No file received.'],
        'cv_err_size' => [
            'fr' => 'Fichier trop lourd (2 Mo maximum).',
            'ar' => 'حجم الملف كبير جداً (الحد الأقصى 2 ميجابايت).',
            'en' => 'File is too large (2 MB maximum).',
        ],
        'cv_err_type' => [
            'fr' => 'Seuls les fichiers PDF sont acceptés.',
            'ar' => 'يُقبل فقط ملفات PDF.',
            'en' => 'Only PDF files are accepted.',
        ],
        'cv_err_move' => [
            'fr' => 'Impossible d\'enregistrer le fichier. Veuillez réessayer.',
            'ar' => 'تعذر حفظ الملف. يرجى المحاولة مرة أخرى.',
            'en' => 'Could not save the file. Please try again.',
        ],

        // Company Dashboard & Pages
        'company_space' => ['fr' => 'Espace entreprise', 'ar' => 'فضاء الشركة', 'en' => 'Company workspace'],
        'company_dash_sub' => [
            'fr' => 'Publiez vos offres, consultez les CV des candidats et gérez vos recrutements.',
            'ar' => 'انشر عروضك، اطّلع على السير الذاتية وأدر عمليات التوظيف والتدريب.',
            'en' => 'Post offers, review candidate resumes, and manage your hiring.',
        ],
        'kpi_my_offers' => ['fr' => 'Offres publiées', 'ar' => 'عروضي المنشورة', 'en' => 'Published offers'],
        'kpi_received_apps' => ['fr' => 'Candidatures reçues', 'ar' => 'الترشيحات المستلمة', 'en' => 'Applications received'],
        'action_publish_desc' => [
            'fr' => 'Créez une nouvelle annonce de stage en moins d\'une minute.',
            'ar' => 'أنشئ إعلان تدريب جديد في أقل من دقيقة.',
            'en' => 'Create a new internship posting in under a minute.',
        ],
        'action_manage_offers_desc' => [
            'fr' => 'Modifiez ou supprimez vos offres actives.',
            'ar' => 'عدّل أو احذف عروضك النشطة.',
            'en' => 'Edit or delete your active offers.',
        ],
        'action_review_apps_desc' => [
            'fr' => 'Consultez les CV et acceptez ou refusez les candidats.',
            'ar' => 'راجع السير الذاتية واقبل أو ارفض المترشحين.',
            'en' => 'Review CVs and accept or reject candidates.',
        ],
        'add_offer_title' => ['fr' => 'Publier une offre', 'ar' => 'نشر عرض جديد', 'en' => 'Post a new offer'],
        'add_offer_sub' => [
            'fr' => 'Décrivez clairement le poste pour attirer les meilleurs profils.',
            'ar' => 'صِف الفرصة بوضوح لجذب أفضل الكفاءات.',
            'en' => 'Describe the position clearly to attract the best candidates.',
        ],
        'edit_offer_title' => ['fr' => 'Modifier l\'offre', 'ar' => 'تعديل العرض', 'en' => 'Edit offer'],
        'offer_title_lbl' => ['fr' => 'Titre de l\'offre', 'ar' => 'عنوان العرض', 'en' => 'Offer title'],
        'offer_title_ph' => ['fr' => 'Ex : Stage Développement Web', 'ar' => 'مثال: تدريب في تطوير الويب', 'en' => 'e.g. Web Development Internship'],
        'offer_desc_lbl' => ['fr' => 'Description détaillée', 'ar' => 'وصف مفصل', 'en' => 'Detailed description'],
        'offer_desc_ph' => [
            'fr' => 'Missions, compétences souhaitées, environnement de travail...',
            'ar' => 'المهام، المهارات المطلوبة، بيئة العمل...',
            'en' => 'Responsibilities, desired skills, work environment...',
        ],
        'offer_duration_lbl' => ['fr' => 'Durée', 'ar' => 'المدة', 'en' => 'Duration'],
        'offer_duration_ph' => ['fr' => 'Ex : 2 mois', 'ar' => 'مثال: شهران', 'en' => 'e.g. 2 months'],
        'publish_btn' => ['fr' => 'Publier l\'offre', 'ar' => 'نشر العرض', 'en' => 'Publish offer'],
        'offer_err_req' => [
            'fr' => 'Le titre et la description sont obligatoires.',
            'ar' => 'العنوان والوصف إجباريان.',
            'en' => 'Title and description are required.',
        ],
        'offer_published' => [
            'fr' => 'Offre publiée avec succès !',
            'ar' => 'تم نشر العرض بنجاح!',
            'en' => 'Offer published successfully!',
        ],
        'offer_updated' => [
            'fr' => 'Offre mise à jour avec succès !',
            'ar' => 'تم تحديث العرض بنجاح!',
            'en' => 'Offer updated successfully!',
        ],
        'offer_deleted' => [
            'fr' => 'Offre supprimée avec succès.',
            'ar' => 'تم حذف العرض بنجاح.',
            'en' => 'Offer deleted successfully.',
        ],
        'my_offers_title' => ['fr' => 'Mes offres publiées', 'ar' => 'عروضي المنشورة', 'en' => 'My published offers'],
        'my_offers_sub' => [
            'fr' => 'Gérez vos annonces et suivez le nombre de candidatures par offre.',
            'ar' => 'أدر إعلاناتك وتابع عدد الترشيحات لكل عرض.',
            'en' => 'Manage your listings and see how many candidates applied to each.',
        ],
        'no_company_offers' => [
            'fr' => 'Vous n\'avez publié aucune offre pour le moment.',
            'ar' => 'لم تنشر أي عرض بعد.',
            'en' => 'You haven\'t published any offers yet.',
        ],
        'candidates_count' => ['fr' => 'candidat(s)', 'ar' => 'مترشح', 'en' => 'applicant(s)'],
        'confirm_delete_title' => ['fr' => 'Supprimer l\'offre', 'ar' => 'حذف العرض', 'en' => 'Delete offer'],
        'confirm_delete_msg' => [
            'fr' => 'Êtes-vous sûr de vouloir supprimer cette offre et ses candidatures associées ?',
            'ar' => 'هل أنت متأكد من حذف هذا العرض وجميع الترشيحات المرتبطة به؟',
            'en' => 'Are you sure you want to delete this offer and its associated applications?',
        ],
        'company_apps_title' => ['fr' => 'Candidatures reçues', 'ar' => 'الترشيحات المستلمة', 'en' => 'Received applications'],
        'company_apps_sub' => [
            'fr' => 'Filtrez par statut, consultez les CV PDF et répondez aux étudiants.',
            'ar' => 'صفّي حسب الحالة، اطّلع على السير الذاتية ورد على الطلبة.',
            'en' => 'Filter by status, review PDF resumes, and respond to students.',
        ],
        'no_received_apps' => [
            'fr' => 'Aucune candidature reçue pour le moment.',
            'ar' => 'لا توجد ترشيحات مستلمة حالياً.',
            'en' => 'No applications received yet.',
        ],
        'offer_label' => ['fr' => 'Offre', 'ar' => 'العرض', 'en' => 'Offer'],
        'view_candidate_cv' => ['fr' => 'Voir le CV (PDF)', 'ar' => 'عرض السيرة الذاتية', 'en' => 'View CV (PDF)'],
        'no_cv_provided' => ['fr' => 'Aucun CV joint', 'ar' => 'لا توجد سيرة ذاتية', 'en' => 'No CV attached'],
        'accept_btn' => ['fr' => 'Accepter', 'ar' => 'قبول', 'en' => 'Accept'],
        'reject_btn' => ['fr' => 'Refuser', 'ar' => 'رفض', 'en' => 'Reject'],
        'confirm_accept_title' => ['fr' => 'Accepter la candidature', 'ar' => 'قبول الترشيح', 'en' => 'Accept application'],
        'confirm_accept_msg' => [
            'fr' => 'Voulez-vous vraiment accepter cette candidature ?',
            'ar' => 'هل تريد فعلاً قبول هذا الترشيح؟',
            'en' => 'Are you sure you want to accept this application?',
        ],
        'confirm_reject_title' => ['fr' => 'Refuser la candidature', 'ar' => 'رفض الترشيح', 'en' => 'Reject application'],
        'confirm_reject_msg' => [
            'fr' => 'Voulez-vous vraiment refuser cette candidature ?',
            'ar' => 'هل تريد فعلاً رفض هذا الترشيح؟',
            'en' => 'Are you sure you want to reject this application?',
        ],
        'status_updated' => [
            'fr' => 'Statut de la candidature mis à jour.',
            'ar' => 'تم تحديث حالة الترشيح بنجاح.',
            'en' => 'Application status updated.',
        ],
        'recent_received' => ['fr' => 'Dernières candidatures reçues', 'ar' => 'آخر الترشيحات المستلمة', 'en' => 'Latest applications'],
        'filter_search_apps' => [
            'fr' => 'Rechercher un candidat ou une offre...',
            'ar' => 'ابحث عن مترشح أو عرض...',
            'en' => 'Search candidate or offer...',
        ],
    ];

    return $dict;
}

function t(string $key): string {
    $dict = nj_translations();
    $lang = nj_lang();
    if (isset($dict[$key][$lang])) {
        return $dict[$key][$lang];
    }
    return $dict[$key]['fr'] ?? $key;
}
