<?php defined('_JEXEC') or die;
?>
      
<div class="more-projects__carousel digital-more">
  <div class="swiper-container">
    <div class="swiper-wrapper">
        <?php foreach ($list as $key => $item): 
            $link = $item->link;
            $title = $item->title;
            $atts = json_decode($item->attribs);
            $img = $atts->digital_gallery->digital_gallery0->img;
            $logo = $atts->digital_logo_white;
            $text = $atts->web_client_text;
        ?>
        <div class="swiper-slide my-auto">
            <div class="showcase">
                <div class="more-logo"><img src="<?php echo $logo ?>" alt="<?php echo $title ?>" /></div>
                <a href="<?php echo $link ?>"><img src="<?php echo $img ?>" alt="<?php echo $title ?>"></a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="swiper-pagination"></div>
    <div class="swiper-button-prev swiper-button-white"></div>
    <div class="swiper-button-next swiper-button-white"></div>
  </div>
</div>
