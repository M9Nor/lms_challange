# LMS Engineering Project — Product Requirements Document

**Project ID:** LMS-001 | **Version:** 1.1 | **Date:** 2026-12-14

**Status:** Baseline for kickoff; pending Product Owner approval of proposed decisions.

**Owner:** Instructor / Product Owner. **Audience:** Development team, QA, project management.

## 1. Executive summary
منصة تعليم إلكتروني تدريبية تُبنى من الصفر باستخدام PHP وLaravel MVC، بهدف محاكاة دورة تطوير منتج داخل شركة برمجية. يتعاون 1–5 مطورين بمستوى متوسط سبق لهم دراسة Laravel، ضمن مستودع مركزي ومنتج واحد. مدة البرنامج أسبوعان، 10 جلسات × 3 ساعات (30 ساعة تدريبية)، بالإضافة إلى عمل إلزامي خارج الجلسات؛ 15–20 ساعة لكل طالب تقدير مقترح وليس التزاماً زمنياً مؤكداً.

المستخدم النهائي يستطيع تصفح الكورسات المنشورة والتسجيل فيها ومتابعة الدروس والتقدم، والإدارة وحدها تنشئ المحتوى وتدير التسجيلات. المنتج تدريبي وليس منصة تجارية حقيقية.

## 2. Objectives and success criteria
- تنفيذ رحلة طالب كاملة من التسجيل إلى إكمال الكورس، ورحلة إدارة كاملة من الإنشاء إلى النشر والاعتماد.
- تحقيق قبول جميع متطلبات P0، مع نجاح اختبارات الصلاحيات والتكامل وعدم وجود عيوب حرجة أو عالية مفتوحة عند الإصدار.
- إثبات قدرة كل طالب على تحليل مهمة وتنفيذها Full Stack وكتابة اختبار ومراجعة PR وشرح قراراته.
- نشر نسخة Staging ثم Production تدريبية بعد موافقة المدرب؛ لا بيانات حقيقية ولا مدفوعات حقيقية.
- توثيق جميع مهام التنفيذ عبر Jira وربطها بالـ PR ونتائج الاختبارات. هذه أهداف قبول وليست نتائج محققة.

## 3. Stakeholders and users
- Product Owner / Instructor: تحديد النطاق والأولويات واعتماد المتطلبات والنتيجة.
- Project Manager: متابعة السعة والمواعيد والاعتماديات والمخاطر؛ المدرب مسؤول نهائياً مع تدوير الأدوار التشغيلية.
- Tech Lead: المعمارية والعقود المشتركة والمراجعات؛ المدرب مسؤول نهائياً.
- Guest: تصفح الكتالوج وتفاصيل الكورسات المنشورة، وإنشاء حساب أو تسجيل الدخول.
- Student: الوصول إلى حسابه وتسجيلاته ودروسه وتقدمه فقط.
- Admin: إدارة المحتوى والمستخدمين والتسجيلات؛ لا دور Instructor مستقل في التطبيق ضمن MVP.
- Developers: أصحاب الوحدات ومسؤولون عن واجهاتها ومنطقها واختبارها وتوثيقها.

## 4. Scope and priorities
P0 (required): Authentication، Roles & Permissions، Courses، Sections & Lessons، Enrollments، Progress، لوحتا الإدارة والطالب، كتالوج عام، العربية والإنجليزية، تسعير مجاني ومدفوع مع اعتماد إداري تجريبي، اختبارات ونشر وتوثيق.

P1 (only after P0): محاكاة Checkout أو Payment Sandbox، بحث/فلترة إضافية، تحسينات UX غير لازمة للرحلة الأساسية. لا تُنفذ إلا بموافقة المدرب وبعد قبول P0.

