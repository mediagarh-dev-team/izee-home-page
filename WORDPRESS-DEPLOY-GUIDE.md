# IZee Custom Home Page — WordPress Deploy Guide

**Active Theme: Hello Elementor**

---

## Kya upload karna hai — 4 files total

```
template-izee-home.php   →  themes/hello-elementor/
izee-home/style.css      →  themes/hello-elementor/izee-home/
izee-home/main.js        →  themes/hello-elementor/izee-home/
izee-home/animation.js   →  themes/hello-elementor/izee-home/
```

---

## Step 1 — Backup lo (2 min)

**WP Admin → Plugins → Add New** → "UpdraftPlus" install karo  
**Settings → UpdraftPlus → Backup Now** → Files + Database dono → **Backup Now**

---

## Step 2 — cPanel File Manager kholo

Hosting ka cPanel login karo → **File Manager** open karo  
Navigate karo:

```
public_html → wp-content → themes → hello-elementor
```

---

## Step 3 — `izee-home` folder banao

`hello-elementor` folder ke andar ho → **+ Folder** → naam: `izee-home` → Create

---

## Step 4 — CSS aur JS files upload karo

`izee-home` folder ke andar jaao → **Upload**

Upload karo:

- `css/style.css` → yahan upload hoga as `style.css`
- `js/main.js` → yahan upload hoga as `main.js`
- `js/animation.js` → yahan upload hoga as `animation.js`

Final structure:

```
hello-elementor/
└── izee-home/
    ├── style.css
    ├── main.js
    └── animation.js
```

---

## Step 5 — PHP template upload karo

`hello-elementor` folder ke **root mein** wapas jaao → **Upload** → `template-izee-home.php` upload karo

Final structure:

```
hello-elementor/
├── template-izee-home.php   ← yahan
└── izee-home/
    ├── style.css
    ├── main.js
    └── animation.js
```

---

## Step 6 — functions.php edit karo

`hello-elementor` folder mein `functions.php` dhundo → **Right click → Edit**

File mein **sabse last line** `HelloTheme\Theme::instance();` hai. Us line ke **baad** (file ke bilkul end mein) yeh code paste karo:

```php
/* =====================================================
   IZee Custom Home — Assets + Layout Fix
   Sirf front page par load hota hai, baaki pages untouched
   ===================================================== */
function izee_custom_home_assets() {
    if ( ! is_front_page() ) return;

    // Poppins font
    wp_enqueue_style(
        'izee-poppins',
        'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap',
        array(), null
    );

    // Bootstrap 5 CSS
    wp_enqueue_style(
        'izee-bootstrap-css',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
        array(), '5.3.3'
    );

    // Bootstrap Icons
    wp_enqueue_style(
        'izee-bootstrap-icons',
        'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css',
        array(), '1.11.3'
    );

    // Swiper CSS
    wp_enqueue_style(
        'izee-swiper-css',
        'https://cdn.jsdelivr.net/npm/swiper@11.1.14/swiper-bundle.min.css',
        array(), '11.1.14'
    );

    // Custom CSS (style.css)
    wp_enqueue_style(
        'izee-home-style',
        get_template_directory_uri() . '/izee-home/style.css',
        array( 'izee-bootstrap-css', 'izee-swiper-css' ),
        '1.0.0'
    );

    // Swiper JS
    wp_enqueue_script(
        'izee-swiper-js',
        'https://cdn.jsdelivr.net/npm/swiper@11.1.14/swiper-bundle.min.js',
        array(), '11.1.14', true
    );

    // Bootstrap JS
    wp_enqueue_script(
        'izee-bootstrap-js',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
        array(), '5.3.3', true
    );

    // NoPaperForms (Meritto) widget
    wp_enqueue_script(
        'izee-nopaperforms',
        'https://widgets.in6.nopaperforms.com/emwgts.js',
        array(), null, true
    );

    // Custom main.js
    wp_enqueue_script(
        'izee-home-main',
        get_template_directory_uri() . '/izee-home/main.js',
        array( 'izee-swiper-js' ),
        '1.0.0', true
    );

    // Custom animation.js
    wp_enqueue_script(
        'izee-home-animation',
        get_template_directory_uri() . '/izee-home/animation.js',
        array( 'izee-home-main' ),
        '1.0.0', true
    );
}
add_action( 'wp_enqueue_scripts', 'izee_custom_home_assets' );

/* Hello Elementor ke wrapper divs ka extra padding/margin hatao
   (sirf home page par — baaki pages untouched rahenge) */
function izee_hello_layout_fix() {
    if ( ! is_front_page() ) return;
    echo '<style id="izee-layout-fix">
        /* Hello Elementor content wrapper reset */
        .site-main,
        .page-content,
        #content.site-content,
        .elementor-section-wrap,
        .e-con-inner {
            padding: 0 !important;
            margin: 0 !important;
            max-width: none !important;
        }
        /* Bootstrap ka .container already style.css mein hai — override nahi hone dena */
        .container {
            max-width: 1302px !important;
            padding-left: 16px !important;
            padding-right: 16px !important;
        }
    </style>';
}
add_action( 'wp_head', 'izee_hello_layout_fix' );
```

