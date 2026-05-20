# מגדל יובלים הוד השרון – Landing Page

דף נחיתה בנוי לפי המקור של https://lp.yuvalim-group.co.il/migdal-yuvalim-hod-hasharon/

## קבצים

| קובץ | מטרה |
|------|-------|
| `page-migdal-yuvalim.php` | תבנית עמוד וורדפרס (Custom Page Template) |
| `preview.html` | קובץ HTML עצמאי לתצוגה מקדימה מהירה בדפדפן |

## טכנולוגיה

- HTML/CSS/JS טהור (ללא תלות בבילדרים כמו Elementor)
- פונט: **Assistant** + Heebo (Google Fonts)
- רספונסיבי מלא: דסקטופ, טאבלט, מובייל
- תמיכה ב-RTL ועברית
- אנימציית סליידשואו עם Ken-Burns effect

## פלטת צבעים

| צבע | קוד | שימוש |
|-----|-----|--------|
| ירוק כהה | `#163A35` | רקע ראשי |
| בז' חם | `#BCA591` | משני |
| זהב | `#C39D6A` | הדגשות, כפתורים |
| ורוד עדין | `#d4afc6` | מחיר |

## התקנה בוורדפרס

1. העתק את `page-migdal-yuvalim.php` לתיקיית התמה הפעילה:
   `/wp-content/themes/<your-theme>/page-migdal-yuvalim.php`
2. בלוח הניהול: **Pages → Add New**
3. ב-Page Attributes בסיידבר, בחר Template: **"Migdal Yuvalim Hod Hasharon"**
4. שמור ופרסם.

## הערות חשובות

### תמונות
התמונות מוטמעות כקישורים ל-URL המקורי בשרת `lp.yuvalim-group.co.il`.
מומלץ להוריד את התמונות ולהעלות אותן ל-Media Library שלך, ואז לעדכן
את המערך `$images` בראש הקובץ `page-migdal-yuvalim.php`.

### טופס יצירת קשר
הטופס שולח ל-`action="#"` (פלייסהולדר). יש לחבר אותו ל-:
- WPForms / Contact Form 7 / Elementor Forms
- או webhook מותאם אישית

### טלפון
ב-`page-migdal-yuvalim.php` הטלפון בכפתור המובייל הוא placeholder
(`054-925-0400`) – יש להחליף למספר האמיתי.

## תצוגה מקדימה מקומית

פתח את `preview.html` בדפדפן (Chrome/Firefox/Safari).