Out of scope: تحصيل الأموال الحقيقية، الفواتير المالية، حماية DRM، رفع الفيديو، تطبيق جوال مستقل، تعدد المؤسسات، لوحة المدرسين، الاختبارات التعليمية، الواجبات، الشهادات، المجتمع، البث المباشر، AI داخل المنتج. استخدام AI أثناء البرمجة مسموح وفق السياسة.

## 5. User journeys and navigation
### 5.1 Guest
Home → Courses → Course details → Register/Login. لا تظهر مسودات الكورسات أو الدروس الخاصة، وتظهر معلومات السعر ونوع التسجيل واللغة.
### 5.2 Student
Login → Catalog → Course detail → Free enrollment (active) أو Paid request (pending) → بعد الاعتماد My Courses → Lesson player → Mark complete → Progress → Course completed. إذا كان الطلب pending أو rejected فلا وصول إلى محتوى الدروس.
### 5.3 Admin
Login → Admin dashboard → Create draft course → Add sections/lessons → Validate content → Publish → Review enrollments → Approve/reject → Archive when needed. يمنع حذف البيانات المرتبطة بطريقة تؤدي إلى فقد السجلات.
### 5.4 Screen inventory
Public: home, catalog, course detail, login, register, forgot/reset password. Student: dashboard, my courses, enrollment status, course player, profile. Admin: dashboard, users list, courses list/create/edit, sections and lessons management, enrollment list/detail/approval. Shared: locale switch, 403/404/500, validation and empty/loading states as applicable.

