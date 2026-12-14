<?php
// Template Name: New Home

get_header();
?>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet" />

    <!-- Bootstrap 5 + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/swiper@11.1.14/swiper-bundle.min.css" rel="stylesheet" />
    <!-- Custom CSS -->
    <link href="<?php echo get_template_directory_uri(); ?>/izee-home-page/css/style.css" rel="stylesheet" />
  <!-- ===================== HERO ===================== -->
    <section class="hero" id="home">
      <div class="hero__wrap">
        <!-- Main card (video + content) -->
        <div class="hero__card">
          <!-- Video area: desktop/tablet = full background, mobile = square on top -->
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

          <!-- Content -->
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

        <!-- Red highlights card -->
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

    <section class="story-exp overflow-hidden" id="about">
      <div class="site-container">
        <!-- The IZee Story -->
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
                <!-- single image containing IBM + Innovation Centre for Education logos -->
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

          <!-- YouTube video: change data-video-id to your video's ID -->
          <div class="story__media">
            <div class="story-video" data-yt data-video-id="zqqODqnfStQ">
              <div class="story-video__player"></div>
              <img
                class="story-video__poster"
                src="https://izeeinstitutions.com/wp-content/uploads/2026/12/thumbnail-zqqODqnfStQ-1280x720-1.webp"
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

        <!-- The IZee Experience -->
        <div class="exp">
          <div class="exp__head">
            <h2 class="section-title">The IZee Experience</h2>
            <p class="exp__intro">
              Discover a blend of academic excellence with expert faculty, practical learning, community feeling &amp;
              empowerment, and growth-inducing opportunities—all here at IZee.
            </p>
          </div>

          <!-- Desktop = 4 column grid | Tablet/Mobile = Swiper slider -->
          <div class="exp-slider swiper">
            <div class="swiper-wrapper">
              <div class="swiper-slide">
                <article class="exp-card">
                  <img
                    class="exp-card__img"
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/12/exprience-img-1.webp"
                    alt=""
                    loading="lazy"
                  />
                  <div class="exp-card__overlay"></div>
                  <div class="exp-card__body">
                    <span class="exp-card__num">01</span>
                    <h3 class="exp-card__title">Top-Notch Faculty with Industry Expertise</h3>
                    <span class="exp-card__line"></span>
                    <p class="exp-card__text">
                      Learn from a group of experienced faculty who bring real-world industry knowledge to the table, to
                      combine theoreticality with practicality.
                    </p>
                  </div>
                </article>
              </div>

              <div class="swiper-slide">
                <article class="exp-card">
                  <img
                    class="exp-card__img"
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/12/exprience-img-2.webp"
                    alt=""
                    loading="lazy"
                  />
                  <div class="exp-card__overlay"></div>
                  <div class="exp-card__body">
                    <span class="exp-card__num">02</span>
                    <h3 class="exp-card__title">100% Placement Assistance with Leading Corporates</h3>
                    <span class="exp-card__line"></span>
                    <p class="exp-card__text">
                      Placement assistance is subject to academic performance, attendance, discipline, employability
                      readiness and recruiter-specific eligibility criteria.
                    </p>
                  </div>
                </article>
              </div>

              <div class="swiper-slide">
                <article class="exp-card">
                  <img
                    class="exp-card__img"
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/12/exprience-img-3.webp"
                    alt=""
                    loading="lazy"
                  />
                  <div class="exp-card__overlay"></div>
                  <div class="exp-card__body">
                    <span class="exp-card__num">03</span>
                    <h3 class="exp-card__title">Cutting-Edge Campus &amp; Real-World Learning</h3>
                    <span class="exp-card__line"></span>
                    <p class="exp-card__text">
                      IZee is a mix of over-the-top campus infrastructure, hands-on projects, and industry-driven
                      training. Isn’t the mix exciting?
                    </p>
                  </div>
                </article>
              </div>

              <div class="swiper-slide">
                <article class="exp-card">
                  <img
                    class="exp-card__img"
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/12/exprience-img-4.webp"
                    alt=""
                    loading="lazy"
                  />
                  <div class="exp-card__overlay"></div>
                  <div class="exp-card__body">
                    <span class="exp-card__num">04</span>
                    <h3 class="exp-card__title">Thriving Student Community &amp; Vibrant Campus Life</h3>
                    <span class="exp-card__line"></span>
                    <p class="exp-card__text">
                      Your journey at IZee isn’t alone. Spend it with a dynamic community, cultural events, networking
                      opportunities, and collaborative activities, and experience the dream campus life.
                    </p>
                  </div>
                </article>
              </div>
            </div>
            <div class="exp-pagination"></div>
          </div>
        </div>
      </div>
    </section>
    <section class="ranking" id="ranking">
      <div class="site-container">
        <!-- Banner: red box (badge image, transparent bg) + cream area (heading, Times of India logo, sketch bg) -->
        <div class="rank-banner">
          <div class="rank-banner__badge">
            <!-- transparent PNG/WebP: laurel + "Ranked amongst top 100 / 2025" -->
            <img
              src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Top-100-Seal-1.webp"
              alt="Ranked amongst Top 100 B-Schools in India 2025"
              width="190"
              height="170"
            />
          </div>

          <div class="rank-banner__body">
            <!-- building sketch: absolute bg, add image manually -->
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
          <!-- Left: Ranking & Awards -->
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

          <!-- Right: Enquire form -->
          <div class="enq" id="request-info">
            <h2 class="enq__title">Enquire Now</h2>

            <!-- NoPaperForms (Meritto) widget -->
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

          <!-- IBM logo box (add image manually) -->
          <div class="edge__logo">
            <img
              src="https://izeeinstitutions.com/wp-content/uploads/2026/12/IBM-ICE.webp"
              alt="IBM Innovation Centre for Education"
              width="372"
              height="86"
            />
          </div>
        </div>

        <!-- Bento gallery: 1 big + 1 wide + 3 small (add images manually) -->
        <div class="edge-gallery">
          <figure class="edge-item edge-item--big">
            <img
              src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Feature-1.webp"
              alt="IZee students and faculty group photo"
              loading="lazy"
            />
            <figcaption class="edge-item__caption">
