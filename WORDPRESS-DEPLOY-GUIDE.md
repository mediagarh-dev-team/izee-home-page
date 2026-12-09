# IZee Custom Home Page — WordPress Deploy Guide

> **Situation:** WordPress site live hai. Home page abhi Elementor se bani hai.  
> Goal: Custom HTML/CSS/JS page ko home page banao — baaki poori site untouched rahe, header/footer same aaye.

---

## Kya kya hoga is process mein

| Cheez | Status |
|---|---|
| Baaki pages (About, BCA, etc.) | ❌ Touch nahi honge |
| Existing header / navbar | ✅ Same aayega |
| Existing footer | ✅ Same aayega |
| Elementor (baaki pages par) | ✅ Kaam karta rahega |
| Home page Elementor content | ⛔ Replace ho jayega custom se |

---

## Step 1 — Pehle Backup lo (2 min, zaroori)

**WP Admin → Plugins → Add New** → search **"UpdraftPlus"** → Install → Activate  
Phir: **Settings → UpdraftPlus Backups → Backup Now**  
✅ Files + Database dono select karo → **Backup Now**

> Yeh sirf ek baar karna hai. Agar kuch galat hua toh restore ho jayega.

---

## Step 2 — Active Theme ka naam pata karo

**WP Admin → Appearance → Themes**  
Jo theme "Active" hai uska naam note karo.  
Example: `hello-elementor` ya `astra` ya `generatepress`

Hum files isi theme ke folder mein daalenge.

---

## Step 3 — cPanel mein jaao aur folder banao

1. **cPanel** login karo (hosting provider ka cPanel, e.g. `yourdomain.com/cpanel`)
2. **File Manager** open karo
3. Navigate karo:
   ```
   public_html → wp-content → themes → [tumhara-active-theme-naam]
   ```
4. Wahan **New Folder** banao, naam rakho: **`izee-home`**

Ab tumhara path kuch aisa dikhega:
```
public_html/wp-content/themes/[theme-naam]/izee-home/
```

---

## Step 4 — 3 Files Upload karo

cPanel File Manager mein `izee-home` folder ke andar jaao → **Upload** button

Upload karo yeh 3 files:
```
css/style.css       →  izee-home/style.css
js/main.js          →  izee-home/main.js
js/animation.js     →  izee-home/animation.js
```

Upload ke baad folder structure:
```
themes/[theme]/izee-home/
├── style.css
├── main.js
└── animation.js
```

---

## Step 5 — Page Template file banao

cPanel File Manager mein **theme ke root folder** mein jaao  
(ek level upar — `izee-home` folder ke bahar, theme folder ke andar directly)

**New File** banao, naam: **`template-izee-home.php`**

File banane ke baad **Edit** karo aur yeh **poora content** paste karo:

```php
<?php
/**
 * Template Name: IZee Custom Home
 * Description: Custom home page - no Elementor
 */

// WordPress head + opening <body> tag
get_header();
?>

<!-- ============================================================
     CUSTOM HOME PAGE CONTENT START
     ============================================================ -->

<!-- ===================== HERO ===================== -->
<section class="hero" id="home">
  <div class="hero__wrap">
    <div class="hero__card">
      <div class="hero__media">
        <video
          class="hero__video hero__video--desktop"
          data-src="https://izeeinstitutions.com//wp-content//uploads//2026//06//Welcome-to-IZee-Business-School.mp4"
          poster="assets/images/hero-desktop-poster.jpg"
          muted
          loop
          playsinline
          preload="none"
          aria-hidden="true"
        ></video>
        <video
          class="hero__video hero__video--mobile"
          data-src="https://izeeinstitutions.com/wp-content/uploads/2026/12/website-mobile-hero.mp4"
          poster="assets/images/hero-mobile-poster.jpg"
          muted
          loop
          playsinline
          preload="none"
          aria-hidden="true"
        ></video>
        <div class="hero__overlay hero__overlay--desktop"></div>
        <div class="hero__overlay hero__overlay--mobile"></div>
      </div>
      <div class="hero__content">
        <div class="hero__badge">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Badge-_-17-Years-of-Excellence.webp"
            class="img-fluid"
          />
        </div>
        <h1 class="hero__title">Welcome To IZee - Leading Management &amp; Engineering College In Bangalore</h1>
        <div class="hero__actions">
          <a href="https://apply.izeeinstitutions.com/" target="_blank" class="btn-hero btn-hero--primary">
            <span><span class="d-md-none">Apply Now</span><span class="d-none d-md-inline">Apply</span></span>
            <i class="bi bi-arrow-right"></i>
          </a>
          <a href="#request-info" class="btn-hero btn-hero--light d-none d-md-inline-flex">Request Info</a>
          <a
            href="https://web.whatsapp.com/send?phone=+917406996982"
            class="btn-hero btn-hero--ghost d-none d-md-inline-flex"
            target="_blank"
            rel="noopener"
          >
            <i class="bi bi-chat-square"></i>
            <span>Chat With Us</span>
          </a>
        </div>
      </div>
    </div>
    <aside class="hero__nurture">
      <h2 class="hero__nurture-title">We Nurture Every Aspect of You</h2>
      <ul class="hero__nurture-list">
        <li>Professional Growth</li>
        <li>Academic Excellence</li>
        <li>Career Readiness</li>
        <li>Social Development</li>
      </ul>
    </aside>
  </div>
</section>

<?php
// ============================================================
// BAAKI SAARA HTML CONTENT YAHAN PASTE KARNA HAI
// index.html mein <section class="hero"> ke BAAD se
// </body> ke PEHLE tak ka saara content
// (NoPaperForms script aur CDN <script> tags CHHOD dena)
// ============================================================
?>

<!-- Sticky enquire tab -->
<div class="enquire-tab">
  <a
    href="https://wa.me/917406996982"
    class="enquire-tab__wa"
    target="_blank"
    rel="noopener"
    aria-label="Chat on WhatsApp"
  >
    <i class="bi bi-whatsapp"></i>
  </a>
  <a href="#request-info" class="enquire-tab__text">Enquire Now</a>
</div>

<?php
// WordPress footer (closing </body> + </html> bhi yahi karta hai)
get_footer();
?>
```