**Save** karo.

> **Note:** `get_template_directory_uri()` use kiya hai kyunki Hello Elementor parent theme hai. Agar kabhi child theme banao toh `get_stylesheet_directory_uri()` use karna.

---

## Step 7 — Home page ko template assign karo

1. **WP Admin → Pages**
2. Home page find karo → **Edit** karo
3. Right sidebar → **Page Attributes** → **Template** dropdown
4. **"IZee Custom Home"** select karo
5. **Update** karo

> Agar "IZee Custom Home" dropdown mein nahi dikh raha: `template-izee-home.php` `hello-elementor` folder ke root mein hona chahiye — `izee-home` subfolder mein nahi.

---

## Step 8 — Elementor is page par disable karo

Page edit screen mein:

- **Edit with Elementor** button ke paas settings → **Page Settings** → **"Build with Elementor"** → **Disable** → Save

Ya Classic Editor mein:

- Page ke neeche **Elementor** metabox → **"Disable Elementor"** checkbox → **Update**

---

## Step 9 — WordPress Permalink flush karo

**WP Admin → Settings → Permalinks** → kuch change kiye bina **Save Changes** click karo.  
Yeh rewrite rules flush karta hai.

---

## Step 10 — Live check karo (Incognito window mein)

`https://izeeinstitutions.com` open karo aur check karo:

- [ ] Header (navbar) same as baaki pages
- [ ] Footer same as baaki pages
- [ ] Hero video chal raha hai
- [ ] Enquire form (NoPaperForms) dikh raha hai
- [ ] Swiper sliders kaam kar rahe hain (Experience, Degree Programs)
- [ ] Hireathon marquee scroll ho raha hai
- [ ] Placement Success Stories, Life at IZee, Testimonials — sab dikh rahe hain
- [ ] Mobile par bhi test karo

---

## Troubleshooting

### "IZee Custom Home" template dropdown mein nahi dikh raha

`template-izee-home.php` ka top comment exactly aisa hona chahiye:

```php
<?php
/**
 * Template Name: IZee Custom Home
 */
```

### CSS load nahi ho rahi / page unstyled dikh raha hai

Browser → DevTools → Network tab → `style.css` search karo  
404 aa raha hai toh: `get_template_directory_uri()` sahi path de raha hai ya nahi check karo  
cPanel mein path verify karo: `themes/hello-elementor/izee-home/style.css`

### JS errors — "Swiper is not defined"

`izee-home-main` ki dependency array mein `izee-swiper-js` hona chahiye — guide mein hai, verify karo

### NoPaperForms form nahi dikh raha

`data-w="af91686a184004c8c96b19e2525b355a"` attribute template mein sahi hai ya nahi check karo  
Browser console mein error dekho

### Bootstrap conflict — existing site ka Bootstrap aur custom ka clash

Existing `functions.php` mein `bootstrap` v5.3.0 already enqueue hai baaki pages ke liye  
Home page par `izee-bootstrap-css` v5.3.3 load hoga jo same hai — conflict nahi hoga  
Agar hoga toh `izee-bootstrap-css` ki dependency remove karo aur existing handle use karo: `array('bootstrap')`

### Page ka content header ke peeche ja raha hai / upar space hai

Step 6 ke `izee_hello_layout_fix()` function ne kaam nahi kiya — Inspect Element se exact class dekho jo extra padding de rahi hai aur `izee-layout-fix` style mein add karo

### Poora page white/blank dikh raha hai

`template-izee-home.php` mein PHP syntax error — hosting error log check karo  
**WP Admin → Tools → Site Health → Info** mein PHP errors enable karo temporarily

---

## Final file structure

```
public_html/wp-content/themes/hello-elementor/
├── functions.php              ← Step 6 ka code append kiya (end mein)
├── template-izee-home.php     ← Step 5 mein upload kiya
└── izee-home/
    ├── style.css
    ├── main.js
    └── animation.js
```
