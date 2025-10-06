<!--<section class="our-services-sec mx-container">-->
<!--    <div class="our-services-intro custom-width-12">-->
<!--        <span>Our Services</span>-->
<!--        <h2>Services we’re providing to our customers</h2>-->
<!--        <p>We offer a comprehensive range of services designed to meet the unique needs of our customers.-->
<!--            From customized solutions that address specific challenges to expert consultation and advisory services, we aim to guide our clients toward success.</p>-->
<!--        <a class="custom-btn" aria-label="Read more about our services" href="service.php">View All Services</a>-->
<!--    </div>-->
<!--    <div class="our-services-type custom-width-12">-->
<!--        <div class="seo-card custom-width-12" aria-labelledby="seo-title">-->
<!--            <a href="./digital-marketing.php">-->
<!--                <header class="seo-header">-->
<!--                    <h2 id="seo-title">Digital Marketing</h2>-->
<!--                    <img loading="lazy" src="assets/images/serv1.png" alt="SEO service icon" class="seo-icon" />-->
<!--                </header>-->
<!--                <p class="seo-description">-->
<!--                    We leverage innovative strategies to enhance your online presence and drive targeted traffic to your brand.-->


<!--                </p>-->
<!--                <a href="./digital-marketing.php" class="seo-link" role="button"-->
<!--                    aria-label="Learn more about our SEO services" class="learn-more">-->
<!--                    Learn More <i class="fa-solid fa-arrow-right"></i>-->
<!--                </a>-->
<!--            </a>-->
<!--        </div>-->
<!--        <div class="seo-card custom-width-12" aria-labelledby="seo-title">-->
<!--            <a href="./web-development.php">-->
<!--                <header class="seo-header">-->
<!--                    <h2 id="seo-title">Web Development</h2>-->
<!--                    <img loading="lazy" src="assets/images/serv2.png" alt="SEO service icon" class="seo-icon" />-->
<!--                </header>-->
<!--                <p class="seo-description">-->
<!--                    Our web development services focus on creating responsive, user-friendly websites tailored to your business needs.-->

<!--                </p>-->
<!--                <a href="./web-development.php" class="seo-link" role="button"-->
<!--                    aria-label="Learn more about our SEO services" class="learn-more">-->
<!--                    Learn More <i class="fa-solid fa-arrow-right"></i>-->
<!--                </a>-->
<!--            </a>-->
<!--        </div>-->
<!--        <div class="seo-card custom-width-12" aria-labelledby="seo-title">-->
<!--            <a href="./ui-ux-design.php">-->
<!--                <header class="seo-header">-->
<!--                    <h2 id="seo-title">UI/UX Design</h2>-->
<!--                    <img loading="lazy" src="assets/images/serv3.png" alt="SEO service icon" class="seo-icon" />-->
<!--                </header>-->
<!--                <p class="seo-description">-->
<!--                    We prioritize user experience by designing intuitive interfaces that enhance interaction and satisfaction.-->


<!--                </p>-->
<!--                <a href="./ui-ux-design.php" class="seo-link" role="button" aria-label="Learn more about our SEO services" class="learn-more">-->
<!--                    Learn More <i class="fa-solid fa-arrow-right"></i>-->
<!--                </a>-->
<!--            </a>-->
<!--        </div>-->
<!--        <div class="seo-card custom-width-12" aria-labelledby="seo-title">-->
<!--            <a href="./app-development.php">-->
<!--                <header class="seo-header">-->
<!--                    <h2 id="seo-title">App Development</h2>-->
<!--                    <img loading="lazy" src="assets/images/serv4.png" alt="SEO service icon" class="seo-icon" />-->
<!--                </header>-->
<!--                <p class="seo-description">-->
<!--                    Our app development services deliver high-quality, scalable applications for both iOS and Android platforms.-->

