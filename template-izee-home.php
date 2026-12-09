<?php
/**
 * Template Name: IZee Custom Home
 * Description: Custom hand-coded home page — no Elementor
 */

get_header();
?>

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

<!-- ===================== STORY + EXPERIENCE ===================== -->
<section class="story-exp overflow-hidden" id="about">
  <div class="site-container">
    <div class="story">
      <div class="story__text">
        <h2 class="section-title">The IZee Story</h2>
        <p>
          IZee started as a recruitment company in 2004. The next 5 years from there, this IIM alumnus-led IZee
          transitioned to become one of the top B schools in Bangalore, positioning itself to the forefronts of
          influential knowledge and leadership.
        </p>
        <p>
          Today, IZee is known for offering world-class facilities and faculty. Situated in the Silicon Valley of
          India, it offers unprecedented opportunities through management, engineering, and law programs.
        </p>
        <div class="collab">
          <div class="collab__brand">
            <span class="collab__label">In collaboration with</span>
            <img
              class="collab__logo"
              src="https://izeeinstitutions.com/wp-content/uploads/2026/12/IBM-ICE.webp"
              alt="IBM and Innovation Centre for Education"
              height="30"
            />
          </div>
          <div class="collab__stat">
            <span class="collab__num">17</span>
            <span class="collab__txt">
              <span class="collab__years">Years</span>
              <span class="collab__sub">of Academic<br />Excellence</span>
            </span>
          </div>
          <div class="collab__stat">
            <span class="collab__num">22</span>
            <span class="collab__txt">
              <span class="collab__years">Years</span>
              <span class="collab__sub">of Recruitment<br />&amp; Education</span>
            </span>
          </div>
        </div>
      </div>
      <div class="story__media">
        <div class="story-video" data-yt data-video-id="zqqODqnfStQ">
          <div class="story-video__player"></div>
          <img
            class="story-video__poster"
            src="https://izeeinstitutions.com/wp-content/uploads/2024/12/3aac71c6b180c83a499b2c491a41132a-1-scaled-1.jpg.webp"
            alt="IZee Group of Institutions video thumbnail"
            loading="lazy"
          />
          <div class="story-video__ui">
            <button type="button" class="story-video__play" aria-label="Play or pause video">
              <i class="bi bi-play-fill"></i>
            </button>
            <span class="story-video__chip"><i></i>IZee Group of Institutions · 1:46</span>
          </div>
        </div>
      </div>
    </div>

    <div class="exp">
      <div class="exp__head">
        <h2 class="section-title">The IZee Experience</h2>
        <p class="exp__intro">
          Discover a blend of academic excellence with expert faculty, practical learning, community feeling &amp;
          empowerment, and growth-inducing opportunities—all here at IZee.
        </p>
      </div>
      <div class="exp-slider swiper">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <article class="exp-card">
              <img class="exp-card__img" src="https://izeeinstitutions.com/wp-content/uploads/2026/12/exprience-img-1.webp" alt="" loading="lazy" />
              <div class="exp-card__overlay"></div>
              <div class="exp-card__body">
                <span class="exp-card__num">01</span>
                <h3 class="exp-card__title">Top-Notch Faculty with Industry Expertise</h3>
                <span class="exp-card__line"></span>
                <p class="exp-card__text">Learn from a group of experienced faculty who bring real-world industry knowledge to the table, to combine theoreticality with practicality.</p>
              </div>
            </article>
          </div>
          <div class="swiper-slide">
            <article class="exp-card">
              <img class="exp-card__img" src="https://izeeinstitutions.com/wp-content/uploads/2026/12/exprience-img-2.webp" alt="" loading="lazy" />
              <div class="exp-card__overlay"></div>
              <div class="exp-card__body">
                <span class="exp-card__num">02</span>
                <h3 class="exp-card__title">100% Placement Assistance with Leading Corporates</h3>
                <span class="exp-card__line"></span>
                <p class="exp-card__text">Placement assistance is subject to academic performance, attendance, discipline, employability readiness and recruiter-specific eligibility criteria.</p>
              </div>
            </article>
          </div>
          <div class="swiper-slide">
            <article class="exp-card">
              <img class="exp-card__img" src="https://izeeinstitutions.com/wp-content/uploads/2026/12/exprience-img-3.webp" alt="" loading="lazy" />
              <div class="exp-card__overlay"></div>
              <div class="exp-card__body">
                <span class="exp-card__num">03</span>
                <h3 class="exp-card__title">Cutting-Edge Campus &amp; Real-World Learning</h3>
                <span class="exp-card__line"></span>
                <p class="exp-card__text">IZee is a mix of over-the-top campus infrastructure, hands-on projects, and industry-driven training. Isn't the mix exciting?</p>
              </div>
            </article>
          </div>
          <div class="swiper-slide">
            <article class="exp-card">
              <img class="exp-card__img" src="https://izeeinstitutions.com/wp-content/uploads/2026/12/exprience-img-4.webp" alt="" loading="lazy" />
              <div class="exp-card__overlay"></div>
              <div class="exp-card__body">
                <span class="exp-card__num">04</span>
                <h3 class="exp-card__title">Thriving Student Community &amp; Vibrant Campus Life</h3>
                <span class="exp-card__line"></span>
                <p class="exp-card__text">Your journey at IZee isn't alone. Spend it with a dynamic community, cultural events, networking opportunities, and collaborative activities, and experience the dream campus life.</p>
              </div>
            </article>
          </div>
        </div>
        <div class="exp-pagination"></div>
      </div>
    </div>
  </div>
</section>

