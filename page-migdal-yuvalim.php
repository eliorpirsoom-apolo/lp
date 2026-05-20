<?php
/**
 * Template Name: Migdal Yuvalim Hod Hasharon
 *
 * Custom landing page template for Migdal Yuvalim project.
 *
 * Installation:
 *   1. Upload this file to your active theme directory:
 *      /wp-content/themes/<your-theme>/page-migdal-yuvalim.php
 *   2. In WP Admin: Pages → Add New
 *   3. In "Page Attributes" sidebar select Template: "Migdal Yuvalim Hod Hasharon"
 *   4. Publish.
 *
 * Recommended: download the image assets locally and replace the URLs
 * in $images below with your media-library URLs.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

$asset_base = 'https://lp.yuvalim-group.co.il/wp-content/uploads';

$images = array(
    'slides' => array(
        $asset_base . '/2024/10/231205_Yovel_Penhouse-_EXT_cam1-scaled.jpg',
        $asset_base . '/2024/10/564262470-231204_yovel_apt_bacolny_6-rooms_A-scaled.jpg',
        $asset_base . '/2024/10/564262479-231204_yovel_apt_livingroom_6ROOMS_A-scaled.jpg',
        $asset_base . '/2024/10/574806156-240111_yovel_penhouse-_birdview-scaled.jpg',
        $asset_base . '/2024/10/574806186-240111_yovel_penhouse-1st_balcony_cam-01_H-scaled.jpg',
    ),
    'logo'        => $asset_base . '/2025/07/לוגו-643x1024.png',
    'floor_plan'  => $asset_base . '/2025/07/ההחלה-1024x780.png',
    'group_logo'  => $asset_base . '/2024/10/יולבים.png',
);

/* Each feature: SVG icon (inline) + label text. */
$features = array(
    array(
        'icon' => '<svg viewBox="0 0 24 24"><path d="M5 21V7l7-4 7 4v14"/><path d="M9 21V12h6v9"/><path d="M3 21h18"/><path d="M12 7v2"/></svg>',
        'text' => 'מגדל בעיצוב אדריכלי מוקפד',
    ),
    array(
        'icon' => '<svg viewBox="0 0 24 24"><path d="M3 17v-3a3 3 0 0 1 3-3h12a3 3 0 0 1 3 3v3"/><path d="M5 21v-4"/><path d="M19 21v-4"/><path d="M3 17h18"/><path d="M6 11V8a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v3"/></svg>',
        'text' => 'מפרט עשיר וסלון infinity בכל דירה',
    ),
    array(
        'icon' => '<svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="1"/><path d="M12 3v18"/><path d="M4 12h16"/><path d="M7 17l2-2 2 2 3-3 3 3"/></svg>',
        'text' => 'חלונות פנורמיים ומרפסות עם נוף לשדות',
    ),
    array(
        'icon' => '<svg viewBox="0 0 24 24"><path d="M12 3c-3 3-4 6-4 8a4 4 0 0 0 3 3.9V21h2v-6.1A4 4 0 0 0 16 11c0-2-1-5-4-8z"/><path d="M9 21h6"/></svg>',
        'text' => 'סמוך לפארק ארבע העונות והספורטק',
    ),
    array(
        'icon' => '<svg viewBox="0 0 24 24"><path d="M5 8h14l-1.2 11.1A2 2 0 0 1 15.8 21H8.2a2 2 0 0 1-2-1.9L5 8z"/><path d="M9 11V7a3 3 0 0 1 6 0v4"/></svg>',
        'text' => 'במרחק נגיעה ממרכזי קניות, תעסוקה ופנאי',
    ),
);
?>
<!DOCTYPE html>
<html dir="rtl" lang="he-IL" <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
<title>מגדל יובלים הוד השרון 25-7 - קבוצת יובלים</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Assistant:wght@300;400;500;600;700;800&family=Heebo:wght@300;400;500;700;900&display=swap" rel="stylesheet">
<?php wp_head(); ?>
<style>
:root{
    --c-primary:#163A35;       /* dark green */
    --c-secondary:#BCA591;     /* warm beige */
    --c-accent:#C39D6A;        /* gold */
    --c-pink:#d4afc6;          /* price highlight */
    --c-dark:#0e2522;
    --c-white:#ffffff;
    --c-muted:rgba(255,255,255,.85);
    --radius:8px;
    --max-w:1280px;
    --font:'Assistant','Heebo','Arial',sans-serif;
}
*,*::before,*::after{box-sizing:border-box}
html,body{margin:0;padding:0}
body{
    font-family:var(--font);
    font-weight:400;
    color:#222;
    background:#0e2522;
    line-height:1.5;
    -webkit-font-smoothing:antialiased;
    direction:rtl;
}
img{max-width:100%;height:auto;display:block}
a{color:inherit;text-decoration:none}
button{font-family:inherit;cursor:pointer}

