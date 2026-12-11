<?php
/**
 * Majarajoo home page. Photos and texts are edited in Appearance > Customize.
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

  <section class="hero" id="top">
    <canvas class="hero-canvas" id="particles" aria-hidden="true"></canvas>
    <div class="container hero-inner">
      <p class="eyebrow hero-anim" style="--d: 0.1s">
        <span class="dot" aria-hidden="true"></span>
        <span data-lang="fa">سفری که فراموش نمی‌شود</span>
        <span data-lang="en">A journey you won't forget</span>
      </p>
      <h1 class="hero-anim" style="--d: 0.2s">
        <span data-lang="fa"><?php mj_out('hero_title_fa'); ?></span>
        <span data-lang="en"><?php mj_out('hero_title_en'); ?></span>
      </h1>
      <p class="lead hero-anim" style="--d: 0.3s">
        <span data-lang="fa"><?php mj_out('hero_lead_fa'); ?></span>
        <span data-lang="en"><?php mj_out('hero_lead_en'); ?></span>
      </p>
      <div class="hero-actions hero-anim" style="--d: 0.4s">
        <a href="#destinations" class="btn btn-light">
          <span data-lang="fa">مقصدها را ببین</span><span data-lang="en">Explore destinations</span>
        </a>
        <a href="#contact" class="btn btn-ghost-light">
          <span data-lang="fa">مشاوره رایگان</span><span data-lang="en">Free consultation</span>
        </a>
      </div>
    </div>
    <a href="#destinations" class="scroll-hint" aria-label="Scroll down"><span></span></a>
  </section>

  <section id="destinations" class="section">
    <div class="container">
      <div class="divider" aria-hidden="true">
        <span class="divider-icon"><svg viewBox="0 0 24 24"><path d="M22 2 11 13"/><path d="M22 2l-7 20-4-9-9-4z"/></svg></span>
      </div>
      <div class="section-head reveal">
        <div>
          <h2><span data-lang="fa">مقصدهای ویژه</span><span data-lang="en">Featured destinations</span></h2>
          <p class="section-sub">
            <span data-lang="fa">چند مقصد که بیشترین حس آرامش و هیجان را دارند</span>
            <span data-lang="en">A few places that bring the most calm and excitement</span>
          </p>
        </div>
        <a href="#packages" class="pill-link">
          <span data-lang="fa">مشاهده پکیج‌ها</span><span data-lang="en">View packages</span>
        </a>
      </div>

      <div class="scroller-wrap reveal">
        <div class="scroller">
          <?php foreach (range(1, 3) as $i) : ?>
            <article class="tour-card v<?php echo $i; ?>">
              <?php if ($photo = mj_get("dest{$i}_image")) : ?>
                <img class="card-photo" src="<?php echo esc_url($photo); ?>" alt="">
              <?php endif; ?>
              <div class="tour-shade"></div>
              <span class="tour-days">
                <span data-lang="fa"><?php mj_out("dest{$i}_days_fa"); ?></span>
                <span data-lang="en"><?php mj_out("dest{$i}_days_en"); ?></span>
              </span>
              <div class="tour-body">
                <h3>
                  <span data-lang="fa"><?php mj_out("dest{$i}_name_fa"); ?></span>
                  <span data-lang="en"><?php mj_out("dest{$i}_name_en"); ?></span>
                </h3>
                <p>
                  <span data-lang="fa"><?php mj_out("dest{$i}_text_fa"); ?></span>
                  <span data-lang="en"><?php mj_out("dest{$i}_text_en"); ?></span>
                </p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <div class="scroller-controls">
          <button class="scroller-btn" type="button" data-dir="-1" aria-label="Previous">&lsaquo;</button>
          <button class="scroller-btn" type="button" data-dir="1" aria-label="Next">&rsaquo;</button>
        </div>
      </div>
    </div>
  </section>

  <section id="packages" class="section section-alt">
    <div class="container">
      <div class="divider" aria-hidden="true">
        <span class="divider-icon"><svg viewBox="0 0 24 24"><path d="M22 2 11 13"/><path d="M22 2l-7 20-4-9-9-4z"/></svg></span>
      </div>
      <div class="section-head center reveal">
        <h2><span data-lang="fa">پکیج‌های سفر</span><span data-lang="en">Travel packages</span></h2>
        <p class="section-sub">
          <span data-lang="fa">همه‌چیز از قبل برنامه‌ریزی شده تا فقط لذت ببری</span>
          <span data-lang="en">Everything planned in advance, so you only enjoy</span>
        </p>
      </div>

      <div class="packages">
        <div class="package reveal" style="--i: 0">
          <h3><span data-lang="fa">ساده</span><span data-lang="en">Essential</span></h3>
          <p class="price"><span data-lang="fa">۸۹۰ هزار تومان</span><span data-lang="en">$29</span></p>
          <ul>
            <li><span data-lang="fa">رفت و برگشت</span><span data-lang="en">Round-trip transfer</span></li>
            <li><span data-lang="fa">اقامت دو شب</span><span data-lang="en">Two nights stay</span></li>
            <li><span data-lang="fa">راهنمای محلی</span><span data-lang="en">Local guide</span></li>
          </ul>
          <a href="#contact" class="btn btn-outline">
            <span data-lang="fa">رزرو</span><span data-lang="en">Book</span>
          </a>
        </div>

        <div class="package featured reveal" style="--i: 1">
          <span class="badge"><span data-lang="fa">پرطرفدار</span><span data-lang="en">Most popular</span></span>
          <h3><span data-lang="fa">ویژه</span><span data-lang="en">Signature</span></h3>
          <p class="price"><span data-lang="fa">۱٫۶ میلیون تومان</span><span data-lang="en">$59</span></p>
          <ul>
            <li><span data-lang="fa">رفت و برگشت</span><span data-lang="en">Round-trip transfer</span></li>
            <li><span data-lang="fa">اقامت چهار شب در هتل منتخب</span><span data-lang="en">Four nights in a selected hotel</span></li>
            <li><span data-lang="fa">تورهای روزانه و صبحانه</span><span data-lang="en">Daily tours &amp; breakfast</span></li>
            <li><span data-lang="fa">راهنمای اختصاصی</span><span data-lang="en">Dedicated guide</span></li>
          </ul>
          <a href="#contact" class="btn btn-brand">
            <span data-lang="fa">رزرو</span><span data-lang="en">Book</span>
          </a>
        </div>

        <div class="package reveal" style="--i: 2">
          <h3><span data-lang="fa">لوکس</span><span data-lang="en">Luxury</span></h3>
          <p class="price"><span data-lang="fa">۳ میلیون تومان</span><span data-lang="en">$149</span></p>
          <ul>
            <li><span data-lang="fa">ویلای خصوصی</span><span data-lang="en">Private villa</span></li>
            <li><span data-lang="fa">ترانسفر VIP</span><span data-lang="en">VIP transfer</span></li>
            <li><span data-lang="fa">شام اختصاصی</span><span data-lang="en">Private dinner</span></li>
            <li><span data-lang="fa">برنامه سفر شخصی‌سازی‌شده</span><span data-lang="en">Personalized itinerary</span></li>
          </ul>
          <a href="#contact" class="btn btn-outline">
            <span data-lang="fa">رزرو</span><span data-lang="en">Book</span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <section id="steps" class="section">
    <div class="container">
      <div class="divider" aria-hidden="true">
        <span class="divider-icon"><svg viewBox="0 0 24 24"><path d="M22 2 11 13"/><path d="M22 2l-7 20-4-9-9-4z"/></svg></span>
      </div>
      <div class="section-head center reveal">
        <h2><span data-lang="fa">مراحل رزرو سفر</span><span data-lang="en">How to book your trip</span></h2>
        <p class="section-sub">
          <span data-lang="fa">چهار قدم تا سفر رویایی</span>
          <span data-lang="en">Four steps to your dream trip</span>
        </p>
      </div>

      <ol class="steps">
        <li class="step reveal">
          <div class="step-card">
            <h3><span data-lang="fa">انتخاب مقصد</span><span data-lang="en">Choose a destination</span></h3>
            <p>
              <span data-lang="fa">مقصد و پکیج مورد علاقه‌ات را انتخاب کن.</span>
              <span data-lang="en">Pick the destination and package you like.</span>
            </p>
          </div>
          <span class="step-num">1</span>
        </li>
        <li class="step reveal">
          <div class="step-card">
            <h3><span data-lang="fa">ثبت درخواست</span><span data-lang="en">Submit your request</span></h3>
            <p>
              <span data-lang="fa">تاریخ سفر و تعداد نفرات را از طریق فرم اعلام کن.</span>
              <span data-lang="en">Share your travel date and number of guests through the form.</span>
            </p>
          </div>
          <span class="step-num">2</span>
        </li>
        <li class="step reveal">
          <div class="step-card">
            <h3><span data-lang="fa">هماهنگی و تایید</span><span data-lang="en">Confirmation</span></h3>
            <p>
              <span data-lang="fa">برنامه و جزئیات رزرو را با هم نهایی می‌کنیم.</span>
              <span data-lang="en">We finalise the plan and booking details with you.</span>
            </p>
          </div>
          <span class="step-num">3</span>
        </li>
        <li class="step reveal">
          <div class="step-card">
            <h3><span data-lang="fa">آماده سفر شو</span><span data-lang="en">Get ready to go</span></h3>
            <p>
              <span data-lang="fa">برنامه را یک بار دیگر مرور کن و لذت ببر.</span>
              <span data-lang="en">Review the itinerary once more and enjoy your trip.</span>
            </p>
          </div>
          <span class="step-num">4</span>
        </li>
      </ol>
    </div>
  </section>

  <section id="about" class="section section-alt">
    <div class="container about-grid">
      <div class="about-media reveal">
        <div class="about-block" aria-hidden="true"></div>
        <?php if ($trip = mj_get('trip_image')) : ?>
          <img class="about-img" src="<?php echo esc_url($trip); ?>" alt="">
        <?php endif; ?>
      </div>

      <div class="about-text reveal" style="--i: 1">
        <h2><span data-lang="fa">درباره ماجراجو</span><span data-lang="en">About Majarajoo</span></h2>
        <p>
          <span data-lang="fa">ما باور داریم سفر خوب از برنامه‌ریزی دقیق و توجه به جزئیات شروع می‌شود. تیم ما سال‌هاست مسیرهای زیبا را بررسی کرده و هر پکیج را با دقت برای شما چیده است.</span>
          <span data-lang="en">We believe a great trip starts with careful planning and attention to detail. Our team has explored these routes for years and crafts every package by hand.</span>
        </p>

        <div class="stats">
          <div class="stat">
            <div class="num"><span class="count" data-value="500">0</span>+</div>
            <p class="stat-label"><span data-lang="fa">سفر موفق</span><span data-lang="en">Trips completed</span></p>
          </div>
          <div class="stat">
            <div class="num"><span class="count" data-value="30">0</span>+</div>
            <p class="stat-label"><span data-lang="fa">مقصد</span><span data-lang="en">Destinations</span></p>
          </div>
          <div class="stat">
            <div class="num"><span class="count" data-value="4.9" data-decimals="1">0</span></div>
            <p class="stat-label"><span data-lang="fa">امتیاز مشتریان</span><span data-lang="en">Customer rating</span></p>
          </div>
        </div>

        <a href="#contact" class="btn btn-brand">
          <span data-lang="fa">با ما تماس بگیرید</span><span data-lang="en">Contact us</span>
        </a>
      </div>
    </div>
  </section>

  <section id="faq" class="section">
    <div class="container">
      <div class="divider" aria-hidden="true">
        <span class="divider-icon"><svg viewBox="0 0 24 24"><path d="M22 2 11 13"/><path d="M22 2l-7 20-4-9-9-4z"/></svg></span>
      </div>
      <div class="section-head center reveal">
        <h2><span data-lang="fa">سوالات متداول</span><span data-lang="en">Frequently asked questions</span></h2>
      </div>

      <div class="faq reveal">
        <details class="faq-item" open>
          <summary>
            <span data-lang="fa">چطور رزرو کنم؟</span><span data-lang="en">How do I book a trip?</span>
          </summary>
          <p>
            <span data-lang="fa">فرم تماس را با تاریخ و تعداد نفر پر کنید. درخواست شما بررسی می‌شود و در کوتاه‌ترین زمان با شما هماهنگ می‌کنیم.</span>
            <span data-lang="en">Fill in the contact form with your date and number of guests. We review your request and get back to you as soon as possible.</span>
          </p>
        </details>
        <details class="faq-item">
          <summary>
            <span data-lang="fa">آیا برنامه سفر را می‌توانم شخصی‌سازی کنم؟</span><span data-lang="en">Can I customize my itinerary?</span>
          </summary>
          <p>
            <span data-lang="fa">بله. برنامه سفر را بر اساس علاقه، بودجه و زمان شما تنظیم می‌کنیم.</span>
            <span data-lang="en">Yes. We tailor the itinerary to your interests, budget and schedule.</span>
          </p>
        </details>
        <details class="faq-item">
          <summary>
            <span data-lang="fa">سفر گروهی یا خانوادگی هم دارید؟</span><span data-lang="en">Do you offer group or family trips?</span>
          </summary>
          <p>
            <span data-lang="fa">بله، درخواست گروهی و خانوادگی را هم می‌پذیریم. تعداد نفرات را در فرم رزرو وارد کنید.</span>
            <span data-lang="en">Yes, we accept group and family requests. Enter the number of guests in the booking form.</span>
          </p>
        </details>
      </div>
    </div>
  </section>

  <section id="contact" class="section section-alt">
    <div class="container">
      <div class="divider" aria-hidden="true">
        <span class="divider-icon"><svg viewBox="0 0 24 24"><path d="M22 2 11 13"/><path d="M22 2l-7 20-4-9-9-4z"/></svg></span>
      </div>
      <div class="section-head center reveal">
        <h2><span data-lang="fa">با ما در تماس باش</span><span data-lang="en">Get in touch</span></h2>
        <p class="section-sub">
          <span data-lang="fa">هر سوالی داری بپرس، در کمتر از یک روز جواب می‌دهیم</span>
          <span data-lang="en">Ask anything, we reply within a day</span>
        </p>
      </div>

      <form class="contact-form reveal" id="contactForm" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="majarajoo_contact">
        <?php wp_nonce_field('majarajoo_contact', 'majarajoo_nonce'); ?>
        <label class="sr-only" for="fName"><span data-lang="fa">نام و نام خانوادگی</span><span data-lang="en">Full name</span></label>
        <input id="fName" type="text" name="name" required data-ph-fa="نام و نام خانوادگی" data-ph-en="Full name">
        <label class="sr-only" for="fPhone"><span data-lang="fa">شماره تماس</span><span data-lang="en">Phone number</span></label>
        <input id="fPhone" type="tel" name="phone" required data-ph-fa="شماره تماس" data-ph-en="Phone number">
        <div class="form-row">
          <label class="field">
            <span data-lang="fa">تاریخ سفر</span><span data-lang="en">Travel date</span>
            <input type="date" name="date">
          </label>
          <label class="field">
            <span data-lang="fa">تعداد نفر</span><span data-lang="en">Guests</span>
            <input type="number" name="guests" min="1" max="20" value="2">
          </label>
        </div>
        <label class="sr-only" for="fMessage"><span data-lang="fa">توضیحات سفر</span><span data-lang="en">Trip details</span></label>
        <textarea id="fMessage" name="message" rows="4" data-ph-fa="مقصد یا توضیحات سفرت را بنویس" data-ph-en="Tell us your destination or plans"></textarea>
        <button type="submit" class="btn btn-brand btn-full">
          <span class="spinner" aria-hidden="true"></span>
          <span class="btn-label">
            <span data-lang="fa">ارسال درخواست</span><span data-lang="en">Send request</span>
          </span>
        </button>
        <?php if (isset($_GET['sent'])) : ?>
          <p class="form-note">
            <span data-lang="fa">درخواست شما ثبت شد. به زودی با شما تماس می‌گیریم.</span>
            <span data-lang="en">Request received. We'll contact you soon.</span>
          </p>
        <?php endif; ?>
      </form>
    </div>
  </section>

<?php
get_footer();
