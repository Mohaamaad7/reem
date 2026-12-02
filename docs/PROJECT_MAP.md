# Project Map — Rawnaq (رونق)

> آخر تحديث: 2026-12-02 (Phase 6 — Design Steps & Contact Info Pages)

---

## Phase 6 — Design Steps & Contact Info Pages (2026-12-02)

- استبدال بطاقتي `استبيان لجنة الحكم` و`استبيان المصممين` في الصفحة الرئيسية (`home.blade.php`) وروابط التذييل بـ:
  1. **خطوات التصميم** (`/design-steps` — `resources/views/pages/design-steps.blade.php`): تعرض خطوات التصميم الأربع في الجزء التطبيقي (المصادر الأساسية، العناصر المستخرجة، الدمج بدون ألوان، البدائل اللونية الدافئة والباردة) بالإضافة إلى 12 نموذجاً منفذاً على القماش ذي النقشة الزائدة مع ميزة التكبير (Lightbox).
  2. **بيانات التواصل** (`/contact` — `resources/views/pages/contact.blade.php`): تعرض فريق التنفيذ (د. مشاعل علي الفائز، أ. ريم علي السعوي — كلية الفنون والتصاميم بجامعة القصيم) وحسابات البريد الجامعي الرسمية للتواصل.
- معالجة واستخراج 50 صورة من ملف `1.docx` في `public/images/design-steps/`.
- الإبقاء على مسارات الاستبيانات (`/expert-survey`, `/designer-survey`) ولوحة التحكم الخاصة بها فعّالة للوصول المباشر دون تأثر.

---

## نظرة عامة

| البند | التفاصيل |
|-------|----------|
| **اسم المشروع** | Rawnaq (رونق) |
| **النوع** | Progressive Web App (PWA) |
| **Framework** | Laravel 11 + Vanilla JS |
| **اللغات** | عربي + إنجليزي (RTL/LTR) |
| **الهدف** | تطبيق تعليمي لمهارات تصميم الأقمشة |

---

## هيكل المشروع

```
rawnaq/
├── app/
│   ├── Http/Controllers/
│   │   ├── Auth/ParticipantAuthController.php
│   │   ├── Auth/AdminAuthController.php
│   │   ├── PageController.php
│   │   ├── SurveyController.php
│   │   └── Admin/
│   ├── Models/
│   │   ├── Participant.php
│   │   ├── SurveyResponse.php
│   │   └── EducationalPage.php
│   └── Middleware/
│
├── resources/
│   ├── views/
│   │   ├── layouts/app.blade.php
│   │   ├── pages/
│   │   │   ├── home.blade.php      # Hub/Dashboard
│   │   │   ├── design-tool.blade.php # Mini-Design Studio
│   │   │   ├── morris.blade.php     # وليام موريس (premium)
│   │   │   ├── fabrics.blade.php    # أقمشة صديقة للبيئة (premium)
│   │   │   ├── technique.blade.php  # النقشة الزائدة (premium)
│   │   │   └── survey.blade.php
│   │   └── admin/
│   ├── css/app.css
│   └── js/app.js
│
├── public/
│   ├── js/canvas-tool.js          # Design Tool Engine
│   ├── images/
│   └── build/                     # Compiled assets
│
└── docs/                          # التوثيق
```

---

## Phase 5 — Technique Page Migration (2026-07-08)

- **New**: صفحة النقشة الزائدة (`/technique`) أعيد بناؤها بنفس تصميم صفحة وليام موريس.
  - **الملف**: `resources/views/pages/technique.blade.php` — من `@extends('layouts.app')` → `@extends('layouts.premium')`
  - **لون الواجهة**: Indigo (`morris-indigo`) كلون accent مميز
  - **نظام المحتوى**: يستخدم `EducationalPage` model (slug: `extra-weft`) بدلاً من المحتوى الثابت
  - **المحتوى**: 13 section مستخلصة من `code_artifact.html` مع الحفاظ على تنسيق الصور والاستشهادات
  - **دعم CSS**: إضافة كلاسات `.image-placeholder`, `.citation`, `.footnote` في `app.css`

