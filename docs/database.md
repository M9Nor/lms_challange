# عقد قاعدة البيانات (مسودة لورشة الـ ERD)

> **الحالة: مسودة للنقاش، غير معتمدة.** لا يُدمج أي migration قبل اعتماد هذا الملف من الـ Tech Lead بعد الورشة.
> Jira: LMS-14 · المتطلبات: PRD القسم 9، و `CLAUDE.md` القسم 6 · الـ ERD المرئي: لوحة Miro.
> كل ما هو مكتوب "مقترح" قابل للتغيير في الورشة. الأسئلة المفتوحة في القسم 7.

## 1. المخطط

```mermaid
erDiagram
    roles ||--o{ users : "has"
    users ||--o{ enrollments : "requests"
    courses ||--o{ enrollments : "receives"
    courses ||--o{ sections : "contains"
    sections ||--o{ lessons : "contains"
    enrollments ||--o{ lesson_progress : "tracks"
    lessons ||--o{ lesson_progress : "completed in"
    users ||--o{ enrollments : "decides (admin)"
```

## 2. قواعد عامة

- MySQL، ونخزّن الوقت بتوقيت UTC، ونستخدم `timestamps()` في كل جدول.
- كل مفتاح أجنبي حقيقي (`foreignId()->constrained()`)، **والحذف مقيّد** (`restrictOnDelete()`). لا `cascadeOnDelete()` على أي جدول فيه سجل تعلّم، فالتسجيلات والتقدم لا تُمسح أبداً بحذف كورس أو درس (BR-10، BR-11).
- الحالات (`status`) تُخزَّن كنص `string`، والقيم المسموحة تُفرض في التطبيق عبر PHP enum. لا نستخدم `ENUM` في MySQL، لأن تعديله لاحقاً يحتاج migration.
- الأسعار `decimal(10, 2)`، ولا `float` أبداً.
- القيود المهمة تكون في قاعدة البيانات نفسها، لا في الكود فقط: كل `UNIQUE` مذكور هنا يُكتب في الـ migration.
- بيانات وهمية فقط في الـ seeders والـ factories. لا بيانات أشخاص حقيقيين، ولا كلمات مرور مكتوبة في الكود.

## 3. الجداول

### `roles` · المالك: D02 (يمان)
| العمود | النوع | القيود |
|---|---|---|
| `id` | bigint | PK |
| `name` | string(20) | UNIQUE. القيم: `admin`، `student` |

### `users` · المالكان: D01 (عبد الملك) و D02 (يمان)
الجدول موجود من Laravel (`0001_01_01_000000_create_users_table`). **لا نعدّل ذلك الملف**، بل نضيف الأعمدة في migration جديد.

| العمود | النوع | القيود |
|---|---|---|
| `id`، `name`، `email`، `password`، `remember_token`، timestamps | من Laravel | `email` UNIQUE |
| `role_id` | foreignId → `roles` | NOT NULL، restrict. **التسجيل يضع student دائماً من الخادم** |
| `locale` | string(5) | NOT NULL، default `'en'`. القيم: `ar`، `en` |

`email_verified_at` يبقى كما هو من Laravel، وليس جزءاً من MVP.

### `courses` · المالك: D03 (تسنيم)
| العمود | النوع | القيود |
|---|---|---|
| `id` | bigint | PK |
| `slug` | string | UNIQUE |
| `title_ar`، `title_en` | string | NOT NULL |
| `description_ar`، `description_en` | text | nullable في المسودة، **إلزامية عند النشر** (FR-07.2) |
| `image_path` | string | nullable |
| `price` | decimal(10, 2) | NOT NULL، default 0، لا سالب (يُتحقق في التطبيق). 0 = مجاني |
| `currency` | char(3) | NOT NULL، default `'USD'` |
| `status` | string(20) | NOT NULL، default `'draft'`. القيم: `draft`، `published`، `archived`. index |
| `published_at` | timestamp | nullable |

### `sections` · المالك: D04 (محمد عبادي)
| العمود | النوع | القيود |
|---|---|---|
| `id` | bigint | PK |
| `course_id` | foreignId → `courses` | NOT NULL، restrict |
| `title_ar`، `title_en` | string | NOT NULL |
| `position` | unsignedInteger | NOT NULL |
| | | index(`course_id`, `position`). الترتيب: `position` ثم `id` |

### `lessons` · المالك: D04 (محمد عبادي)
| العمود | النوع | القيود |
|---|---|---|
| `id` | bigint | PK |
| `section_id` | foreignId → `sections` | NOT NULL، restrict |
| `title_ar`، `title_en` | string | NOT NULL |
| `description_ar`، `description_en` | text | nullable |
| `youtube_video_id` | string(11) | NOT NULL. نخزّن المعرّف فقط، وليس الرابط أو كود iframe |
| `position` | unsignedInteger | NOT NULL |
| | | index(`section_id`, `position`) |

