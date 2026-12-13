# اعتراضات API

مشروع Laravel API لاستقبال استمارات الاعتراض على العرض المقدم من الشركة المطورة لإعادة إعمار جوبر والقابون وشرقي باب شرقي.

## المتطلبات

- PHP 8.3 أو أحدث
- Composer
- PostgreSQL 15 أو أحدث للإنتاج
- Redis اختياري للـ queues
- تخزين ملفات خاص غير عام

## التشغيل المحلي

```bash
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

ضع بيانات المستخدمين في ملف `.env` قبل تنفيذ seed:

```env
ADMIN_ONE_NAME=Admin One
ADMIN_ONE_EMAIL=admin1@example.local
ADMIN_ONE_PASSWORD=change-this-password
ADMIN_TWO_NAME=Admin Two
ADMIN_TWO_EMAIL=admin2@example.local
ADMIN_TWO_PASSWORD=change-this-password
DATA_ENTRY_NAME=Data Entry
DATA_ENTRY_EMAIL=entry@example.local
DATA_ENTRY_PASSWORD=change-this-password
```

لا تستخدم هذه القيم في الإنتاج. يجب تغيير كلمات المرور بعد إنشاء الحسابات أو إنشاء الحسابات من نظام إدارة مؤسسي.

## إعداد PostgreSQL

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=complaints
DB_USERNAME=complaints_app
DB_PASSWORD=strong-password
FILESYSTEM_DISK=local
PRIVATE_FILESYSTEM_DISK=local
```

تأكد من أن مجلد `storage/app/private` غير مكشوف من خادم الويب.

## المصادقة

المصادقة تستخدم Laravel Sanctum. يرسل العميل التوكن في كل طلب:

```http
Authorization: Bearer TOKEN
Accept: application/json
```

## الاستجابات

كل استجابة JSON تستخدم البنية التالية:

```json
{
  "success": true,
  "message": "Created",
  "data": {},
  "errors": null,
  "meta": {}
}
```

## المسارات

- `POST /api/v1/auth/login`
- `GET /api/v1/auth/me`
- `POST /api/v1/auth/logout`
- `GET /api/v1/complaint-forms`
- `POST /api/v1/complaint-forms`
- `GET /api/v1/complaint-forms/{id}`
- `PUT /api/v1/complaint-forms/{id}`
- `POST /api/v1/complaint-forms/{id}/submit`
- `POST /api/v1/complaint-forms/{id}/attachments`
- `GET /api/v1/complaint-forms/{id}/attachments/{attachment}`
- `DELETE /api/v1/complaint-forms/{id}/attachments/{attachment}`
- `POST /api/v1/complaint-forms/{id}/fingerprints`
- `GET /api/v1/complaint-forms/{id}/print-preview`
- `POST /api/v1/complaint-forms/{id}/print-jobs`

## الحقول الداخلية

الحقل `internal_classification` يخزن مشفراً ولا يدخل في `print-preview` أو بيانات مهمة الطباعة.

## المرفقات

الأنواع المدعومة:

- `identity_document`
- `ownership_proof`
- `power_of_attorney`
- `family_statement`

تسمح النسخة الحالية بصور JPG وJPEG وPNG وملفات PDF حتى 10MB. فحص البرمجيات الخبيثة يجب أن يضاف على مستوى بيئة التشغيل قبل الإنتاج.

## البصمة

المسار `POST /fingerprints` يستقبل نتيجة تطبيق Android أو المكتبة الوسيطة. قيمة `template` تخزن مشفرة على مستوى Laravel. لا يتم إظهار القيمة في الاستجابة.

## الطباعة

المسار `GET /print-preview` يعيد فقط الحقول المسموح طباعتها. لا يعيد `internal_classification` ولا قالب البصمة ولا المسارات الداخلية للمرفقات.

المسار `POST /print-jobs` ينشئ مهمة طباعة ويعيد `printable_hash` لتمكين تطبيق Android أو Print Agent من ربط المهمة بالنسخة التي أرسلها إلى الطابعة.

## الاختبارات

```bash
php artisan test
```

## نقاط يجب تثبيتها قبل التسليم النهائي

- اسم وموديل جهاز البصمة وطريقة توقيع نتيجة الالتقاط.
- طريقة إنشاء PDF أو Print Agent الذي سيستهلك مهمة الطباعة.
- سياسة حذف أو أرشفة البيانات.
- ربط المستخدمين مع Active Directory أو Identity Provider إن وجد.
- قيمة تصنيف البيانات ومدة الاحتفاظ.
- فحص الملفات عبر Antivirus أو ICAP.
- متطلبات التوقيع الرقمي إن كانت مطلوبة.
- إعدادات PostgreSQL وRedis والشبكة في بيئة الجهة المستلمة.