## 6. Functional requirements and acceptance criteria
المعرفات أدناه مستقرة ومرجعية لـ Jira والاختبارات. جميع البنود P0 ما لم يذكر غير ذلك. المعايير بصيغة نتيجة يمكن التحقق منها، ويضاف Given/When/Then في تذكرة التنفيذ عند الحاجة.
### FR-01 — Authentication | Developer 01
FR-01.1 Register: الاسم والبريد وكلمة المرور وتأكيدها؛ بريد فريد صالح، كلمة مرور 8 أحرف على الأقل، الدور الافتراضي Student من الخادم. AC: المدخل الصحيح ينشئ حساباً بكلمة مرور مجزأة؛ البريد المكرر والمدخل غير الصالح يرفضان؛ لا يمكن تمرير دور Admin من الطلب.
FR-01.2 Login/logout: الدخول ببريد وكلمة مرور؛ تجديد معرف الجلسة عند الدخول وإنهاؤها عند الخروج. AC: دخول صحيح يفتح المساحة المناسبة؛ خاطئ يعرض خطأ عاماً؛ بعد الخروج لا يمكن الوصول إلى المسارات المحمية.
FR-01.3 Password reset: رابط محدود الصلاحية لمرة واحدة عبر بريد مضبوط. AC: رمز منتهي/مستعمل يرفض، وكلمة المرور الجديدة تعمل والقديمة لا تعمل. البريد التجريبي محلي؛ تهيئة البريد للنشر قرار Gate.
FR-01.4 Profile: تعديل الاسم واللغة وكلمة المرور بعد تحقق مناسب؛ لا تعديل ذاتي للدور. AC: لا يستطيع طالب تعديل حساب غيره؛ تعرض أخطاء الحقول بوضوح.
### FR-02 — Authorization | Developer 02
FR-02.1 Roles: Admin وStudent؛ إنشاء Admin تجريبياً بطريقة آمنة بواسطة seed/command؛ لا تسجيل عام كإدارة. AC: Student لا يصل إلى مسارات أو عمليات Admin حتى بطلب HTTP مباشر.
FR-02.2 Ownership: Middleware وPolicies تتحقق من الدور وملكية البيانات وصلاحية التسجيل على كل عملية محمية. AC: تغيير ID في URL/POST لا يكشف أو يعدل سجل طالب آخر؛ الرد 403 أو 404 وفق سياسة موحدة.
FR-02.3 Admin user view: عرض قائمة المستخدمين مع pagination ومعلومات غير حساسة. AC: لا تُعرض كلمات المرور أو الرموز؛ القائمة متاحة للإدارة فقط. تعديل الأدوار من الواجهة خارج MVP.
### FR-03 — Course Management | Developer 03
FR-03.1 Course CRUD: title_ar/en، description_ar/en، slug فريد، صورة اختيارية، price decimal، status draft/published/archived. AC: حفظ صحيح يعمل؛ السعر غير السالب والـ slug الفريد إلزاميان؛ المستخدم غير الإداري يرفض.
FR-03.2 Publish: يتطلب محتوى ثنائي اللغة وقسماً ودرساً صالحاً على الأقل. AC: المسودة لا تظهر في الكتالوج؛ الكورس الصالح يظهر بعد النشر؛ الفارغ أو ناقص البيانات لا ينشر.
FR-03.3 Archive: يمنع التسجيل الجديد ويخفي الكورس من الكتالوج العام؛ يحافظ على بيانات الطلاب وإتاحة المحتوى للمسجلين النشطين (قرار مقترح). AC: السجلات لا تحذف ولا يسمح بتسجيل جديد بعد الأرشفة.
FR-03.4 Catalog/detail: قائمة منشورة مع pagination وعنوان ووصف وصورة وسعر وإجراء تسجيل مناسب. AC: لا تتسرب معلومات الدروس المحمية أو روابط الفيديو؛ صفحة غير منشورة لا تظهر للزائر.
FR-03.5 Pricing: سعر 0 يعني مجاني؛ أكبر من 0 مدفوع تجريبي؛ عملة واحدة قابلة للضبط، افتراض USD. AC: الواجهة تعرض النوع والسعر؛ لا عملية تحصيل مالي أو تخزين بطاقة.
### FR-04 — Sections & Lessons | Developer 04
FR-04.1 Sections: إنشاء وتعديل وترتيب أقسام داخل كورس، بعنوان عربي وإنجليزي. AC: ترتيب حتمي بواسطة position ثم id، ولا يسمح بالتعديل خارج الكورس المقصود.
FR-04.2 Lessons: عنوان ووصف عربي/إنجليزي، section_id، position، youtube_video_id. AC: التحقق من معرف YouTube أو استخراج المعرف من رابط معتمد؛ بناء embed من معرف موثوق فقط، لا HTML عشوائي أو iframe من مصدر غير معتمد.
FR-04.3 Player: عرض قائمة الأقسام والدروس وفيديو الدرس للمسجل النشط؛ التالي/السابق حسب الترتيب. AC: الوصول المباشر إلى درس كورس آخر يرفض؛ الدرس غير الموجود 404؛ فشل الفيديو يعرض رسالة مناسبة ولا يسجل الإكمال تلقائياً.
FR-04.4 Content integrity: حذف محتوى المسودة فقط إن لم توجد تسجيلات/تقدم؛ المحتوى المرتبط يحتفظ بسجلاته، ويمنع الحذف البنيوي بعد أول تسجيل ضمن MVP. AC: لا حذف متسلسل للتقدم؛ إعادة ترتيب آمنة. التوسع في versioning خارج النطاق.
### FR-05 — Enrollments | Developer 05
FR-05.1 Free enrollment: طالب مصادق يطلب كورساً منشوراً مجانياً؛ ينشأ سجل active. AC: تكرار الطلب لا ينتج سجلاً ثانياً؛ التزامن محمي بقيد قاعدة البيانات؛ مسودة/أرشيف يرفضان.
FR-05.2 Paid enrollment: طلب لكورس مدفوع ينشئ pending مع سعر وعملة وقت الطلب (للتجربة فقط). AC: لا وصول للدروس قبل الاعتماد؛ لا طلب بطاقة أو دفع فعلي؛ الطلب المكرر يعرض الحالة القائمة.
FR-05.3 Admin approval: الإدارة تراجع طلبات pending وتختار active أو rejected مع تسجيل المعتمد والتاريخ وسبب اختياري. AC: الطالب لا يغير الحالة؛ active يسمح بالوصول؛ rejected يمنع؛ انتقال غير مسموح يرفض. إعادة فتح rejected خارج MVP.
FR-05.4 My courses: عرض الكورسات النشطة وحالة الطلبات المعلقة والمرفوضة. AC: طالب يرى تسجيلاته وحدها؛ رابط التعلم متاح للنشط فقط.
### FR-06 — Student Progress | Developer 05
FR-06.1 Completion: زر Mark complete يرسل طلباً محمياً، ويتحقق من تسجيل نشط وأن الدرس يتبع نفس الكورس. AC: نفس الدرس لا يحتسب مرتين حتى مع طلب متزامن؛ الوصول العابر للكورسات يرفض؛ الإكمال يدوي وليس إثبات مشاهدة الفيديو.
FR-06.2 Calculation: progress = completed eligible lessons / total eligible lessons × 100؛ الصفر عند عدم وجود دروس، عرض النسبة مقربة لعدد صحيح دون تجاوز 100. AC: 1 من 3 يعرض 33%، 3 من 3 يعرض 100%؛ السجلات غير المؤهلة لا تحتسب.
FR-06.3 Dashboard: عرض الكورسات ونسبة التقدم وعدد الدروس المكتملة وإمكانية المتابعة. AC: الطالب يرى تقدمه فقط؛ pending/rejected لا يعرضان مشغل الدروس؛ 100% تعرض Completed دون إصدار شهادة.
### FR-07 — Localization | Shared
FR-07.1 واجهة ar/en عبر ملفات ترجمة Laravel، تبديل لغة مع حفظ الاختيار وتغيير html lang وdir، RTL/LTR. AC: التنقل والنماذج والأخطاء مترجمة في المسارين، ولا توجد مفاتيح ترجمة ظاهرة.
FR-07.2 محتوى الكورس والقسم والدرس ثنائي اللغة؛ العربية والإنجليزية إلزاميتان عند النشر. AC: تعرض اللغة المختارة بشكل متسق، والحقول المطلوبة الناقصة تمنع النشر.
### FR-08 — Dashboards | Shared
FR-08.1 Admin: مؤشرات بسيطة لعدد المستخدمين والكورسات المنشورة والطلبات المعلقة وروابط الإدارة؛ AC: الأعداد تطابق قاعدة البيانات ولا تكشف خارج Admin.
FR-08.2 Student: تسجيلاته وحالاتها وتقدمه وروابط المتابعة؛ AC: حالات فارغة واضحة وبيانات خاصة بالمستخدم. يعتمد على FR-05 وFR-06.