> **Save** karo.

---

## Step 6 — functions.php mein assets add karo

cPanel File Manager mein **theme ke root folder** mein `functions.php` file dhundo → **Edit** karo

File ke **bilkul end mein** (closing `?>` se pehle, ya file end par) yeh code add karo:

```php
/* -------------------------------------------------------
   IZee Custom Home Page — Assets
   Sirf front page par load honge, baaki pages par nahi
------------------------------------------------------- */
function izee_custom_home_assets() {

    if ( ! is_front_page() ) return;

    // Poppins Font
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

    // Custom CSS
    wp_enqueue_style(
        'izee-home-style',
        get_stylesheet_directory_uri() . '/izee-home/style.css',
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
        get_stylesheet_directory_uri() . '/izee-home/main.js',
        array( 'izee-swiper-js' ),
        '1.0.0', true
    );

    // Custom animation.js
    wp_enqueue_script(
        'izee-home-animation',
        get_stylesheet_directory_uri() . '/izee-home/animation.js',
        array( 'izee-home-main' ),
        '1.0.0', true
    );
}
add_action( 'wp_enqueue_scripts', 'izee_custom_home_assets' );
```

> **Save** karo.

---

## Step 7 — Home Page ko template assign karo

1. **WP Admin → Pages**
2. Home page find karo (jo WordPress mein front page set hai) → **Edit** karo
3. Right sidebar mein → **Page Attributes** section → **Template** dropdown
4. **"IZee Custom Home"** select karo
5. **Update** karo

> Agar "IZee Custom Home" dropdown mein nahi dikh raha toh Step 5 ki file save sahi se nahi hui — file check karo.

---

## Step 8 — Elementor is page par disable karo

Page edit screen mein hi:  
Scroll down karo → **Elementor** section milega → **"Disable Elementor for this page"** toggle ON karo → **Update**

Ya:  
Page editor mein upar **"Edit with Elementor"** button ke paas settings icon → **Page Settings** → **"Build with Elementor"** → **Disable**

> Yeh step zaroori hai warna Elementor apna wrapper inject karega jo layout tod sakta hai.

---

## Step 9 — Theme CSS conflict fix (agar header/footer toot jaaye)

Kuch themes (Hello Elementor especially) body par `margin: 0` ya `padding: 0` already set karte hain.  
Agar site dekhne par header ka styling toot jaaye toh `style.css` ke **bilkul shuru mein** yeh add karo:

```css
/* Scope: sirf .hero aur custom sections affect hon, theme header/footer nahi */
.site-header, .site-header *, 
.site-footer, .site-footer * {
    font-family: revert;
    color: revert;
}
```

> 90% cases mein yeh step nahi chahiye. Pehle bina iske check karo.

---

## Step 10 — Live check karo

Browser mein **Incognito/Private window** mein site open karo:  
`https://izeeinstitutions.com`

Check karo:
- [ ] Header (navbar) same as baaki pages
- [ ] Hero section dikh raha hai
- [ ] Footer same as baaki pages  
- [ ] Enquire form (NoPaperForms) kaam kar raha hai
- [ ] Swiper sliders chal rahe hain
- [ ] Mobile par test karo

---

## Troubleshooting

### "IZee Custom Home" template dropdown mein nahi dikh raha
→ `template-izee-home.php` file theme root mein hai ya nahi check karo  
→ File mein `Template Name: IZee Custom Home` comment sahi se hai ya nahi  

### CSS load nahi ho raha / styling nahi aa rahi
→ Browser DevTools → Network tab → `style.css` ka path check karo  
→ `get_stylesheet_directory_uri()` child theme use kar raha hai ya parent — dono ke liye path same kaam karta hai  

### JS errors aa rahe hain (Swiper is not defined)
→ `functions.php` mein `izee-swiper-js` `izee-home-main` se pehle load ho raha hai — dependency array check karo  

### Header double aa raha hai ya missing hai
→ `template-izee-home.php` mein `get_header()` aur `get_footer()` ek baar hi hain — verify karo  

### NoPaperForms form nahi dikh raha
→ Form ke `data-w` attribute ka value check karo HTML mein — woh same hona chahiye  
→ Browser console mein koi error hai toh dekho  

---

## Final File Structure

```
wp-content/themes/[active-theme]/
├── functions.php              ← Step 6 ka code add kiya
├── template-izee-home.php     ← Step 5 mein banaya (naya file)
└── izee-home/
    ├── style.css              ← Upload kiya Step 4 mein
    ├── main.js                ← Upload kiya Step 4 mein
    └── animation.js           ← Upload kiya Step 4 mein
```

---

> **Done.** Baaki poori site Elementor se same chalti rahegi. Sirf home page custom template use karega.