### الملفات المعدلة:
| الملف | التغيير |
|-------|---------|
| `resources/views/pages/technique.blade.php` | إعادة بناء كاملة — premium layout + TOC + Intersection Observer |
| `app/Http/Controllers/PageController.php` | `technique()` الآن تجلب `EducationalPage::where('slug', 'technique')` |
| `resources/css/app.css` | +30 سطر — دعم `.image-placeholder`, `.citation`, `.footnote` |
| `database/educational_pages` | سجل جديد `slug: extra-weft` مع 13 section من `code_artifact.html` |
| `public/images/technique/` | مجلد جديد لصور صفحة التقنية (21 صورة) |
| `docs/PROJECT_MAP.md` | هذا التحديث |

## Phase 4 — Hotfix (2026-05-17)

- Fix: Production crash/blank canvas due to absolute asset paths when deployed under a subdirectory.
  - Added `BASE_URL` helper and `absoluteUrl()` in `public/js/canvas-tool.js` to prefix all runtime image URLs and saved-designs fetches with the Laravel-injected `<meta name="base-url">`.
  - Updated modal grids, pattern/fabric image loads (including Fabric.js `fromURL` and `loadSVGFromURL`) to use `absoluteUrl()`.
  - Guarded `_hideEmpty()` against missing `#dt-empty-state` to avoid null access.
- Fix: Service Worker registration respects subdirectory scope by using `meta[base-url]` in `resources/js/app.js`.

Notes:
- PWA icons under `public/images/icons/` are currently empty in the repository; 404s may appear until icons are provided on the server. Functionality is unaffected.

---

## الوحدات البرمجية (Modules)

### 1. نظام إدارة المستخدمين (Auth)
- **ParticipantAuthController**: تسجيل دخول المشاركين
- **AdminAuthController**: تسجيل دخول الإدارة
- **ParticipantAuth Middleware**: حماية صفحات المشاركين
- **المستخدمون**: كود دخول 4 أرقام

### 2. الصفحات التعليمية (Educational Pages)
- **willam.html / morris.blade.php**: صفحة وليام موريس (premium layout)
- **smartFabrics.html / fabrics.blade.php**: صفحة الأقمشة المستدامة (premium layout)
- **technique.blade.php**: صفحة النقشة الزائدة (premium layout, indigo accent)
- **code_artifact.html**: المصدر الأصلي لمحتوى صفحة التقنية
- **المحرر**: Summernote في لوحة التحكم

### 3. أداة التصميم (Design Tool)
- **canvas-tool.js**: محرك Canvas (Fabric.js 5.3.0)
- **design-tool.blade.php**: واجهة المستخدم

#### الميزات الحالية:
- ✅ اختيار القماش (6 خامات)
- ✅ اختيار النقشات (SVG + PNG)
- ✅ Blend Modes (multiply, overlay, etc.)
- ✅ Color Picker (SVG semantic coloring)
- ✅ Opacity slider
- ✅ الحفظ في قاعدة البيانات
- ✅ **الحفظ التلقائي (Auto-Save)** ← جديد
- ✅ **مساحات العمل المتعددة (Workspaces)** ← جديد

### 4. الاستبيان والتقييمات (Surveys & Evaluations)
- **survey.blade.php**: نموذج التقييم الأساسي للمشاركين
- **SurveyController**: معالجة نتائج المشاركين وتصديرها إلى Google Sheets
- **expert-survey.blade.php**: استمارة لجنة التحكيم (ملحق 9 و 10)
- **designer-survey.blade.php**: استمارة تحكيم المصممين (ملحق 11)
- **EvaluationController**: معالجة الاستمارات المخصصة وإرسال إشعار بالبريد الإلكتروني للإدارة (`NewEvaluationNotification`)
- **EvaluationAdminController**: عرض نتائج التقييمات في لوحة التحكم

### 5. لوحة التحكم (Admin)
- إدارة المشاركين
- عرض وتصدير الاستجابات
- تحرير المحتوى التعليمي (Summernote)

---

## التغييرات الأخيرة (2026-05-13)

### Mini-Design Studio Phase 1

#### 1. الحفظ التلقائي (Auto-Save)
- **الآلية**:监听 أحداث Fabric.js
  - `object:modified`
  - `object:added`
  - `object:removed`
  - `object:scaled`
  - `object:rotated`