<!--               <span class="edge-item__tag">Life at IZee</span> -->
              <h3 class="edge-item__title">Where Extra Efforts Meet Extraordinary Futures</h3>
            </figcaption>
          </figure>

          <figure class="edge-item edge-item--wide">
            <img
              src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Photo-_-Wide.webp"
              alt="Guest felicitation at IZee"
              loading="lazy"
            />
          </figure>

          <figure class="edge-item edge-item--sm">
            <img
              src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Photo-_-1-1.webp"
              alt="Industry guest at IZee"
              loading="lazy"
            />
          </figure>
          <figure class="edge-item edge-item--sm">
            <img
              src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Photo-_-2.webp"
              alt="IZee faculty members"
              loading="lazy"
            />
          </figure>
          <figure class="edge-item edge-item--sm">
            <img
              src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Photo-_-3-1.webp"
              alt="Bouquet felicitation at IZee"
              loading="lazy"
            />
          </figure>
        </div>
      </div>
    </section>

    <!-- ===================== PLACEMENT HIREATHON (marquee) ===================== -->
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

      <!-- Infinite marquee: pauses on hover, draggable. data-speed = pixels per second -->
      <div
        class="hire__marquee"
        data-marquee
        data-speed="50"
        role="region"
        aria-label="Students placed through the Hireathon"
      >
        <div class="hire__viewport">
          <div class="hire__track">
            <div class="hire-set">
              <article class="hire-card">
                <div class="hire-card__photo">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Frame-56-2-1.webp"
                    alt="Anjana Manoj"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
                <div class="hire-card__info">
                  <h3 class="hire-card__name">Anjana Manoj</h3>
                  <p class="hire-card__role">CSR Accounts Operations</p>
                  <img
                    class="hire-card__logo"
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/image-12-1.webp"
                    alt="Company"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
              </article>

              <article class="hire-card">
                <div class="hire-card__photo">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-Area-3-1.webp"
                    alt="Nikhith Pankaj"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
                <div class="hire-card__info">
                  <h3 class="hire-card__name">Nikhith Pankaj</h3>
                  <p class="hire-card__role">MBA 2024–26</p>
                  <img
                    class="hire-card__logo"
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Company-1-2.webp"
                    alt="Company"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
              </article>

              <article class="hire-card">
                <div class="hire-card__photo">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Frame-56-3-1.webp"
                    alt="Moulya S"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
                <div class="hire-card__info">
                  <h3 class="hire-card__name">Moulya S</h3>
                  <p class="hire-card__role">HR Talent Acquisition Executive</p>
                  <img
                    class="hire-card__logo"
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/image-13-1.webp"
                    alt="Company"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
              </article>

              <article class="hire-card">
                <div class="hire-card__photo">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-Area-4-1.webp"
                    alt="Sandhiya"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
                <div class="hire-card__info">
                  <h3 class="hire-card__name">Sandhiya</h3>
                  <p class="hire-card__role">IZee Business School</p>
                  <img
                    class="hire-card__logo"
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Company-3-1.webp"
                    alt="Company"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
              </article>

              <article class="hire-card">
                <div class="hire-card__photo">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Frame-56-4-1.webp"
                    alt="Jeet Patowary"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
                <div class="hire-card__info">
                  <h3 class="hire-card__name">Jeet Patowary</h3>
                  <p class="hire-card__role">Analyst Operations Title Search</p>
                  <img
                    class="hire-card__logo"
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/image-17-1.webp"
                    alt="Company"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
              </article>

              <article class="hire-card">
                <div class="hire-card__photo">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-Area-5-1.webp"
                    alt="Gracy Rajan"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
                <div class="hire-card__info">
                  <h3 class="hire-card__name">Gracy Rajan</h3>
                  <p class="hire-card__role">Batch 2024–26</p>
                  <img
                    class="hire-card__logo"
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Company-4-1.webp"
                    alt="Company"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
              </article>

              <article class="hire-card">
                <div class="hire-card__photo">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Frame-56-5-1.webp"
                    alt="Meghana Suresh"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
                <div class="hire-card__info">
                  <h3 class="hire-card__name">Meghana Suresh</h3>
                  <p class="hire-card__role">HR Executive</p>
                  <img
                    class="hire-card__logo"
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/image-14-2.webp"
                    alt="Company"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
              </article>

              <article class="hire-card">
                <div class="hire-card__photo">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-Area-6-1.webp"
                    alt="T Rudran"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
                <div class="hire-card__info">
                  <h3 class="hire-card__name">T Rudran</h3>
                  <p class="hire-card__role">IZee Business School</p>
                  <img
                    class="hire-card__logo"
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Company-5-1.webp"
                    alt="Company"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
              </article>

              <article class="hire-card">
                <div class="hire-card__photo">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Frame-56-6-1.webp"
                    alt="Arthana A"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
                <div class="hire-card__info">
                  <h3 class="hire-card__name">Arthana A</h3>
                  <p class="hire-card__role">Business Operation Executive</p>
                  <img
                    class="hire-card__logo"
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/image-15-1.webp"
                    alt="Company"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
              </article>

              <article class="hire-card">
                <div class="hire-card__photo">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-Area-7-1.webp"
                    alt="Ruchitha N"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
                <div class="hire-card__info">
                  <h3 class="hire-card__name">Ruchitha N</h3>
                  <p class="hire-card__role">IZee Business School</p>
                  <img
                    class="hire-card__logo"
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Company-6-1.webp"
                    alt="Company"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
              </article>

              <article class="hire-card">
                <div class="hire-card__photo">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Frame-56-7-1.webp"
                    alt="Masudul Kowser"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
                <div class="hire-card__info">
                  <h3 class="hire-card__name">Masudul Kowser</h3>
                  <p class="hire-card__role">Customer Service Associate</p>
                  <img
                    class="hire-card__logo"
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/image-20-1-1.webp"
                    alt="Company"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
              </article>

              <article class="hire-card">
                <div class="hire-card__photo">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-Area-10-1.webp"
                    alt="Nikita Sahu"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
                <div class="hire-card__info">
                  <h3 class="hire-card__name">Nikita Sahu</h3>
                  <p class="hire-card__role">IZee Business School</p>
                  <img
                    class="hire-card__logo"
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Company-4-1.webp"
                    alt="Company"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
              </article>

              <article class="hire-card">
                <div class="hire-card__photo">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Frame-56-8-1.webp"
                    alt="Abhinandana"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
                <div class="hire-card__info">
                  <h3 class="hire-card__name">Abhinandana</h3>
                  <p class="hire-card__role">Management Trainee – HR</p>
                  <img
                    class="hire-card__logo"
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/image-18-1-1.webp"
                    alt="Company"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
              </article>

              <article class="hire-card">
                <div class="hire-card__photo">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-Area-8-1.webp"
                    alt="Chella Kumaran"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
                <div class="hire-card__info">
                  <h3 class="hire-card__name">Chella Kumaran</h3>
                  <p class="hire-card__role">IZee Business School</p>
                  <img
                    class="hire-card__logo"
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Company-3-1.webp"
                    alt="Company"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
              </article>

              <article class="hire-card">
                <div class="hire-card__photo">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Frame-56-9-1.webp"
                    alt="Aswathi K"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
                <div class="hire-card__info">
                  <h3 class="hire-card__name">Aswathi K</h3>
                  <p class="hire-card__role">Audit Assistant</p>
                  <img
                    class="hire-card__logo"
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/image-19-1.webp"
                    alt="Company"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
              </article>

              <article class="hire-card">
                <div class="hire-card__photo">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-Area-9-1.webp"
                    alt="Alekhya"
                    loading="lazy"
                    draggable="false"
                  />
                </div>
                <div class="hire-card__info">
                  <h3 class="hire-card__name">Alekhya</h3>
                  <p class="hire-card__role">IZee Business School</p>
                  <img
                    class="hire-card__logo"
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Company-8-1.webp"
                    alt="Company"
                    loading="lazy"
                    draggable="false"
                  />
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
          <h2 class="section-title">IZee’s Milestone Journey</h2>
          <p class="journey__lead">
            Founded by an IIM alumnus, IZee Business School was built with a bold vision to revolutionize education and
            shape the future of talent development.
          </p>
        </div>

        <!-- Desktop: timeline (2026 active by default, hovered card becomes active)
             Tablet/Mobile: Swiper slider, autoplay + infinite loop, no dots / arrows -->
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

    <!-- ===================== ACCREDITATIONS & ASSOCIATIONS ===================== -->
    <section class="accr" id="accreditations">
      <div class="site-container">
        <div class="accr__head">
          <h2 class="section-title">National and International Accreditations and Associations</h2>
          <p class="accr__lead">
            We’ve been honored and recognized among the <strong>best B schools in Bangalore</strong> from various
            organizations. Our awards and accreditations are a testament to our glory and commitment to quality
            education.
          </p>
        </div>

        <div class="accr__grid">
          <article class="accr-card">
            <div class="accr-card__logo">
              <img
                src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Logo.webp"
                alt="Government of Karnataka emblem"
                loading="lazy"
              />
            </div>
            <p class="accr-card__label">Recognized By Govt of Karnataka</p>
          </article>

          <article class="accr-card">
            <div class="accr-card__logo">
              <img
                src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Logo-1.webp"
                alt="AICTE logo"
                loading="lazy"
              />
            </div>
            <p class="accr-card__label">Approved By AICTE, New Delhi</p>
          </article>

          <article class="accr-card">
            <div class="accr-card__logo">
              <img
                src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Logo-2.webp"
                alt="Bangalore University logo"
                loading="lazy"
              />
            </div>
            <p class="accr-card__label">Affiliated To Bangalore University</p>
          </article>

          <article class="accr-card">
            <div class="accr-card__logo">
              <img
                src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Logo-3.webp"
                alt="Limkokwing University of Creative Technology logo"
                loading="lazy"
              />
            </div>
            <p class="accr-card__label">International University Partner, Malaysia</p>
          </article>

          <article class="accr-card">
            <div class="accr-card__logo">
              <img
                src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Logo-4.webp"
                alt="All India Management Association (AIMA) logo"
                loading="lazy"
              />
            </div>
            <p class="accr-card__label">Association with AIMA</p>
          </article>

          <article class="accr-card">
            <div class="accr-card__logo">
              <img
                src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Logo-5.webp"
                alt="IBM Innovation Centre for Education logo"
                loading="lazy"
              />
            </div>
            <p class="accr-card__label">Global Certification Partner</p>
          </article>

          <article class="accr-card">
            <div class="accr-card__logo">
              <img
                src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Logo-6.webp"
                alt="Hiring Coach logo"
                loading="lazy"
              />
            </div>
            <p class="accr-card__label">Placement &amp; Recruitment Partner</p>
          </article>

          <article class="accr-card">
            <div class="accr-card__logo">
              <img
                src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Logo-7.webp"
                alt="International aviation academy logo, Greece"
                loading="lazy"
              />
            </div>
            <p class="accr-card__label">International Aviation Partner, Greece - Europe</p>
          </article>
        </div>
      </div>
    </section>
    <!-- ===================== DEGREE PROGRAMS (tabs + sliders) ===================== -->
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
          <button
            type="button"
            class="deg-tab is-active"
            role="tab"
            id="tab-masters"
            aria-selected="true"
            aria-controls="pane-masters"
            data-target="pane-masters"
          >
            <span class="deg-tab__full">Master&rsquo;s Programs</span><span class="deg-tab__short">Master&rsquo;s</span>
          </button>
          <button
            type="button"
            class="deg-tab"
            role="tab"
            id="tab-bachelors"
            aria-selected="false"
            aria-controls="pane-bachelors"
            data-target="pane-bachelors"
          >
            <span class="deg-tab__full">Bachelor&rsquo;s Programs</span
            ><span class="deg-tab__short">Bachelor&rsquo;s</span>
          </button>
          <button
            type="button"
            class="deg-tab"
            role="tab"
            id="tab-law"
            aria-selected="false"
            aria-controls="pane-law"
            data-target="pane-law"
          >
            <span class="deg-tab__full">Law Programs</span><span class="deg-tab__short">Law</span>
          </button>
        </div>

        <div class="deg-pane" id="pane-masters" role="tabpanel" aria-labelledby="tab-masters">
          <div class="deg-slider swiper">
            <div class="swiper-wrapper">
              <div class="swiper-slide">
                <article class="deg-card">
                  <div class="deg-card__media">
                    <img
                      src="https://izeeinstitutions.com/wp-content/uploads/2026/12/master-card-img-1.webp"
                      alt="Hybrid MBA students at IZee"
                      loading="lazy"
                    />
                  </div>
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
                      <a href="https://izeeinstitutions.com/hybrid-mba/" class="deg-link"
                        >Know More <i class="bi bi-arrow-right"></i
                      ></a>
                    </div>
                  </div>
                </article>
              </div>

              <div class="swiper-slide">
                <article class="deg-card">
                  <div class="deg-card__media">
                    <img
                      src="https://izeeinstitutions.com/wp-content/uploads/2026/12/master-card-img-2.webp"
                      alt="MBA + PGPM - IBM Integrated students at IZee"
                      loading="lazy"
                    />
                  </div>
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
                      <a href="https://izeeinstitutions.com/global-mba-in-business-analytics/" class="deg-btn"
                        >Apply Now</a
                      >
                      <a href="https://izeeinstitutions.com/global-mba-in-business-analytics/" class="deg-link"
                        >Know More <i class="bi bi-arrow-right"></i
                      ></a>
                    </div>
                  </div>
                </article>
              </div>

              <div class="swiper-slide">
                <article class="deg-card">
                  <div class="deg-card__media">
                    <img
                      src="https://izeeinstitutions.com/wp-content/uploads/2026/12/master-card-img-3.webp"
                      alt="MBA + PGPM - AI First Entrepreneurship &amp; Innovation students at IZee"
                      loading="lazy"
                    />
                  </div>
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
                      <a href="https://izeeinstitutions.com/ai-first-mba-with-industry-immersion/" class="deg-btn"
                        >Apply Now</a
                      >
                      <a href="https://izeeinstitutions.com/ai-first-mba-with-industry-immersion/" class="deg-link"
                        >Know More <i class="bi bi-arrow-right"></i
                      ></a>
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
                  <div class="deg-card__media">
                    <img
                      src="https://izeeinstitutions.com/wp-content/uploads/2026/12/bachlor-card-img-1.webp"
                      alt="BBA students at IZee"
                      loading="lazy"
                    />
                  </div>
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
                      <a href="https://izeeinstitutions.com/bba/" class="deg-link"
                        >Know More <i class="bi bi-arrow-right"></i
                      ></a>
                    </div>
                  </div>
                </article>
              </div>

              <div class="swiper-slide">
                <article class="deg-card">
                  <div class="deg-card__media">
                    <img
                      src="https://izeeinstitutions.com/wp-content/uploads/2026/12/bachlor-card-img-2.webp"
                      alt="BBA In Aviation students at IZee"
                      loading="lazy"
                    />
                  </div>
                  <div class="deg-card__body">
                    <h3 class="deg-card__title">BBA Aviation</h3>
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
                      <a href="https://izeeinstitutions.com/bba-ibm/" class="deg-link"
                        >Know More <i class="bi bi-arrow-right"></i
                      ></a>
                    </div>
                  </div>
                </article>
              </div>

              <div class="swiper-slide">
                <article class="deg-card">
                  <div class="deg-card__media">
                    <img
                      src="https://izeeinstitutions.com/wp-content/uploads/2026/12/bachlor-card-img-3.webp"
                      alt="BCA students at IZee"
                      loading="lazy"
                    />
                  </div>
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
                      <a href="https://izeeinstitutions.com/bca/" class="deg-link"
                        >Know More <i class="bi bi-arrow-right"></i
                      ></a>
                    </div>
                  </div>
                </article>
              </div>

              <div class="swiper-slide">
                <article class="deg-card">
                  <div class="deg-card__media">
                    <img
                      src="https://izeeinstitutions.com/wp-content/uploads/2026/12/bachlor-card-img-4.webp"
                      alt="B. Com. students at IZee"
                      loading="lazy"
                    />
                  </div>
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
                      <a href="https://izeeinstitutions.com/b-com/" class="deg-link"
                        >Know More <i class="bi bi-arrow-right"></i
                      ></a>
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
                  <div class="deg-card__media">
                    <img
                      src="https://izeeinstitutions.com/wp-content/uploads/2026/12/law-card-img-1.webp"
                      alt="BBA LLB students at IZee"
                      loading="lazy"
                    />
                  </div>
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
                  <div class="deg-card__media">
                    <img
                      src="https://izeeinstitutions.com/wp-content/uploads/2026/12/law-card-img-2.webp"
                      alt="BA LLB students at IZee"
                      loading="lazy"
                    />
                  </div>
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
                  <div class="deg-card__media">
                    <img
                      src="https://izeeinstitutions.com/wp-content/uploads/2026/12/law-card-img-3.webp"
                      alt="LLB students at IZee"
                      loading="lazy"
                    />
                  </div>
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
    <!-- ===================== EXPLORE IZEE: COLLEGE OF ENGINEERING (CTA banner) ===================== -->
    <section class="cta-eng-wrap" id="engineering">
      <div class="site-container">
        <div class="cta-eng">
          <div class="cta-eng__content">
            <h2 class="cta-eng__title">
              <em>Explore IZee</em>
              <strong>College of Engineering</strong>
            </h2>
            <p class="cta-eng__text">
              IZee’s excellence of 17+ years is now also offered across engineering programs. Discover the future of
              engineering education.
            </p>
            <div class="cta-eng__actions">
              <a href="https://apply.izeeinstitutions.com/" target="_blank" class="cta-btn cta-btn--primary">
                Apply Now <i class="bi bi-arrow-right cta-btn__arrow"></i>
              </a>
              <a href="https://izeeedu.com/" target="_blank"  class="cta-btn cta-btn--outline">Explore the Campus</a>
            </div>
          </div>

          <!-- 2 separate images: grid-lines background + students cut-out (add manually) -->
          <div class="cta-eng__visual" aria-hidden="false">
            <img
              class="cta-eng__grid"
              src="https://izeeinstitutions.com/wp-content/uploads/2026/12/bg-with-grid-img.webp"
              alt=""
              aria-hidden="true"
              loading="eager"
            />
			  
            <img
              class="cta-eng__students"
              src="https://izeeinstitutions.com/wp-content/uploads/2026/11/8a1cd71a-6a27-4a1c-b9d8-ecf8d06f1bd2-1.webp"	 
              alt="IZee engineering graduates in convocation gowns"
              loading="lazy"
            />
          </div>
        </div>
      </div>
    </section>
    <!-- ===================== IZEE IMPACT ===================== -->
    <section class="impact" id="impact">
      <div class="site-container">
        <div class="impact__head">
          <h2 class="section-title">IZee Impact</h2>
          <p class="impact__lead">
            IZee’s impact has been outstanding. Its success statistics speak for itself on what it achieves for its
            students.
          </p>
        </div>

        <!-- order here = mobile order. Desktop places them with grid-area in the CSS -->
        <div class="impact-grid">
          <article class="impact-card impact-card--record">
            <picture>
              <source
                media="(max-width: 767px)"
                srcset="https://izeeinstitutions.com/wp-content/uploads/2026/12/Placement-Record.webp"
              />
              <img
                src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Stat-_-Placement-Record-1.webp"
                alt="IZee student with the highest placement record"
                loading="lazy"
              />
            </picture>
            <div class="impact-card__body">
              <span class="impact-card__chip">Placement Record</span>
              <div class="impact-card__foot">
                <p class="impact-card__stat">95%</p>
                <div class="impact-card__more">
                  <p class="impact-card__desc">Of our students placed through campus recruitment.</p>
                </div>
              </div>
            </div>
            <span class="impact-card__bar" aria-hidden="true"></span>
          </article>

          <article class="impact-card impact-card--highest">
            <picture>
              <source
                media="(max-width: 767px)"
                srcset="https://izeeinstitutions.com/wp-content/uploads/2026/12/Highest-CTC.webp"
              />
              <img
                src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Stat-_-Highest-CTC-1.webp"
                alt="IZee students celebrating the highest CTC"
                loading="lazy"
              />
            </picture>
            <div class="impact-card__body">
              <span class="impact-card__chip">Highest CTC</span>
              <div class="impact-card__foot">
                <p class="impact-card__stat">18.7 LPA</p>
                <div class="impact-card__more">
                  <p class="impact-card__desc">Highest package offered through our placement drive.</p>
                </div>
              </div>
            </div>
            <span class="impact-card__bar" aria-hidden="true"></span>
          </article>

          <article class="impact-card impact-card--average">
            <picture>
              <source
                media="(max-width: 767px)"
                srcset="https://izeeinstitutions.com/wp-content/uploads/2026/12/Average-CTC.webp"
              />
              <img
                src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Stat-_-Average-CTC-1.webp"
                alt="IZee placed students group photo"
                loading="lazy"
              />
            </picture>
            <div class="impact-card__body">
              <span class="impact-card__chip">Average CTC</span>
              <div class="impact-card__foot">
                <p class="impact-card__stat">5-7 LPA</p>
                <div class="impact-card__more">
                  <p class="impact-card__desc">Average package secured by our placed students.</p>
                </div>
              </div>
            </div>
            <span class="impact-card__bar" aria-hidden="true"></span>
          </article>

          <article class="impact-card impact-card--recruiters">
            <picture>
              <source
                media="(max-width: 767px)"
                srcset="https://izeeinstitutions.com/wp-content/uploads/2026/12/Recruiting-Companies.webp"
              />
              <img
                src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Stat-_-Recruiting-Companies-1.webp"
                alt="IZee students with recruiting companies"
                loading="lazy"
              />
            </picture>
            <div class="impact-card__body">
              <span class="impact-card__chip">Recruiting Companies</span>
              <div class="impact-card__foot">
                <p class="impact-card__stat">300+</p>
                <div class="impact-card__more">
                  <p class="impact-card__desc">Leading brands that hire from IZee every year.</p>
                </div>
              </div>
            </div>
            <span class="impact-card__bar" aria-hidden="true"></span>
          </article>

          <article class="impact-card impact-card--assistance">
            <picture>
              <source
                media="(max-width: 767px)"
                srcset="https://izeeinstitutions.com/wp-content/uploads/2026/12/Placement-Assistance.webp"
              />
              <img
                src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Stat-_-Placement-Assistance-1.webp"
                alt="IZee students in a placement session"
                loading="lazy"
              />
            </picture>
            <div class="impact-card__body">
              <span class="impact-card__chip">Placement Assistance</span>
              <div class="impact-card__foot">
                <p class="impact-card__stat">100%</p>
                <div class="impact-card__more">
                  <p class="impact-card__desc">Career guidance and placement support for every student.</p>
                </div>
              </div>
            </div>
            <span class="impact-card__bar" aria-hidden="true"></span>
          </article>
        </div>
      </div>
    </section>
    <!-- ===================== PLACEMENTS: TOP RECRUITERS ===================== -->
 	<section class="rec" id="recruiters" data-recruiters>
      <div class="site-container">
        <div class="rec__head">
          <h2 class="section-title">IZee’s Game-Changing Placements of Batch 2024</h2>
          <p class="rec__lead">
            IZee’s groundbreaking <strong>“80 Days, 40 Companies Placement Challenge”</strong> made waves in the
            industry, delivering on its promise to connect students with top-tier opportunities.
          </p>
        </div>

        <div class="rec__body">
          <div class="rec__logos">
            <p class="rec__label">Our Top Recruiters</p>

            <!-- Desktop / tablet: 4 column grid (32 logos). Mobile: js/recruiters.js builds 2 marquee rows from these -->
            <ul class="rec-grid">
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-1.webp"
                  alt="TCS - Tata Consultancy Services"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-2.webp"
                  alt="IBM"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-3.webp"
                  alt="Google"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-4.webp"
                  alt="J.P. Morgan"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-5.webp"
                  alt="Broadridge"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-6.webp"
                  alt="JP Morgan Chase & Co."
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-7.webp"
                  alt="ICICI Bank"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-8.webp"
                  alt="Raymond"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-28.webp"
                  alt="HSBC"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-9.webp"
                  alt="HDFC Bank"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-10.webp"
                  alt="Axis Bank"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-11.webp"
                  alt="Infosys"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-12.webp"
                  alt="Zomato"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-13.webp"
                  alt="Wells Fargo"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-14.webp"
                  alt="Flipkart"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-15.webp"
                  alt="Wipro"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-26.webp"
                  alt="Durofoam"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-16.webp"
                  alt="Startek"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-17.webp"
                  alt="IndiaMART"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-27.webp"
                  alt="BlackBuck"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-18.webp"
                  alt="International Development Association"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-19.webp"
                  alt="TSI"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-30.webp"
                  alt="Bajaj Allianz"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-20.webp"
                  alt="Valtree"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-21.webp"
                  alt="Anand Rathi"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-31.webp"
                  alt="Accenture"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-22.webp"
                  alt="Edutantra"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-29.webp"
                  alt="Berger Paints"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-32.webp"
                  alt="EY"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-23.webp"
                  alt="Dell"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-24.webp"
                  alt="The Coding Cult"
                  loading="lazy"
                />
              </li>
              <li class="rec-card">
                <img
                  class="img-fluid"
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/recruiters-logo-25.webp"
                  alt="Aurm"
                  loading="lazy"
                />
              </li>
            </ul>

            <!-- Mobile only: filled by js/recruiters.js -->
            <div class="rec-marquee" data-rec-marquee></div>
          </div>

          <!-- Phone frame + red boxes are inside the video itself -->
          <div class="rec__media">
            <div class="rec__player">
              <video
                class="rec-video"
                src="https://izeeinstitutions.com/wp-content/uploads/2026/12/bg-video-with-frame.mp4"
                muted
                loop
                playsinline
                preload="metadata"
                disablepictureinpicture
                disableremoteplayback
                aria-hidden="true"
                tabindex="-1"
              ></video>
              <button class="rec__play-btn" aria-label="Play video">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Play.webp"
                  alt=""
                  draggable="false"
                />
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== PLACEMENT SUCCESS STORIES ===================== -->
    <section class="ps-section" id="placement-stories">
      <div class="container">
        <div class="d-flex flex-column gap-30 gap-md-48">
          <div class="ps-head">
            <h2 class="ps-title" data-ps="head">Placement Success Stories</h2>
            <p class="ps-intro" data-ps="head" style="--d: 0.12s">
              Enough of us talking about us repetitively. Hear from the students who have experienced the IZee aura, and
              listen to what they have to say.
            </p>
          </div>

          <div class="d-flex flex-column gap-3">
            <div class="ps-track" data-ps="cards" id="psTrack">
              <article class="ps-card" style="--i: 0">
                <div class="ps-card__img">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Photo-11.webp"
                    alt="Kavya Kondamidi"
                    width="400"
                    height="500"
                    loading="lazy"
                    decoding="async"
                  />
                </div>
                <div class="ps-card__body">
                  <h3 class="ps-card__name">Kavya Kondamidi</h3>
                  <p class="ps-card__role">Analyst Operations | Valtree</p>
                  <button type="button" class="ps-btn" data-video-id="mxWq_rTfhtc" data-video-name="Kavya Kondamidi">
                    <svg class="ps-btn__icon" viewBox="0 0 10 10" aria-hidden="true">
                      <path d="M1 0.5v9l8-4.5z" fill="currentColor" />
                    </svg>
                    Watch This Video
                  </button>
                </div>
              </article>

              <article class="ps-card" style="--i: 1">
                <div class="ps-card__img">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Photo-12.webp"
                    alt="Meghana M B"
                    width="400"
                    height="500"
                    loading="lazy"
                    decoding="async"
                  />
                </div>
                <div class="ps-card__body">
                  <h3 class="ps-card__name">Meghana M B</h3>
                  <p class="ps-card__role">Mathematics Teacher | K12</p>
                  <button type="button" class="ps-btn" data-video-id="U3DL6nTcUzk" data-video-name="Meghana M B">
                    <svg class="ps-btn__icon" viewBox="0 0 10 10" aria-hidden="true">
                      <path d="M1 0.5v9l8-4.5z" fill="currentColor" />
                    </svg>
                    Watch This Video
                  </button>
                </div>
              </article>

              <article class="ps-card" style="--i: 2">
                <div class="ps-card__img">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Photo-13.webp"
                    alt="Suhail Muntazeer"
                    width="400"
                    height="500"
                    loading="lazy"
                    decoding="async"
                  />
                </div>
                <div class="ps-card__body">
                  <h3 class="ps-card__name">Suhail Muntazeer</h3>
                  <p class="ps-card__role">A Business Development Associate | K12</p>
                  <button type="button" class="ps-btn" data-video-id="4T2W2EeSdtA" data-video-name="Suhail Muntazeer">
                    <svg class="ps-btn__icon" viewBox="0 0 10 10" aria-hidden="true">
                      <path d="M1 0.5v9l8-4.5z" fill="currentColor" />
                    </svg>
                    Watch This Video
                  </button>
                </div>
              </article>

              <article class="ps-card" style="--i: 3">
                <div class="ps-card__img">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Photo-14.webp"
                    alt="Manisha"
                    width="400"
                    height="500"
                    loading="lazy"
                    decoding="async"
                  />
                </div>
                <div class="ps-card__body">
                  <h3 class="ps-card__name">Manisha</h3>
                  <p class="ps-card__role">Business Development Associate | K12</p>
                  <button type="button" class="ps-btn" data-video-id="4I8VI1KrZ4U" data-video-name="Manisha">
                    <svg class="ps-btn__icon" viewBox="0 0 10 10" aria-hidden="true">
                      <path d="M1 0.5v9l8-4.5z" fill="currentColor" />
                    </svg>
                    Watch This Video
                  </button>
                </div>
              </article>

              <article class="ps-card" style="--i: 4">
                <div class="ps-card__img">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Photo-15.webp"
                    alt="Sanjana"
                    width="400"
                    height="500"
                    loading="lazy"
                    decoding="async"
                  />
                </div>
                <div class="ps-card__body">
                  <h3 class="ps-card__name">Sanjana</h3>
                  <p class="ps-card__role">Mathematics Teacher | K12</p>
                  <button type="button" class="ps-btn" data-video-id="CgrkfKuBInQ" data-video-name="Sanjana">
                    <svg class="ps-btn__icon" viewBox="0 0 10 10" aria-hidden="true">
                      <path d="M1 0.5v9l8-4.5z" fill="currentColor" />
                    </svg>
                    Watch This Video
                  </button>
                </div>
              </article>
            </div>
            <div class="ps-dots" id="psDots" aria-hidden="true"></div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== PS VIDEO MODAL ===================== -->
    <div class="ps-modal" id="psModal" role="dialog" aria-modal="true" aria-label="Placement story video">
      <div class="ps-modal__backdrop"></div>
      <div class="ps-modal__box">
        <button class="ps-modal__close" id="psModalClose" aria-label="Close video">
          <svg
            width="22"
            height="22"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2.5"
            stroke-linecap="round"
          >
            <path d="M18 6 6 18M6 6l12 12" />
          </svg>
        </button>
          >
            <path d="M18 6 6 18M6 6l12 12" />
          </svg>
        </button>
        <div class="ps-modal__frame-wrap">
          <iframe
            id="psModalFrame"
            class="ps-modal__iframe"
            src=""
            title="Placement story video"
            frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
            allowfullscreen
          ></iframe>
        </div>
      </div>
    </div>
    <!-- ===================== LEADERSHIP & CORPORATE MASTERCLASS ===================== -->
    <section class="lm-section" id="leadership-masterclass">
      <div class="container">
        <div class="d-flex flex-column gap-30 gap-md-48">
          <div class="lm-section__head">
            <h2 class="lm-section__title" data-anim="fade-up" style="--d: 0s">
              Leadership &amp; Corporate Masterclass
            </h2>
            <p class="lm-section__intro" data-anim="fade-up" style="--d: 0.12s">
              Our corporate expert sessions are wide-known. They carry invaluable insights important for students early
              and later in their career.
            </p>
          </div>
          <div class="lm-grid" data-anim="lm">
            <article class="lm-card lm-card--main" style="--i: 0">
              <div class="lm-slides">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Tile-_-Career-Compass-–-Corporate-Masterclass-1.webp"
                  alt="Career Compass corporate masterclass 1"
                  width="800"
                  height="800"
                  decoding="async"
                  class="is-active"
                />
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/1-2.webp"
                  alt="Career Compass corporate masterclass 2"
                  width="800"
                  height="800"
                  loading="lazy"
                  decoding="async"
                />
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/2-2.webp"
                  alt="Career Compass corporate masterclass 3"
                  width="800"
                  height="800"
                  loading="lazy"
                  decoding="async"
                />
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/3-2.webp"
                  alt="Career Compass corporate masterclass 4"
                  width="800"
                  height="800"
                  loading="lazy"
                  decoding="async"
                />
              </div>
              <div class="lm-info">
                <span class="lm-tag">Masterclass</span>
                <h3 class="lm-title">Career Compass &ndash; Corporate Masterclass</h3>
              </div>
            </article>

            <!-- Desktop: 2 x 2 grid | Mobile: swipe slider (4 cards, no loop) -->
            <div class="lm-small">
              <article class="lm-card" style="--i: 1">
                <div class="lm-slides">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Tile-_-Guest-Sessions.webp"
                    alt="Guest session at IZee 1"
                    width="500"
                    height="400"
                    loading="lazy"
                    decoding="async"
                    class="is-active"
                  />
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Slide.webp"
                    alt="Guest session at IZee 2"
                    width="500"
                    height="400"
                    loading="lazy"
                    decoding="async"
                  />
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Slide-1.webp"
                    alt="Guest session at IZee 3"
                    width="500"
                    height="400"
                    loading="lazy"
                    decoding="async"
                  />
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Slide2.webp"
                    alt="Guest session at IZee 4"
                    width="500"
                    height="400"
                    loading="lazy"
                    decoding="async"
                  />
                </div>
                <div class="lm-info">
                  <span class="lm-tag">Guest Session</span>
                  <h3 class="lm-title">Guest Sessions</h3>
                </div>
              </article>
              <article class="lm-card" style="--i: 2">
                <div class="lm-slides">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Tile-_-Sobha-Industrial-Visit.webp"
                    alt="Sobha industrial visit 1"
                    width="500"
                    height="400"
                    loading="lazy"
                    decoding="async"
                    class="is-active"
                  />
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Slide-2.webp"
                    alt="Sobha industrial visit 2"
                    width="500"
                    height="400"
                    loading="lazy"
                    decoding="async"
                  />
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/skide-6.webp"
                    alt="Sobha industrial visit 3"
                    width="500"
                    height="400"
                    loading="lazy"
                    decoding="async"
                  />
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/sld.webp"
                    alt="Sobha industrial visit 4"
                    width="500"
                    height="400"
                    loading="lazy"
                    decoding="async"
                  />
                </div>
                <div class="lm-info">
                  <span class="lm-tag">Industrial Visit</span>
                  <h3 class="lm-title">Sobha Industrial Visit</h3>
                </div>
              </article>
              <article class="lm-card" style="--i: 3">
                <div class="lm-slides">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Tile-_-CGI-Industrial-Visit-1.webp"
                    alt="CGI industrial visit 1"
                    width="500"
                    height="400"
                    loading="lazy"
                    decoding="async"
                    class="is-active"
                  />
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/2-3.webp"
                    alt="CGI industrial visit 2"
                    width="500"
                    height="400"
                    loading="lazy"
                    decoding="async"
                  />
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/3-3.webp"
                    alt="CGI industrial visit 3"
                    width="500"
                    height="400"
                    loading="lazy"
                    decoding="async"
                  />
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Masterclass-Slideshow-_-CGI-Industrial-Visit.webp"
                    alt="CGI industrial visit 4"
                    width="500"
                    height="400"
                    loading="lazy"
                    decoding="async"
                  />
                </div>
                <div class="lm-info">
                  <span class="lm-tag">Industrial Visit</span>
                  <h3 class="lm-title">CGI Industrial Visit</h3>
                </div>
              </article>
              <article class="lm-card" style="--i: 4">
                <div class="lm-slides">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Tile-_-Certification-Program-2.webp"
                    alt="Certification program at IZee 1"
                    width="500"
                    height="400"
                    loading="lazy"
                    decoding="async"
                    class="is-active"
                  />
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/12.webp"
                    alt="Certification program at IZee 2"
                    width="500"
                    height="400"
                    loading="lazy"
                    decoding="async"
                  />
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/23.webp"
                    alt="Certification program at IZee 3"
                    width="500"
                    height="400"
                    loading="lazy"
                    decoding="async"
                  />
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/3-4.webp"
                    alt="Certification program at IZee 4"
                    width="500"
                    height="400"
                    loading="lazy"
                    decoding="async"
                  />
                </div>
                <div class="lm-info">
                  <span class="lm-tag">Certification</span>
                  <h3 class="lm-title">Certification Program</h3>
                </div>
              </article>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- ===================== VALUE-ADDED PROGRAMS ===================== -->
    <section class="value-programs" id="value-programs">
      <div class="container">
        <div class="d-flex flex-column gap-30 gap-md-48">
          <div class="value-programs__head d-flex flex-column flex-md-row">
            <h2 class="value-programs__title text-white" data-anim="fade-up" style="--d: 0s">
              Our Value-Added Programs Set Us Apart
            </h2>
            <p class="value-programs__intro" data-anim="fade-up" style="--d: 0.12s">
              Providing Students with Tailored Learning Experiences, Practical Skills, and Industry Insights that Equip
              Them for Success in Today's Competitive Job Market.
            </p>
          </div>
          <div class="vp-wrap">
            <div class="vp-grid" data-anim="vp">
              <article class="vp-card" style="--i: 0; --col: 1; --row: 1">
                <span class="vp-card__icon" aria-hidden="true">
                  <svg xmlns="http://www.w3.org/2000/svg" width="22" height="26" viewBox="0 0 22 26" fill="none">
                    <path
                      d="M18.9333 9.53171C18.9341 7.95185 18.597 6.39739 17.9532 5.01266C17.3095 3.62796 16.3799 2.45794 15.251 1.61127C14.1221 0.764601 12.8304 0.268755 11.4959 0.169783C10.1614 0.0708109 8.82741 0.371925 7.61777 1.04515C6.40811 1.71839 5.36208 2.7419 4.57683 4.02062C3.79157 5.29934 3.29256 6.79182 3.12615 8.35941C2.95973 9.92695 3.13131 11.5188 3.62494 12.9871C4.11857 14.4553 4.91825 15.7524 5.9497 16.7577V24.8723C5.94961 25.0176 5.98099 25.1606 6.04084 25.2875C6.10069 25.4146 6.18704 25.5213 6.29167 25.5977C6.3963 25.6742 6.51574 25.7178 6.63863 25.7243C6.76153 25.7308 6.8838 25.7001 6.9938 25.635L10.9989 23.2743L15.0049 25.6404C15.1053 25.6971 15.2154 25.726 15.3267 25.7245C15.518 25.7245 15.7015 25.6347 15.8368 25.4749C15.9721 25.3151 16.0481 25.0983 16.0481 24.8723V16.7577C16.9505 15.8795 17.6773 14.7762 18.1761 13.5268C18.675 12.2774 18.9336 10.9131 18.9333 9.53171ZM4.50708 9.53171C4.50708 8.01467 4.88781 6.53169 5.60114 5.27035C6.31447 4.00897 7.32834 3.02585 8.51457 2.44531C9.70081 1.86476 11.0061 1.71286 12.2654 2.00882C13.5247 2.30478 14.6814 3.0353 15.5893 4.10801C16.4972 5.18072 17.1155 6.54742 17.3659 8.0353C17.6164 9.52323 17.4879 11.0655 16.9965 12.467C16.5052 13.8686 15.6731 15.0665 14.6055 15.9093C13.538 16.7521 12.2828 17.202 10.9989 17.202C9.27772 17.1997 7.62761 16.3909 6.41059 14.9529C5.19356 13.515 4.50899 11.5653 4.50708 9.53171ZM5.9497 9.53171C5.9497 8.35178 6.24583 7.19836 6.80063 6.21731C7.35546 5.23626 8.14404 4.4716 9.06663 4.02007C9.98926 3.56853 11.0045 3.45039 11.9839 3.68058C12.9634 3.91077 13.8631 4.47893 14.5692 5.31328C15.2753 6.14762 15.7562 7.21059 15.951 8.36785C16.1459 9.5251 16.0459 10.7246 15.6637 11.8147C15.2816 12.9048 14.6344 13.8365 13.8041 14.4921C12.9737 15.1476 11.9975 15.4975 10.9989 15.4975C9.6602 15.4958 8.37673 14.8667 7.43015 13.7483C6.48356 12.6298 5.95113 11.1134 5.9497 9.53171Z"
                      fill="white"
                    />
                  </svg>
                </span>
                <h3 class="vp-card__title">IBM Global Certifications</h3>
              </article>
              <article class="vp-card" style="--i: 1; --col: 2; --row: 2">
                <span class="vp-card__icon" aria-hidden="true">
                  <svg xmlns="http://www.w3.org/2000/svg" width="22" height="26" viewBox="0 0 22 26" fill="none">
                    <g clip-path="url(#clip0_2327_1912)">
                      <path
                        d="M10.0335 5.96357C10.0335 7.11316 9.74981 8.23687 9.21842 9.19269C8.68703 10.1485 7.93174 10.8935 7.04807 11.3334C6.16439 11.7733 5.19202 11.8884 4.25392 11.6641C3.31582 11.4399 2.45412 10.8863 1.77778 10.0734C1.10144 9.26059 0.640855 8.22498 0.454254 7.09751C0.267653 5.97005 0.363424 4.80137 0.729453 3.73935C1.09548 2.67731 1.71533 1.76956 2.51062 1.13091C3.30591 0.492249 4.2409 0.15137 5.1974 0.15137C6.48 0.15137 7.71008 0.763727 8.61699 1.85373C9.52393 2.94373 10.0335 4.42207 10.0335 5.96357ZM16.8039 11.7758C17.7604 11.7758 18.6954 11.4349 19.4907 10.7963C20.286 10.1576 20.9059 9.24989 21.2719 8.18781C21.6379 7.12577 21.7337 5.95714 21.5471 4.82968C21.3605 3.70222 20.8999 2.66658 20.2236 1.85373C19.5472 1.04087 18.6855 0.487318 17.7474 0.26305C16.8093 0.0387842 15.837 0.153885 14.9533 0.593798C14.0696 1.03371 13.3143 1.77868 12.7829 2.73449C12.2515 3.69031 11.9679 4.81403 11.9679 5.96357C11.9679 7.50507 12.4774 8.98345 13.3843 10.0734C14.2913 11.1634 15.5213 11.7758 16.8039 11.7758ZM5.1974 14.1007C4.2409 14.1007 3.30591 14.4416 2.51062 15.0802C1.71533 15.7189 1.09548 16.6266 0.729453 17.6887C0.363424 18.7507 0.267653 19.9193 0.454254 21.0468C0.640855 22.1743 1.10144 23.2099 1.77778 24.0228C2.45412 24.8356 3.31582 25.3892 4.25392 25.6134C5.19202 25.8377 6.16439 25.7226 7.04807 25.2827C7.93174 24.8428 8.68703 24.0978 9.21842 23.142C9.74981 22.1862 10.0335 21.0625 10.0335 19.9129C10.0335 18.3714 9.52393 16.893 8.61699 15.803C7.71008 14.713 6.48 14.1007 5.1974 14.1007ZM20.6728 18.7505H17.7712V15.2631C17.7712 14.9548 17.6693 14.6592 17.4879 14.4411C17.3065 14.2232 17.0605 14.1007 16.8039 14.1007C16.5474 14.1007 16.3014 14.2232 16.12 14.4411C15.9386 14.6592 15.8367 14.9548 15.8367 15.2631V18.7505H12.9351C12.6786 18.7505 12.4325 18.873 12.2512 19.0909C12.0698 19.3089 11.9679 19.6046 11.9679 19.9129C11.9679 20.2212 12.0698 20.5169 12.2512 20.7349C12.4325 20.9529 12.6786 21.0754 12.9351 21.0754H15.8367V24.5627C15.8367 24.871 15.9386 25.1667 16.12 25.3847C16.3014 25.6027 16.5474 25.7251 16.8039 25.7251C17.0605 25.7251 17.3065 25.6027 17.4879 25.3847C17.6693 25.1667 17.7712 24.871 17.7712 24.5627V21.0754H20.6728C20.9293 21.0754 21.1753 20.9529 21.3567 20.7349C21.5381 20.5169 21.64 20.2212 21.64 19.9129C21.64 19.6046 21.5381 19.3089 21.3567 19.0909C21.1753 18.873 20.9293 18.7505 20.6728 18.7505Z"
                        fill="white"
                      />
                    </g>
                    <defs>
                      <clipPath id="clip0_2327_1912">
                        <rect width="22" height="26" fill="white" />
                      </clipPath>
                    </defs>
                  </svg>
                </span>
                <h3 class="vp-card__title">Design Thinking &amp; Innovation</h3>
              </article>
              <article class="vp-card" style="--i: 2; --col: 3; --row: 1">
                <span class="vp-card__icon" aria-hidden="true">
                  <svg xmlns="http://www.w3.org/2000/svg" width="22" height="26" viewBox="0 0 22 26" fill="none">
                    <path
                      d="M17.2709 21.4572C17.3639 21.5897 17.4235 21.7513 17.4424 21.923C17.4614 22.0947 17.439 22.2693 17.3779 22.4263C17.3169 22.5833 17.2196 22.716 17.0977 22.809C16.9757 22.9021 16.8341 22.9513 16.6896 22.9512H0.758447C0.613972 22.9511 0.472512 22.9017 0.350703 22.8086C0.228893 22.7155 0.131798 22.5827 0.0708386 22.4258C0.00987899 22.2689 -0.012411 22.0943 0.00659018 21.9227C0.0255913 21.7511 0.0850932 21.5896 0.178098 21.4572C1.59483 19.4372 3.35675 18.0023 5.31495 17.2343C4.12571 16.3469 3.21005 15.0196 2.70654 13.4532C2.20301 11.8868 2.139 10.1665 2.5242 8.55268C2.90939 6.93882 3.72282 5.51918 4.84144 4.50852C5.96005 3.49786 7.32298 2.95117 8.72402 2.95117C10.125 2.95117 11.488 3.49786 12.6066 4.50852C13.7252 5.51918 14.5386 6.93882 14.9238 8.55268C15.309 10.1665 15.245 11.8868 14.7415 13.4532C14.238 15.0196 13.3223 16.3469 12.1331 17.2343C14.0913 18.0023 15.8532 19.4372 17.2709 21.4572ZM17.1504 5.38585C17.0588 5.43267 16.9757 5.50068 16.906 5.58598C16.8363 5.67127 16.7812 5.7722 16.7441 5.88297C16.7069 5.99375 16.6883 6.11222 16.6894 6.23162C16.6905 6.35098 16.7111 6.46895 16.7503 6.57875C17.2108 7.87608 17.4482 9.27142 17.4482 10.6812C17.4482 12.091 17.2108 13.4864 16.7503 14.7837C16.6712 15.0055 16.6688 15.2558 16.7438 15.4796C16.8188 15.7034 16.9649 15.8824 17.15 15.9772C17.3351 16.0719 17.544 16.0747 17.7308 15.9849C17.9176 15.8951 18.0671 15.7201 18.1461 15.4983C18.6868 13.9749 18.9654 12.3366 18.9654 10.6812C18.9654 9.02588 18.6868 7.38752 18.1461 5.86415C18.067 5.64255 17.9177 5.46767 17.731 5.37797C17.5442 5.28828 17.3354 5.29111 17.1504 5.38585ZM20.9294 4.41561C20.8921 4.30249 20.8363 4.19947 20.7653 4.11264C20.6942 4.02582 20.6093 3.95697 20.5156 3.91016C20.422 3.86335 20.3214 3.83953 20.2199 3.84012C20.1184 3.84071 20.0181 3.8657 19.9248 3.9136C19.8315 3.9615 19.7471 4.03134 19.6768 4.11899C19.6065 4.20663 19.5515 4.3103 19.5152 4.42385C19.4789 4.5374 19.462 4.65853 19.4654 4.78006C19.4689 4.90159 19.4927 5.02104 19.5354 5.13136C20.1605 6.88578 20.4827 8.77365 20.4827 10.6812C20.4827 12.5888 20.1605 14.4767 19.5354 16.2311C19.4927 16.3414 19.4689 16.4609 19.4654 16.5824C19.462 16.7039 19.4789 16.825 19.5152 16.9386C19.5515 17.0522 19.6065 17.1558 19.6768 17.2435C19.7471 17.3311 19.8315 17.401 19.9248 17.4489C20.0181 17.4968 20.1184 17.5217 20.2199 17.5223C20.3214 17.5229 20.422 17.4991 20.5156 17.4523C20.6093 17.4055 20.6942 17.3366 20.7653 17.2498C20.8363 17.163 20.8921 17.06 20.9294 16.9468C21.6358 14.9664 22 12.835 22 10.6812C22 8.52748 21.6358 6.39608 20.9294 4.41561Z"
                      fill="white"
                    />
                  </svg>
                </span>
                <h3 class="vp-card__title">Soft Skills &amp; Communication</h3>
              </article>
              <article class="vp-card" style="--i: 3; --col: 4; --row: 2">
                <span class="vp-card__icon" aria-hidden="true">
                  <svg xmlns="http://www.w3.org/2000/svg" width="22" height="26" viewBox="0 0 22 26" fill="none">
                    <g clip-path="url(#clip0_2327_1630)">
                      <path
                        d="M20.2871 11.3648C20.6475 10.3201 20.768 9.18101 20.6362 8.06335C20.5044 6.94569 20.1251 5.88928 19.5368 5.0014C18.9485 4.11352 18.1721 3.42585 17.2866 3.00827C16.4011 2.59069 15.438 2.45808 14.4952 2.6239C13.9109 1.73283 13.1379 1.04067 12.2546 0.617718C11.3713 0.194761 10.4092 0.0560642 9.46598 0.215711C8.5228 0.375358 7.63205 0.827662 6.88423 1.5267C6.13644 2.22574 5.55817 3.14661 5.20819 4.19582C4.26381 4.34885 3.37046 4.79519 2.61896 5.48939C1.86746 6.18364 1.28458 7.10101 0.929539 8.14834C0.574504 9.19567 0.459972 10.3356 0.597581 11.4523C0.73519 12.569 1.12004 13.6227 1.71301 14.5063C1.42365 15.3458 1.28846 16.2487 1.31641 17.1549C1.34437 18.061 1.53483 18.9498 1.87515 19.7621C2.21548 20.5745 2.69788 21.2918 3.29032 21.8665C3.88276 22.4411 4.57167 22.86 5.31134 23.0953C5.7698 23.2439 6.24277 23.3206 6.71807 23.3236C6.98175 23.3233 7.24506 23.3 7.50582 23.254C8.09023 24.1447 8.86329 24.8365 9.7465 25.2592C10.6297 25.6819 11.5917 25.8205 12.5348 25.6607C13.4778 25.5009 14.3684 25.0486 15.1161 24.3497C15.8637 23.6507 16.4419 22.7299 16.7919 21.6809C17.7363 21.5279 18.6296 21.0815 19.3811 20.3873C20.1326 19.6931 20.7155 18.7757 21.0705 17.7284C21.4255 16.6811 21.5401 15.5411 21.4025 14.4244C21.2649 13.3077 20.88 12.254 20.2871 11.3705V11.3648ZM12.5427 13.9903L11 15.0451L9.45733 13.9903V11.8807L11 10.8259L12.5427 11.8807V13.9903ZM16.2886 4.53715C17.2605 4.84476 18.0925 5.5899 18.607 6.61357C19.1214 7.63725 19.2776 8.85844 19.0423 10.0165C18.9507 9.94464 18.8581 9.875 18.7617 9.80995L14.4711 6.87161C14.3538 6.79144 14.2208 6.74924 14.0854 6.74924C13.95 6.74924 13.817 6.79144 13.6998 6.87161L9.45733 9.77227V7.66269L13.3623 4.99377C13.8004 4.69247 14.2846 4.497 14.7868 4.41866C15.2891 4.34028 15.7995 4.38056 16.2886 4.53715ZM2.59717 8.24718C3.08885 7.2322 3.89268 6.48131 4.84083 6.15129C4.83408 6.28141 4.82925 6.41154 4.82925 6.54282V12.4081C4.82921 12.5685 4.86485 12.726 4.93254 12.8648C5.00027 13.0037 5.09765 13.119 5.21493 13.1992L9.45733 16.0988L7.91466 17.1592L4.0097 14.4846C3.12391 13.879 2.47757 12.8817 2.21285 11.712C1.94813 10.5423 2.08672 9.29592 2.59813 8.24718H2.59717ZM11.7714 23.8944C10.784 23.8975 9.8336 23.4498 9.11795 22.6444C9.21435 22.5861 9.31079 22.5245 9.4072 22.4583L13.6998 19.5256C13.8169 19.4456 13.9142 19.3304 13.9819 19.1918C14.0496 19.0532 14.0853 18.8958 14.0854 18.7357V12.9355L15.6281 13.9903V19.3282C15.6281 20.5392 15.2218 21.7006 14.4985 22.5569C13.7752 23.4133 12.7943 23.8944 11.7714 23.8944Z"
                        fill="white"
                      />
                    </g>
                    <defs>
                      <clipPath id="clip0_2327_1630">
                        <rect width="22" height="26" fill="white" />
                      </clipPath>
                    </defs>
                  </svg>
                </span>
                <h3 class="vp-card__title">AI-ML, Ethical Hacking</h3>
              </article>
              <article class="vp-card" style="--i: 4; --col: 5; --row: 1">
                <span class="vp-card__icon" aria-hidden="true">
                  <svg xmlns="http://www.w3.org/2000/svg" width="22" height="26" viewBox="0 0 22 26" fill="none">
                    <path
                      d="M18.0877 0.0606348L4.01065 0.0263694C3.55911 0.0255853 3.12579 0.23678 2.80598 0.613509C2.48617 0.990241 2.30606 1.50166 2.30525 2.0353L2.27735 23.6193C2.27706 23.8837 2.32087 24.1456 2.40627 24.39C2.49166 24.6344 2.61697 24.8565 2.77503 25.0436C2.93308 25.2308 3.12079 25.3793 3.32743 25.4806C3.53407 25.582 3.75558 25.6342 3.97931 25.6344L18.0564 25.6686C18.2802 25.6691 18.502 25.6175 18.7089 25.5166C18.9158 25.4157 19.1039 25.2677 19.2623 25.0808C19.4208 24.894 19.5465 24.6721 19.6323 24.4277C19.7182 24.1835 19.7624 23.9216 19.7625 23.657L19.7904 2.07298C19.7904 1.53931 19.611 1.02751 19.2917 0.650131C18.9724 0.272757 18.5393 0.0607136 18.0877 0.0606348ZM11.8834 13.1262C11.883 13.3626 11.8122 13.5912 11.6834 13.7721C11.5547 13.953 11.3761 14.0745 11.1791 14.1154C11.1299 14.1255 11.0801 14.1306 11.0301 14.1308L6.54485 14.1196C6.32922 14.1022 6.12725 13.9884 5.97996 13.8014C5.83263 13.6144 5.75103 13.3682 5.75166 13.1128C5.75229 12.8573 5.83512 12.6117 5.98335 12.4258C6.13158 12.2398 6.33409 12.1274 6.54983 12.1115L11.0323 12.1181C11.1442 12.1181 11.255 12.1442 11.3583 12.195C11.4617 12.2457 11.5556 12.32 11.6346 12.4136C11.7137 12.5073 11.7763 12.6184 11.819 12.7407C11.8617 12.8629 11.8836 12.9939 11.8834 13.1262ZM16.3689 9.114C16.3685 9.35017 16.2979 9.57863 16.1693 9.75944C16.0407 9.94025 15.8625 10.0618 15.6657 10.103C15.6161 10.1133 15.5658 10.1181 15.5155 10.1173L6.54514 10.0963C6.31926 10.0956 6.10287 9.98896 5.94353 9.79972C5.78419 9.61047 5.695 9.35418 5.69556 9.08723C5.69613 8.82028 5.78639 8.5645 5.94653 8.3762C6.10666 8.18793 6.32352 8.08248 6.5494 8.08316L15.5199 8.10546C15.6319 8.10533 15.7428 8.13133 15.8463 8.18196C15.9497 8.2326 16.0437 8.30685 16.1229 8.40049C16.2021 8.49409 16.2648 8.60525 16.3076 8.72758C16.3503 8.84991 16.3722 8.98102 16.372 9.11336L16.3689 9.114ZM16.3742 5.08839C16.3738 5.32473 16.3031 5.55341 16.1743 5.7343C16.0455 5.91515 15.867 6.03667 15.67 6.07754C15.6208 6.0876 15.5709 6.09276 15.521 6.09293L6.55052 6.07068C6.43669 6.07426 6.32341 6.05082 6.21738 6.00176C6.11138 5.95266 6.01476 5.87896 5.93325 5.78502C5.85175 5.69104 5.78704 5.57868 5.74292 5.45465C5.6988 5.33057 5.67619 5.19733 5.67641 5.06277C5.67664 4.92821 5.6997 4.79506 5.74423 4.6712C5.78877 4.54738 5.85387 4.43532 5.93567 4.34176C6.0175 4.24816 6.11434 4.17491 6.22055 4.12634C6.32673 4.07777 6.44008 4.05486 6.55387 4.05898L15.5242 4.08002C15.6363 4.07975 15.7473 4.10563 15.8509 4.15617C15.9544 4.20671 16.0486 4.2809 16.1278 4.37454C16.2071 4.46814 16.2699 4.57934 16.3127 4.70171C16.3556 4.82413 16.3776 4.95528 16.3774 5.08771L16.3742 5.08839Z"
                      fill="white"
                    />
                  </svg>
                </span>
                <h3 class="vp-card__title">Corporate Internships &amp; Workshops</h3>
              </article>
              <article class="vp-card" style="--i: 5; --col: 1; --row: 3">
                <span class="vp-card__icon" aria-hidden="true">
                  <svg xmlns="http://www.w3.org/2000/svg" width="22" height="26" viewBox="0 0 22 26" fill="none">
                    <path
                      d="M20.3077 1.98926H1.69231C1.24348 1.98926 0.813035 2.19915 0.495666 2.57276C0.178296 2.94637 0 3.4531 0 3.98147V21.9113C0 22.4397 0.178296 22.9464 0.495666 23.32C0.813035 23.6937 1.24348 23.9036 1.69231 23.9036H3.10856C3.2687 23.9036 3.42556 23.8502 3.56092 23.7495C3.69631 23.6487 3.80462 23.5048 3.87326 23.3345C4.28472 22.3119 4.93435 21.4477 5.74659 20.8426C6.55883 20.2375 7.5003 19.9163 8.46155 19.9163C9.42276 19.9163 10.3642 20.2375 11.1765 20.8426C11.9887 21.4477 12.6383 22.3119 13.0498 23.3345C13.1185 23.5048 13.2268 23.6487 13.3621 23.7495C13.4975 23.8502 13.6544 23.9036 13.8145 23.9036H20.3077C20.7565 23.9036 21.187 23.6937 21.5043 23.32C21.8217 22.9464 22 22.4397 22 21.9113V3.98147C22 3.4531 21.8217 2.94637 21.5043 2.57276C21.187 2.19915 20.7565 1.98926 20.3077 1.98926ZM8.46155 17.9269C7.79212 17.9269 7.13774 17.6932 6.58114 17.2554C6.02454 16.8176 5.59073 16.1953 5.33456 15.4673C5.07839 14.7392 5.01135 13.9381 5.14197 13.1652C5.27255 12.3923 5.59491 11.6823 6.06826 11.1251C6.54161 10.5679 7.14469 10.1884 7.80123 10.0346C8.45777 9.8809 9.13833 9.95983 9.75678 10.2614C10.3752 10.563 10.9038 11.0736 11.2758 11.7289C11.6476 12.3841 11.8462 13.1544 11.8462 13.9425C11.8462 14.9992 11.4896 16.0127 10.8548 16.7599C10.2201 17.5071 9.35921 17.9269 8.46155 17.9269ZM20.3077 21.9113H14.3243C13.9554 21.1626 13.4853 20.4897 12.9324 19.9191H17.7692C17.9936 19.9191 18.2089 19.8142 18.3675 19.6274C18.5262 19.4406 18.6154 19.1872 18.6154 18.923V6.96979C18.6154 6.7056 18.5262 6.45224 18.3675 6.26542C18.2089 6.07862 17.9936 5.97366 17.7692 5.97366H4.23076C4.00636 5.97366 3.79113 6.07862 3.63245 6.26542C3.47377 6.45224 3.38461 6.7056 3.38461 6.96979V18.923C3.38451 19.144 3.4468 19.3586 3.56171 19.5333C3.67658 19.708 3.83752 19.8328 4.01924 19.888C3.45359 20.4649 2.97353 21.1487 2.59875 21.9113H1.69231V3.98147H20.3077V21.9113Z"
                      fill="white"
                    />
                  </svg>
                </span>
                <h3 class="vp-card__title">Mentorship And Coaching</h3>
              </article>
              <article class="vp-card" style="--i: 6; --col: 2; --row: 4">
                <span class="vp-card__icon" aria-hidden="true">
                  <svg xmlns="http://www.w3.org/2000/svg" width="22" height="26" viewBox="0 0 22 26" fill="none">
                    <g clip-path="url(#clip0_2327_927)">
                      <path
                        d="M10.9994 0.151367C8.85945 0.151367 6.76757 0.901306 4.98827 2.30635C3.20899 3.71139 1.82221 5.70843 1.00329 8.04494C0.184375 10.3814 -0.02989 12.9524 0.387589 15.4329C0.805068 17.9133 1.83554 20.1917 3.3487 21.98C4.86186 23.7682 6.78975 24.9861 8.88855 25.4794C10.9874 25.9728 13.1628 25.7196 15.1399 24.7518C17.1169 23.784 18.8067 22.145 19.9956 20.0423C21.1845 17.9395 21.819 15.4673 21.819 12.9383C21.8157 9.54816 20.6747 6.29804 18.6464 3.90087C16.618 1.50371 13.8679 0.155272 10.9994 0.151367ZM19.1516 8.02022H15.4427C14.9757 5.99511 14.1885 4.09277 13.1227 2.41366C14.4104 2.77923 15.6159 3.46953 16.6567 4.43725C17.6975 5.40496 18.5489 6.62721 19.1526 8.02022H19.1516ZM20.1545 12.9383C20.1552 13.9361 20.0386 14.9292 19.808 15.8891H15.8016C16.0569 13.9334 16.0569 11.9431 15.8016 9.98744H19.808C20.0386 10.9473 20.1552 11.9404 20.1545 12.9383ZM10.9994 2.48743C12.2456 4.0643 13.1708 5.95667 13.7043 8.02022H8.29444C8.82742 5.95637 9.75261 4.06389 10.9994 2.48743ZM8.29444 17.8563H13.7043C13.1713 19.9201 12.2461 21.8126 10.9994 23.3891C9.75311 21.8122 8.82796 19.9199 8.29444 17.8563ZM7.8887 15.8891C7.60296 13.9364 7.60296 11.9402 7.8887 9.98744H14.1183C14.4041 11.9402 14.4041 13.9364 14.1183 15.8891H7.8887ZM13.1269 23.4629C14.1926 21.7837 14.9798 19.8814 15.4469 17.8563H19.1568C18.5526 19.2498 17.7006 20.4724 16.659 21.4401C15.6175 22.4079 14.4111 23.0979 13.1227 23.4629H13.1269Z"
                        fill="white"
                      />
                    </g>
                    <defs>
                      <clipPath id="clip0_2327_927">
                        <rect width="22" height="26" fill="white" />
                      </clipPath>
                    </defs>
                  </svg>
                </span>
                <h3 class="vp-card__title">International Immersion Programs</h3>
              </article>
              <article class="vp-card" style="--i: 7; --col: 3; --row: 3">
                <span class="vp-card__icon" aria-hidden="true">
                  <svg xmlns="http://www.w3.org/2000/svg" width="22" height="26" viewBox="0 0 22 26" fill="none">
                    <path
                      d="M5.14355 14.2323C5.14604 14.2909 5.1384 14.3494 5.12109 14.4044C5.10376 14.4594 5.07714 14.5096 5.04286 14.5521C5.00854 14.5945 4.96728 14.6283 4.92153 14.6514C4.87582 14.6744 4.82659 14.6863 4.77684 14.6862H0.732002C0.566465 14.6865 0.40571 14.6208 0.27588 14.4997C0.146049 14.3787 0.05478 14.2094 0.0169133 14.0194C-0.00666549 13.8894 -0.0055785 13.7549 0.0200964 13.6254C0.0457713 13.496 0.0953995 13.3748 0.165432 13.2706C0.812503 12.2591 1.67105 11.4627 2.65724 10.9591C2.22427 10.4938 1.89219 9.91294 1.68882 9.26525C1.48546 8.61753 1.41671 7.92184 1.48836 7.23636C1.56 6.55092 1.76995 5.89567 2.10061 5.32552C2.43127 4.75537 2.87301 4.28691 3.38886 3.95938C3.90471 3.63185 4.4796 3.45478 5.06545 3.44301C5.65129 3.43124 6.23099 3.5851 6.75599 3.89171C7.28101 4.19832 7.73606 4.64876 8.08301 5.20529C8.42997 5.76182 8.65874 6.40825 8.75018 7.09045C8.76198 7.18218 8.74803 7.27593 8.71047 7.35749C8.67291 7.43901 8.61378 7.50385 8.54206 7.54215C7.52478 8.09649 6.66326 8.98223 6.05915 10.0949C5.45503 11.2075 5.13351 12.5007 5.13255 13.8217C5.13255 13.96 5.13255 14.0962 5.14355 14.2323ZM21.829 13.2695C21.1834 12.2592 20.3268 11.4632 19.3427 10.9591C19.7756 10.4938 20.1077 9.91294 20.3111 9.26525C20.5144 8.61753 20.5832 7.92184 20.5115 7.23636C20.4399 6.55092 20.2299 5.89567 19.8993 5.32552C19.5686 4.75537 19.1269 4.28691 18.611 3.95938C18.0952 3.63185 17.5203 3.45478 16.9344 3.44301C16.3486 3.43124 15.7689 3.5851 15.2439 3.89171C14.7189 4.19832 14.2638 4.64876 13.9169 5.20529C13.5699 5.76182 13.3411 6.40825 13.2497 7.09045C13.2379 7.18218 13.2519 7.27593 13.2894 7.35749C13.327 7.43901 13.3861 7.50385 13.4578 7.54215C14.4751 8.09649 15.3366 8.98223 15.9407 10.0949C16.5449 11.2075 16.8664 12.5007 16.8673 13.8217C16.8673 13.96 16.8673 14.0962 16.8563 14.2323C16.8539 14.2909 16.8615 14.3494 16.8788 14.4044C16.8961 14.4594 16.9227 14.5096 16.957 14.5521C16.9914 14.5945 17.0326 14.6283 17.0784 14.6514C17.1241 14.6744 17.1733 14.6863 17.223 14.6862H21.2679C21.4334 14.6865 21.5942 14.6208 21.724 14.4997C21.8539 14.3787 21.9451 14.2094 21.983 14.0194C22.0067 13.8892 22.0056 13.7544 21.9798 13.6247C21.9539 13.495 21.904 13.3737 21.8336 13.2695H21.829ZM13.6696 17.9357C14.3999 17.2765 14.9365 16.3641 15.2041 15.3268C15.4718 14.2895 15.4569 13.1794 15.1617 12.1526C14.8664 11.1257 14.3056 10.2338 13.558 9.60202C12.8105 8.97028 11.9138 8.63053 10.994 8.63053C10.0742 8.63053 9.17749 8.97028 8.42994 9.60202C7.6824 10.2338 7.12159 11.1257 6.82633 12.1526C6.53105 13.1794 6.51619 14.2895 6.78383 15.3268C7.05146 16.3641 7.5881 17.2765 8.31836 17.9357C7.02253 18.5975 5.94048 19.7309 5.23063 21.17C5.16627 21.3014 5.13239 21.4505 5.13239 21.6023C5.13239 21.7541 5.1663 21.9032 5.23069 22.0346C5.29508 22.166 5.38769 22.2752 5.4992 22.351C5.61072 22.4269 5.73722 22.4668 5.86598 22.4668H16.1339C16.2627 22.4668 16.3892 22.4269 16.5007 22.351C16.6122 22.2752 16.7048 22.166 16.7692 22.0346C16.8336 21.9032 16.8675 21.7541 16.8675 21.6023C16.8675 21.4505 16.8336 21.3014 16.7693 21.17C16.0579 19.73 14.9738 18.5965 13.676 17.9357H13.6696Z"
                      fill="white"
                    />
                  </svg>
                </span>
                <h3 class="vp-card__title">Outbound Learning</h3>
              </article>
              <article class="vp-card" style="--i: 8; --col: 4; --row: 4">
                <span class="vp-card__icon" aria-hidden="true">
                  <svg xmlns="http://www.w3.org/2000/svg" width="22" height="26" viewBox="0 0 22 26" fill="none">
                    <path
                      d="M15.1251 20.2403C15.5993 20.0176 16.059 19.753 16.5001 19.4486V23.5955C16.5001 23.8128 16.4277 24.0212 16.2987 24.1748C16.1698 24.3285 15.9949 24.4148 15.8126 24.4148C15.6303 24.4148 15.4554 24.3285 15.3265 24.1748C15.1975 24.0212 15.1251 23.8128 15.1251 23.5955V20.2403ZM16.1357 11.1836L11.3231 8.12444C11.1626 8.02668 10.9762 8.00802 10.8042 8.07248C10.6322 8.13691 10.4883 8.2793 10.4036 8.46894C10.3188 8.65859 10.3 8.88032 10.3511 9.08637C10.4022 9.29242 10.5192 9.46631 10.6769 9.57054L14.6954 12.1248L16.1563 11.1969L16.1357 11.1836ZM21.6358 8.12444L11.3231 1.56977C11.2237 1.50665 11.1127 1.47363 11 1.47363C10.8873 1.47363 10.7763 1.50665 10.6769 1.56977L0.364168 8.12444C0.254169 8.1943 0.162176 8.29849 0.0980307 8.42585C0.0338852 8.55322 0 8.69893 0 8.84747C0 8.99602 0.0338852 9.14177 0.0980307 9.26913C0.162176 9.39649 0.254169 9.50069 0.364168 9.57054L2.74984 11.0873V16.0463C2.74912 16.4488 2.87341 16.8373 3.09875 17.1371C4.22455 18.6313 6.74688 21.1375 11 21.1375C12.4102 21.1514 13.8099 20.847 15.1251 20.2403V12.3983L14.6954 12.1248L11 14.4732L3.7665 9.87164L2.14826 8.84747L11 3.22175L19.8517 8.84747L18.2378 9.87164H18.2326L16.1563 11.1969C16.2609 11.2688 16.3477 11.3723 16.408 11.4969C16.4684 11.6215 16.5001 11.7628 16.5001 11.9067V19.4486C17.3966 18.8319 18.2068 18.0519 18.9012 17.1371C19.1266 16.8373 19.2509 16.4488 19.2502 16.0463V11.0873L21.6358 9.57054C21.7458 9.50069 21.8378 9.39649 21.902 9.26913C21.9661 9.14177 22 8.99602 22 8.84747C22 8.69893 21.9661 8.55322 21.902 8.42585C21.8378 8.29849 21.7458 8.1943 21.6358 8.12444Z"
                      fill="white"
                    />
                  </svg>
                </span>
                <h3 class="vp-card__title">Finishing School &amp; Pre-Placement Program</h3>
              </article>
              <article class="vp-card" style="--i: 9; --col: 5; --row: 3">
                <span class="vp-card__icon" aria-hidden="true">
                  <svg xmlns="http://www.w3.org/2000/svg" width="22" height="26" viewBox="0 0 22 26" fill="none">
                    <g clip-path="url(#clip0_2327_596)">
                      <path
                        d="M17.1867 6.45996V19.46C17.1867 19.8909 17.0418 20.3043 16.784 20.609C16.5261 20.9137 16.1765 21.085 15.8118 21.085H14.437C14.0724 21.085 13.7227 20.9137 13.4649 20.609C13.2071 20.3043 13.0622 19.8909 13.0622 19.46V13.7725H8.93778V19.46C8.93778 19.8909 8.79294 20.3043 8.53511 20.609C8.27729 20.9137 7.92759 21.085 7.56298 21.085H6.18816C5.82354 21.085 5.47385 20.9137 5.21602 20.609C4.9582 20.3043 4.81335 19.8909 4.81335 19.46V6.45996C4.81335 6.02898 4.9582 5.61566 5.21602 5.31091C5.47385 5.00617 5.82354 4.83496 6.18816 4.83496H7.56298C7.92759 4.83496 8.27729 5.00617 8.53511 5.31091C8.79294 5.61566 8.93778 6.02898 8.93778 6.45996V12.1475H13.0622V6.45996C13.0622 6.02898 13.2071 5.61566 13.4649 5.31091C13.7227 5.00617 14.0724 4.83496 14.437 4.83496H15.8118C16.1765 4.83496 16.5261 5.00617 16.784 5.31091C17.0418 5.61566 17.1867 6.02898 17.1867 6.45996ZM3.09483 7.27246H2.75112C2.38652 7.27246 2.03682 7.44367 1.77899 7.7484C1.52117 8.05315 1.37632 8.46649 1.37632 8.89747V12.1475H0.712115C0.534479 12.1444 0.362436 12.2209 0.230599 12.3616C0.0987626 12.5024 0.0169111 12.6969 0.00151035 12.9061C-0.00473293 13.0173 0.00842346 13.1288 0.0401624 13.2336C0.0719013 13.3385 0.121545 13.4345 0.186009 13.5158C0.250475 13.597 0.328382 13.6617 0.414897 13.7059C0.50141 13.75 0.594681 13.7727 0.688916 13.7725H1.37632V17.0225C1.37632 17.4534 1.52117 17.8668 1.77899 18.1715C2.03682 18.4762 2.38652 18.6475 2.75112 18.6475H3.09483C3.18599 18.6475 3.27342 18.6046 3.33788 18.5285C3.40232 18.4523 3.43853 18.349 3.43853 18.2412V7.67872C3.43853 7.57095 3.40232 7.46763 3.33788 7.39145C3.27342 7.31526 3.18599 7.27246 3.09483 7.27246ZM21.9985 12.9061C21.9831 12.6973 21.9015 12.503 21.77 12.3623C21.6386 12.2216 21.4669 12.1449 21.2896 12.1475H20.6237V8.89747C20.6237 8.46649 20.4788 8.05315 20.221 7.7484C19.9632 7.44367 19.6135 7.27246 19.2489 7.27246H18.9052C18.814 7.27246 18.7266 7.31526 18.6621 7.39145C18.5977 7.46763 18.5615 7.57095 18.5615 7.67872V18.2412C18.5615 18.349 18.5977 18.4523 18.6621 18.5285C18.7266 18.6046 18.814 18.6475 18.9052 18.6475H19.2489C19.6135 18.6475 19.9632 18.4762 20.221 18.1715C20.4788 17.8668 20.6237 17.4534 20.6237 17.0225V13.7725H21.3111C21.4053 13.7727 21.4986 13.75 21.5851 13.7059C21.6716 13.6617 21.7495 13.597 21.814 13.5158C21.8785 13.4345 21.9281 13.3385 21.9598 13.2336C21.9916 13.1288 22.0047 13.0173 21.9985 12.9061Z"
                        fill="white"
                      />
                    </g>
                    <defs>
                      <clipPath id="clip0_2327_596">
                        <rect width="22" height="26" fill="white" />
                      </clipPath>
                    </defs>
                  </svg>
                </span>
                <h3 class="vp-card__title">Health &amp; Fitness Workshop</h3>
              </article>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- ===================== IZEE IN SPOTLIGHT ===================== -->
    <section class="spotlight" id="spotlight">
      <div class="container">
        <div class="d-flex flex-column gap-30 gap-md-48">
          <div class="spotlight__head align-items-start align-items-md-center">
            <h2 class="spotlight__title" data-anim="fade-up" style="--d: 0s">IZee In Spotlight</h2>
            <p class="spotlight__intro" data-anim="fade-up" style="--d: 0.12s">
              The IZee students know how to enjoy &ldquo;Globally.&rdquo; Their international trips to countries like
              Thailand and Malaysia are evidence of over-the-top enjoyment.
            </p>
          </div>

          <div class="spot-grid" data-anim="spot">
            <figure class="spot-item spot-item--main" style="--i: 0">
              <img
                src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-6.webp"
                alt="IZee team receiving an award at the ET Achievers event"
                width="800"
                height="700"
                loading="lazy"
                decoding="async"
              />
            </figure>

            <div class="spot-side">
              <div class="spot-row spot-row--top">
                <figure class="spot-item" style="--i: 1">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-7-1.webp"
                    alt="IZee representatives on stage at the ET Achievers Karnataka awards"
                    width="500"
                    height="400"
                    loading="lazy"
                    decoding="async"
                  />
                </figure>
                <figure class="spot-item" style="--i: 2">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-8-3.webp"
                    alt="IZee team with an award certificate at the Prime Time awards"
                    width="500"
                    height="400"
                    loading="lazy"
                    decoding="async"
                  />
                </figure>
              </div>
              <div class="spot-row spot-row--bottom">
                <figure class="spot-item" style="--i: 3">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-9-3.webp"
                    alt="IZee group photo at the ET Achievers event"
                    width="500"
                    height="400"
                    loading="lazy"
                    decoding="async"
                  />
                </figure>
                <figure class="spot-item" style="--i: 4">
                  <img
                    src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-10-3.webp"
                    alt="IZee team holding an award at Achievers Karnataka 2023"
                    width="500"
                    height="400"
                    loading="lazy"
                    decoding="async"
                  />
                </figure>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- ===================== WHAT'S NEW AT IZee CAMPUS ===================== -->
    <section class="insta-post-section">
      <div class="site-container">
        <div class="deg__head">
          <h2 class="section-title">WHAT'S NEW AT IZee CAMPUS</h2>
        </div>
        <div class="">
        <?php echo do_shortcode( '[instagram-feed feed=1]' ); ?></div>
      </div>
    </section>

    <!-- ===================== GLOBAL IMMERSION ===================== -->
    <section class="global-imm d-flex flex-column" id="global-immersion">
      <div class="container">
        <div class="global-imm__head">
          <h2 class="global-imm__title" data-anim="fade-up" style="--d: 0s">Global Immersion Program &amp; BootCamp</h2>
          <p class="global-imm__intro" data-anim="fade-up" style="--d: 0.12s">
            IZee's GLOBAL immersion program and boot camp expose you to international real-world experiences, helping
            you thrive in this globalized &amp; connected world.
          </p>
        </div>
      </div>

      <div class="gi-rows" data-anim="fade-up" style="--d: 0.2s">
        <!-- Row 1: moves left -->
        <div class="gi-marquee" data-dir="left">
          <div class="gi-track">
            <div class="gi-group">
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-7-2.webp"
                  alt="Students at a Chinese-style temple during the IZee global immersion trip"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-6-2.webp"
                  alt="Students at a Chinese-style temple during the IZee global immersion trip"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-5-2.webp"
                  alt="Students at a Chinese-style temple during the IZee global immersion trip"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-4-2.webp"
                  alt="Students at a Chinese-style temple during the IZee global immersion trip"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-3-2.webp"
                  alt="IZee students posing together in front of a pagoda"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-2-2.webp"
                  alt="Large group photo of IZee students on the global immersion program"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-1-2.webp"
                  alt="Two students at a hillside viewpoint"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-12-2.webp"
                  alt="Large group photo of IZee students on the global immersion program"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-11-2.webp"
                  alt="Two students at a hillside viewpoint"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-8-2.webp"
                  alt="Two students at a hillside viewpoint"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-5-2-2.webp"
                  alt="Two students at a hillside viewpoint"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-4-2-2.webp"
                  alt="Two students at a hillside viewpoint"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-3-2-2.webp"
                  alt="Two students at a hillside viewpoint"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-2-2-2.webp"
                  alt="Two students at a hillside viewpoint"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-1-2-2.webp"
                  alt="Two students at a hillside viewpoint"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-12-2.webp"
                  alt="Two students at a hillside viewpoint"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-11.webp"
                  alt="Two students at a hillside viewpoint"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-10.webp"
                  alt="Two students at a hillside viewpoint"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-9.webp"
                  alt="Two students at a hillside viewpoint"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-8.webp"
                  alt="Two students at a hillside viewpoint"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
            </div>
          </div>
        </div>

        <!-- Row 2: moves right -->
        <div class="gi-marquee" data-dir="right">
          <div class="gi-track">
            <div class="gi-group">
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-2-2.webp"
                  alt="Large group photo of IZee students on the global immersion program"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-1-2.webp"
                  alt="Two students at a hillside viewpoint"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-12-2.webp"
                  alt="Large group photo of IZee students on the global immersion program"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-11-2.webp"
                  alt="Two students at a hillside viewpoint"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-8-2.webp"
                  alt="Two students at a hillside viewpoint"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-5-2-2.webp"
                  alt="Two students at a hillside viewpoint"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-4-2-2.webp"
                  alt="Two students at a hillside viewpoint"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-3-2-2.webp"
                  alt="Two students at a hillside viewpoint"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-2-2-2.webp"
                  alt="Two students at a hillside viewpoint"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-1-2-2.webp"
                  alt="Two students at a hillside viewpoint"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-12-2.webp"
                  alt="Two students at a hillside viewpoint"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-11.webp"
                  alt="Two students at a hillside viewpoint"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-7-2.webp"
                  alt="Students at a Chinese-style temple during the IZee global immersion trip"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-6-2.webp"
                  alt="Students at a Chinese-style temple during the IZee global immersion trip"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-5-2.webp"
                  alt="Students at a Chinese-style temple during the IZee global immersion trip"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-4-2.webp"
                  alt="Students at a Chinese-style temple during the IZee global immersion trip"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-3-2.webp"
                  alt="IZee students posing together in front of a pagoda"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-10.webp"
                  alt="Two students at a hillside viewpoint"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-9.webp"
                  alt="Two students at a hillside viewpoint"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
              <figure class="gi-card">
                <img
                  src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Photo-8.webp"
                  alt="Two students at a hillside viewpoint"
                  width="500"
                  height="300"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </figure>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- ===================== VISIONARIES ===================== -->
    <section class="visionaries d-flex flex-column gap-30 gap-md-48" id="visionaries">
      <div class="container">
        <div class="visionaries__head">
          <h2 class="visionaries__title" data-anim="fade-up" style="--d: 0s">Visionaries of IZee Business School</h2>
          <p class="visionaries__intro" data-anim="fade-up" style="--d: 0.12s">
            Meet the people who shaped this beautiful college and mentor our students.
          </p>
        </div>
      </div>

      <div class="visionaries__track" id="visTrack" data-anim="fade-up" style="--d: 0.2s">
        <article class="vis-card is-active" tabindex="0">
          <div class="vis-card__media">
            <img
              class="vis-card__thumb"
              src="https://izeeinstitutions.com/wp-content/uploads/2026/11/card-15.webp"
              alt=""
              aria-hidden="true"
              loading="eager"
              decoding="async"
            />
            <img
              class="vis-card__full"
              src="https://izeeinstitutions.com/wp-content/uploads/2026/11/card.webp"
              alt="Dr. Zaheesh Moideen"
              loading="eager"
              decoding="async"
            />
          </div>
          <div class="vis-card__info">
            <h3 class="vis-card__name">Dr. Zaheesh Moideen</h3>
            <span class="vis-card__role">Chairman &amp; Founder</span>
          </div>
        </article>

        <article class="vis-card" tabindex="0">
          <div class="vis-card__media">
            <img
              class="vis-card__thumb"
              src="https://izeeinstitutions.com/wp-content/uploads/2026/11/card-8.webp"
              alt=""
              aria-hidden="true"
              loading="eager"
              decoding="async"
            />
            <img
              class="vis-card__full"
              src="https://izeeinstitutions.com/wp-content/uploads/2026/11/card-1.webp"
              alt="Prof. Dr. Murali Krishnan"
              loading="lazy"
              decoding="async"
            />
          </div>
          <div class="vis-card__info">
            <h3 class="vis-card__name">Prof. Dr. Murali Krishnan</h3>
            <span class="vis-card__role">Secretary &amp; Managing Trustee</span>
          </div>
        </article>

        <article class="vis-card" tabindex="0">
          <div class="vis-card__media">
            <img
              class="vis-card__thumb"
              src="https://izeeinstitutions.com/wp-content/uploads/2026/11/card-9.webp"
              alt=""
              aria-hidden="true"
              loading="eager"
              decoding="async"
            />
            <img
              class="vis-card__full"
              src="https://izeeinstitutions.com/wp-content/uploads/2026/11/card-2.webp"
              alt="Prof. R. Harivasudevan"
              loading="lazy"
              decoding="async"
            />
          </div>
          <div class="vis-card__info">
            <h3 class="vis-card__name">Prof. R. Harivasudevan</h3>
            <span class="vis-card__role">Campus Administration Director</span>
          </div>
        </article>

        <article class="vis-card" tabindex="0">
          <div class="vis-card__media">
            <img
              class="vis-card__thumb"
              src="https://izeeinstitutions.com/wp-content/uploads/2026/11/card-10.webp"
              alt=""
              aria-hidden="true"
              loading="eager"
              decoding="async"
            />
            <img
              class="vis-card__full"
              src="https://izeeinstitutions.com/wp-content/uploads/2026/11/card-3.webp"
              alt="Dr. Saraswathi Kumbale"
              loading="lazy"
              decoding="async"
            />
          </div>
          <div class="vis-card__info">
            <h3 class="vis-card__name">Dr. Saraswathi Kumbale</h3>
            <span class="vis-card__role">Principal</span>
          </div>
        </article>

        <article class="vis-card" tabindex="0">
          <div class="vis-card__media">
            <img
              class="vis-card__thumb"
              src="https://izeeinstitutions.com/wp-content/uploads/2026/11/card-11.webp"
              alt=""
              aria-hidden="true"
              loading="eager"
              decoding="async"
            />
            <img
              class="vis-card__full"
              src="https://izeeinstitutions.com/wp-content/uploads/2026/11/card-4.webp"
              alt="Prof. Dr. Abdul Rahiman"
              loading="lazy"
              decoding="async"
            />
          </div>
          <div class="vis-card__info">
            <h3 class="vis-card__name">Prof. Dr. Abdul Rahiman</h3>
            <span class="vis-card__role"
              >Former Chairman - Calicut University Commission | Former Vice Chancellor - Kannur &amp; Calicut
              Universities</span
            >
          </div>
        </article>

        <article class="vis-card" tabindex="0">
          <div class="vis-card__media">
            <img
              class="vis-card__thumb"
              src="https://izeeinstitutions.com/wp-content/uploads/2026/11/card-12.webp"
              alt=""
              aria-hidden="true"
              loading="eager"
              decoding="async"
            />
            <img
              class="vis-card__full"
              src="https://izeeinstitutions.com/wp-content/uploads/2026/11/card-5.webp"
              alt="Dr. A.M. Suresh"
              loading="lazy"
              decoding="async"
            />
          </div>
          <div class="vis-card__info">
            <h3 class="vis-card__name">Dr. A.M. Suresh</h3>
            <span class="vis-card__role">Founder &amp; Managing Director - Disciples India Educational Resources</span>
          </div>
        </article>

        <article class="vis-card" tabindex="0">
          <div class="vis-card__media">
            <img
              class="vis-card__thumb"
              src="https://izeeinstitutions.com/wp-content/uploads/2026/11/card-13.webp"
              alt=""
              aria-hidden="true"
              loading="eager"
              decoding="async"
            />
            <img
              class="vis-card__full"
              src="https://izeeinstitutions.com/wp-content/uploads/2026/11/card-6.webp"
              alt="Dr. H.L. Vijaya Kumar"
              loading="lazy"
              decoding="async"
            />
          </div>
          <div class="vis-card__info">
            <h3 class="vis-card__name">Dr. H.L. Vijaya Kumar</h3>
            <span class="vis-card__role">Former Principal - Army Institute | Vogue Institute of Art &amp; Design</span>
          </div>
        </article>

        <article class="vis-card" tabindex="0">
          <div class="vis-card__media">
            <img
              class="vis-card__thumb"
              src="https://izeeinstitutions.com/wp-content/uploads/2026/11/card-14.webp"
              alt=""
              aria-hidden="true"
              loading="eager"
              decoding="async"
            />
            <img
              class="vis-card__full"
              src="https://izeeinstitutions.com/wp-content/uploads/2026/11/card-7.webp"
              alt="Raveen Shastry"
              loading="lazy"
              decoding="async"
            />
          </div>
          <div class="vis-card__info">
            <h3 class="vis-card__name">Raveen Shastry</h3>
            <span class="vis-card__role">Co-Founder - Myntra</span>
          </div>
        </article>
      </div>
    </section>
    <!-- ===================== MEDIA COVERAGE ===================== -->
    <section class="media-cov" id="media-coverage">
      <div class="container">
        <!-- Header -->
        <div class="media-cov__head">
          <h2 class="media-cov__title" data-anim="fade-up" style="--d: 0s">Media Coverage</h2>
          <p class="media-cov__intro" data-anim="fade-up" style="--d: 0.12s">
            Read the coverage of daily events at IZee Business School and find out why they are worthy of the coverage
            and how it differentiates IZee from the crowd.
          </p>
        </div>
