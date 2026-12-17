<?php
ini_set('display_errors', '0');
ini_set('log_errors', '1');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Strict',
    'secure' => isset($_SERVER['HTTPS'])
]);
session_start();

header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: SAMEORIGIN");
header("Referrer-Policy: strict-origin-when-cross-origin");

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>تقنية التوليد المعزز بالاسترجاع (RAG) — ويب 3</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;800&display=swap" rel="stylesheet">
<style>
:root{--bg:#eef3f2;--card:#fbfdfd;--ink:#1d2b32;--mut:#5e7078;--ac:#2f6c73;--ok:#2e6b4e;--bad:#9c352d;--line:#d3dfe1}
@media(prefers-color-scheme:dark){:root:not([data-theme="light"]){--bg:#131b1f;--card:#1b252a;--ink:#e2ecee;--mut:#93a6ab;--ac:#67a8af;--ok:#5ea382;--bad:#d9776f;--line:#2b3a41}}
:root[data-theme="dark"]{--bg:#131b1f;--card:#1b252a;--ink:#e2ecee;--mut:#93a6ab;--ac:#67a8af;--ok:#5ea382;--bad:#d9776f;--line:#2b3a41}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.85 Cairo,Tahoma,sans-serif}
header{background:var(--card);border-bottom:1px solid var(--line);padding:24px 20px}
.head-in{max-width:980px;margin:auto;position:relative}
.badge{display:inline-block;background:color-mix(in srgb,var(--ac) 12%,transparent);color:var(--ac);padding:3px 12px;border-radius:6px;font-weight:600;font-size:13px}
h1{font-size:clamp(23px,4.2vw,36px);margin:8px 0 6px;font-weight:800}
h1 em{font-style:normal;color:var(--ac)}
.meta{color:var(--mut);font-size:14px;display:flex;flex-wrap:wrap;gap:16px}
.theme-btn{position:absolute;left:0;top:0;border:1px solid var(--line);background:var(--bg);color:var(--ink);padding:5px 12px;border-radius:8px;cursor:pointer;font:inherit;font-size:13px}
nav{position:sticky;top:0;background:var(--bg);z-index:10;border-bottom:1px solid var(--line);display:flex;gap:4px;overflow-x:auto;padding:8px 14px}
nav button{font:inherit;font-weight:600;border:0;background:none;color:var(--mut);padding:6px 12px;border-radius:8px;cursor:pointer;white-space:nowrap;font-size:14px}
nav button:hover{color:var(--ink);background:var(--card)}
nav button.on{background:var(--ac);color:#fff}
main{max-width:980px;margin:auto;padding:18px 16px 60px}
section{display:none;animation:fade .25s}section.on{display:block}
@keyframes fade{from{opacity:0;transform:translateY(5px)}}
.card{background:var(--card);border:1px solid var(--line);border-radius:12px;padding:20px;margin:14px 0;box-shadow:0 2px 6px rgba(0,0,0,.03)}
.grid{display:grid;gap:14px;grid-template-columns:repeat(auto-fit,minmax(225px,1fr))}
.tile{border:1px solid var(--line);border-top:3px solid var(--ac);border-radius:10px;padding:14px;background:var(--card);cursor:pointer;text-align:right;font:inherit;color:inherit;transition:.2s}
.tile:hover{transform:translateY(-2px);box-shadow:0 4px 10px rgba(0,0,0,.06)}
.tile b{display:block;color:var(--ac);margin-bottom:4px}
.tip{border-right:4px solid var(--ac);background:var(--bg);padding:12px 14px;border-radius:6px;margin:12px 0}
.flow{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin:12px 0}
.node{flex:1;min-width:130px;text-align:center;border:1px solid var(--line);background:var(--bg);border-radius:10px;padding:10px;font-weight:600;font-size:14px}
.arr{font-size:18px;color:var(--ac);font-weight:800}
.btn{font:inherit;font-weight:600;background:var(--ac);color:#fff;border:0;border-radius:8px;padding:7px 16px;cursor:pointer;margin:4px 0}
.seg{display:inline-flex;border:1px solid var(--line);background:var(--bg);border-radius:8px;padding:3px;gap:3px;margin:6px 0}
.seg button{font:inherit;font-weight:600;border:0;padding:5px 13px;background:none;color:var(--mut);cursor:pointer;font-size:14px;border-radius:6px}
.seg button.on{background:var(--card);color:var(--ink);box-shadow:0 1px 3px rgba(0,0,0,.08)}
table{border-collapse:collapse;width:100%;font-size:15px}th,td{border-bottom:1px solid var(--line);padding:9px 10px;text-align:right}th{background:var(--bg);font-weight:800}
.alert{padding:11px 14px;border-radius:8px;margin:10px 0;font-weight:600}
.alert.good{background:color-mix(in srgb,var(--ok) 12%,transparent);border:1px solid color-mix(in srgb,var(--ok) 45%,transparent);color:var(--ok)}
.alert.bad{background:color-mix(in srgb,var(--bad) 12%,transparent);border:1px solid color-mix(in srgb,var(--bad) 45%,transparent);color:var(--bad)}
.step{border:1px solid var(--line);background:var(--bg);border-radius:8px;padding:9px 12px;margin:7px 0;opacity:.4;transition:.35s}.step.on{opacity:1;border-right:4px solid var(--ac)}
footer{text-align:center;color:var(--mut);padding:20px;border-top:1px solid var(--line);font-size:14px;background:var(--card)}
</style>
</head>
<body>
<header>
<div class="head-in">
<button class="theme-btn" id="tbtn">🌓 المظهر</button>
<span class="badge">مادة: ويب 3 · المصطلح: RAG</span>
<h1>تقنية <em>التوليد المعزز بالاسترجاع</em> (RAG)</h1>
<div class="meta">

</div>
</div>
</header>

<nav id="nav"></nav>

<main>
<section id="sec0">
<div class="card"><h2>نظرة شاملة على البحث</h2>
<p>استكشف جميع محاور البحث الـ 11 بشكل تفاعلي، وجرّب محاكاة عمل تقنية <b>Retrieval-Augmented Generation</b> والتبديل بين وضعي RAG والنموذج العام.</p></div>
<div class="grid" id="tiles"></div>
</section>

<section id="sec1">
<div class="card"><h2>1. التعريف: ما هو مصطلح RAG؟</h2>
<p>اختصار لـ <b>Retrieval-Augmented Generation</b> (التوليد المعزز بالاسترجاع). هي تقنية وهندسة برمجية تُستخدم لتحسين دقة وموثوقية النماذج اللغوية الكبيرة (LLMs مثل ChatGPT وGemini) عبر ربطها بمصادر بيانات خارجية محدّثة وموثوقة (ملفات شركة، كتب جامعية، قواعد بيانات) ليقرأ منها النموذج قبل صياغة إجابته.</p>
<div class="tip">📜 <b>أصل التسمية وتاريخها:</b> ظهر المصطلح لأول مرة عام <b>2020</b> في ورقة بحثية لباحثي شركة <b>Meta</b> (فيسبوك سابقاً) بعنوان: <br><code dir="ltr">Retrieval-Augmented Generation for Knowledge-Intensive NLP Tasks</code><br>وتدمج التقنية عنصرين: <b>الاسترجاع (Retrieval)</b> من قواعد البيانات، و<b>التوليد النصي (Generation)</b> عبر الذكاء الاصطناعي.</div>
</div></section>

<section id="sec2">
<div class="card"><h2>2. الهدف من وجوده: المشكلات التي يحلّها</h2>
<p>تعاني النماذج اللغوية عند الاعتماد عليها بمفردها من 3 مشكلات جوهرية:</p>
<div class="grid">
<div class="card" style="margin:0"><b>1️⃣ محدودية المعرفة زمنياً</b><p>توقف معرفة النموذج عند تاريخ تدريبه؛ فلا يملك معلومات عن الأحداث أو التحديثات البرمجية اللاحقة.</p></div>
<div class="card" style="margin:0"><b>2️⃣ غياب البيانات الخاصة</b><p>النموذج العام مُدرَّب على الإنترنت العام فقط، فلا يعرف ملفات شركتك الداخلية أو محاضرات جامعتك.</p></div>
<div class="card" style="margin:0"><b>3️⃣ ظاهرة الهلوسة (Hallucination)</b><p>عند سؤال النموذج عن معلومة يجهلها، قد يخترع إجابة غير صحيحة ويقدمها بثقة عالية.</p></div>
</div>
<div class="alert good">🎯 <b>الهدف الأساسي:</b> الوصول إلى معلومات خارجية حديثة وموثوقة قبل توليد الإجابة، دون الحاجة لإعادة تدريب النموذج.</div>
</div></section>

<section id="sec3">
<div class="card"><h2>3. الوظيفة: كيف يعمل نظام RAG؟</h2>
<p>يعمل نظام RAG بطريقة تشبه <b>امتحان الكتاب المفتوح</b> عبر مرحلتين متكاملتين:</p>
<h3>أولاً: مرحلة التجهيز والفهرسة (في الخلفية لمرة واحدة)</h3>
<div class="flow">
<div class="node">📄 المستندات الخارجية<br><small>PDF، ويب، قواعد بيانات</small></div><span class="arr">←</span>
<div class="node">✂️ التقسيم (Chunks)<br><small>فقرات صغيرة مترابطة</small></div><span class="arr">←</span>
<div class="node">🔢 التضمين (Embeddings)<br><small>تمثيل رياضي للمعنى</small></div><span class="arr">←</span>
<div class="node">🗄️ Vector Database<br><small>تخزين للبحث الدلالي السريع</small></div>
</div>
<h3>ثانياً: مرحلة الاسترجاع والتوليد (عند كل سؤال)</h3>
<button class="btn" id="runAnim">▶ محاكاة خطوات الإجابة</button>
<div id="animBox">
<div class="step"><b>1. الاسترجاع (Retrieval):</b> يبحث النظام في قاعدة المتجهات عن أكثر الفقرات صلة بمعنى سؤال المستخدم.</div>
<div class="step"><b>2. التعزيز (Augmentation):</b> يدمج سؤال المستخدم مع الفقرات المسترجعة في رسالة (Prompt) موحدة.</div>
<div class="step"><b>3. التوليد (Generation):</b> يقرأ النموذج اللغوي الفقرات المرفقة ويكتب إجابة دقيقة ومنسقة مستنداً إليها.</div>
</div>
</div></section>

<section id="sec4">
<div class="card"><h2>4. أين يُستخدم؟ (أمثلة واقعية)</h2>
<div class="grid">
<div class="card" style="margin:0"><b>🔍 محرك البحث Perplexity AI</b><p>يبحث في الويب لحظياً عن أحدث المعلومات ثم يلخّص الإجابة مع إرفاق روابط المصادر التي اعتمد عليها.</p></div>
<div class="card" style="margin:0"><b>💬 مساعدات خدمة العملاء</b><p>تُربط بوثائق وسياسات الشركة الداخلية، فتجيب عن استفسارات العملاء بدقة وموثوقية.</p></div>
<div class="card" style="margin:0"><b>📚 مساعدات المستندات والبرمجة</b><p>مثل <b>Google NotebookLM</b> لطرح الأسئلة على ملفات PDF، و<b>GitHub Copilot</b> لفهم مستودعات الأكواد.</p></div>
</div></div></section>

<section id="sec5">
<div class="card"><h2>5. الفائدة العملية لكل طرف</h2>
<table>
<tr><th>الفئة</th><th>الفائدة المباشرة من RAG</th></tr>
<tr><td><b>👨‍💻 للمبرمج</b></td><td>يوفّر جهد ووقت إعادة تدريب النموذج كلما تغيّرت البيانات؛ يكفي تحديث الملفات في قاعدة البيانات.</td></tr>
<tr><td><b>🏢 للشركة</b></td><td>يحافظ على خصوصية البيانات الداخلية (تبقى في خوادم الشركة ولا تُستخدم لتدريب النماذج العامة) ويقلّل الهلوسة.</td></tr>
<tr><td><b>🙋‍♂️ للمستخدم</b></td><td>يحصل على إجابة حديثة وأكثر دقة، وغالباً مع مصادر وروابط يمكنه التحقق منها بنفسه.</td></tr>
</table></div></section>

<section id="sec6">
<div class="card"><h2>6. خطوات بناء واستخدام نظام RAG</h2>
<ol>
<li><b>تحميل البيانات (Loading):</b> قراءة الملفات (PDF، مستندات، نصوص).</li>
<li><b>التقسيم (Chunking):</b> تقسيم النص الطويل إلى فقرات صغيرة مناسبة للبحث.</li>
<li><b>التضمين والتخزين (Embedding & Storing):</b> تحويل الفقرات إلى متجهات رقمية وحفظها في قاعدة بيانات متجهة.</li>
<li><b>الاسترجاع (Retrieval):</b> البحث عن أقرب الفقرات صلة بمعنى سؤال المستخدم فور وصوله.</li>
<li><b>التوليد (Generation):</b> إرسال السؤال مع الفقرات المسترجعة إلى النموذج اللغوي ليكتب الإجابة بناءً عليها فقط.</li>
</ol></div></section>

<section id="sec7">
<div class="card"><h2>7. البدائل والمفاهيم المشابهة</h2>
<table>
<tr><th>المعيار</th><th>RAG (التوليد المعزز)</th><th>Fine-Tuning (الضبط الدقيق)</th><th>Long Context (توسيع السياق)</th></tr>
<tr><td><b>آلية العمل</b></td><td>استرجاع معلومات خارجية وقت الطلب دون تعديل النموذج.</td><td>إعادة تدريب النموذج وتعديل أوزانه لاكتساب معرفة أو أسلوب جديد.</td><td>تمرير نصوص طويلة مباشرة ضمن نافذة إدخال النموذج.</td></tr>
<tr><td><b>تحديث البيانات</b></td><td>فوري وسهل عبر تحديث قاعدة البيانات.</td><td>مكلف ويتطلب إعادة تدريب.</td><td>محدود بسعة نافذة السياق وتكلفة التوكنز.</td></tr>
<tr><td><b>توثيق المصادر</b></td><td>عالي جداً (يربط المخرجات بأدلة محددة).</td><td>ضعيف (المعرفة مدمجة في الأوزان).</td><td>متوسط داخل النص الممرر فقط.</td></tr>
</table>
<div class="tip">💡 <b>ملاحظة بحثية:</b> تشير دراسة <i>أرسالن وآخرين</i> إلى إمكانية دمج RAG مع نماذج لغة متنوعة، وأن الاعتماد على النماذج مفتوحة المصدر يقلل تكلفة الاستدعاء مقارنة بالواجهات التجارية المدفوعة.</div>
</div></section>

<section id="sec8">
<div class="card"><h2>8. التكلفة: هل RAG مجاني أم مدفوع؟</h2>
<p>تعتمد التكلفة على الأدوات والبنية التحتية المختارة:</p>
<ul>
<li><b style="color:var(--ok)">المجاني تماماً:</b> الأوراق البحثية، المكتبات البرمجية (مثل LangChain)، وقواعد المتجهات والنماذج مفتوحة المصدر (Open-Source) مجانية دون رسوم ترخيص.</li>
<li><b style="color:var(--ac)">المدفوع:</b> تظهر التكاليف عند استخدام واجهات برمجية تجارية (APIs) أو معالجة بيانات ضخمة سحابياً، وتوفر معظم المنصات خططاً مجانية محدودة وأخرى مدفوعة حسب الاستهالك.</li>
</ul></div></section>

<section id="sec9">
<div class="card"><h2>9. مثال عملي وعرض تجريبي (Interactive Demo)</h2>
<p>تمت تجربة RAG بإرفاق ملف PDF لملف في عدة مواعيد لاختبار المواد وطرح سؤال متى موعد اختبار مادة الويب 3:</p>
<div class="seg" id="demoMode"><button class="on" data-m="rag">✅ مع تفعيل RAG (مستند المحاضرة)</button><button data-m="llm">❌ نموذج عام بدون RAG</button></div>
<p><b>السؤال:</b> في أي تاريخ يصادف اختبار مادة الويب 3؟</p>
<div id="demoOut"></div>
</div></section>

<section id="sec10">
<div class="card"><h2>10. رأيي الشخصي: متى أستخدمه؟ وما سلبياته؟</h2>
<div class="grid">
<div class="card" style="margin:0;border-color:var(--ok)"><b style="color:var(--ok)">✅ متى أستخدمه؟</b><p>عند الحاجة لإجابات متخصصة ومحدّثة ومرتبطة بوثائق محددة لتقليل الهلوسة ودعم التطبيقات العملية والمؤسسية.</p></div>
<div class="card" style="margin:0;border-color:var(--bad)"><b style="color:var(--bad)">⛔ متى لا أستخدمه؟</b><p>في المهام العامة أو الإبداعية البسيطة التي لا تحتاج بيانات خارجية، أو عندما يضيف خط أنابيب الاسترجاع تعقيداً غير مبرر.</p></div>
</div>
<h3>⚠️ أبرز السلبيات والتحديات:</h3>
<ul>
<li><b>التكلفة:</b> قد ترتفع عند الاعتماد على واجهات برمجية تجارية مدفوعة بدل النماذج مفتوحة المصدر.</li>
<li><b>الأداء مع البيانات الضخمة:</b> التعامل مع مجموعات بيانات كبيرة ومتنوعة البنى قد يسبب بطئاً وتأخيراً في الاستجابة.</li>
<li><b>تقييم الدقة والخصوصية:</b> قد تبدو المخرجات واثقة رغم احتوائها على أخطاء، كما يثير استخدامه مع بيانات حساسة (طبية/قانونية) تحديات تتعلق بالخصوصية والأمان.</li>
<li><b>حداثة المجال:</b> لا يزال عدد كبير من الدراسات في مرحلة المسودات الأولية (Pre-prints)، وتبقى قطاعات مثل الأعمال والزراعة أقل تغطية مقارنة بالطب والبرمجيات.</li>
</ul></div></section>

<section id="sec11">
<div class="card"><h2>11. قائمة المصادر والمراجع</h2>
<ol>
<li><b>IBM:</b> What is retrieval-augmented generation (RAG)? — <a href="https://www.ibm.com/think/topics/retrieval-augmented-generation" target="_blank" rel="noopener">رابط المصدر</a></li>
<li><b>Amazon Web Services (AWS):</b> What is Retrieval-Augmented Generation (RAG)? — <a href="https://aws.amazon.com/what-is/retrieval-augmented-generation/" target="_blank" rel="noopener">رابط المصدر</a></li>
<li><b>YouTube:</b> Retrieval-Augmented Generation (RAG) | شرح عربي — <a href="https://youtu.be/sNLbKNMa6zI?si=EaTEvgGBGIiLrL1" target="_blank" rel="noopener">رابط الفيديو</a></li>
</ol></div></section>
</main>

<footer>إعداد الطالبة: رهام الأحمد الحميدي بمساعدة الذكاء الاصطناعي· مادة ويب 3 · 2026م</footer>

<script>
const $=s=>document.querySelector(s);
const TABS=[
['sec0','الرئيسية'],['sec1','1. التعريف'],['sec2','2. الهدف'],['sec3','3. الوظيفة'],
['sec4','4. الاستخدامات'],['sec5','5. الفوائد'],['sec6','6. طريقة الاستخدام'],['sec7','7. البدائل'],
['sec8','8. التكلفة'],['sec9','9. عرض تجريبي'],['sec10','10. رأيي والسلبيات'],['sec11','11. المصادر']
];
$('#nav').innerHTML=TABS.map(t=>`<button data-t="${t[0]}">${t[1]}</button>`).join('');
const TILES=[
['sec1','1. التعريف والأصل','اختصار RAG وتاريخ ظهوره في أبحاث Meta عام 2020'],
['sec2','2. الهدف والمشكلات','حل محدودية الوقت، البيانات الخاصة، وظاهرة الهلوسة'],
['sec3','3. آلية العمل','تشبيه الكتاب المفتوح: الفهرسة المتجهة ثم الاسترجاع والتوليد'],
['sec4','4. أمثلة واقعية','Perplexity AI، خدمة العملاء، NotebookLM وCopilot'],
['sec5','5. الفائدة العملية','مكاسب المبرمج، خصوصية الشركة، وموثوقية إجابة المستخدم'],
['sec6','6. طريقة الاستخدام','الخطوات الخمس من تحميل الملفات حتى توليد الإجابة'],
['sec7','7. البدائل والمقارنة','الفرق بين RAG وFine-Tuning وتوسيع نافذة السياق'],
['sec8','8. مجاني أم مدفوع؟','مقارنة الأدوات مفتوحة المصدر مع الواجهات السحابية التجارية'],
['sec9','9. عرض تجريبي (Demo)','تجربة حية لإرفاق PDF محاضرة ومقارنة النتيجة'],
['sec10','10. رأيي والسلبيات','متى تستخدمه ومتى تتجنبه وأبرز تحديات التكلفة والأمان'],
['sec11','11. المصادر','مراجع IBM وAWS والشرح العربي المعتمد']
];
$('#tiles').innerHTML=TILES.map(t=>`<button class="tile" data-t="${t[0]}"><b>${t[1]}</b>${t[2]}</button>`).join('');

function go(id){
  if(!TABS.some(t=>t[0]===id)) id='sec0';
  document.querySelectorAll('section').forEach(s=>s.classList.toggle('on',s.id===id));
  document.querySelectorAll('nav button').forEach(b=>b.classList.toggle('on',b.dataset.t===id));
  history.replaceState(null,'','#'+id);
  window.scrollTo(0,0);
}
$('#nav').onclick=e=>{if(e.target.dataset.t)go(e.target.dataset.t)};
$('#tiles').onclick=e=>{const b=e.target.closest('.tile');if(b)go(b.dataset.t)};
go(location.hash.slice(1)||'sec0');

$('#tbtn').onclick=()=>{
  const d=document.documentElement;
  d.dataset.theme=d.dataset.theme==='dark'?'light':'dark';
};

$('#runAnim').onclick=()=>{
  const steps=document.querySelectorAll('#animBox .step');
  steps.forEach(s=>s.classList.remove('on'));
  steps.forEach((s,i)=>setTimeout(()=>s.classList.add('on'),i*700+100));
};

const dOut=$('#demoOut');
function renderDemo(m){
  dOut.innerHTML=m==='rag'
    ?'<div class="alert good"><b>إجابة النموذج بالاعتماد على الملف المرفق:</b><br>يصادف اختبار مادة الويب 3 بتاريخ <b></b> استناداًإلى ملف المرفق.<br><small>📄 المصدر المسترجع: ملف محاضرة/جدول مادة ويب 3.</small></div>'
    :'<div class="alert bad"><b>إجابة النموذج العام (هلوسة / نقص بيانات):</b><br>لا يمكن للنموذج العام تحديد موعد اختبار مادة الويب 3 بدقة لعدم اطلاعه على جدول موادكِ أو ملف الخاص بكِ، وقد يعطي إجابة عامة أو تخمينية.</div>';
}
$('#demoMode').onclick=e=>{
  if(!e.target.dataset.m)return;
  document.querySelectorAll('#demoMode button').forEach(b=>b.classList.toggle('on',b===e.target));
  renderDemo(e.target.dataset.m);
};
renderDemo('rag');
</script>
</body>
</html>