<!-- ===================== RANKING & AWARDS ===================== -->
<section class="ranking" id="ranking">
  <div class="site-container">
    <div class="rank-banner">
      <div class="rank-banner__badge">
        <img
          src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Top-100-Seal-1.webp"
          alt="Ranked amongst Top 100 B-Schools in India 2025"
          width="190"
          height="170"
        />
      </div>
      <div class="rank-banner__body">
        <img
          class="rank-banner__sketch"
          src="https://izeeinstitutions.com/wp-content/uploads/2026/12/curverd-building-img.webp"
          alt=""
          aria-hidden="true"
        />
        <h2 class="rank-banner__title">Ranked Amongst the <span>Top 100</span> B-Schools in India</h2>
        <img
          class="rank-banner__toi"
          src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Source.webp"
          alt="The Times of India"
          width="210"
          height="74"
        />
      </div>
    </div>

    <div class="ranking__grid">
      <div class="ranking__info">
        <h2 class="section-title">Ranking &amp; Awards</h2>
        <p class="ranking__lead">
          Founded by an IIM alumnus, IZee Business School was built with a bold vision to revolutionize education
          and shape the future of talent development.
        </p>
        <div class="awards">
          <article class="award-card">
            <h3 class="award-card__rank">34<sup>th</sup></h3>
            <p class="award-card__text">Best B-School in India</p>
            <span class="award-card__src">Silicon India</span>
          </article>
          <article class="award-card">
            <h3 class="award-card__rank">11<sup>th</sup></h3>
            <p class="award-card__text">Best B-School in India</p>
            <span class="award-card__src">Silicon India</span>
          </article>
          <article class="award-card">
            <h3 class="award-card__rank award-card__rank--text">Emerging</h3>
            <p class="award-card__text">Best B-School in India</p>
            <span class="award-card__src">Silicon India</span>
          </article>
          <article class="award-card">
            <h3 class="award-card__rank award-card__rank--text">Global Icon Award 2022</h3>
            <p class="award-card__text">Best B-School in India</p>
            <span class="award-card__src">Silicon India</span>
          </article>
        </div>
      </div>

      <div class="enq" id="request-info">
        <h2 class="enq__title">Enquire Now</h2>
        <div
          class="npf_wgts"
          style="background: #fff !important"
          data-height="510px"
          data-w="af91686a184004c8c96b19e2525b355a"
        ></div>
      </div>
    </div>
  </div>
</section>

<!-- ===================== IBM EDGE ===================== -->
<section class="edge" id="ibm-edge">
  <div class="site-container">
    <div class="edge__head">
      <div class="edge__intro">
        <h2 class="section-title">IBM Edge</h2>
        <p>
          Our exclusive partnership with the International Business Machines (IBM) corporation allows us to leverage
          their Innovation Center for Education (ICE) to equip students with in-demand skills.
        </p>
      </div>
      <div class="edge__logo">
        <img
          src="https://izeeinstitutions.com/wp-content/uploads/2026/12/IBM-ICE.webp"
          alt="IBM Innovation Centre for Education"
          width="372"
          height="86"
        />
      </div>
    </div>
    <div class="edge-gallery">
      <figure class="edge-item edge-item--big">
        <img src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Feature-1.webp" alt="IZee students and faculty group photo" loading="lazy" />
        <figcaption class="edge-item__caption">
          <span class="edge-item__tag">Life at IZee</span>
          <h3 class="edge-item__title">Where Extra Efforts Meet Extraordinary Futures</h3>
        </figcaption>
      </figure>
      <figure class="edge-item edge-item--wide">
        <img src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Photo-_-Wide.webp" alt="Guest felicitation at IZee" loading="lazy" />
      </figure>
      <figure class="edge-item edge-item--sm">
        <img src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Photo-_-1-1.webp" alt="Industry guest at IZee" loading="lazy" />
      </figure>
      <figure class="edge-item edge-item--sm">
        <img src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Photo-_-2.webp" alt="IZee faculty members" loading="lazy" />
      </figure>
      <figure class="edge-item edge-item--sm">
        <img src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Photo-_-3-1.webp" alt="Bouquet felicitation at IZee" loading="lazy" />
      </figure>
    </div>
  </div>
</section>

