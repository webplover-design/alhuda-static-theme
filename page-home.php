<?php
/**
 * Front page template
 */
get_header();
?>

<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img class="brand-logo" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/logo.png' ) ); ?>" alt="Al-Huda Online Quran Academy logo"></a>
    <nav class="nav" data-nav>
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About</a><a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>">Courses</a><a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>">Pricing</a><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Blog</a><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a>
    </nav>
    <div class="header-actions"><a class="header-phone" href="tel:+923325554881"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.6 10.8c1.7 3.3 3.3 4.9 6.6 6.6l2.2-2.2c.3-.3.8-.4 1.2-.3 1.3.4 2.6.6 4 .6.7 0 1.2.5 1.2 1.2v3.6c0 .7-.5 1.2-1.2 1.2C10.5 21.5 2.5 13.5 2.5 3.4c0-.7.5-1.2 1.2-1.2h3.6c.7 0 1.2.5 1.2 1.2 0 1.4.2 2.7.6 4 .1.4 0 .9-.3 1.2l-2.2 2.2z"/></svg>+92 332 5554881</a><button class="btn btn-primary" data-open-modal>Free Trial Class</button></div>
    <button class="menu-toggle" data-menu-toggle aria-expanded="false">Menu</button>
  </div>
</header>
<main>
  <section class="conversion-hero pattern">
    <div class="container hero-conversion-grid">
      <div class="hero-copy animate-fade-up">
        <p class="eyebrow">Live Online Quran Classes for Families Worldwide</p>
        <h1>Learn Quran Online with Patient One-on-One Teachers</h1>
        <p class="hero-subtitle">Al-Huda Online Quran Academy helps children, adults, and beginners learn Quran reading, Tajweed, Noorani Qaida, and Hifz through live private classes from home.</p>
        <div class="hero-actions"><button class="btn btn-primary" data-open-modal>Book Free Trial</button><a class="btn btn-secondary" data-whatsapp>WhatsApp Now</a></div>
      </div>
      <div class="hero-lead-panel animate-fade-up delay-1">
        <img class="hero-panel-img" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/heroimg.webp' ) ); ?>" alt="Student learning Quran online from home">
        <form class="mini-trial-form" data-enrollment-form>
          <h2>Book a Free Trial Class</h2>
          <p>Share your details and our admission team will contact you soon, InshaAllah.</p>
          <input required placeholder="Student Name">
          <input required type="tel" placeholder="WhatsApp Number">
          <select required data-modal-course>
            <option value="">Course Interested In</option>
            <option>Noorani Qaida Course</option>
            <option>Quran Reading Course</option>
            <option>Quran with Tajweed Course</option>
            <option>Hifz ul Quran Course</option>
            <option>Islamic Studies for Kids</option>
          </select>
          <button class="btn btn-primary" type="submit">Request Free Trial</button>
        </form>
        <div class="success" data-enrollment-success><h2>Request submitted successfully.</h2><p>Our team will contact you shortly.</p></div>
      </div>
    </div>
  </section>

  <section class="trust-strip">
    <div class="container trust-strip-inner">
      <span><b>✓</b> Free Trial Available</span><span><b>☪</b> Qualified Quran Teachers</span><span><b>1:1</b> One-on-One Classes</span><span><b>⏱</b> Flexible Schedule</span><span><b>🌐</b> Worldwide Online Classes</span><span><b>👨‍👩‍👧</b> Kids & Adults</span>
    </div>
  </section>

  <section class="why-redesign section-white reveal-section">
    <div class="container why-redesign-grid">
      <div class="why-content">
        <p class="eyebrow">Why Choose Al-Huda</p>
        <h2>Personal Quran Classes with Care, Structure, and Trust</h2>
        <p>Al-Huda is built for families who want safe online Quran learning, patient teachers, and clear progress without travel or fixed local schedules.</p>
        <div class="why-mini-grid">
          <article><span>01</span><h3>Patient Quran Teachers</h3><p>Gentle correction and level-based lessons.</p></article>
          <article><span>02</span><h3>One-on-One Attention</h3><p>Every student learns at a comfortable pace.</p></article>
          <article><span>03</span><h3>Flexible Timings</h3><p>Classes arranged around your time zone.</p></article>
          <article><span>04</span><h3>Tajweed Focus</h3><p>Better pronunciation, fluency, and confidence.</p></article>
        </div>
        <div class="why-actions"><button class="btn btn-primary" data-open-modal>Book Free Trial</button><a class="btn btn-secondary" data-whatsapp>Ask on WhatsApp</a></div>
      </div>
      <div class="why-visual">
        <div class="why-image-card"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/why chose.webp' ) ); ?>" alt="Online Quran student learning with teacher guidance"></div>
        <div class="why-floating-card top"><strong>Free Trial</strong><span>Before enrollment</span></div>
        <div class="why-floating-card bottom"><strong>1-on-1 Class</strong><span>Personal teacher support</span></div>
      </div>
    </div>
  </section>

  <section class="section compact-section reveal-section">
    <div class="container">
      <div class="section-title"><p class="eyebrow">Selected Courses</p><h2>Popular Online Quran Courses</h2><p>Choose a focused learning path, or book a free trial and let our team recommend the right course.</p></div>
      <div class="premium-course-grid course-grid-3">
        <article class="premium-course-card image-course-card"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/learn-noorani-qaida-v2.webp' ) ); ?>" alt="Noorani Qaida course for beginners"><div><span>Noorani Qaida</span><h3><a href="<?php echo esc_url( home_url( '/noorani-qaida-course/' ) ); ?>">Build a strong Quran reading foundation.</a></h3><p>Arabic letters, joining sounds, pronunciation, and beginner reading practice.</p><a class="btn btn-secondary" href="<?php echo esc_url( home_url( '/noorani-qaida-course/' ) ); ?>">View Course</a></div></article>
        <article class="premium-course-card image-course-card featured"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/Quran with Tajweed.webp' ) ); ?>" alt="Quran with Tajweed online course"><div><span>Quran with Tajweed</span><h3>Improve recitation with practical Tajweed.</h3><p>Learn makharij, pronunciation, fluency, and daily recitation correction.</p><a class="btn btn-gold" href="<?php echo esc_url( home_url( '/quran-with-tajweed-course/' ) ); ?>">View Course</a></div></article>
        <article class="premium-course-card image-course-card"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/quranmemorization.avif' ) ); ?>" alt="Hifz ul Quran memorization course"><div><span>Hifz ul Quran</span><h3><a href="<?php echo esc_url( home_url( '/hifz-ul-quran-course/' ) ); ?>">Memorize Quran with structure and revision.</a></h3><p>Personal memorization plans, regular listening, and revision support.</p><a class="btn btn-secondary" href="<?php echo esc_url( home_url( '/hifz-ul-quran-course/' ) ); ?>">View Course</a></div></article>
      </div>
      <div class="section-more"><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/courses/' ) ); ?>">See More Courses</a></div>
    </div>
  </section>

  <section class="stats-showcase reveal-section">
    <div class="container">
      <div class="stats-panel">
        <article><span class="stats-icon">👥</span><div><strong>1,000<span>+</span></strong><p>Active Students</p></div></article>
        <article><span class="stats-icon">🎓</span><div><strong>50<span>+</span></strong><p>Expert Tutors</p></div></article>
        <article><span class="stats-icon">🌍</span><div><strong>20<span>+</span></strong><p>Countries Reached</p></div></article>
        <article><span class="stats-icon">📚</span><div><strong>50<span>+</span></strong><p>Completed Courses</p></div></article>
      </div>
    </div>
  </section>

  <section class="section section-white compact-section reveal-section">
    <div class="container process-wrap">
      <div class="section-title left"><p class="eyebrow">How It Works</p><h2>Start Online Quran Classes in Four Simple Steps</h2><p>We make admission simple so parents and students can quickly understand the teacher, course, timing, and next steps.</p></div>
      <div class="process-list">
        <article><span>01</span><h3>Submit Your Details</h3><p>Send student name, WhatsApp number, course interest, and preferred timing.</p></article>
        <article><span>02</span><h3>Attend Free Trial</h3><p>Meet the teacher online and understand the class format before enrollment.</p></article>
        <article><span>03</span><h3>Choose Your Schedule</h3><p>Select suitable class days and timing based on teacher availability.</p></article>
        <article><span>04</span><h3>Start Classes</h3><p>Begin regular one-on-one Quran learning with revision and teacher guidance.</p></article>
      </div>
    </div>
  </section>

  <section class="section compact-section testimonials-section">
    <div class="container">
      <div class="section-title"><p class="eyebrow">Parent Feedback</p><h2>Trusted by Families for Online Quran Learning</h2></div>
      <div class="testimonial-carousel" data-testimonial-carousel>
        <div class="testimonial-track" data-testimonial-track>
          <article class="testimonial-card"><p>“My son was shy at first, but the teacher was very patient. After the trial class we felt comfortable starting regular Quran reading lessons.”</p><div class="testimonial-author"><img src="https://images.pexels.com/photos/774909/pexels-photo-774909.jpeg?auto=compress&cs=tinysrgb&w=300" alt="Ayesha Khan parent testimonial"><div><strong>Ayesha Khan</strong><span>United Kingdom</span></div></div></article>
          <article class="testimonial-card"><p>“The flexible timing helped us a lot. The class is one-on-one, so mistakes in pronunciation are corrected immediately.”</p><div class="testimonial-author"><img src="https://images.pexels.com/photos/220453/pexels-photo-220453.jpeg?auto=compress&cs=tinysrgb&w=300" alt="Omar Malik student testimonial"><div><strong>Omar Malik</strong><span>Canada</span></div></div></article>
          <article class="testimonial-card"><p>“Al-Huda explained the course clearly and arranged a suitable teacher for my daughter. The communication on WhatsApp is quick and helpful.”</p><div class="testimonial-author"><img src="https://images.pexels.com/photos/415829/pexels-photo-415829.jpeg?auto=compress&cs=tinysrgb&w=300" alt="Sana Ahmed parent testimonial"><div><strong>Sana Ahmed</strong><span>Pakistan</span></div></div></article>
          <article class="testimonial-card"><p>“My daughter started with Noorani Qaida and now reads with much more confidence. The teacher repeats patiently and keeps the lesson calm.”</p><div class="testimonial-author"><img src="https://images.pexels.com/photos/712513/pexels-photo-712513.jpeg?auto=compress&cs=tinysrgb&w=300" alt="Maryam Hussain parent testimonial"><div><strong>Maryam Hussain</strong><span>United States</span></div></div></article>
          <article class="testimonial-card"><p>“The trial class helped us understand the teaching style before joining. Scheduling was simple and the class timing works well for our family.”</p><div class="testimonial-author"><img src="https://images.pexels.com/photos/614810/pexels-photo-614810.jpeg?auto=compress&cs=tinysrgb&w=300" alt="Bilal Farooq parent testimonial"><div><strong>Bilal Farooq</strong><span>Australia</span></div></div></article>
          <article class="testimonial-card"><p>“I joined to improve Tajweed as an adult learner. The one-on-one correction has made my recitation clearer and more consistent.”</p><div class="testimonial-author"><img src="https://images.pexels.com/photos/2379004/pexels-photo-2379004.jpeg?auto=compress&cs=tinysrgb&w=300" alt="Hamza Siddiqui student testimonial"><div><strong>Hamza Siddiqui</strong><span>United Arab Emirates</span></div></div></article>
          <article class="testimonial-card"><p>“The teacher gives regular revision and listens carefully. My child enjoys the class because the pace is gentle and encouraging.”</p><div class="testimonial-author"><img src="https://images.pexels.com/photos/3760857/pexels-photo-3760857.jpeg?auto=compress&cs=tinysrgb&w=300" alt="Fatima Noor parent testimonial"><div><strong>Fatima Noor</strong><span>Saudi Arabia</span></div></div></article>
          <article class="testimonial-card"><p>“We wanted online Quran classes from home with proper communication. Al-Huda has been responsive, respectful, and easy to work with.”</p><div class="testimonial-author"><img src="https://images.pexels.com/photos/1222271/pexels-photo-1222271.jpeg?auto=compress&cs=tinysrgb&w=300" alt="Yusuf Ali family testimonial"><div><strong>Yusuf Ali</strong><span>Qatar</span></div></div></article>
        </div>
        <div class="testimonial-controls">
          <button type="button" data-testimonial-prev aria-label="Previous testimonial">‹</button>
          <div class="testimonial-dots" data-testimonial-dots></div>
          <button type="button" data-testimonial-next aria-label="Next testimonial">›</button>
        </div>
      </div>
    </div>
  </section>

  <section class="lead-cta reveal-section">
    <div class="container lead-cta-inner">
      <div><p class="eyebrow">Book Your Trial Today</p><h2>Give Your Child a Confident Start in Quran Learning</h2><p>Try a live one-on-one online Quran class before enrollment. We will assess the student’s level and suggest the best course and schedule.</p></div>
      <div class="cta-actions"><button class="btn btn-gold" data-open-modal>Book Free Trial</button><a class="btn btn-ghost" data-whatsapp>WhatsApp Now</a></div>
    </div>
  </section>

  <section class="section section-white compact-section reveal-section">
    <div class="container">
      <div class="section-title"><p class="eyebrow">FAQ</p><h2>Questions Before Starting?</h2></div>
      <div class="faq compact-faq">
        <div class="faq-item active"><button class="faq-question" aria-expanded="true">Do you offer a free trial class?<span>+</span></button><div class="faq-answer">Yes. You can book a free trial class before choosing a plan or schedule.</div></div>
        <div class="faq-item"><button class="faq-question" aria-expanded="false">Are classes one-on-one?<span>+</span></button><div class="faq-answer">Yes. Most classes are private one-on-one online Quran classes for personal correction and progress.</div></div>
        <div class="faq-item"><button class="faq-question" aria-expanded="false">Do you teach children and adults?<span>+</span></button><div class="faq-answer">Yes. We teach kids, adults, beginners, and families in different countries.</div></div>
        <div class="faq-item"><button class="faq-question" aria-expanded="false">Can I choose class timing?<span>+</span></button><div class="faq-answer">You can request preferred timing. Final scheduling depends on teacher availability and time zone.</div></div>
        <div class="faq-item"><button class="faq-question" aria-expanded="false">Do you provide male and female teachers?<span>+</span></button><div class="faq-answer">Teacher availability depends on course, timing, and student requirements. You can discuss your preference before starting.</div></div>
        <div class="faq-item"><button class="faq-question" aria-expanded="false">Which course should my child start with?<span>+</span></button><div class="faq-answer">Beginners usually start with Noorani Qaida. During the free trial, the teacher can assess the student and suggest the right course.</div></div>
        <div class="faq-item"><button class="faq-question" aria-expanded="false">How are classes conducted online?<span>+</span></button><div class="faq-answer">Classes are conducted live online using a phone, tablet, or laptop. The teacher listens, corrects, and guides the student one-on-one.</div></div>
        <div class="faq-item"><button class="faq-question" aria-expanded="false">How can I get fee details?<span>+</span></button><div class="faq-answer">Fee details depend on course type, class frequency, duration, country, and schedule. Contact us on WhatsApp or book a free trial for details.</div></div>
      </div>
    </div>
  </section>