- **التخزين**: localStorage
- **المفتاح**: `rawnaq_autosave`
- **Debounce**: 500ms

#### 2. مساحات العمل (Workspaces)
- **الحد الأقصى**: 10 مساحات
- **التسمية**: تلقائية + double-click لإعادة التسمية
- **الحذف**: مع تأكيد
- **التخزين**: localStorage (key: `rawnaq_workspaces`)

#### الملفات المعدلة:
| الملف | التغيير |
|-------|---------|
| `public/js/canvas-tool.js` | +350 سطر (AutoSave + Workspaces complete) |
| `resources/views/pages/design-tool.blade.php` | +UI التبويبات (5 أسطر) |
| `resources/css/app.css` | +50 سطر (Workspace tabs styles) |

### Mini-Design Studio Phase 2

#### 1. وضع الرسم الحر (Drawing Mode Toggle)
- **الآلية**: `canvas.isDrawingMode = true/false`
- **التبديل**: زر في شريط الأدوات الأيسر (Select ↔ Draw)
- **الأيقونة**: SVG تتغير حسب الوضع (pointer/pen)

#### 2. محرك الفرش (Brushes Engine)
- **PencilBrush**: قلم ناعم `new fabric.PencilBrush(canvas)`
- **SprayBrush**: بخاخ نقطي `new fabric.SprayBrush(canvas)`
- **Object-Removal Eraser**: ممحاة تحذف الكائنات المرسومة دون المساس بالقماش

#### 3. إعدادات الفرشاة (Brush Settings)
- **حجم الفرشاة**: شريط تمرير (slider) في لوحة الإعدادات
- **لون الفرشاة**: `<input type="color">` للـ Pencil/Spray
- **حجم الممحاة**: شريط تمرير منفصل يظهر عند اختيار Eraser

#### 4. شريط الأدوات (Toolbar Layout)
- **الموقع**: يسار الكانفاس (عمودي), كل أيقونة بسطر
- **العرض**: 52px ديسكتوب / 46px تابلت
- **الموبايل**: يتحول إلى شريط أفقي أعلى الكانفاس (ارتفاع 44px)
- **RTL**: يبقى على اليسار الفيزيائي باستخدام `order` في CSS

#### 5. التكامل مع الحفظ التلقائي
- **`path:created`**: حدث جديد في auto-save لضمان حفظ المسارات
- **`_isDrawingPath`**: خاصية مخصصة لكل Path تُضاف إلى `canvas.toJSON()`
- **تحديث**: جميع استدعاءات `canvas.toJSON()` تشمل `_isDrawingPath`

#### الملفات المعدلة:
| الملف | التغيير |
|-------|---------|
| `public/js/canvas-tool.js` | +160 سطر (Drawing Engine + auto-save integration) |
| `resources/views/pages/design-tool.blade.php` | +60 سطر (HTML toolbar + SVG icons + settings panel) |
| `resources/css/app.css` | +170 سطر (Toolbar + RTL + responsive styles) |

### Mini-Design Studio Phase 2 — Fixes (2026-05-13)

#### 1. مؤشر الفأرة الدائري (Brush Cursor)
- **الآلية**: عنصر `div` منفصل (`position: fixed; pointer-events: none`) يتحرك فوق الكانفاس
- **يتغير القطر**: بناءً على حجم الفرشاة أو الممحاة المختارة
- **الأحداث**: `mouse:move` يحرك الدائرة، `mouse:down` يخفيها أثناء الرسم، `mouse:up` يعيدها

#### 2. إصلاح الممحاة (Eraser Fix)
- **المشكلة**: الممحاة تمسح `_guideFrame` مما يخلق فراغاً يبدو كأنه محو للقماش
- **الحل**: إضافة `erasable: false` إلى الـ Guide Frame
- **النتيجة**: الممحاة تمسح فقط النقوشات والمسارات المرسومة، والقماش (backgroundImage) محمي تلقائياً

#### 3. نظام Undo/Redo
- **الآلية**: `_history[]` مصفوفة JSON snapshots (حد أقصى 50 خطوة)
- **الاختصارات**: `Ctrl+Z` للتراجع، `Ctrl+Shift+Z` للإعادة
- **الأزرار**: ↩ و ↪ في شريط الإجراءات السفلي (floating action bar)
- **Debounce**: 300ms بين كل snapshot
- **حماية**: `_isUndoRedo` flag يمنع حفظ snapshots أثناء التنقل