<!-- ===================== PLACEMENT HIREATHON ===================== -->
<section class="hire" id="placements">
  <div class="hire__head">
    <img
      class="hire__logo"
      src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Hireathon-Logo-1.webp"
      alt="IZee Placement Hireathon - 100 Days 100 Companies, 2025 Cohort"
      width="189"
      height="60"
    />
    <span class="hire__divider" aria-hidden="true"></span>
    <h2 class="hire__title">Where Companies Discover Their Game-Changers.</h2>
  </div>
  <div class="hire__marquee" data-marquee data-speed="50" role="region" aria-label="Students placed through the Hireathon">
    <div class="hire__viewport">
      <div class="hire__track">
        <div class="hire-set">
          <article class="hire-card">
            <div class="hire-card__photo"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Frame-56-2-1.webp" alt="Anjana Manoj" loading="lazy" draggable="false" /></div>
            <div class="hire-card__info">
              <h3 class="hire-card__name">Anjana Manoj</h3>
              <p class="hire-card__role">CSR Accounts Operations</p>
              <img class="hire-card__logo" src="https://izeeinstitutions.com/wp-content/uploads/2026/11/image-12-1.webp" alt="Company" loading="lazy" draggable="false" />
            </div>
          </article>
          <article class="hire-card">
            <div class="hire-card__photo"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-Area-3-1.webp" alt="Nikhith Pankaj" loading="lazy" draggable="false" /></div>
            <div class="hire-card__info">
              <h3 class="hire-card__name">Nikhith Pankaj</h3>
              <p class="hire-card__role">MBA 2024–26</p>
              <img class="hire-card__logo" src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Company-1-2.webp" alt="Company" loading="lazy" draggable="false" />
            </div>
          </article>
          <article class="hire-card">
            <div class="hire-card__photo"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Frame-56-3-1.webp" alt="Moulya S" loading="lazy" draggable="false" /></div>
            <div class="hire-card__info">
              <h3 class="hire-card__name">Moulya S</h3>
              <p class="hire-card__role">HR Talent Acquisition Executive</p>
              <img class="hire-card__logo" src="https://izeeinstitutions.com/wp-content/uploads/2026/11/image-13-1.webp" alt="Company" loading="lazy" draggable="false" />
            </div>
          </article>
          <article class="hire-card">
            <div class="hire-card__photo"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-Area-4-1.webp" alt="Sandhiya" loading="lazy" draggable="false" /></div>
            <div class="hire-card__info">
              <h3 class="hire-card__name">Sandhiya</h3>
              <p class="hire-card__role">IZee Business School</p>
              <img class="hire-card__logo" src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Company-3-1.webp" alt="Company" loading="lazy" draggable="false" />
            </div>
          </article>
          <article class="hire-card">
            <div class="hire-card__photo"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Frame-56-4-1.webp" alt="Jeet Patowary" loading="lazy" draggable="false" /></div>
            <div class="hire-card__info">
              <h3 class="hire-card__name">Jeet Patowary</h3>
              <p class="hire-card__role">Analyst Operations Title Search</p>
              <img class="hire-card__logo" src="https://izeeinstitutions.com/wp-content/uploads/2026/11/image-17-1.webp" alt="Company" loading="lazy" draggable="false" />
            </div>
          </article>
          <article class="hire-card">
            <div class="hire-card__photo"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-Area-5-1.webp" alt="Gracy Rajan" loading="lazy" draggable="false" /></div>
            <div class="hire-card__info">
              <h3 class="hire-card__name">Gracy Rajan</h3>
              <p class="hire-card__role">Batch 2024–26</p>
              <img class="hire-card__logo" src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Company-4-1.webp" alt="Company" loading="lazy" draggable="false" />
            </div>
          </article>
          <article class="hire-card">
            <div class="hire-card__photo"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Frame-56-5-1.webp" alt="Meghana Suresh" loading="lazy" draggable="false" /></div>
            <div class="hire-card__info">
              <h3 class="hire-card__name">Meghana Suresh</h3>
              <p class="hire-card__role">HR Executive</p>
              <img class="hire-card__logo" src="https://izeeinstitutions.com/wp-content/uploads/2026/11/image-14-2.webp" alt="Company" loading="lazy" draggable="false" />
            </div>
          </article>
          <article class="hire-card">
            <div class="hire-card__photo"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-Area-6-1.webp" alt="T Rudran" loading="lazy" draggable="false" /></div>
            <div class="hire-card__info">
              <h3 class="hire-card__name">T Rudran</h3>
              <p class="hire-card__role">IZee Business School</p>
              <img class="hire-card__logo" src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Company-5-1.webp" alt="Company" loading="lazy" draggable="false" />
            </div>
          </article>
          <article class="hire-card">
            <div class="hire-card__photo"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Frame-56-6-1.webp" alt="Arthana A" loading="lazy" draggable="false" /></div>
            <div class="hire-card__info">
              <h3 class="hire-card__name">Arthana A</h3>
              <p class="hire-card__role">Business Operation Executive</p>
              <img class="hire-card__logo" src="https://izeeinstitutions.com/wp-content/uploads/2026/11/image-15-1.webp" alt="Company" loading="lazy" draggable="false" />
            </div>
          </article>
          <article class="hire-card">
            <div class="hire-card__photo"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-Area-7-1.webp" alt="Ruchitha N" loading="lazy" draggable="false" /></div>
            <div class="hire-card__info">
              <h3 class="hire-card__name">Ruchitha N</h3>
              <p class="hire-card__role">IZee Business School</p>
              <img class="hire-card__logo" src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Company-6-1.webp" alt="Company" loading="lazy" draggable="false" />
            </div>
          </article>
          <article class="hire-card">
            <div class="hire-card__photo"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Frame-56-7-1.webp" alt="Masudul Kowser" loading="lazy" draggable="false" /></div>
            <div class="hire-card__info">
              <h3 class="hire-card__name">Masudul Kowser</h3>
              <p class="hire-card__role">Customer Service Associate</p>
              <img class="hire-card__logo" src="https://izeeinstitutions.com/wp-content/uploads/2026/11/image-20-1-1.webp" alt="Company" loading="lazy" draggable="false" />
            </div>
          </article>
          <article class="hire-card">
            <div class="hire-card__photo"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-Area-10-1.webp" alt="Nikita Sahu" loading="lazy" draggable="false" /></div>
            <div class="hire-card__info">
              <h3 class="hire-card__name">Nikita Sahu</h3>
              <p class="hire-card__role">IZee Business School</p>
              <img class="hire-card__logo" src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Company-4-1.webp" alt="Company" loading="lazy" draggable="false" />
            </div>
          </article>
          <article class="hire-card">
            <div class="hire-card__photo"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Frame-56-8-1.webp" alt="Abhinandana" loading="lazy" draggable="false" /></div>
            <div class="hire-card__info">
              <h3 class="hire-card__name">Abhinandana</h3>
              <p class="hire-card__role">Management Trainee – HR</p>
              <img class="hire-card__logo" src="https://izeeinstitutions.com/wp-content/uploads/2026/11/image-18-1-1.webp" alt="Company" loading="lazy" draggable="false" />
            </div>
          </article>
          <article class="hire-card">
            <div class="hire-card__photo"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-Area-8-1.webp" alt="Chella Kumaran" loading="lazy" draggable="false" /></div>
            <div class="hire-card__info">
              <h3 class="hire-card__name">Chella Kumaran</h3>
              <p class="hire-card__role">IZee Business School</p>
              <img class="hire-card__logo" src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Company-3-1.webp" alt="Company" loading="lazy" draggable="false" />
            </div>
          </article>
          <article class="hire-card">
            <div class="hire-card__photo"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Frame-56-9-1.webp" alt="Aswathi K" loading="lazy" draggable="false" /></div>
            <div class="hire-card__info">
              <h3 class="hire-card__name">Aswathi K</h3>
              <p class="hire-card__role">Audit Assistant</p>
              <img class="hire-card__logo" src="https://izeeinstitutions.com/wp-content/uploads/2026/11/image-19-1.webp" alt="Company" loading="lazy" draggable="false" />
            </div>
          </article>
          <article class="hire-card">
            <div class="hire-card__photo"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-Area-9-1.webp" alt="Alekhya" loading="lazy" draggable="false" /></div>
            <div class="hire-card__info">
              <h3 class="hire-card__name">Alekhya</h3>
              <p class="hire-card__role">IZee Business School</p>
              <img class="hire-card__logo" src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Company-8-1.webp" alt="Company" loading="lazy" draggable="false" />
            </div>
          </article>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===================== MILESTONE JOURNEY ===================== -->
