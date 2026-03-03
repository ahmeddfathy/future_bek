# Future BEK Backend + Blade Frontend

تم تجهيز المشروع ليعمل كـ **Laravel Backend** مع **Laravel Blade Frontend** بحيث الواجهة تتغذى مباشرة من البيانات.

## ما تم تنفيذه

- API endpoints (للربط الخارجي):
  - `GET /api/v1/products`
  - `GET /api/v1/services`
  - `GET /api/v1/projects`
  - `POST /api/v1/contact-messages`
- واجهة Blade داخل نفس المشروع:
  - `GET /` الصفحة الرئيسية (عرض المنتجات/الخدمات/المشاريع)
  - `POST /contact` إرسال فورم التواصل وتخزينه في قاعدة البيانات
- Models:
  - Product
  - Service
  - Project
  - ContactMessage
- Validation لرسائل التواصل عبر API وعبر الويب.
- Migrations للجداول الأساسية.

## الربط بين الباك والفرونت

- الصفحة `home.blade.php` تعرض البيانات القادمة من الـ Models مباشرة عبر `HomeController`.
- فورم التواصل يرسل إلى `ContactController` ثم يتم الحفظ في جدول `contact_messages`.
- بذلك الواجهة (Blade) مربوطة فعلياً بالـ Backend في نفس مشروع Laravel.

## التشغيل محلياً

> ملاحظة: تثبيت الاعتمادات يحتاج اتصال إنترنت (Composer/Packagist).

1. تثبيت الحزم:
   ```bash
   composer install
   ```
2. إعداد البيئة:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. تعديل إعدادات قاعدة البيانات داخل `.env`.
4. تنفيذ المايجريشن:
   ```bash
   php artisan migrate
   ```
5. تشغيل السيرفر:
   ```bash
   php artisan serve
   ```

## الخطوة التالية المقترحة

- نقل CSS الحالي الخاص بالفرونت (لو موجود) إلى Blade Layout للحفاظ على نفس التصميم 100% بدون أي تغيير بصري.
