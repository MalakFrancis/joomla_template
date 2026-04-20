<?php defined('_JEXEC') or die; ?>
    <div class="swiper-container">
        <div class="swiper-wrapper pb-3 mb-5">
            <?php foreach ($list as $key => $item): 
                $title = $item->title;
                $text = strip_tags($item->introtext);
                ?>
                <div class="value swiper-slide px-3">
                    <h4 class="brochure__title"><?php echo $title ?></h4>
                </div>
            <?php endforeach;?>
        </div>
<!--         <div class="swiper-pagination swiper-pagination-white swiper-pagination-clickable swiper-pagination-bullets"><span class="swiper-pagination-bullet" tabindex="0" role="button" aria-label="Go to slide 1"></span><span class="swiper-pagination-bullet swiper-pagination-bullet-active" tabindex="0" role="button" aria-label="Go to slide 2"></span></div>
 -->        <div class="swiper-button-next swiper-button-white" tabindex="0" role="button" aria-label="Next slide"></div>
        <div class="swiper-button-prev swiper-button-white" tabindex="0" role="button" aria-label="Prev slide"></div>

    </div>