</main>
<footer class="site-footer modern-footer">
  <div class="container modern-footer-grid">
    <div class="footer-about">
      <img class="footer-logo" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/logo.png' ) ); ?>" alt="Al-Huda Online Quran Academy logo">
      <p>Your trusted online academy for Quran reading, Tajweed, Hifz, Noorani Qaida, and Islamic learning with flexible one-on-one classes.</p>
      <div class="social-links">
        <a href="#" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 8.5V6.8c0-.8.3-1.2 1.3-1.2H17V2.5c-.8-.1-1.6-.2-2.4-.2-2.5 0-4.2 1.5-4.2 4.3v1.9H7.6V12h2.8v9.7H14V12h2.8l.4-3.5H14z"/></svg></a>
        <a href="#" aria-label="Instagram"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7.5 2.8h9A4.7 4.7 0 0 1 21.2 7.5v9a4.7 4.7 0 0 1-4.7 4.7h-9a4.7 4.7 0 0 1-4.7-4.7v-9a4.7 4.7 0 0 1 4.7-4.7zm0 3A1.7 1.7 0 0 0 5.8 7.5v9a1.7 1.7 0 0 0 1.7 1.7h9a1.7 1.7 0 0 0 1.7-1.7v-9a1.7 1.7 0 0 0-1.7-1.7h-9zm4.5 2.4a3.8 3.8 0 1 1 0 7.6 3.8 3.8 0 0 1 0-7.6zm0 2.5a1.3 1.3 0 1 0 0 2.6 1.3 1.3 0 0 0 0-2.6zm4.2-3.1a.9.9 0 1 1 0 1.8.9.9 0 0 1 0-1.8z"/></svg></a>
        <a href="#" aria-label="YouTube"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21.6 7.2s-.2-1.5-.8-2.1c-.8-.8-1.7-.8-2.1-.9C15.8 4 12 4 12 4s-3.8 0-6.7.2c-.4.1-1.3.1-2.1.9-.6.6-.8 2.1-.8 2.1S2.2 9 2.2 10.8v1.7c0 1.8.2 3.6.2 3.6s.2 1.5.8 2.1c.8.8 1.9.8 2.4.9 1.7.2 6.4.2 6.4.2s3.8 0 6.7-.2c.4-.1 1.3-.1 2.1-.9.6-.6.8-2.1.8-2.1s.2-1.8.2-3.6v-1.7c0-1.8-.2-3.6-.2-3.6zM10.2 14.8V8.7l5.7 3.1-5.7 3z"/></svg></a>
        <a href="#" aria-label="TikTok"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16.6 2.8c.4 2.7 1.9 4.3 4.4 4.5v3.1c-1.5.1-2.8-.4-4.3-1.3v6.1c0 7.7-8.4 10.1-11.8 4.6-2.2-3.6-.9-9.8 6.2-10v3.3c-.5.1-1 .2-1.4.4-1.4.5-2.2 1.5-2 3.1.4 3 5.9 3.9 5.4-2V2.8h3.5z"/></svg></a>
      </div>
    </div>
    <div>
      <h2>Quick Links</h2>
      <ul class="footer-list"><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li><li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About</a></li><li><a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>">Courses</a></li><li><a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>">Pricing</a></li><li><a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a></li><li><a href="<?php echo esc_url( home_url( '/terms-and-conditions/' ) ); ?>">Terms & Conditions</a></li></ul>
    </div>
    <div>
      <h2>Our Courses</h2>
      <ul class="footer-list"><li><a href="<?php echo esc_url( home_url( '/noorani-qaida-course/' ) ); ?>">Noorani Qaida Course</a></li><li><a href="<?php echo esc_url( home_url( '/quran-reading-course/' ) ); ?>">Quran Reading Course</a></li><li><a href="<?php echo esc_url( home_url( '/quran-with-tajweed-course/' ) ); ?>">Quran with Tajweed</a></li><li><a href="<?php echo esc_url( home_url( '/hifz-ul-quran-course/' ) ); ?>">Hifz ul Quran</a></li><li><a href="<?php echo esc_url( home_url( '/quran-translation-course/' ) ); ?>">Quran Translation</a></li><li><a href="<?php echo esc_url( home_url( '/islamic-studies-for-kids/' ) ); ?>">Islamic Studies for Kids</a></li></ul>
    </div>
    <div>
      <h2>Address & Contact</h2>
      <div class="footer-contact-item"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.6 10.8c1.7 3.3 3.3 4.9 6.6 6.6l2.2-2.2c.3-.3.8-.4 1.2-.3 1.3.4 2.6.6 4 .6.7 0 1.2.5 1.2 1.2v3.6c0 .7-.5 1.2-1.2 1.2C10.5 21.5 2.5 13.5 2.5 3.4c0-.7.5-1.2 1.2-1.2h3.6c.7 0 1.2.5 1.2 1.2 0 1.4.2 2.7.6 4 .1.4 0 .9-.3 1.2l-2.2 2.2z"/></svg></span><p><strong>Contact us</strong><a href="tel:+923325554881">+92 332 5554881</a></p></div>
      <div class="footer-contact-item"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3.8 5h16.4c1 0 1.8.8 1.8 1.8v10.4c0 1-.8 1.8-1.8 1.8H3.8c-1 0-1.8-.8-1.8-1.8V6.8C2 5.8 2.8 5 3.8 5zm8.2 7.6 7-5.1H5l7 5.1zm0 2.3L4 9.1v7.6h16V9.1l-8 5.8z"/></svg></span><p><strong>Email us</strong><a href="mailto:info@alhudaislamicquranacademy.com">info@alhudaislamicquranacademy.com</a></p></div>
      <div class="footer-contact-item"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.2A7.2 7.2 0 0 0 4.8 9.4c0 5.4 7.2 12.4 7.2 12.4s7.2-7 7.2-12.4A7.2 7.2 0 0 0 12 2.2zm0 9.8a2.6 2.6 0 1 1 0-5.2 2.6 2.6 0 0 1 0 5.2z"/></svg></span><p><strong>Location</strong>Karachi Center Tarnol Isb Pakistan</p></div>
    </div>
  </div>
  <div class="container footer-bottom modern-footer-bottom">Copyright © 2026 Al-Huda Online Quran Academy — All rights reserved.</div>