#### 4. حفظ التصميم والرجوع إليه
- **beforeunload**: حفظ فوري عند إغلاق التبويب
- **Auto-save recovery**: لا يمسح auto-save بعد الاسترجاع (يبقى كنسخة احتياطية)

#### الملفات المعدلة:
| الملف | التغيير |
|-------|---------|
| `public/js/canvas-tool.js` | +100 سطر (Undo/Redo + cursor preview + erasable fix + beforeunload) |
| `resources/views/pages/design-tool.blade.php` | +سطرين (أزرار Undo/Redo في floating bar) |
| `resources/css/app.css` | +15 سطر (`.dt-cursor-preview` + `.dt-fab-btn--icon`) |

### Mini-Design Studio Phase 2 — Fixes v2 (2026-05-13)

#### 1. إصلاح الممحاة نهائياً (Eraser — erasable flag on backgroundImage)
- **المشكلة**: `EraserBrush` في Fabric.js 5.3 كان يمسح `backgroundImage` (القماش) عند الرسم فوقه
- **السبب الجذري**: `backgroundImage` لم يحمل خاصية `erasable: false` رغم أن `_guideFrame` كان يحملها
- **الحل**: إضافة `erasable: false` في موضعين:
  - `_selectFabric()` عند تحميل القماش الجديد
  - `_restoreBackground()` عند إعادة تحميل القماش من autosave/workspace
- **النتيجة**: الممحاة تمسح فقط الكائنات والمسارات المرسومة، القماش محمي تماماً

#### 2. إصلاح Undo — Snapshots خاطئة أثناء التحميل
- **المشكلة**: `loadFromJSON()` يُطلق أحداث `object:added` لكل كائن → كل حدث يُنشئ snapshot في `_history` → عند الضغط Undo يرجع لحالات وسيطة فارغة
- **الحل**: `_isUndoRedo = true` قبل كل `loadFromJSON` في:
  - `_tryRecovery()` — autosave recovery
  - `_tryRecovery()` — workspace recovery
  - `_loadWorkspaceIntoCanvas()` — workspace switch
- **بعد اكتمال التحميل**: `_isUndoRedo = false` ثم `_saveHistorySnapshot()` مرة واحدة كنقطة بداية نظيفة

#### 3. إصلاح تهيئة Undo — Snapshot فارغ مُبكر
- **المشكلة**: `_initUndoRedo()` كان يستدعي `_saveHistorySnapshot()` مباشرة قبل `_tryRecovery()` → snapshot فارغ يُدخل في التاريخ → Undo يرجع لحالة فارغة بدلاً من التوقف
- **الحل**: `_initUndoRedo()` يبدأ بـ `_isUndoRedo = true` بدون snapshot مبكر — `_tryRecovery()` هي التي تزرع أول snapshot صحيح بعد اكتمال تحميل البيانات

#### 4. إعادة ضبط تاريخ Undo عند تبديل الـ Workspace
- **المشكلة**: عند التبديل بين مساحات العمل كان تاريخ Undo يحمل حالات من الـ workspace السابق
- **الحل**: `_loadWorkspaceIntoCanvas()` يُصفّر `_history` و `_historyIndex` بعد تحميل الـ workspace ويبدأ تاريخاً جديداً

#### الملفات المعدلة:
| الملف | التغيير |
|-------|---------|
| `public/js/canvas-tool.js` | +25 سطر جراحية — 4 إصلاحات دقيقة |

### Mini-Design Studio Phase 3 — Layers Panel (2026-05-16)