<section class="journey" id="journey">
  <div class="site-container">
    <div class="journey__head">
      <h2 class="section-title">IZee's Milestone Journey</h2>
      <p class="journey__lead">
        Founded by an IIM alumnus, IZee Business School was built with a bold vision to revolutionize education and
        shape the future of talent development.
      </p>
    </div>
    <div class="ms-slider swiper" data-milestones>
      <div class="swiper-wrapper">
        <div class="swiper-slide ms-item ms-item--top" style="--col: 1">
          <article class="ms-card">
            <span class="ms-card__label">Year</span>
            <h3 class="ms-card__year">2004</h3>
            <span class="ms-card__rule"></span>
            <p class="ms-card__pre">Began as a trailblazing</p>
            <p class="ms-card__title">Recruitment Company</p>
            <p class="ms-card__desc">Redefining talent acquisition.</p>
          </article>
          <span class="ms-node" aria-hidden="true"><i class="ms-node__dot"></i></span>
        </div>
        <div class="swiper-slide ms-item ms-item--bottom" style="--col: 2">
          <article class="ms-card">
            <span class="ms-card__label">Year</span>
            <h3 class="ms-card__year">2009</h3>
            <span class="ms-card__rule"></span>
            <p class="ms-card__pre">Established</p>
            <p class="ms-card__title">IZee Business School</p>
            <p class="ms-card__desc">Shaping future business leaders.</p>
          </article>
          <span class="ms-node" aria-hidden="true"><i class="ms-node__dot"></i></span>
        </div>
        <div class="swiper-slide ms-item ms-item--top" style="--col: 3">
          <article class="ms-card">
            <span class="ms-card__label">Year</span>
            <h3 class="ms-card__year">2015</h3>
            <span class="ms-card__rule"></span>
            <p class="ms-card__pre">Launched a premier</p>
            <p class="ms-card__title">Aviation &amp; Animation School</p>
            <p class="ms-card__desc">Elevating niche education.</p>
          </article>
          <span class="ms-node" aria-hidden="true"><i class="ms-node__dot"></i></span>
        </div>
        <div class="swiper-slide ms-item ms-item--bottom" style="--col: 4">
          <article class="ms-card">
            <span class="ms-card__label">Year</span>
            <h3 class="ms-card__year">2022</h3>
            <span class="ms-card__rule"></span>
            <p class="ms-card__pre">Introduced our</p>
            <p class="ms-card__title">State-of-the-Art Campus</p>
            <p class="ms-card__desc">In South Bengaluru</p>
          </article>
          <span class="ms-node" aria-hidden="true"><i class="ms-node__dot"></i></span>
        </div>
        <div class="swiper-slide ms-item ms-item--top" style="--col: 5">
          <article class="ms-card">
            <span class="ms-card__label">Year</span>
            <h3 class="ms-card__year">2023</h3>
            <span class="ms-card__rule"></span>
            <p class="ms-card__pre">Unveiled</p>
            <p class="ms-card__title">IZee Global Education</p>
            <p class="ms-card__desc">Empowering students with global opportunities</p>
          </article>
          <span class="ms-node" aria-hidden="true"><i class="ms-node__dot"></i></span>
        </div>
        <div class="swiper-slide ms-item ms-item--bottom" style="--col: 6">
          <article class="ms-card">
            <span class="ms-card__label">Year</span>
            <h3 class="ms-card__year">2024</h3>
            <span class="ms-card__rule"></span>
            <p class="ms-card__pre">A New Era of</p>
            <p class="ms-card__title">Industry-Integrated Learning</p>
            <p class="ms-card__desc">with <strong>IBM</strong></p>
          </article>
          <span class="ms-node" aria-hidden="true"><i class="ms-node__dot"></i></span>
        </div>
        <div class="swiper-slide ms-item ms-item--top is-active" style="--col: 7" data-default>
          <article class="ms-card">
            <span class="ms-card__label">Year</span>
            <h3 class="ms-card__year">2026</h3>
            <span class="ms-card__rule"></span>
            <p class="ms-card__pre">Expanding Horizons - our</p>
            <p class="ms-card__title">New Engineering Campus</p>
            <p class="ms-card__desc">In North Bengaluru</p>
          </article>
          <span class="ms-node" aria-hidden="true"><i class="ms-node__dot"></i></span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===================== ACCREDITATIONS ===================== -->