</footer>
<a class="whatsapp-float" data-whatsapp>WhatsApp</a>
<div class="modal" data-modal>
  <div class="modal-card"><div class="modal-inner"><div class="modal-head"><div><p class="eyebrow">Free Trial Admission</p><h2>Book Your Free Online Quran Trial Class</h2><p>Share your details and our team will contact you soon.</p></div><button class="close-modal" data-close-modal>×</button></div><form class="form" data-enrollment-form><div class="form-grid"><input required placeholder="Student Name"><input required placeholder="Parent/Guardian Name"><input required type="tel" placeholder="Phone Number"><input required type="tel" placeholder="WhatsApp Number"><input required type="email" placeholder="Email"><input required placeholder="Country"><input required placeholder="Preferred Time"><select required data-modal-course><option value="">Course Interested In</option><option>Noorani Qaida Course</option><option>Quran Reading Course</option><option>Quran with Tajweed Course</option><option>Hifz ul Quran Course</option><option>Quran Translation Course</option><option>Islamic Studies for Kids</option></select></div><textarea rows="4" placeholder="Message"></textarea><button class="btn btn-primary" type="submit">Submit Trial Class Request</button></form><div class="success" data-enrollment-success><h2>Your request has been submitted successfully.</h2><p>JazakAllah khair. Our team will contact you shortly.</p><button class="btn btn-primary" data-close-modal>Close</button></div></div></div>
</div>

<?php get_footer(); ?>