## 7. Business rules and state transitions
BR-01 الإدارة وحدها تنشئ وتنشر وتؤرشف المحتوى؛ لا صلاحيات مدرس مستقل. BR-02 draft → published → archived؛ إعادة النشر من archived خارج MVP. BR-03 user/course فريد. BR-04 الكورس المجاني المنشور → active مباشرة. BR-05 الكورس المدفوع المنشور → pending → active أو rejected بقرار Admin فقط. BR-06 الوصول للدروس يتطلب active، حتى مع معرف مباشر. BR-07 enrollment/lesson فريد. BR-08 الإكمال اليدوي لجميع الدروس = 100%. BR-09 خصوصية الحساب والتسجيلات والتقدم. BR-10 الأرشفة تحفظ البيانات وتمنع تسجيلات جديدة. BR-11 لا حذف محتوى مرتبط بتسجيل؛ التعديلات البنيوية بعد أول تسجيل ممنوعة في MVP لتثبيت مقام التقدم. BR-12 لا دفع حقيقي ولا بيانات بطاقات. BR-13 التحقق من الصلاحية على الخادم لا الواجهة فقط. BR-14 السعر المحفوظ وقت التسجيل مرجعي تجريبي لا فاتورة.

## 8. Permissions matrix (normative)
Guest: view published catalog/details; register/login. No protected lessons, enrollment, progress or admin access.
Student: Guest visibility plus own profile, enrollment requests, own statuses; active enrollment permits its lessons and completion. No admin CRUD, approval, role changes or other users' data.
Admin: administrative screens, course/content CRUD under integrity rules, user list, enrollment approval/rejection, aggregate dashboard. Admin preview of unpublished content is administrative only; no impersonation or modification of student progress in MVP.