<!--                </p>-->
<!--                <a href="./app-development.php" class="seo-link" role="button"-->
<!--                    aria-label="Learn more about our SEO services" class="learn-more">-->
<!--                    Learn More <i class="fa-solid fa-arrow-right"></i>-->
<!--                </a>-->
<!--            </a>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->
<style>
    .btn-wrapper {
  text-align: center !important; /* default (desktop etc.) */

}
.ServiceTitle{
    font-size: 2.2rem;
    line-height: 40px;
    /* width: 80%; */
    color: white;
        margin-top: 0.5rem;
    font-weight: 400;
    align-self: stretch;
}

@media (max-width: 768px) {
  .btn-force {
    display: block !important;   /* pura row le */
    width: fit-content !important; 
    margin-left: 0 !important;   /* left se chipka do */
    text-align: left !important;
  }
  .ServiceTitle{
    font-size: 1.9rem !important;
  }
}
</style>
<section class="our-services-sec bg-white mx-container row">
   <div  class="our-services-intro text-start custom-width-12 col-5">
       <span>Our Services</span>
       <h3 class="testimonial-head" >Services we’re providing to our customers</h3>
       <p>We offer a comprehensive range of services designed to meet the unique needs of our customers.
           From customized solutions that address specific challenges to expert consultation and advisory services, we aim to guide our clients toward success.</p>
     <div class="btn-wrapper">
 <a class="custom-btn "
   aria-label="Read more about our services"
   href="service.php">
   View All Services
</a>

</div>

   </div>
  <div class="our-services-type col-7 custom-width-12">
   <div class="seo-card custom-width-12" style="border:1px solid #550096;background-color:#F7EDFF;" aria-labelledby="seo-title">
      <a href="./digital-marketing.php">
         <header class="seo-header">
            <h2 id="seo-title">Digital Marketing</h2>
            <img loading="lazy" src="assets/images/services/digital.png" alt="SEO service icon" class="seo-icon" />
         </header>
         <p style="margin:15px 0;" class="seo-description">
            Boost your brand visibility and drive targeted traffic with smart digital strategies.
         </p>
         <a href="./digital-marketing.php" class="seo-link learn-more" role="button">Learn More <i class="fa-solid fa-arrow-right"></i></a>
      </a>
   </div>

   <div class="seo-card custom-width-12" style="border:1px solid #E80186;background-color:#FFEFF8;" aria-labelledby="seo-title">
      <a href="./web-development.php">
         <header class="seo-header">
            <h2 id="seo-title">Web Development</h2>
            <img loading="lazy" src="assets/images/services/web.png" alt="SEO service icon" class="seo-icon" />
         </header>
         <p style="margin:15px 0;" class="seo-description">
            We build responsive, user-friendly websites tailored to your business goals.
         </p>
         <a href="./web-development.php" class="seo-link learn-more" role="button">Learn More <i class="fa-solid fa-arrow-right"></i></a>
      </a>
   </div>

   <div class="seo-card custom-width-12" style="border:1px solid #E80186;background-color:#FFEFF8;" aria-labelledby="seo-title">
      <a href="./ui-ux-design.php">
         <header class="seo-header">
            <h2 id="seo-title">UI/UX Design</h2>
            <img loading="lazy" src="assets/images/services/uiux (2).png" alt="SEO service icon" class="seo-icon" />
         </header>
         <p style="margin:15px 0;" class="seo-description">
            We design clean, intuitive interfaces that improve user experience and engagement.
         </p>
         <a href="./ui-ux-design.php" class="seo-link learn-more" role="button">Learn More <i class="fa-solid fa-arrow-right"></i></a>
      </a>
   </div>

   <div class="seo-card custom-width-12" style="border:1px solid #550096;background-color:#F7EDFF;" aria-labelledby="seo-title">
      <a href="./app-development.php">
         <header class="seo-header">
            <h2 id="seo-title">App Development</h2>
            <img loading="lazy" src="assets/images/services/AppDev (2).png" alt="SEO service icon" class="seo-icon" />
         </header>
         <p style="margin:15px 0;" class="seo-description">
            Build powerful, scalable mobile apps for iOS and Android platforms.
         </p>
         <a href="./app-development.php" class="seo-link learn-more" role="button">Learn More <i class="fa-solid fa-arrow-right"></i></a>
      </a>
   </div>
</div>

</section>