<section class="accr" id="accreditations">
  <div class="site-container">
    <div class="accr__head">
      <h2 class="section-title">National and International Accreditations and Associations</h2>
      <p class="accr__lead">
        We've been honored and recognized among the <strong>best B schools in Bangalore</strong> from various
        organizations. Our awards and accreditations are a testament to our glory and commitment to quality education.
      </p>
    </div>
    <div class="accr__grid">
      <article class="accr-card">
        <div class="accr-card__logo"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Logo.webp" alt="Government of Karnataka emblem" loading="lazy" /></div>
        <p class="accr-card__label">Recognized By Govt of Karnataka</p>
      </article>
      <article class="accr-card">
        <div class="accr-card__logo"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Logo-1.webp" alt="AICTE logo" loading="lazy" /></div>
        <p class="accr-card__label">Approved By AICTE, New Delhi</p>
      </article>
      <article class="accr-card">
        <div class="accr-card__logo"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Logo-2.webp" alt="Bangalore University logo" loading="lazy" /></div>
        <p class="accr-card__label">Affiliated To Bangalore University</p>
      </article>
      <article class="accr-card">
        <div class="accr-card__logo"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Logo-3.webp" alt="Limkokwing University logo" loading="lazy" /></div>
        <p class="accr-card__label">International University Partner, Malaysia</p>
      </article>
      <article class="accr-card">
        <div class="accr-card__logo"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Logo-4.webp" alt="AIMA logo" loading="lazy" /></div>
        <p class="accr-card__label">Association with AIMA</p>
      </article>
      <article class="accr-card">
        <div class="accr-card__logo"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Logo-5.webp" alt="IBM Innovation Centre for Education logo" loading="lazy" /></div>
        <p class="accr-card__label">Global Certification Partner</p>
      </article>
      <article class="accr-card">
        <div class="accr-card__logo"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Logo-6.webp" alt="Hiring Coach logo" loading="lazy" /></div>
        <p class="accr-card__label">Placement &amp; Recruitment Partner</p>
      </article>
      <article class="accr-card">
        <div class="accr-card__logo"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Logo-7.webp" alt="International aviation academy logo" loading="lazy" /></div>
        <p class="accr-card__label">International Aviation Partner, Greece - Europe</p>
      </article>
    </div>
  </div>
</section>