#### 1. معمارية لوحة الطبقات (Layers Panel UI)
- **الموقع**: شريط جانبي أيمن (`.dt-sidebar-right`) على الديسكتوب
- **الموبايل**: Bottom Sheet مع زر عائم (`.dt-layers-fab`)
- **المصدر**: تقرأ من `canvas.getObjects()` وتُحدث نفسها تلقائياً عبر أحداث `object:added/removed/modified`
- **كل طبقة تحتوي على**:
  - اسم مبسط + أيقونة معبرة (🧵 قماش، ✏️ رسم حر، 🎨 نقشة SVG، 🖼️ عنصر)
  - زر إخفاء/إظهار (👁️) يتحكم في `obj.visible`
  - زر قفل (🔒) يتحكم في `selectable/evented/hasControls/hasBorders`
  - زر حذف (🗑️) لحذف الطبقة
  - أزرار ترتيب (🔼 🔽) عبر `bringForward` / `sendBackwards`

#### 2. تحويل الأقمشة إلى طبقات عادية (Fabric as Layers)
- **تغيير جذري**: توقف عن استخدام `canvas.setBackgroundImage()`
- **البديل**: إضافة القماش كـ `fabric.Image` عادي عبر `canvas.add()` + `sendToBack()`
- **التأمين (Guardrail)**: القماش يُضاف بخصائص:
  ```
  selectable: false, evented: false, hasControls: false, hasBorders: false, _locked: true
  ```
- **النتيجة**: القماش يظهر كطبقة عادية في لوحة الطبقات، لا يمكن تحديده أو تحريكه إلا بعد رفع القفل

#### 3. تجميع خطوط الرسم الحر (Freehand Drawing Grouping)
- كل `fabric.Path` يحمل `_isDrawingPath = true` يتم تجميعه تحت طبقة واحدة باسم "رسم حر"
- عند حذف/إخفاء طبقة "رسم حر"، يتم تنفيذ الإجراء على **جميع** الـ paths دفعة واحدة
- في الواجهة، طبقة واحدة فقط تظهر باسم "رسم حر" مع أيقونة ✏️

#### 4. مزامنة الحالة (Serialization)
- جميع استدعاءات `canvas.toJSON()` تشمل الآن: `_isFabric`, `_fabricName`, `_locked`
- auto-save و undo/redo و workspaces تعمل مع النظام الجديد
- `_loadDesignIntoCanvas()` يعيّن خصائص القفل تلقائياً عند استرجاع تصميم محفوظ

#### الملفات المعدلة:
| الملف | التغيير |
|-------|---------|
| `public/js/canvas-tool.js` | +200 سطر — تحويل fabric إلى layer + نظام الطبقات + تجميع الرسم الحر |
| `resources/views/pages/design-tool.blade.php` | +30 سطر — HTML لوحة الطبقات + Bottom Sheet + زر عائم |
| `resources/css/app.css` | +120 سطر — أنماط `.dt-sidebar-right` + `.dt-layer-item` + Bottom Sheet |

#### كود Deprecated:
- `canvas.setBackgroundImage()` — لم يُعد مستخدماً في `_selectFabric()` و `_restoreBackground()`
- `canvas.backgroundImage` — تم استبداله بكائنات `_isFabric` عادية
- المرجع الوحيد المتبقي لـ `backgroundImage = null` في `_loadDesignIntoCanvas()` هو إجراء أمان لتصاميم قديمة

### Mini-Design Studio Phase 4 — Dark Theme Redesign (2026-05-16)

#### 1. إعادة تصميم الواجهة الكاملة (Dark Theme)
- **الخلفية**: من `#FAFAFA` متدرجة إلى `#1a1a1a` داكنة
- **الكانفاس**: خلفية بيضاء صافية مع ظل واضح
- **شريط الأدوات**: داكن مع أزرار ذهبية عند التفعيل
- **لوحة الطبقات**: داكنة (`#242424`) مع عناصر (`#2a2a2a`)

#### 2. نظام الطبقات اليدوي (Manual Layer Management)
- **إلغاء الإضافة التلقائية**: القماش لا يُضاف تلقائياً بعد الآن
- **زر "إضافة طبقة"**: المستخدم يضغط ويختار النوع:
  - 🧵 طبقة قماش → modal اختيار القماش
  - 🎨 طبقة نقشة → modal اختيار النقشة
  - ✏️ طبقة رسم حر → تفعيل وضع الرسم
- **هيكل الطبقة**: `{ id, name, type, visible, locked }`
- **ربط الكائنات**: كل كائن كانفاس يحمل `_layerId` يشير لطبقته

