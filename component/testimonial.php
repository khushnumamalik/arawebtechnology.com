<style>
    .testimonial-head{
       width: 85%;
        font-size: 2.2rem;
        font-weight: 700;
        font-family: "Roboto Slab";
        margin-top: 0.5rem;
    }
    @media screen and (max-width:576px) {

   .testimonial-head{
        font-size: 1.9rem;
    }
}
</style>

<section class="testimonial-sec mx-container">
    <div class="testi-content">
        <span>Testimonials</span>
        <h2 class="testimonial-head" >Success Stories from Brands We’ve Helped Grow</h2>
        <p>Discover how we’ve partnered with businesses to achieve their goals and create lasting success. Here's what our clients have to say about working with us.</p>
    </div>
    <div class="testi-content">
        <div class="image-gallery d-md-block d-none" role="region" aria-label="Image Gallery">

            <button class="review-btn" onclick="prevReview()">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
            <button class="review-btn" onclick="nextReview()">

                <i class="fa-solid fa-chevron-right"></i>
            </button>
        </div>
        <div class="test-user-content">
            <b id="reviewhead"></b>
            <p id="reviewText">Ara Web Technologies delivered a stunning, user-friendly website that perfectly met our needs. Highly recommended!
            </p>
            <div>
                <img src="assets/images/test-user1.png" alt="" id="customerImage">
                <p style="display:inline-block;padding-left:1rem" id="client-name">

                    <span id="customerName">John <br>Client</span>
                </p>
            </div>

        </div>
        <div class="indicators my-3 text-center">
            <div class="dot-container" id="dotContainer">
                <!-- Dots will be added dynamically in JavaScript -->
            </div>
        </div>
    </div>
</section>