<!-- ===================== DEGREE PROGRAMS ===================== -->
<section class="deg" id="programs">
  <div class="site-container">
    <div class="deg__head">
      <h2 class="section-title">Our Degree Programs</h2>
      <p class="deg__lead">
        Have a look at the growth-inducing bachelors and masters programs with unique specializations that we offer
        to accelerate your career.
      </p>
    </div>
    <div class="deg-tabs" role="tablist" aria-label="Program categories">
      <button type="button" class="deg-tab is-active" role="tab" id="tab-masters" aria-selected="true" aria-controls="pane-masters" data-target="pane-masters">
        <span class="deg-tab__full">Master&rsquo;s Programs</span><span class="deg-tab__short">Master&rsquo;s</span>
      </button>
      <button type="button" class="deg-tab" role="tab" id="tab-bachelors" aria-selected="false" aria-controls="pane-bachelors" data-target="pane-bachelors">
        <span class="deg-tab__full">Bachelor&rsquo;s Programs</span><span class="deg-tab__short">Bachelor&rsquo;s</span>
      </button>
      <button type="button" class="deg-tab" role="tab" id="tab-law" aria-selected="false" aria-controls="pane-law" data-target="pane-law">
        <span class="deg-tab__full">Law Programs</span><span class="deg-tab__short">Law</span>
      </button>
    </div>

    <div class="deg-pane" id="pane-masters" role="tabpanel" aria-labelledby="tab-masters">
      <div class="deg-slider swiper">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <article class="deg-card">
              <div class="deg-card__media"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/12/master-card-img-1.webp" alt="Hybrid MBA students at IZee" loading="lazy" /></div>
              <div class="deg-card__body">
                <h3 class="deg-card__title">Hybrid MBA</h3>
                <ul class="deg-card__list">
                  <li>1 Year Study + 1 Year Industry Experience</li>
                  <li>Earn While You Learn</li>
                  <li>Placement-Focused Curriculum</li>
                </ul>
                <div class="deg-card__tags">
                  <span class="deg-tag deg-tag--main">MBA</span>
                  <span class="deg-tag">2 Year</span>
                  <span class="deg-tag">AICTE Approved</span>
                </div>
                <div class="deg-card__foot">
                  <a href="https://izeeinstitutions.com/hybrid-mba/" class="deg-btn">Apply Now</a>
                  <a href="https://izeeinstitutions.com/hybrid-mba/" class="deg-link">Know More <i class="bi bi-arrow-right"></i></a>
                </div>
              </div>
            </article>
          </div>
          <div class="swiper-slide">
            <article class="deg-card">
              <div class="deg-card__media"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/12/master-card-img-2.webp" alt="MBA + PGPM - IBM Integrated" loading="lazy" /></div>
              <div class="deg-card__body">
                <h3 class="deg-card__title">MBA + PGPM - IBM Integrated</h3>
                <ul class="deg-card__list">
                  <li>IBM Global Certification</li>
                  <li>AI-Powered Business Analytics</li>
                  <li>Work on real-world business projects</li>
                </ul>
                <div class="deg-card__tags">
                  <span class="deg-tag deg-tag--main">MBA</span>
                  <span class="deg-tag">2 Year</span>
                  <span class="deg-tag">AICTE Approved</span>
                </div>
                <div class="deg-card__foot">
                  <a href="https://izeeinstitutions.com/global-mba-in-business-analytics/" class="deg-btn">Apply Now</a>
                  <a href="https://izeeinstitutions.com/global-mba-in-business-analytics/" class="deg-link">Know More <i class="bi bi-arrow-right"></i></a>
                </div>
              </div>
            </article>
          </div>
          <div class="swiper-slide">
            <article class="deg-card">
              <div class="deg-card__media"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/12/master-card-img-3.webp" alt="MBA + PGPM - AI First Entrepreneurship" loading="lazy" /></div>
              <div class="deg-card__body">
                <h3 class="deg-card__title">MBA + PGPM - AI First Entrepreneurship &amp; Innovation</h3>
                <ul class="deg-card__list">
                  <li>Startup Incubation &amp; Venture Creation</li>
                  <li>AI Tools &amp; Business Automation</li>
                  <li>Design Thinking &amp; Product Development</li>
                </ul>
                <div class="deg-card__tags">
                  <span class="deg-tag deg-tag--main">MBA</span>
                  <span class="deg-tag">2 Year</span>
                  <span class="deg-tag">AICTE Approved</span>
                </div>
                <div class="deg-card__foot">
                  <a href="https://izeeinstitutions.com/ai-first-mba-with-industry-immersion/" class="deg-btn">Apply Now</a>
                  <a href="https://izeeinstitutions.com/ai-first-mba-with-industry-immersion/" class="deg-link">Know More <i class="bi bi-arrow-right"></i></a>
                </div>
              </div>
            </article>
          </div>
        </div>
      </div>
      <div class="deg-pagination"></div>
    </div>

    <div class="deg-pane" id="pane-bachelors" role="tabpanel" aria-labelledby="tab-bachelors" hidden>
      <div class="deg-slider swiper">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <article class="deg-card">
              <div class="deg-card__media"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/12/bachlor-card-img-1.webp" alt="BBA students at IZee" loading="lazy" /></div>
              <div class="deg-card__body">
                <h3 class="deg-card__title">BBA</h3>
                <ul class="deg-card__list">
                  <li>Entrepreneurship, digital marketing &amp; logistics fundamentals</li>
                  <li>Real-world case studies &amp; hands-on projects</li>
                  <li>Pathway to corporate leadership roles</li>
                </ul>
                <div class="deg-card__tags">
                  <span class="deg-tag deg-tag--main">BBA</span>
                  <span class="deg-tag">3 Year</span>
                </div>
                <div class="deg-card__foot">
                  <a href="https://izeeinstitutions.com/bba/" class="deg-btn">Apply Now</a>
                  <a href="https://izeeinstitutions.com/bba/" class="deg-link">Know More <i class="bi bi-arrow-right"></i></a>
                </div>
              </div>
            </article>
          </div>
          <div class="swiper-slide">
            <article class="deg-card">
              <div class="deg-card__media"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/12/bachlor-card-img-2.webp" alt="BBA In Aviation" loading="lazy" /></div>
              <div class="deg-card__body">
                <h3 class="deg-card__title">BBA In Aviation</h3>
                <ul class="deg-card__list">
                  <li>Aviation &amp; airline management fundamentals</li>
                  <li>Airport operations &amp; logistics training</li>
                  <li>Career pathways in airlines, airports &amp; aviation services</li>
                </ul>
                <div class="deg-card__tags">
                  <span class="deg-tag deg-tag--main">BBA</span>
                  <span class="deg-tag">3 Year</span>
                </div>
                <div class="deg-card__foot">
                  <a href="https://izeeinstitutions.com/bba-ibm/" class="deg-btn">Apply Now</a>
                  <a href="https://izeeinstitutions.com/bba-ibm/" class="deg-link">Know More <i class="bi bi-arrow-right"></i></a>
                </div>
              </div>
            </article>
          </div>
          <div class="swiper-slide">
            <article class="deg-card">
              <div class="deg-card__media"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/12/bachlor-card-img-3.webp" alt="BCA students at IZee" loading="lazy" /></div>
              <div class="deg-card__body">
                <h3 class="deg-card__title">BCA</h3>
                <ul class="deg-card__list">
                  <li>AI/ML, cyber security &amp; ethical hacking</li>
                  <li>Hands-on training in Python, Java &amp; databases</li>
                  <li>Industry-focused tech curriculum for real-world applications</li>
                </ul>
                <div class="deg-card__tags">
                  <span class="deg-tag deg-tag--main">BCA</span>
                  <span class="deg-tag">3 Year</span>
                </div>
                <div class="deg-card__foot">
                  <a href="https://izeeinstitutions.com/bca/" class="deg-btn">Apply Now</a>
                  <a href="https://izeeinstitutions.com/bca/" class="deg-link">Know More <i class="bi bi-arrow-right"></i></a>
                </div>
              </div>
            </article>
          </div>
          <div class="swiper-slide">
            <article class="deg-card">
              <div class="deg-card__media"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/12/bachlor-card-img-4.webp" alt="B. Com. students at IZee" loading="lazy" /></div>
              <div class="deg-card__body">
                <h3 class="deg-card__title">B. Com.</h3>
                <ul class="deg-card__list">
                  <li>Accounting &amp; taxation, SAP, Tally &amp; ACCA</li>
                  <li>Practical exposure to financial tools &amp; strategies</li>
                  <li>Strong foundation for ACCA, CMA &amp; CA pathways</li>
                </ul>
                <div class="deg-card__tags">
                  <span class="deg-tag deg-tag--main">B.COM</span>
                  <span class="deg-tag">3 Year</span>
                </div>
                <div class="deg-card__foot">
                  <a href="https://izeeinstitutions.com/b-com/" class="deg-btn">Apply Now</a>
                  <a href="https://izeeinstitutions.com/b-com/" class="deg-link">Know More <i class="bi bi-arrow-right"></i></a>
                </div>
              </div>
            </article>
          </div>
        </div>
      </div>
      <div class="deg-pagination"></div>
    </div>

    <div class="deg-pane" id="pane-law" role="tabpanel" aria-labelledby="tab-law" hidden>
      <div class="deg-slider swiper">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <article class="deg-card">
              <div class="deg-card__media"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/12/law-card-img-1.webp" alt="BBA LLB students at IZee" loading="lazy" /></div>
              <div class="deg-card__body">
                <h3 class="deg-card__title">BBA LLB</h3>
                <ul class="deg-card__list">
                  <li>Boardroom + courtroom perspective</li>
                  <li>Built for corporate &amp; commercial law</li>
                  <li>Explore law &amp; corporate careers</li>
                </ul>
                <div class="deg-card__tags">
                  <span class="deg-tag deg-tag--main">Integrated</span>
                  <span class="deg-tag">5 Years</span>
                </div>
                <div class="deg-card__foot">
                  <a href="#apply" class="deg-btn">Apply Now</a>
                  <a href="#" class="deg-link">Know More <i class="bi bi-arrow-right"></i></a>
                </div>
              </div>
            </article>
          </div>
          <div class="swiper-slide">
            <article class="deg-card">
              <div class="deg-card__media"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/12/law-card-img-2.webp" alt="BA LLB students at IZee" loading="lazy" /></div>
              <div class="deg-card__body">
                <h3 class="deg-card__title">BA LLB</h3>
                <ul class="deg-card__list">
                  <li>Humanities + law mix</li>
                  <li>Broader understanding of society and human behavior</li>
                  <li>Strong base for litigation, judiciary, public policy, civil services</li>
                </ul>
                <div class="deg-card__tags">
                  <span class="deg-tag deg-tag--main">Integrated</span>
                  <span class="deg-tag">5 Years</span>
                </div>
                <div class="deg-card__foot">
                  <a href="#apply" class="deg-btn">Apply Now</a>
                  <a href="#" class="deg-link">Know More <i class="bi bi-arrow-right"></i></a>
                </div>
              </div>
            </article>
          </div>
          <div class="swiper-slide">
            <article class="deg-card">
              <div class="deg-card__media"><img src="https://izeeinstitutions.com/wp-content/uploads/2026/12/law-card-img-3.webp" alt="LLB students at IZee" loading="lazy" /></div>
              <div class="deg-card__body">
                <h3 class="deg-card__title">LLB</h3>
                <ul class="deg-card__list">
                  <li>Practice-heavy learning beyond textbooks</li>
                  <li>Recognized by Bar Council of India (BCI)</li>
                  <li>Cross-disciplinary edge with other programs</li>
                </ul>
                <div class="deg-card__tags">
                  <span class="deg-tag deg-tag--main">UG</span>
                  <span class="deg-tag">3 Years</span>
                </div>
                <div class="deg-card__foot">
                  <a href="#apply" class="deg-btn">Apply Now</a>
                  <a href="#" class="deg-link">Know More <i class="bi bi-arrow-right"></i></a>
                </div>
              </div>
            </article>
          </div>
        </div>
      </div>
      <div class="deg-pagination"></div>
    </div>
  </div>