#### 3. شريط عائم (Floating Toolbar)
- يظهر فوق الكانفاس عند تفعيل وضع الرسم
- يحتوي على: ألوان (أخضر/أحمر/ذهبي) + أيقونة فرشاة + slider حجم

#### 4. Modals للاختيار
- **Fabric Modal**: شبكة الأقمشة المتاحة
- **Pattern Modal**: شبكة النقوش المتاحة
- يُغلقان بالضغط على X أو خارج المحتوى

#### 5. التوافق مع الميزات القديمة
- **Auto-save**: يحفظ `_layers` + `activeLayerId`
- **Workspaces**: يحفظ/يسترجع `_layers` مع كل workspace
- **Undo/Redo**: يعمل عبر `_layerId` في serialization
- **Saved Designs**: يسترجع `_layers` من التصميم المحفوظ
- **Mobile**: يحتفظ بالتبويبات القديمة كـ fallback

#### الملفات المعدلة:
| الملف | التغيير |
|-------|---------|
| `public/js/canvas-tool.js` | إعادة بناء نظام الطبقات (+300 سطر) |
| `resources/views/pages/design-tool.blade.php` | إعادة بناء HTML كاملة |
| `resources/css/app.css` | +300 سطر (dark theme + أنماط جديدة) |

#### كود Deprecated (Phase 4):
- التبويبات (Fabric/Patterns/Adjust) — مخفية على الديسكتوب، تُستخدم فقط في الموبايل
- `_selectFabric()` — على الديسكتوب لا يفعل شيئاً (يُستخدم عبر modal)
- `_addPattern()` — على الديسكتوب يُنشئ طبقة تلقائياً (للتوافق مع الموبايل)

### Mini-Design Studio Phase 4 — Fixes v2: Color Picker + Lock Drawing (2026-05-16)

#### 1. إعادة Color Picker إلى عناصر التحكم
- **المشكلة**: في Phase 4 تم حذف `#dt-color-section` و `#dt-color-swatches` و `#dt-color-picker` من واجهة الديسكتوب (كانت في الشريط الجانبي القديم). كذلك تم حذف عناصر إعدادات الفرشاة (`#dt-brush-color`, `#dt-brush-size`, `#dt-eraser-size`).
- **الحل**:
  - إضافة `dt-draw-settings` كشريط جانبي ضيق بين شريط الأدوات الأيسر ومنطقة الكانفاس.
  - إعادة بناء كامل لعناصر التحكم داخله:
    - `#dt-color-section` مع `#dt-color-swatches` (8 ألوان) و `#dt-color-picker` (لون مخصص) ← لتلوين SVG
    - `#dt-blend-section` مع `#dt-blend-group` ← لأوضاع المزج
    - `#dt-draw-size-wrap` ← حجم الفرشاة
    - `#dt-draw-color-wrap` ← لون الفرشاة
    - `#dt-eraser-size-wrap` ← حجم الممحاة
  - إضافة زر `#dt-draw-color-toggle` في شريط الأدوات الأيسر لعرض/إخفاء لوحة الألوان.
  - إضافة CSS داكن متوافق مع تصميم Phase 4.

#### 2. منع الرسم على الطبقة المقفولة
- **المشكلة**: `canvas.isDrawingMode = true` كان يتجاوز خصائص `selectable/evented` للكائنات، مما يسمح بإنشاء مسارات رسم جديدة على طبقات مقفولة.
- **السبب الجذري**: حدث `path:created` كان يُسند `_layerId` للطبقة النشطة دون التحقق من حالة `locked`.
- **الحل**: إضافة فحص أمان (`guard`) في 3 مواضع:
  1. `path:created` (السطر 1094) — بعد إنشاء المسار، إذا كانت الطبقة النشطة `locked === true` يتم حذف المسار فوراً.
  2. `_toggleDrawingMode()` (السطر 2028) — منع تفعيل وضع الرسم إذا كانت الطبقة النشطة مقفولة.
  3. `_selectBrush()` (السطر 2067) — منع اختيار فرشاة إذا كانت الطبقة النشطة مقفولة.

