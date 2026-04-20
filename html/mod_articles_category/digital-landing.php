<?php defined('_JEXEC') or die; 
?>
<script>
    window.addEventListener('load', function () {
        var sliders = document.querySelectorAll('.swiper.newslider');

        sliders.forEach(function (el) {

            if (el.swiper) {
                el.swiper.destroy(true, true);
            }

            var slidesDesktop = parseInt(el.dataset.slidesDesktop) || 3;
            var slidesTablet  = parseInt(el.dataset.slidesTablet)  || 2;
            var slidesMobile  = parseInt(el.dataset.slidesMobile)  || 1;

            var autoplayDelay = parseInt(el.dataset.autoplay) || 0;
            var loop          = parseInt(el.dataset.loop) || 0;

            var speed         = parseInt(el.dataset.speed) || 1000; // ← NEW

            var autoplayConfig = autoplayDelay
                ? { delay: autoplayDelay, disableOnInteraction: false }
                : false;

            new Swiper(el, {
                slidesPerView: slidesDesktop,
                spaceBetween: 20,
                loop: loop,
                speed: speed,                    // ← NEW
                autoplay: autoplayConfig,
                pagination: {
                    el: el.querySelector('.swiper-pagination'),
                    clickable: true
                },
                navigation: {
                    nextEl: el.querySelector('.swiper-button-next'),
                    prevEl: el.querySelector('.swiper-button-prev')
                },
                breakpoints: {
                    0:   { slidesPerView: slidesMobile },
                    768: { slidesPerView: slidesTablet },
                    992: { slidesPerView: slidesDesktop }
                }
            });
        });
    });
</script>

<section class=" digital_home mty-5 py-5" style="margin: 5rem 0;" id="home-digital-marketing" data-scrollify-bg-type="color" data-scrollify-bg="#332213">



    <div class="digital_home_projects">
            <div class="swiper newslider px-2 px-sm-3 px-md-4 px-lg-5 px-xl-5 px-xxl-5 mx-5 my-2" 
            data-slides-desktop="3" data-slides-tablet="2" data-slides-mobile="1" data-autoplay="2000" data-autoplay-delay="6000" data-loop="1">
              <div class="swiper-wrapper">
                <?php foreach ($list as $key => $item): 
                $link = $item->link;
                $title = $item->title;
                $atts = json_decode($item->attribs);
                $img = $atts->digital_cover;
                $logo = $atts->digital_logo_white;
                $services = $atts->digital_services;
                ?>
                    <a href="<?php echo $link ?>" class="swiper-slide">
                        <div class="slide-container">
                          <div class="slider-image-container">
                            <img alt="<?php echo $title ?>" src="<?php echo $img ?>" />
                          </div>
                          <div class="slider-info">
                            <div class="portfolio_item_logo story-ring">
                                <div class="story-inner">
                                    <img alt="<?php echo $title." logo"; ?>" src="<?php echo $atts->digital_logo ?>" />
                                </div>
                            </div>
                            <h3><?php echo $title ?></h3>
                            <p>Know More</p>
                          </div>
                        </div>
                    </a>
                <?php endforeach; ?>
              </div>
              <div class="slider-controls">
                <div class="swiper-pagination"></div>
                <div class="swiper-button-prev swiper-button-white" ></div>
                <div class="swiper-button-next swiper-button-white" ></div>
              </div>
            </div>
    </div>
</section>