/* ---------- LAYOUT ---------- */
.lp-wrap{
    min-height:100vh;
    display:grid;
    grid-template-columns:1.4fr 1fr;
    background:var(--c-primary);
}
.lp-visual{
    position:relative;
    overflow:hidden;
    min-height:100vh;
    background:#0e2522;
}
.lp-form-col{
    background:var(--c-primary);
    color:var(--c-white);
    padding:48px 56px;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    text-align:center;
}

/* ---------- SLIDESHOW ---------- */
.lp-slides{
    position:absolute;inset:0;
    z-index:1;
}
.lp-slide{
    position:absolute;inset:0;
    background-size:cover;
    background-position:center;
    opacity:0;
    transition:opacity 1s ease-in-out;
    animation:kenburns 8s ease-in-out infinite alternate;
}
.lp-slide.is-active{opacity:1}
@keyframes kenburns{
    from{transform:scale(1)}
    to{transform:scale(1.08)}
}
.lp-visual::after{
    content:"";
    position:absolute;inset:0;
    background:linear-gradient(180deg,rgba(14,37,34,.35) 0%,rgba(14,37,34,.55) 100%);
    z-index:2;
    pointer-events:none;
}

/* ---------- HERO CONTENT OVER SLIDESHOW ---------- */
.lp-hero-content{
    position:relative;
    z-index:3;
    color:#fff;
    padding:56px 48px;
    min-height:100vh;
    display:flex;
    flex-direction:column;
    align-items:center;
    text-align:center;
    gap:24px;
}
.lp-floor-plan{
    max-width:560px;
    width:100%;
    margin:0 auto;
    filter:drop-shadow(0 6px 30px rgba(0,0,0,.45));
}
.lp-divider{
    width:120px;height:2px;
    background:var(--c-accent);
    margin:8px auto;
    border:0;
}
.lp-intro{
    max-width:640px;
    font-size:19px;
    line-height:1.6;
    color:#fff;
    text-shadow:0 1px 3px rgba(0,0,0,.5);
    margin:0 auto;
}
.lp-features{
    display:grid;
    grid-template-columns:repeat(5,1fr);
    gap:14px;
    width:100%;
    max-width:780px;
    margin-top:auto;
    padding-top:24px;
}
.lp-feature{
    display:flex;
    flex-direction:column;
    align-items:center;
    gap:10px;
    color:#fff;
    text-align:center;
    background:rgba(14,37,34,.55);
    padding:14px 8px;
    border-radius:var(--radius);
    backdrop-filter:blur(4px);
    border:1px solid rgba(195,157,106,.25);
}
.lp-feature-icon{
    width:56px;height:56px;
    border-radius:50%;
    background:var(--c-accent);
    color:var(--c-primary);
    display:flex;align-items:center;justify-content:center;
    flex-shrink:0;
}
.lp-feature-icon svg{
    width:30px;height:30px;
    stroke:var(--c-primary);
    fill:none;
    stroke-width:1.8;
    stroke-linecap:round;
    stroke-linejoin:round;
}
.lp-feature-text{
    font-size:13.5px;
    line-height:1.35;
    font-weight:500;
}