#### 3. إصلاح Deprecated (Color Picker)
- عناصر HTML القديمة التي أُعيدت:
  - `#dt-color-section` / `#dt-color-swatches` / `#dt-color-picker` — عادت في `dt-draw-settings`
  - `#dt-brush-color` / `#dt-brush-size` / `#dt-eraser-size` — عادت في `dt-draw-settings`
  - `#dt-blend-section` / `#dt-blend-group` — عادت في `dt-draw-settings`

#### 4. إصلاح عرض التابلت — ملء الكانفاس للمساحة
- **المشكلة**: الكانفاس كان يأخذ 80% فقط من المساحة المتاحة، والشريط الجانبي الأيمن عرضه 280px ثابت، مما ينتج كانفاس بحجم 315px فقط على تابلت 768px.
- **الحل**:
  - زيادة `fillRatio` من 0.80 إلى **0.92** على التابلت (768px–1024px) في `_resizeCanvas()`
  - تقليل عرض `.dt-sidebar-right` من 280px إلى **200px** على التابلت
  - تقليل padding `.dt-canvas-area` من `1.5rem` إلى `1rem` على التابلت
- **النتيجة**: الكانفاس أصبح 458px بدلاً من 315px (↑43%)

#### الملفات المعدلة:
| الملف | التغيير |
|-------|---------|
| `resources/views/pages/design-tool.blade.php` | +55 سطر — إضافة `dt-draw-settings` مع كامل عناصر التحكم |
| `resources/css/app.css` | +65 سطر — أنماط داكنة لعناصر `dt-draw-settings` + تحسينات تابلت |
| `public/js/canvas-tool.js` | +35 سطر — 3 حراسات لقفل الطبقات + تحسين `fillRatio` للتابلت |

### Mini-Design Studio Phase 4 — Hotfix (2026-05-16)

#### 1. إصلاح انهيار Constructor (Null DOM References)
- **المشكلة**: عند Phase 4 تم حذف عناصر HTML لإعدادات الفرش (`dt-draw-settings`, `dt-brush-size`, `dt-brush-color`, `dt-eraser-size`) والتبويبات (`dt-category-tabs`, `dt-pattern-grid`) من Blade template (الديسكتوب)، لكن الكود ظل يحاول الوصول إليها.
- **السبب الجذري**: 
  1. `this._brushSizeInput.addEventListener(...)` على `null` يوقف Constructor بالكامل.
  2. استخدام `.appendChild()` على حاويات محذوفة مثل `self.categoryTabs` و `self.patternGrid` أثناء جلب البيانات.
- **التأثير**: كل الدوال اللاحقة لم تُستدعى (أزرار لا تعمل)، وتوقف الصفحة عن التحميل بعد جلب البيانات (شاشة بيضاء).
- **الحل**: إضافة null-safety checks (`if (element)`) قبل كل `.addEventListener()`, `.hidden`, و `.appendChild()` على العناصر المحذوفة.
- **تكامل مع Floating Toolbar**: عندما لا توجد عناصر الفرش القديمة، يُقرأ حجم الفرشاة من `ftbSizeSlider` كبديل.

#### 2. إصلاح جلب الأصول (API Routing Fix)
- **المشكلة**: استدعاء `fetch('/api/patterns')` كمسار مطلق يفشل عندما يتم استضافة المشروع في مجلد فرعي (مثل `localhost/reem1/public/`) ويعمل فقط على النطاق المباشر (مثل `reem1.test`).
- **الحل**: 
  - حقن `url('/')` كـ `<meta name="base-url">` في `layouts/app.blade.php`.
  - قراءة الـ `base-url` في `canvas-tool.js` وإضافته قبل روابط الـ API.

#### الملفات المعدلة:
| الملف | التغيير |
|-------|---------|
| `resources/views/layouts/app.blade.php` | إضافة `<meta name="base-url">` لدعم الـ API |
| `public/js/canvas-tool.js` | إصلاح مسارات API بـ `base-url` + حماية شاملة من null reference في `appendChild` |

### Mini-Design Studio Phase 4 — Logic, State & UI Fixes (2026-05-16)