### `enrollments` · المالك: D05 (Yaser)
| العمود | النوع | القيود |
|---|---|---|
| `id` | bigint | PK |
| `user_id` | foreignId → `users` | NOT NULL، restrict |
| `course_id` | foreignId → `courses` | NOT NULL، restrict |
| `status` | string(20) | NOT NULL. القيم: `pending`، `active`، `rejected`. index |
| `price_snapshot` | decimal(10, 2) | NOT NULL. السعر وقت التسجيل، للعرض فقط وليس فاتورة |
| `currency` | char(3) | NOT NULL |
| `approved_by` | foreignId → `users` | nullable، restrict (انظر السؤال 3) |
| `decided_at` | timestamp | nullable |
| `decision_note` | text | nullable |
| | | **UNIQUE(`user_id`, `course_id`)**. هذا ما يمنع التسجيل المكرر حتى مع طلبين متزامنين |

### `lesson_progress` · المالك: D05 (Yaser)
| العمود | النوع | القيود |
|---|---|---|
| `id` | bigint | PK |
| `enrollment_id` | foreignId → `enrollments` | NOT NULL، restrict |
| `lesson_id` | foreignId → `lessons` | NOT NULL، restrict |
| `completed_at` | timestamp | NOT NULL |
| | | **UNIQUE(`enrollment_id`, `lesson_id`)**. هذا ما يجعل "إكمال الدرس" مرة واحدة فقط |

**تنبيه:** المفاتيح الأجنبية وحدها لا تضمن أن الدرس ينتمي لنفس كورس التسجيل. يجب أن يتحقق الكود من ذلك قبل الحفظ، وأن يكون عليه اختبار (FR-06).

## 4. ترتيب ملفات الـ migration (مقترح)

Laravel يشغّل الملفات حسب اسمها. لو أنشأ كل طالب ملفه بتاريخ يومه، فقد يعمل `sections` قبل `courses` وتفشل المفاتيح الأجنبية. لذلك نحجز لكل جدول بادئة ثابتة:

| البادئة (أول الاسم) | الملف | المالك |
|---|---|---|
| `2026_12_20_100000` | `create_roles_table` | D02 |
| `2026_12_20_100100` | `add_role_id_and_locale_to_users_table` | D01 + D02 (ملف واحد مشترك) |
| `2026_12_20_110000` | `create_courses_table` | D03 |
| `2026_12_20_120000` | `create_sections_table` | D04 |
| `2026_12_20_130000` | `create_lessons_table` | D04 |
| `2026_12_20_140000` | `create_enrollments_table` | D05 |
| `2026_12_20_150000` | `create_lesson_progress_table` | D05 |

إذا احتاج أحد تعديل جدول لاحقاً، فلا يعدّل ملفاً مدموجاً، بل يضيف migration جديداً بتاريخ يومه.

## 5. البيانات التجريبية (seeders)

| الـ Seeder | ما يُنشئه | المالك |
|---|---|---|
| `RoleSeeder` | الدوران `admin` و `student` | D02 |
| `AdminUserSeeder` | حساب Admin تجريبي من `ADMIN_NAME` و `ADMIN_EMAIL` و `ADMIN_PASSWORD` في `.env`. لا يعمل إذا كانت فارغة، ولا كلمة مرور في الكود | D02 |
| `DemoContentSeeder` | كورس مجاني وكورس مدفوع، ثنائيا اللغة، في كل منهما قسمان وثلاثة دروس (سيناريو الـ UAT) | D03 + D04 |
| factories | `UserFactory`، و`CourseFactory`، و`SectionFactory`، و`LessonFactory`، و`EnrollmentFactory` | كلٌّ لجدوله |

`DatabaseSeeder` يستدعيها بالترتيب أعلاه. وتُضاف المتغيرات الثلاثة إلى `.env.example` بقيم فارغة.

## 6. من يبدأ ومتى

1. **أول PR بعد الاعتماد:** D02 و D01 معاً: `roles` وأعمدة `users` و `RoleSeeder`.
2. **D03:** `courses`، ثم **D04:** `sections` و `lessons`.
3. **D05:** `enrollments` و `lesson_progress`. يمكنه البدء بالـ migration والـ factory بعد دمج `courses`.

## 7. أسئلة مفتوحة للورشة

1. **`locale` على `users`:** نضيفه الآن مع `role_id` (المقترح)، أم يضيفه عبد الملك مع الملف الشخصي (LMS-17)؟
2. **ترتيب الأقسام والدروس:** هل يكون `position` فريداً داخل الكورس (UNIQUE) أم index فقط كما في الـ PRD؟ الفريد يمنع التكرار، لكنه يجعل إعادة الترتيب أصعب.
3. **`approved_by`:** هذا العمود يُملأ عند القبول **وعند الرفض** أيضاً. هل نسميه `decided_by` ليطابق `decided_at`؟ أي تغيير هنا يحتاج تحديث الـ PRD.
4. **حذف الكورس:** لا يوجد حذف في MVP، والأرشفة هي البديل. هل نسمح بحذف كورس `draft` ليس له أي تسجيل؟
5. **`slug`:** يُولَّد تلقائياً من `title_en`، أم يكتبه الـ Admin بنفسه؟
6. **صورة الكورس:** هل نحتاجها في MVP، أم نؤجلها مع رفع الملفات (P1)؟

بعد الورشة تُكتب القرارات هنا، ويُحذف سطر "مسودة" من الأعلى، ويُعتمد الملف في PR.
