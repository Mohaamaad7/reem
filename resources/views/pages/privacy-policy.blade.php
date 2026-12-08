@extends('layouts.app')

@section('title', 'سياسة الخصوصية - Privacy Policy')

@section('content')
<div class="container mx-auto px-4 py-12 max-w-4xl">
    <div class="bg-white rounded-2xl shadow-sm border border-amber-200/60 p-8 md:p-12 space-y-8 text-gray-800 leading-relaxed">
        <div class="border-b border-amber-100 pb-6">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">سياسة الخصوصية — تطبيق رونق (Rawnaq)</h1>
            <p class="text-sm text-gray-500">آخر تحديث: {{ date('Y-m-d') }}</p>
        </div>

        <section class="space-y-3">
            <h2 class="text-xl font-bold text-amber-900">1. نظرة عامة</h2>
            <p>
                تطبيق <strong>رونق (Rawnaq)</strong> هو تطبيق تعليمي وبحثي يهدف إلى تنمية مهارات تصميم الأقمشة المستدامة بتقنية النقشة الزائدة.
                نحن نحترم خصوصيتك ونلتزم بحماية البيانات التي يتم جمعها واستخدامها لأغراض الدراسة البحثية وتشغيل التطبيق فقط.
            </p>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-bold text-amber-900">2. البيانات التي نجمعها</h2>
            <ul class="list-disc list-inside space-y-2 text-gray-700">
                <li><strong>بيانات التسجيل والمشارك:</strong> الاسم أو رمز المشارك والبيانات الأساسية اللازمة للدخول إلى أداة التصميم والاستبيانات.</li>
                <li><strong>محتوى التصاميم والاستبيانات:</strong> التصاميم المحفوظة وإجابات الاستبيانات التعليمية والتحكيمية المرتبطة بالبحث العلمي.</li>
                <li><strong>البيانات التقنية الأساسية:</strong> ملفات تعريف الارتباط (Session Cookies) اللازمة لحفظ جلسة تسجيل الدخول وتفضيل اللغة (العربية / الإنجليزية).</li>
            </ul>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-bold text-amber-900">3. كيفية استخدام البيانات</h2>
            <p>
                تُستخدم البيانات حصرياً لتمكين المشاركين والمحكمين من استخدام أداة التصميم وحفظ الأعمال وإتمام الاستبيانات البحثية، ولا يتم بيعها أو مشاركتها مع أي أطراف خارجية لأغراض إعلانية أو تجارية.
            </p>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-bold text-amber-900">4. الإعلانات ومشاركة البيانات</h2>
            <p>
                تطبيق <strong>رونق</strong> خالٍ تماماً من الإعلانات ولا يستخدم خدمات تتبع إعلانية من أطراف ثالثة.
            </p>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-bold text-amber-900">5. الاحتفاظ بالبيانات وحذف الحساب</h2>
            <p>
                يمكن لأي مستخدم طلب تعديل بياناته أو حذف حسابه وجميع تصاميمه المسجلة في أي وقت عبر التواصل معنا على البريد الإلكتروني الرسمي للتطبيق:
                <a href="mailto:m@areyada.com" class="text-amber-700 underline font-semibold">m@areyada.com</a>.
            </p>
        </section>

        <section class="space-y-3 pt-4 border-t border-amber-100">
            <h2 class="text-xl font-bold text-amber-900">Privacy Policy (English Summary)</h2>
            <p>
                <strong>Rawnaq (رونق)</strong> is an educational and academic research application for sustainable textile design. We collect only the essential participant information, saved designs, and survey responses required to operate the platform and conduct academic evaluation. We do not display ads or sell user data. For data deletion or privacy inquiries, contact us at <a href="mailto:m@areyada.com" class="text-amber-700 underline font-semibold">m@areyada.com</a>.
            </p>
        </section>
    </div>
</div>
@endsection