## 9. Data model and integrity
مخطط ERD في Miro مرجع بصري أولي؛ المخطط التالي هو عقد مقترح يناقش في الجلسة الثانية قبل migrations. Laravel default timestamps حيث يلزم؛ تخزين الوقت UTC وعرضه حسب إعداد التطبيق.
- roles: id PK, name unique (admin/student).
- users: id PK, role_id FK, name, email unique, password hash, locale, remember_token, timestamps.
- courses: id PK, slug unique, title_ar/en, description_ar/en, image_path nullable, price decimal(10,2), currency char(3), status, published_at nullable, timestamps.
- sections: id PK, course_id FK, title_ar/en, position integer, timestamps; index(course_id, position).
- lessons: id PK, section_id FK, title_ar/en, description_ar/en, youtube_video_id, position, timestamps; index(section_id, position).
- enrollments: id PK, user_id FK, course_id FK, status, price_snapshot decimal, currency, approved_by nullable FK users, decided_at nullable, decision_note nullable, timestamps; UNIQUE(user_id, course_id); index(status).
- lesson_progress: id PK, enrollment_id FK, lesson_id FK, completed_at, timestamps; UNIQUE(enrollment_id, lesson_id).
- Framework support: password_reset_tokens, sessions if database-backed, migrations and optional jobs tables as required.
Relations: roles 1:N users; users 1:N enrollments; courses 1:N sections and enrollments; sections 1:N lessons; enrollments and lessons each 1:N lesson_progress. Application must enforce lesson/course consistency, since separate FKs alone do not guarantee it. Use transactions for enrollment decisions and sensitive multi-step writes. Restrict destructive deletes where records exist. Seed fake data only.

## 10. Technical architecture and interfaces
PHP + Laravel MVC, Blade, Tailwind CSS, JavaScript, MySQL, Eloquent, Composer, NPM/Vite, PHPUnit, GitHub Actions. Pin compatible versions and commit lockfiles after environment validation. No SPA, microservices or mandatory repository abstraction.
Flow: Browser → web routes → middleware → controller → Form Request / Policy → Eloquent and optional service → MySQL → Blade response. Use named routes and shared layouts. Domain logic with multiple steps may use a small service/action when justified. Avoid fat controllers and unnecessary abstractions.
Proposed route groups (exact names agreed in setup): GET /courses, GET /courses/{slug}; POST /courses/{course}/enroll; GET /student/courses; GET /student/courses/{course}/lessons/{lesson}; POST /student/courses/{course}/lessons/{lesson}/complete; /admin/courses and nested section/lesson CRUD; /admin/enrollments and PATCH decision endpoint. All writes use CSRF and authorization; HTML forms use redirects with validation errors. No public REST API required.
Integration contract: Developer 01 delivers user identity; Developer 02 role checks and policies; Developer 03 course identifiers/status/price; Developer 04 ordered lesson relation; Developer 05 active enrollment check, completion and progress. Changes to these interfaces require agreement from dependent owners and Tech Lead.