</section>

<!-- ===================== CTA ENGINEERING ===================== -->
<section class="cta-eng-wrap" id="engineering">
  <div class="site-container">
    <div class="cta-eng">
      <div class="cta-eng__content">
        <h2 class="cta-eng__title">
          <em>Explore IZee</em>
          <strong>College of Engineering</strong>
        </h2>
        <p class="cta-eng__text">
          IZee's excellence of 17+ years is now also offered across engineering programs. Discover the future of
          engineering education.
        </p>
        <div class="cta-eng__actions">
          <a href="#apply" class="cta-btn cta-btn--primary">
            Apply Now <i class="bi bi-arrow-right cta-btn__arrow"></i>
          </a>
          <a href="#campus" class="cta-btn cta-btn--outline">Explore the Campus</a>
        </div>
      </div>
      <div class="cta-eng__visual" aria-hidden="false">
        <img class="cta-eng__grid" src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Banner.webp" alt="" aria-hidden="true" loading="eager" />
        <img class="cta-eng__students" src="https://izeeinstitutions.com/wp-content/uploads/2026/11/8a1cd71a-6a27-4a1c-b9d8-ecf8d06f1bd2-1.webp" alt="IZee engineering graduates in convocation gowns" loading="lazy" />
      </div>
    </div>
  </div>
</section>

<!-- ===================== IZEE IMPACT ===================== -->
<section class="impact" id="impact">
  <div class="site-container">
    <div class="impact__head">
      <h2 class="section-title">IZee Impact</h2>
      <p class="impact__lead">IZee's impact has been outstanding. Its success statistics speak for itself on what it achieves for its students.</p>
    </div>
    <div class="impact-grid">
      <article class="impact-card impact-card--record">
        <img src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Stat-_-Placement-Record-1.webp" alt="IZee student with the highest placement record" loading="lazy" />
        <div class="impact-card__body">
          <span class="impact-card__chip">Placement Record</span>
          <div class="impact-card__foot">
            <p class="impact-card__stat">95%</p>
            <div class="impact-card__more"><p class="impact-card__desc">Of our students placed through campus recruitment.</p></div>
          </div>
        </div>
        <span class="impact-card__bar" aria-hidden="true"></span>
      </article>
      <article class="impact-card impact-card--highest">
        <img src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Stat-_-Highest-CTC-1.webp" alt="IZee students celebrating the highest CTC" loading="lazy" />
        <div class="impact-card__body">
          <span class="impact-card__chip">Highest CTC</span>
          <div class="impact-card__foot">
            <p class="impact-card__stat">18.7 LPA</p>
            <div class="impact-card__more"><p class="impact-card__desc">Highest package offered through our placement drive.</p></div>
          </div>
        </div>
        <span class="impact-card__bar" aria-hidden="true"></span>
      </article>
      <article class="impact-card impact-card--average">
        <img src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Stat-_-Average-CTC-1.webp" alt="IZee placed students group photo" loading="lazy" />
        <div class="impact-card__body">
          <span class="impact-card__chip">Average CTC</span>
          <div class="impact-card__foot">
            <p class="impact-card__stat">5-7 LPA</p>
            <div class="impact-card__more"><p class="impact-card__desc">Average package secured by our placed students.</p></div>
          </div>
        </div>
        <span class="impact-card__bar" aria-hidden="true"></span>
      </article>
      <article class="impact-card impact-card--recruiters">
        <img src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Stat-_-Recruiting-Companies-1.webp" alt="IZee students with recruiting companies" loading="lazy" />
        <div class="impact-card__body">
          <span class="impact-card__chip">Recruiting Companies</span>
          <div class="impact-card__foot">
            <p class="impact-card__stat">300+</p>
            <div class="impact-card__more"><p class="impact-card__desc">Leading brands that hire from IZee every year.</p></div>
          </div>
        </div>
        <span class="impact-card__bar" aria-hidden="true"></span>
      </article>
      <article class="impact-card impact-card--assistance">
        <img src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Stat-_-Placement-Assistance-1.webp" alt="IZee students in a placement session" loading="lazy" />
        <div class="impact-card__body">
          <span class="impact-card__chip">Placement Assistance</span>
          <div class="impact-card__foot">
            <p class="impact-card__stat">100%</p>
            <div class="impact-card__more"><p class="impact-card__desc">Career guidance and placement support for every student.</p></div>
          </div>
        </div>
        <span class="impact-card__bar" aria-hidden="true"></span>
      </article>
    </div>
  </div>
