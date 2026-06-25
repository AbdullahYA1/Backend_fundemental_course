<?php

function clean_contact_input(array $data): array
{
    // TODO: رجّع مصفوفة نظيفة فيها هذي المفاتيح:
    // name, email, phone, subject, message.
    //
    // تلميحات:
    // - استخدم trim لإزالة المسافات الزايدة من النصوص
    // - شيل أي HTML tags من name و subject و message
    // - نظّف الإيميل بـ FILTER_SANITIZE_EMAIL
    // - في رقم الهاتف اسمح فقط بالأرقام والمسافات و + و -
    return [];
}

function validate_contact_form(array $data, array $config): array
{
    // TODO: رجّع مصفوفة فيها أخطاء التحقق (associative array).
    //
    // المفاتيح المتوقعة عند وجود خطأ:
    // name, email, phone, subject, message.
    //
    // تلميحات:
    // - استخدم $config['limits'] للحد الأدنى والأقصى لطول النص
    // - استخدم filter_var(..., FILTER_VALIDATE_EMAIL) للتحقق من الإيميل
    // - رقم الهاتف اختياري، لكن إذا موجود يجب يكون بصيغة سعودية:
    //   05xxxxxxxx أو +9665xxxxxxxx
    // - الـ subject يجب يكون من ضمن $config['subjects']
    return [];
}