<?php
$mc = do_shortcode( '[izee_media_coverage]' );
if ( strpos( $mc, 'media-cov__grid' ) !== false ) : echo $mc; else : ?>
        <div class="media-cov__grid">
          <!-- Featured -->
          <a href="#" class="media-feature" data-anim="fade-up" style="--d: 0.15s">
            <div class="media-feature__img">
              <img
                src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Photo-17.webp"
                alt="Mega Job Fair 2026 inauguration at IZee"
                width="680"
                height="480"
                loading="lazy"
                decoding="async"
              />
            </div>
            <div class="media-feature__body">
              <span class="media-feature__line" aria-hidden="true"></span>
              <h3 class="media-feature__title">Mega Job Fair 2026</h3>
              <p class="media-feature__text">
                An exciting recruitment drive bringing together top companies and aspiring professionals for networking,
                interviews, and career opportunities.
              </p>
            </div>
          </a>

          <!-- List -->
          <div class="media-list">
            <a href="#" class="media-item" data-anim="fade-up" style="--d: 0.2s">
              <img
                class="media-item__thumb"
                src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Thumb-Wrap.webp"
                alt="Grow With The Pro session"
                width="168"
                height="128"
                loading="lazy"
                decoding="async"
              />
              <div class="media-item__body">
                <h3 class="media-item__title">Grow With The Pro</h3>
                <p class="media-item__text">
                  An insightful session with Mr. Rohit K Kashyap, where students gained a practical understanding of
                  what truly makes freshers stand out in today's competitive job market.
                </p>
              </div>
              <span class="media-item__arrow" aria-hidden="true">
                <svg
                  width="14"
                  height="14"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2.2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <path d="M7 17 17 7M8 7h9v9" />
                </svg>
              </span>
            </a>

            <a href="#" class="media-item" data-anim="fade-up" style="--d: 0.3s">
              <img
                class="media-item__thumb"
                src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Thumb-Wrap-1.webp"
                alt="HR Hackathon 2026"
                width="168"
                height="128"
                loading="lazy"
                decoding="async"
              />
              <div class="media-item__body">
                <h3 class="media-item__title">HR HACKATHON 2026</h3>
                <p class="media-item__text">
                  Where Real HR Challenges Meet Fresh Ideas. Students tackle real-world HR challenges through
                  innovation, teamwork and creative problem-solving.
                </p>
              </div>
              <span class="media-item__arrow" aria-hidden="true">
                <svg
                  width="14"
                  height="14"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2.2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <path d="M7 17 17 7M8 7h9v9" />
                </svg>
              </span>
            </a>

            <a href="#" class="media-item" data-anim="fade-up" style="--d: 0.4s">
              <img
                class="media-item__thumb"
                src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Thumb-Wrap-2.webp"
                alt="iTALK Mastermind Analytics Edge session"
                width="168"
                height="128"
                loading="lazy"
                decoding="async"
              />
              <div class="media-item__body">
                <h3 class="media-item__title">iTALK MASTERMIND | ANALYTICS EDGE</h3>
                <p class="media-item__text">
                  Mala Ananth, Enterprise Strategy Consultant &amp; Thought Leader, shares insights on analytics, AI and
                  strategic decision-making with the MBA 2026 cohort.
                </p>
              </div>
              <span class="media-item__arrow" aria-hidden="true">
                <svg
                  width="14"
                  height="14"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2.2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <path d="M7 17 17 7M8 7h9v9" />
                </svg>
              </span>
            </a>

            <a href="#" class="media-item" data-anim="fade-up" style="--d: 0.5s">
              <img
                class="media-item__thumb"
                src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Thumb-Wrap-3.webp"
                alt="Aviation Club Inauguration"
                width="168"
                height="128"
                loading="lazy"
                decoding="async"
              />
              <div class="media-item__body">
                <h3 class="media-item__title">Aviation Club Inauguration</h3>
                <p class="media-item__text">
                  The inauguration of aviation club, now named Aeronauts Hub, was a momentous occasion designed to
                  inspire, educate, and empower students with a passion for aviation.
                </p>
              </div>
              <span class="media-item__arrow" aria-hidden="true">
                <svg
                  width="14"
                  height="14"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2.2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <path d="M7 17 17 7M8 7h9v9" />
                </svg>
              </span>
            </a>
          </div>
        </div>
	<?php endif; ?>
        <div class="media-cov__cta" data-anim="fade-up" style="--d: 0.1s">
          <a href="https://izeeinstitutions.com/izeelens/" class="btn-hero btn-hero--primary">
            Find Out More
            <svg
              class="btn-hero__arrow"
              width="16"
              height="16"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2.2"
              stroke-linecap="round"
              stroke-linejoin="round"
              aria-hidden="true"
            >
              <path d="M5 12h14M13 6l6 6-6 6" />
            </svg>
          </a>
        </div>
      </div>
    </section>
    <!-- ===================== LIFE AT IZEE ===================== -->
    <section class="life-izee" id="life-at-izee">
      <div class="container">
        <div class="life-izee__head">
          <h2 class="life-izee__title" data-anim="fade-up" style="--d: 0s">Life at IZee</h2>
          <p class="life-izee__intro" data-anim="fade-up" style="--d: 0.12s">
            At IZee, life is a blend of fun, culture and unforgettable experiences that keep you engaged and inspired. A
            Fusion of Learning, Culture, and Unmatched Excitement.
          </p>
        </div>
      </div>

      <!-- 3D curved marquee (full width) -->
      <div
        class="life-stage"
        id="lifeStage"
        data-anim="fade-up"
        style="--d: 0.2s"
        role="region"
        aria-label="Campus life photo gallery"
      >
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-1-3.webp"
            alt="Life at IZee 1"
            class="h-100 w-100 object-fit-cover"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-2-3.webp"
            alt="Life at IZee 2"
            class="h-100 w-100 object-fit-cover"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-3-3.webp"
            alt="Life at IZee 3"
            class="h-100 w-100 object-fit-cover"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-4-3.webp"
            alt="Life at IZee 4"
            class="h-100 w-100 object-fit-cover"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-5-3.webp"
            alt="Life at IZee 5"
            class="h-100 w-100 object-fit-cover"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-6-1.webp"
            alt="Life at IZee 6"
            class="h-100 w-100 object-fit-cover"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-7-1.webp"
            alt="Life at IZee 7"
            class="h-100 w-100 object-fit-cover"
            loading="lazy"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-8-2.webp"
            alt="Life at IZee 8"
            class="h-100 w-100 object-fit-cover"
            loading="lazy"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-9-1.webp"
            alt="Life at IZee 9"
            class="h-100 w-100 object-fit-cover"
            loading="lazy"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-10-1.webp"
            alt="Life at IZee 10"
            class="h-100 w-100 object-fit-cover"
            loading="lazy"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-11-1.webp"
            alt="Life at IZee 11"
            class="h-100 w-100 object-fit-cover"
            loading="lazy"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-12-1.webp"
            alt="Life at IZee 12"
            class="h-100 w-100 object-fit-cover"
            loading="lazy"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-13-1.webp"
            alt="Life at IZee 13"
            class="h-100 w-100 object-fit-cover"
            loading="lazy"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-14-2.webp"
            alt="Life at IZee 14"
            class="h-100 w-100 object-fit-cover"
            loading="lazy"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-15-1.webp"
            alt="Life at IZee 15"
            class="h-100 w-100 object-fit-cover"
            loading="lazy"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-16.webp"
            alt="Life at IZee 16"
            class="h-100 w-100 object-fit-cover"
            loading="lazy"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-17.webp"
            alt="Life at IZee 17"
            class="h-100 w-100 object-fit-cover"
            loading="lazy"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-18.webp"
            alt="Life at IZee 18"
            class="h-100 w-100 object-fit-cover"
            loading="lazy"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-19.webp"
            alt="Life at IZee 19"
            class="h-100 w-100 object-fit-cover"
            loading="lazy"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-20.webp"
            alt="Life at IZee 20"
            class="h-100 w-100 object-fit-cover"
            loading="lazy"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-21.webp"
            alt="Life at IZee 21"
            class="h-100 w-100 object-fit-cover"
            loading="lazy"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-22.webp"
            alt="Life at IZee 22"
            class="h-100 w-100 object-fit-cover"
            loading="lazy"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-23.webp"
            alt="Life at IZee 23"
            class="h-100 w-100 object-fit-cover"
            loading="lazy"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-24.webp"
            alt="Life at IZee 24"
            class="h-100 w-100 object-fit-cover"
            loading="lazy"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-25.webp"
            alt="Life at IZee 25"
            class="h-100 w-100 object-fit-cover"
            loading="lazy"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-26.webp"
            alt="Life at IZee 26"
            class="h-100 w-100 object-fit-cover"
            loading="lazy"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-27.webp"
            alt="Life at IZee 27"
            class="h-100 w-100 object-fit-cover"
            loading="lazy"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-28.webp"
            alt="Life at IZee 28"
            class="h-100 w-100 object-fit-cover"
            loading="lazy"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-29.webp"
            alt="Life at IZee 29"
            class="h-100 w-100 object-fit-cover"
            loading="lazy"
            decoding="async"
            draggable="false"
          />
        </figure>
        <figure class="life-card">
          <img
            src="https://izeeinstitutions.com/wp-content/uploads/2026/12/Card-30.webp"
            alt="Life at IZee 30"
            class="h-100 w-100 object-fit-cover"
            loading="lazy"
            decoding="async"
            draggable="false"
          />
        </figure>
      </div>

      <div class="container">
        <div class="life-izee__foot">
          <p class="life-izee__text" data-anim="fade-up" style="--d: 0s">
            Fests, clubs, sports and celebrations — campus life at IZee is as vibrant as the learning.
          </p>
          <div class="life-izee__actions" data-anim="fade-up" style="--d: 0.12s">
            <a href="#" class="btn-hero btn-hero--primary">
              View Full Gallery
              <svg
                class="btn-hero__arrow"
                width="16"
                height="16"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2.2"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
              >
                <path d="M5 12h14M13 6l6 6-6 6" />
              </svg>
            </a>
            <a href="#" class="btn-hero btn-hero--outline">Plan a Campus Visit</a>
          </div>
        </div>
      </div>
    </section>
    <!-- ===================== TESTIMONIALS ===================== -->
    <section class="testimonials" id="testimonials">
      <div class="container">
        <!-- Header -->
        <div class="testimonials__head">
          <h2 class="testimonials__title" data-anim="fade-up" style="--d: 0s">Testimonials</h2>
          <p class="testimonials__intro" data-anim="fade-up" style="--d: 0.12s">
            We are not the only ones boasting over us. Students affiliated with us remark the same. Here's what they
            have to say.
          </p>
        </div>

        <!-- Cards -->
        <div class="testimonials__track" id="testiTrack" data-anim="stagger">
          <article class="testi-card">
            <span class="testi-card__quote" aria-hidden="true">&ldquo;</span>
            <p class="testi-card__text">
              In hindsight, now that I look at it, choosing IZee Business School defined my career. When talking about
              most colleges, there are some particular things that students mention about the college. But it is not the
              case with IZBS. Everything from academics and events to placement support, IZee helped me with everything.
              The practical exposure and industry networking has helped me a lot in landing a job. Made a lot of friends
              as well. Thanks to IZee for everything that I've got.
            </p>
            <div class="testi-card__author">
              <h3 class="testi-card__name">Vismaya S Ranjith</h3>
              <span class="testi-card__role">IZee Business School</span>
            </div>
          </article>

          <article class="testi-card">
            <span class="testi-card__quote" aria-hidden="true">&ldquo;</span>
            <p class="testi-card__text">
              It has been a great journey since day one. The people here have been very supportive—be it my fellow mates
              or the faculty. IZee's event participation has built two skills instrumental to everyone's life:
              confidence and communication. It's always been more than classroom. IZee is not just a business school;
              it's a place I can proudly call my second home.
            </p>
            <div class="testi-card__author">
              <h3 class="testi-card__name">Shilpa KP</h3>
              <span class="testi-card__role">IZee Business School</span>
            </div>
          </article>

          <article class="testi-card">
            <span class="testi-card__quote" aria-hidden="true">&ldquo;</span>
            <p class="testi-card__text">
              The uniqueness of IZee Business School among the other good B schools in Bangalore has been the main
              pointer. I have been really loving my time here. My mates, the faculty, the events, the support, and the
              technical expertise have all been of great help. A big thanks to IZee for all that it has provided to me.
              I recommend it to anyone looking to pursue management programs. You'll grow here, trust me.
            </p>
            <div class="testi-card__author">
              <h3 class="testi-card__name">Sanaya Maniyath</h3>
              <span class="testi-card__role">IZee Business School</span>
            </div>
          </article>
        </div>

        <!-- Dots (mobile / tablet only) -->
        <div class="testimonials__dots" id="testiDots" role="tablist" aria-label="Testimonials"></div>
      </div>
    </section>
    <!-- ===================== ADMISSION HERO ===================== -->
    <section class="admission-hero" id="admission">
      <div class="admission-hero__glow" aria-hidden="true"></div>

      <div class="container">
        <div class="row admission-hero__row">
          <!-- Left: Content -->
          <div class="col-lg-6 admission-hero__content">
            <span class="admission-badge" data-anim="fade-up" style="--d: 0s">
              <span class="admission-badge__dot"></span>
              Admissions Open 2026
            </span>

            <h1 class="admission-hero__title" data-anim="fade-up" style="--d: 0.12s">
              Begin your journey at <br class="d-none d-sm-inline" />IZee Business School
            </h1>

            <p class="admission-hero__text" data-anim="fade-up" style="--d: 0.24s">
              Talk to our admissions team or apply online for our MBA, BBA, BCA and B.Com programs.
            </p>

            <div class="admission-hero__actions" data-anim="fade-up" style="--d: 0.36s">
              <a href="https://apply.izeeinstitutions.com/" class="btn-hero btn-hero--primary">
                Apply Now
                <svg
                  class="btn-hero__arrow"
                  width="16"
                  height="16"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2.2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  aria-hidden="true"
                >
                  <path d="M5 12h14M13 6l6 6-6 6" />
                </svg>
              </a>
              <a href="#" class="btn-hero btn-hero--outline">Request Info</a>
            </div>
          </div>

          <!-- Right: Image -->
          <div class="col-lg-6 admission-hero__visual">
            <div class="admission-hero__img-wrap" data-anim="fade-img" style="--d: 0.2s">
              <img
                src="https://izeeinstitutions.com/wp-content/uploads/2026/11/Cutout-1.webp"
                alt="IZee Business School student holding a phone and notebook"
                class="admission-hero__img"
                width="520"
                height="600"
                fetchpriority="high"
              />
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- NoPaperForms (Meritto) widget script -->
    <script type="text/javascript">
      var s = document.createElement('script');
      s.type = 'text/javascript';
      s.async = true;
      s.src = 'https://widgets.in6.nopaperforms.com/emwgts.js';
      document.body.appendChild(s);
    </script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11.1.14/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/izee-home-page/js/main.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/izee-home-page/js/animation.js"></script>

<?php get_footer(); ?>