## 11. Non-functional requirements
NFR-01 Security: CSRF, output escaping against XSS, parameterized Eloquent, Form Requests, policies, login throttling, password hashing; no secrets in Git or AI prompts. Allowlist YouTube iframe origin; validate image type/size (proposed max 2 MB); no arbitrary uploads.
NFR-02 Privacy: synthetic accounts/content only, no production customer data. Do not expose reset tokens or sensitive logs; keep environment secrets separate. YouTube links are not DRM or real protection of paid content.
NFR-03 Performance: paginate lists (proposed 15 items), eager-load relations, index foreign keys and frequent lookups; proposed benchmark p95 server response ≤ 1s on key pages under 5 concurrent demo users, measured on Staging excluding external video loads; document environment and actual result. Not a production SLA.
NFR-04 UX: responsive 360/768/1440 px checks, keyboard navigation, focus visibility, accessible labels, readable contrast, descriptive validation errors, empty states; no horizontal overflow on essential pages. WCAG-informed baseline, not certified compliance.
NFR-05 Maintainability: Laravel conventions, consistent naming, linting (Laravel Pint), clear README, small PRs, testable business logic and no unnecessary abstraction.
NFR-06 Reliability: unique constraints and transaction boundaries; meaningful errors without stack traces publicly; backup and restore/rollback documented before release.
NFR-07 Deployment: isolated Local/Staging/Production DB and secrets, HTTPS, APP_DEBUG=false outside local, environment-specific mail, health check and logs; no real payment integration.
NFR-08 Compatibility: current installed Chromium and at least one alternative browser available to team; mobile layout smoke test. Exact versions recorded at test time.

## 12. Jira backlog seed and traceability
Epic E01 Setup: T01 Laravel repo/env/README; T02 shared schema and seed; T03 CI/lint/build. Owner Tech Lead + team, Sprint 1.
Epic E02 Identity: T04 register/login/logout (FR-01); T05 reset/profile (FR-01); T06 roles/policies/users list (FR-02). Owner D01 (T04–T05) and D02 (T06), Sprint 1.
Epic E03 Courses: T07 course migration/model; T08 admin CRUD/status; T09 public catalog/detail/pricing (FR-03). Owner D03, Sprint 1.
Epic E04 Content: T10 sections and ordering; T11 lessons CRUD/video; T12 protected player (FR-04, FR-05). Owner D04, Sprint 1–2.
Epic E05 Enrollment: T13 enrollment schema/free; T14 paid request/approval; T15 my courses/access (FR-05). Owner D05, Sprint 2; schema/interface planned Sprint 1.
Epic E06 Progress: T16 completion/constraints; T17 calculation/dashboard (FR-06). Owner D05, Sprint 2; unit logic may begin Sprint 1.
Epic E07 Integration: T18 ar/en/RTL; T19 admin/student dashboard integration; T20 responsive/error/empty states (FR-07/08). Shared, both sprints.
Epic E08 QA: T21 identity/access tests; T22 enrollment/progress/integrity tests; T23 end-to-end/manual security and regression (NFR). All owners + QA coordinator, both sprints.
Epic E09 Release: T24 Staging deploy; T25 release checks/rollback; T26 production/demo/documentation. Release coordinator + instructor, Sprint 2 (Staging setup early).
These IDs are planning references, not actual Jira issue keys. Estimates and assignees are assigned during Sprint Planning. Each issue includes requirement ID, user story, acceptance criteria, dependencies, priority, estimate, owner, test evidence and PR link. P0 first; no P1 before baseline is accepted.