#### 1. استقلالية مساحات العمل والطبقات (Workspace Isolation)
- **المشكلة**: عند التبديل أو إنشاء مساحات عمل جديدة، تتداخل الطبقات والرسومات القديمة وتظهر كانها جديدة، مما يسبب وهم بـ "الإنشاء التلقائي لطبقات القماش".
- **السبب الجذري**: عدم تفريغ مصفوفة `_layers` نهائياً عند تحميل مساحة فارغة، ووجود ثغرة في تفريغ الكانفاس عبر تكرار وحذف العناصر مباشرة (`Index Shifting`).
- **الحل**: 
  - تصفير مصفوفة `this._layers = []` و `this._activeLayerId = null` عند إنشاء مساحة جديدة.
  - استخدام `this.canvas.getObjects().slice().forEach(...)` لحذف جميع الكائنات من الذاكرة والكانفاس بشكل آمن لتجنب تفويت العناصر.

#### 2. تحسينات تجربة المستخدم والاستجابة (Responsiveness)
- **المشكلة**: مساحة الرسم صغيرة ومضغوطة بهوامش كبيرة على التابلت (iPad)، والألواح الجانبية تأخذ مساحة زائدة. وتجربة الرسم سيئة ومختلة على شاشات الهواتف الرأسية (Portrait).
- **الحل**:
  - **التابلت**: تغيير ترتيب `.dt-canvas-area` إلى `justify-content: flex-start;` وتقليل الهوامش العلوية وتوسيع منطقة العمل.
  - **طي اللوحات**: تمت إضافة أزرار طي/توسيع (Toggle Collapse) للوحات الجانبية (`#dt-draw-settings` و `#dt-sidebar-right`) لتحرير مساحة أكبر للرسم.
  - **الموبايل (إجبار الوضع الأفقي)**: تم دمج شاشة Overlay (`.dt-force-landscape`) تظهر فقط عند استخدام الهاتف بوضعية (Portrait) تطلب من المستخدم تدوير الجهاز أفقياً للحصول على بيئة عمل مثالية للرسم بدون تقاطع مع الأدوات.

#### الملفات المعدلة:
| الملف | التغيير |
|-------|---------|
| `public/js/canvas-tool.js` | إصلاح تفريغ الـ Canvas بـ `slice()`، وتصفير الـ Layers، وإضافة أحداث طي اللوحات. |
| `resources/css/app.css` | تعديل الـ Media Queries للتابلت والموبايل، وأنماط طي اللوحات الجانبية وإجبار الوضع الأفقي. |
| `resources/views/pages/design-tool.blade.php` | إضافة كود HTML الخاص برسالة إجبار الوضع الأفقي وأزرار طي اللوحات الجانبية. |

---

## التقنيات المستخدمة

| التقنية | الإصدار |
|---------|---------|
| Laravel | 11.x |
| Fabric.js | 5.3.0 |
| Tailwind CSS | 4.x |
| Vite | 8.x |
| Summernote | (Admin only) |

---

## المسارات (Routes)

| المسار | الوصف |
|--------|-------|
| `/` | الصفحة الرئيسية (Hub) |
| `/login` | شاشة الدخول |
| `/morris` | صفحة وليام موريس |
| `/fabrics` | صفحة الأقمشة |
| `/technique` | صفحة التقنية (Premium Layout) |
| `/design-tool` | أداة التصميم |
| `/survey` | الاستبيان |
| `/admin/*` | لوحة التحكم |

---

## ملاحظات للتطوير المستقبلي

1. **مساحات العمل**: حالياً تخزن في localStorage فقط. يمكن إضافة مزامنة مع الخادم لاحقاً.
2. **SVG Patterns**: حالياً 6 أنماط. يمكن إضافة المزيد من `public/images/patterns/`
3. **الأقمشة**: يمكن استبدال الصور placeholder بصور حقيقية
4. **PWA**: يعمل حالياً على Android Chrome. يحتاج تحسين لـ iOS
5. **لوحة الطبقات**: يمكن إضافة دعم التجميع (Groups) وتسمية الطبقات المخصصة

---

##色彩的

- Primary: `#8B6914` (ذهبي)
- Secondary: `#2D5A3D` (أخضر غابة)
- Background: `#0F0A05` / `#1E1409`
- Text: `#F5E6C8` (كريمي)

---

*آخر تحديث: 2026-05-16 — Mini-Design Studio Phase 4 — Dark Theme Redesign*