/* ---------- FORM COLUMN ---------- */
.lp-logo{
    width:180px;
    margin:0 auto 24px;
}
.lp-logo img{filter:brightness(0) invert(1)} /* white logo from any source */
.lp-price{
    font-size:26px;
    font-weight:700;
    line-height:1.35;
    margin:8px 0 4px;
}
.lp-price .price-from{
    color:var(--c-pink);
    font-size:30px;
    font-weight:800;
    display:block;
    margin-top:6px;
}
.lp-offer{
    background:var(--c-accent);
    color:var(--c-primary);
    padding:12px 22px;
    border-radius:30px;
    font-weight:700;
    font-size:18px;
    margin:18px auto;
    display:inline-block;
}
.lp-form-title{
    font-size:22px;
    font-weight:600;
    margin:8px 0 16px;
}
.lp-form{
    width:100%;
    max-width:360px;
    display:flex;
    flex-direction:column;
    gap:10px;
}
.lp-form input[type="text"],
.lp-form input[type="tel"],
.lp-form input[type="email"]{
    width:100%;
    padding:13px 16px;
    border:0;
    border-radius:6px;
    font-size:16px;
    font-family:inherit;
    background:#fff;
    color:#222;
    text-align:right;
}
.lp-form input::placeholder{color:#888}
.lp-form input:focus{outline:2px solid var(--c-accent);outline-offset:1px}
.lp-checkbox{
    display:flex;
    align-items:center;
    gap:8px;
    font-size:13px;
    color:#fff;
    margin:6px 0;
    text-align:right;
}
.lp-checkbox input{
    width:16px;height:16px;
    accent-color:var(--c-accent);
    margin:0;
}
.lp-submit{
    background:var(--c-accent);
    color:var(--c-primary);
    border:0;
    padding:14px 24px;
    border-radius:6px;
    font-size:18px;
    font-weight:700;
    margin-top:8px;
    transition:transform .15s ease, background .15s ease;
}
.lp-submit:hover{background:#d4ae7a;transform:translateY(-2px)}
.lp-disclaimer{
    font-size:11px;
    color:rgba(255,255,255,.65);
    line-height:1.5;
    max-width:360px;
    margin:18px auto 0;
    text-align:right;
}
.lp-group-logo{
    width:140px;
    margin:28px auto 8px;
    opacity:.95;
}
.lp-group-logo img{filter:brightness(0) invert(1)}
.lp-powered{
    font-size:11px;
    color:rgba(255,255,255,.5);
    margin-top:6px;
}

/* ---------- MOBILE STICKY BAR ---------- */
.lp-mobile-bar{
    display:none;
    position:fixed;
    bottom:0;left:0;right:0;
    background:var(--c-primary);
    border-top:1px solid rgba(255,255,255,.1);
    z-index:50;
    padding:10px 12px;
    gap:10px;
    justify-content:space-between;
    align-items:center;
}
.lp-mobile-bar a{
    flex:1;
    background:var(--c-accent);
    color:var(--c-primary);
    text-align:center;
    padding:12px 10px;
    border-radius:6px;
    font-weight:700;
    font-size:15px;
}
.lp-mobile-bar a.phone{
    flex:0 0 56px;
    background:transparent;
    border:1px solid var(--c-accent);
    color:var(--c-accent);
    font-size:20px;
}

/* ---------- WHATSAPP FLOATING BUTTON ---------- */
.lp-whatsapp{
    position:fixed;
    bottom:24px;
    left:24px;
    z-index:60;
    width:62px;height:62px;
    background:#25D366;
    border-radius:50%;
    display:flex;align-items:center;justify-content:center;
    box-shadow:0 6px 22px rgba(37,211,102,.45), 0 2px 6px rgba(0,0,0,.2);
    transition:transform .2s ease, box-shadow .2s ease;
    text-decoration:none;
}
.lp-whatsapp::before{
    content:"";
    position:absolute;inset:-4px;
    border-radius:50%;
    border:2px solid #25D366;
    opacity:.5;
    animation:wa-pulse 2s ease-out infinite;
}
.lp-whatsapp:hover{
    transform:scale(1.08);
    box-shadow:0 8px 26px rgba(37,211,102,.6), 0 3px 8px rgba(0,0,0,.25);
}
.lp-whatsapp svg{width:34px;height:34px;fill:#fff;position:relative;z-index:1}
.lp-whatsapp-tooltip{
    position:absolute;
    right:74px;
    top:50%;
    transform:translateY(-50%);
    background:#fff;
    color:var(--c-primary);
    padding:8px 14px;
    border-radius:8px;
    font-size:14px;
    font-weight:600;
    white-space:nowrap;
    box-shadow:0 4px 12px rgba(0,0,0,.15);
    opacity:0;
    pointer-events:none;
    transition:opacity .2s ease, transform .2s ease;
}
.lp-whatsapp-tooltip::after{
    content:"";
    position:absolute;
    right:-6px;top:50%;
    transform:translateY(-50%);
    border:6px solid transparent;
    border-left:6px solid #fff;
}
.lp-whatsapp:hover .lp-whatsapp-tooltip{
    opacity:1;
    transform:translateY(-50%) translateX(-4px);
}
@keyframes wa-pulse{
    0%   {transform:scale(1);   opacity:.6}
    100% {transform:scale(1.5); opacity:0}
}

/* ---------- RESPONSIVE ---------- */
@media (max-width:1024px){
    .lp-features{grid-template-columns:repeat(5,1fr);gap:8px}
    .lp-feature-text{font-size:12px}
    .lp-form-col{padding:40px 32px}
}
@media (max-width:880px){
    .lp-wrap{grid-template-columns:1fr}
    .lp-visual{min-height:auto}
    .lp-hero-content{min-height:auto;padding:40px 20px 32px}
    .lp-features{grid-template-columns:repeat(2,1fr);max-width:500px;margin-top:24px}
    .lp-form-col{padding:32px 20px 110px}
    .lp-mobile-bar{display:flex}
    .lp-floor-plan{max-width:420px}
    .lp-price{font-size:22px}
    .lp-price .price-from{font-size:24px}
    .lp-intro{font-size:16px}
}
@media (max-width:480px){
    .lp-features{grid-template-columns:repeat(2,1fr)}
    .lp-feature-text{font-size:12.5px}
    .lp-logo{width:140px}
}
@media (max-width:880px){
    .lp-whatsapp{bottom:80px;left:16px;width:54px;height:54px}
    .lp-whatsapp svg{width:30px;height:30px}
    .lp-whatsapp-tooltip{display:none}
}
</style>
</head>
<body <?php body_class( 'lp-migdal-yuvalim' ); ?>>
<?php wp_body_open(); ?>

<main class="lp-wrap">

    <!-- LEFT: VISUAL / HERO -->
    <section class="lp-visual" aria-label="הדמיות הפרויקט">
        <div class="lp-slides" id="lpSlides">
            <?php foreach ( $images['slides'] as $i => $src ) : ?>
                <div class="lp-slide<?php echo $i === 0 ? ' is-active' : ''; ?>"
                     style="background-image:url('<?php echo esc_url( $src ); ?>')"></div>
            <?php endforeach; ?>
        </div>

        <div class="lp-hero-content">
            <img class="lp-floor-plan"
                 src="<?php echo esc_url( $images['floor_plan'] ); ?>"
                 alt="מגדל יובלים הוד השרון - הדמיה">

            <hr class="lp-divider">

            <p class="lp-intro">
                קבוצת יובלים שמחה להציע לכם הזדמנות חדשה להצטרף להצלחה במגדל יובלים 2,
                המציע נוחות ואינטימיות של בית פרטי עם נוף ויוקרה של מגדל.
                <br>מוזמנים לגלות את כל היתרונות:
            </p>

            <div class="lp-features">
                <?php foreach ( $features as $feature ) : ?>
                    <div class="lp-feature">
                        <div class="lp-feature-icon" aria-hidden="true"><?php echo $feature['icon']; // inline SVG, intentionally not escaped ?></div>
                        <div class="lp-feature-text"><?php echo esc_html( $feature['text'] ); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- RIGHT: FORM -->
    <aside class="lp-form-col" id="contact">
        <div class="lp-logo">
            <img src="<?php echo esc_url( $images['logo'] ); ?>" alt="מגדל יובלים">
        </div>

        <div class="lp-price">
            דירות 4-6 חדרים<br>
            עכשיו במחירי השקה
            <span class="price-from">החל מ–3,850,000 ₪</span>
        </div>

        <div class="lp-offer">קונים דירה ומקבלים קמין במתנה!</div>

        <h2 class="lp-form-title">לפרטים נוספים ותיאום פגישה</h2>

        <form class="lp-form" method="post" action="#" novalidate>
            <input type="text"  name="name"  placeholder="שם מלא" required aria-label="שם מלא">
            <input type="tel"   name="phone" placeholder="טלפון"  required aria-label="טלפון"
                   pattern="[0-9()#&+*\-=.]+">
            <input type="email" name="email" placeholder="מייל"   aria-label="מייל">

            <label class="lp-checkbox">
                <input type="checkbox" name="accept" required checked>
                <span>מאשר את תנאי השימוש*</span>
            </label>

            <button type="submit" class="lp-submit">שלח »</button>
        </form>

        <p class="lp-disclaimer">
            *בהשארת פרטי התקשרות אני יודע/ת כי פרטיי מועברים לחברה המפרסמת
            וכי יתכן שאקבל תוכן שיווקי ו/או דברי פרסום, אלא אם אודיע אחרת בשיחה עם נציג החברה.
            <br>
            מאשר/ת לקבל שיחת טלפון/הודעות SMS וואטסאפ שיווקיים וכיוצ"ב מחברת יובלים סיטי בוי
            (להלן:"החברה המפרסמת") גם במקרה ומספר הטלפון רשום במאגר "אל תתקשרו אליי"
            של הרשות להגנת הצרכן. ההדמיות להמחשה בלבד.
        </p>

        <div class="lp-group-logo">
            <img src="<?php echo esc_url( $images['group_logo'] ); ?>" alt="קבוצת יובלים">
        </div>
        <div class="lp-powered">powered by f&amp;f</div>
    </aside>
</main>

<?php
$agent_phone_tel = '972542166156';
$wa_message      = rawurlencode( 'היי, אשמח לקבל פרטים על מגדל יובלים הוד השרון' );
$wa_url          = 'https://wa.me/' . $agent_phone_tel . '?text=' . $wa_message;
?>
<nav class="lp-mobile-bar" aria-label="פעולות מהירות">
    <a href="tel:+<?php echo esc_attr( $agent_phone_tel ); ?>" class="phone" aria-label="התקשרו">☎</a>
    <a href="#contact">צור קשר</a>
</nav>

<a class="lp-whatsapp"
   href="<?php echo esc_url( $wa_url ); ?>"
   target="_blank" rel="noopener"
   aria-label="שלח הודעה בוואטסאפ">
    <svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M16.003 3C9.374 3 4 8.373 4 15c0 2.115.554 4.183 1.606 6.003L4 28l7.158-1.578A12.952 12.952 0 0 0 16.003 28C22.633 28 28 22.627 28 16S22.633 3 16.003 3zm0 22.6c-1.86 0-3.687-.5-5.28-1.448l-.379-.225-4.247.936.91-4.144-.247-.396A9.554 9.554 0 0 1 5.4 15c0-5.298 4.305-9.6 9.603-9.6 5.299 0 9.6 4.302 9.6 9.6s-4.302 9.6-9.6 9.6zm5.52-7.18c-.302-.151-1.789-.883-2.066-.985-.277-.1-.479-.151-.681.151s-.78.985-.956 1.187c-.176.202-.353.227-.655.076-.302-.151-1.276-.47-2.43-1.5-.898-.802-1.504-1.793-1.681-2.095-.176-.302-.019-.466.133-.617.137-.136.302-.353.453-.53.151-.176.201-.302.302-.504.1-.202.05-.378-.025-.529-.076-.151-.681-1.641-.933-2.247-.246-.59-.495-.51-.681-.52l-.58-.011a1.11 1.11 0 0 0-.806.378c-.277.302-1.057 1.034-1.057 2.522s1.082 2.926 1.233 3.128c.151.202 2.13 3.252 5.165 4.561.722.312 1.286.498 1.725.638.724.23 1.383.198 1.904.12.581-.087 1.789-.731 2.041-1.437.252-.706.252-1.311.176-1.437-.075-.126-.277-.202-.58-.353z"/>
    </svg>
    <span class="lp-whatsapp-tooltip">דברו איתנו בוואטסאפ</span>
</a>

<script>
(function(){
    var slides = document.querySelectorAll('#lpSlides .lp-slide');
    if (slides.length < 2) return;
    var i = 0;
    setInterval(function(){
        slides[i].classList.remove('is-active');
        i = (i + 1) % slides.length;
        slides[i].classList.add('is-active');
    }, 3500);
})();
</script>

<?php wp_footer(); ?>
</body>
</html>