## 13. Delivery plan and team ownership
Method proposed: Lightweight Scrum, two one-week sprints. Daily 10-minute stand-up, weekly planning/review/retro; work outside sessions tracked in Jira. 180-minute session template: 10 stand-up + 35 concepts + 15 planning + 90 practice + 20 review + 10 next actions (adjust for kickoff/release).
Sprint 1: S1 kickoff/PRD/roles; S2 Miro/ERD/architecture; S3 Jira/Git/VS Code/bootstrap; S4 authentication/authorization; S5 courses/content + review. Exit: shared contracts approved, repo runs locally, core identity and admin content work, tests pass for merged scope.
Sprint 2: S6 enrollments; S7 progress/dashboard; S8 integration/localization; S9 security/testing/Staging; S10 release gate, demo, individual assessment, retrospective. Exit: accepted P0 journey, documented and tested release candidate, production only if gate passes.
Approved team (v1.1): five developers — D01 Authentication; D02 Roles & Permissions; D03 Courses; D04 Sections & Lessons; D05 Enrollments & Progress; see docs/team.md. Original fallback ownership for five: D01 Identity/Access; D02 Courses; D03 Content; D04 Enrollments; D05 Progress. Each owns migrations/model/controller/views/tests/docs. Shared UI, QA, localization and DevOps remain explicit tasks. For 4: combine enrollment/progress. For 3: identity; courses/content; enrollment/progress. For 2: identity/enrollment; courses/content/progress. For 1: combine all, instructor reviews, reduce scope or extend duration before committing if infeasible. Rotate Scrum facilitator, QA coordinator and release coordinator; not separate hires.
Capacity risk: 1–2 students cannot safely be promised full MVP in two weeks; validate estimates and dependencies during kickoff and agree reduced scope if needed. No assumed velocity or actual student names.

## 14. Collaboration workflow and change control
Miro: design, roles, ERD and workshops. PRD: scope and acceptance reference. Jira: status, owners, sprint and evidence. GitHub: code and versioned docs. VS Code: local implementation. Links: Miro https://miro.com/app/board/uXjVEChJLOQ=/ ; Jira workspace https://mohammedsworkspace-21670505.atlassian.net ; repository URL pending creation.
Jira status: Backlog → To Do → In Progress → Code Review → Testing → Done; failed review/test returns to In Progress; blocked issues labeled with dependency/owner. One active task per developer proposed. Do not start without clear acceptance criteria and dependency agreement.
Git: private repo proposed lms-engineering-project; main production, develop integration/staging, feature/LMS-ID-name, fix/LMS-ID-name; no direct pushes to protected branches when plan supports enforcement. PR linked to actual Jira issue; peer/instructor approval and CI green before merge. Example commit: feat(LMS-12): implement student registration (illustrative key). Use small PRs, resolve conflicts with affected owner, no force-push shared branches.
Change request: describe need and impact, affected requirements/estimate/dependencies, PO approval, update PRD version + Miro + Jira before implementation. Git docs mirror approved version; reconcile differences rather than silently editing scope.

## 15. Testing and acceptance plan
Unit: progress 0/33/100, state transition rules, relevant pricing/business helpers. Feature: register duplicate/invalid/role injection, login/logout/reset, student forbidden admin, course validation/publish/archive, catalog visibility, section/lesson validation, protected lesson, free/paid enrollment and duplicate constraints, paid approval/rejection, cross-course progress, duplicate completion, dashboard ownership, locale switching.
Integration/UAT: Admin creates bilingual course with two sections and three lessons; Guest browses; Student registers, enrolls free, completes lessons and reaches 100%; repeat with paid request pending, verify denial, admin approves, verify access; rejected request denies; archive prevents new enrollments while preserving active access. Try unauthorized direct URLs and manipulated IDs; verify both languages and screen sizes.
CI proposed: composer install; npm ci; php artisan test; vendor/bin/pint --test; npm run build; MySQL test database/migrations configured with isolated credentials. Run security review and manual browser checks on Staging; capture actual results in Jira. Test IDs map to FR and BR; record expected/actual, pass/fail, evidence, defect severity. Critical/high defects block release; medium/low require explicit disposition.

## 16. Definition of Ready / Done
Ready: clear requirement ID, owner, acceptance criteria, estimate, dependencies resolved or scheduled, relevant design/data contract agreed.
Done: all criteria met; migrations/seeders safe; relevant unit/feature tests pass; authorization and validation verified; responsive/localized UI where relevant; reviewed PR and CI green; merged into agreed branch; Jira and docs updated; student can explain implementation. No open blocking defects. Merely writing code is not completion.

