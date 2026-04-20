<?php defined('_JEXEC') or die; 
$document = JFactory::getDocument();
?>
<!-- WEB DESIGN SERVICE SEC-->
<section class="web_home" id="home-web-design">
      <div class="web_home_projects">
        <div class="swiper newslider px-2 px-sm-3 px-md-4 px-lg-5"
        data-slides-desktop="1" data-slides-tablet="1" data-slides-mobile="1" data-autoplay="9500" data-loop="1">
          <div class="swiper-wrapper">
            <?php foreach ($list as $key => $item): 
            $link = $item->link;
            $title = $item->title;
            $atts = json_decode($item->attribs);
            $img = $atts->web_thumb;
            $text = $atts->web_intro;
            ?>
            <a href="<?php echo $link ?>" class="swiper-slide" target="_blank">
              <div class="slider-image-container">
                <img src="<?php echo $img ?>" />
              </div>
              <div class="slider-info">
                <h3><?php echo $title ?></h3>
                <p><?php echo $text ?></p>
                <span class="project_link">Discover The Project</span>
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
    <!-- the trumpet -->
    <div class="section__service--item trumpet" data-paroller-factor="-0.2" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out"><img src="<?php echo JURI::base(); ?>templates/r9/images/furnitures/trumpet.webp" alt="Corporate websites trumpet"></div>
    <!-- the trumpet end -->

</section>
<!-- WEB DESIGN SERVICE SEC-->