</section>

<!-- ===================== TOP RECRUITERS ===================== -->
<section class="rec" id="recruiters" data-recruiters>
  <div class="site-container">
    <div class="rec__head">
      <h2 class="section-title">IZee's Game-Changing Placements of Batch 2024</h2>
      <p class="rec__lead">IZee's groundbreaking <strong>"80 Days, 40 Companies Placement Challenge"</strong> made waves in the industry, delivering on its promise to connect students with top-tier opportunities.</p>
    </div>
    <div class="rec__body">
      <div class="rec__logos">
        <p class="rec__label">Our Top Recruiters</p>
        <ul class="rec-grid">
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/TATA-Consultancy-Services-logo-01-1.png.webp" alt="TCS" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/Group.png.webp" alt="IBM" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/Vector.png.webp" alt="Google" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/Vector-1.png.webp" alt="J.P. Morgan" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/Group-1.png.webp" alt="Broadridge" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/Group-2.png.webp" alt="JP Morgan Chase" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/ICICI_Bank_Logo.svg-1.png.webp" alt="ICICI Bank" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/images-3-1.png.webp" alt="Raymond" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2025/04/HSBC-Logo.png.webp" alt="HSBC" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/HDFC-Bank-logo-1.png.webp" alt="HDFC Bank" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/Axis_Bank_logo.svg-1.png.webp" alt="Axis Bank" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/Infosys_logo.svg-1.png.webp" alt="Infosys" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/Zomato_logo-1.png.webp" alt="Zomato" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/Wells_Fargo_Logo_2020-1.png.webp" alt="Wells Fargo" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/Flipkart-Logo-2015-present-1.png.webp" alt="Flipkart" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/Wipro_Primary_Logo_Color_RGB.svg-1.png.webp" alt="Wipro" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/a679398e3b617cc4afadfb61fb50204a.png.webp" alt="Durofoam" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/3cb5c50875ac33944b7d7d98bb520ffa.png.webp" alt="Startek" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/image-31.png.webp" alt="IndiaMART" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/4a2f7b6a41547ff0439b5a7755ca7cbe.png.webp" alt="BlackBuck" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/3d63d1d61ab212f29463592ba89fce39-1.png.webp" alt="IDA" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/2f52beb2948938f30c151cab4eb2b29a.png.webp" alt="TSI" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/14271cafecc145ef76dc566e7ef0ffbf.png.webp" alt="Bajaj Allianz" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/5789190b44263317c82abc587a507d4b.png.webp" alt="Valtree" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/8907cd33b8c33ef6c89dcf0674e6fde7.png.webp" alt="Anand Rathi" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/a51b5579eb94d660025f6df7a62b7e06.png.webp" alt="Accenture" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/9b5d64d153df48e1db88cb947d694043.png.webp" alt="Edutantra" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/22ebfb5f368e2e5240664b1cf3b7feaf.png.webp" alt="Berger Paints" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/7801e19dd9e3dd21b80f03af696fd0e3-1.png.webp" alt="EY" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/Vector-2.png.webp" alt="Dell" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/d2039d71f4b2870f9eda427aa3a15083.png.webp" alt="The Coding Cult" loading="lazy" /></li>
          <li class="rec-card"><img class="img-fluid" src="https://izeeinstitutions.com/wp-content/uploads/2024/12/9861a1afa172972509e5151ebaccc307.png.webp" alt="Aurm" loading="lazy" /></li>
        </ul>
        <div class="rec-marquee" data-rec-marquee></div>
      </div>
      <div class="rec__media">
        <video
          class="rec-video"
          src="https://izeeinstitutions.com/wp-content/uploads/2025/05/FINAL-VIDEO.mp4"
          poster="assets/images/placements-video-poster.jpg"
          autoplay muted loop playsinline preload="metadata"
          disablepictureinpicture disableremoteplayback
          aria-hidden="true" tabindex="-1"
        ></video>
      </div>
    </div>
  </div>
</section>

<!-- Sticky enquire tab -->
<div class="enquire-tab">
  <a href="https://wa.me/917406996982" class="enquire-tab__wa" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
    <i class="bi bi-whatsapp"></i>
  </a>
  <a href="#request-info" class="enquire-tab__text">Enquire Now</a>
</div>

<?php get_footer(); ?>