## 17. Release and operational readiness
Local: documented prerequisites, environment example, install/build/migrate/seed/test commands. Staging: separate database and fake data, HTTPS, secrets outside repo, smoke tests and review. Production: separate database and credentials, deployment from approved main/tag, APP_DEBUG=false, backup/restore procedure, health check, logs, restricted administrative access. Proposed initial tag v1.0.0 after approval. Do not deploy real user data or payments. If smoke test fails, roll back code to previous known-good release and follow tested DB recovery plan; migration rollback must be evaluated for data loss. Host/provider/domain/mail configuration pending. NO-GO if P0, CI, security or deployment gate fails; document exceptions, show Staging only if necessary.

## 18. Individual evaluation and AI policy
Proposed rubric /100: implementation 25; quality/architecture 15; testing/security 15; Git workflow 10; Jira/PM 10; problem solving and responsible AI 10; collaboration 5; final explanation/demo 10. Proposed pass 70/100; each student provides issue/PR/test evidence and explains code live. No grading solely by commit or line counts.
AI is allowed for planning, code assistance, review, tests and debugging. Developer remains accountable: inspect generated code, verify against framework and project contracts, run tests, explain trade-offs. Never send secrets, credentials or real personal data. No blind merges or fabricated test evidence.

## 19. Risks, assumptions and decisions
R01 High: time/capacity; freeze P0, estimate at kickoff, reduce scope if required. R02 High: integration; shared schema/contracts first, frequent merges. R03 High: excessive AI reliance; oral review and evidence. R04 Medium: deployment/hosting; early Staging, release gate. R05 Medium: merge conflicts; small PRs and owner coordination. R06 Medium: video privacy; demo-only assets, no promise of secure paid video. R07 Medium: mail setup; local test mail and verified deployment config. R08 Medium: Miro editable-board limit; verify team access before kickoff. PM tracks risks daily, owners propose mitigation, PO approves scope changes.
Confirmed by instructor: training project from scratch, 1–5 intermediate students, one team, two weeks/10 sessions/3h, mandatory extra work, Laravel MVC/Blade/Tailwind/MySQL, admin-only content, free/paid courses, YouTube, ar/en, Staging and Production, unit/feature testing, AI with review, rotating roles, individual grading and module ownership.
Proposed decisions requiring approval: Lightweight Scrum, admin-only simulated payment approval, USD default currency, 8-character password minimum, archive access retention, freeze structural content after first enrollment, estimates/performance targets, 70/100 pass, Git branching and private repo, release gate. Open: exact student count/names, start date, PHP/Laravel/Node/MySQL versions, hosting/domain/mail, storage, actual Jira project key, GitHub repo/access, final backlog estimates. No payment gateway or live financial processing without new scope approval.

## 20. Approval and kickoff checklist
- [ ] Product Owner approves baseline and proposed business rules.
- [ ] Confirm actual team and availability; assign module owners and rotating roles.
- [ ] Validate ERD, state transitions, routes and shared interface contracts in Miro.
- [ ] Create Jira project/epics/issues; estimate and select Sprint 1.
- [ ] Create GitHub repository, invite team, configure protection and CI where supported.
- [ ] Pin stack versions, validate local setup in VS Code, agree hosting/mail.
- [ ] Review UAT scenarios and release gate before implementation.
- [ ] Record changes and approvals in version history.

Version history: 1.1 (2026-12-14) — PO approved a five-developer team; Authentication and Roles & Permissions split into D01 and D02, Courses D03, Sections & Lessons D04, Enrollments and Progress combined under D05 (docs/team.md). 1.0 (2026-12-14) — baseline consolidated from approved discovery answers and previously proposed project plan; detailed acceptance criteria and unresolved decisions added. This document does not claim implementation, testing, Jira issue creation or deployment has occurred.
