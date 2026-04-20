<?php defined('_JEXEC') or die;
?>
      
<div class="more-brands more-projects__carousel">
  <div class="swiper-container">
    <div class="swiper-wrapper mb-5">
        <?php foreach ($list as $key => $item): 
            $link = $item->link;
            $title = $item->title;
            $atts = json_decode($item->attribs);
            $img = $atts->branding_logo;
        ?>
        <div class="swiper-slide my-auto">
          <div class="more-projects__single-project"><a href="<?php echo $link ?>"><img src="<?php echo $img ?>" alt="<?php echo $title ?>"></a></div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="swiper-pagination"></div>
    <div class="swiper-button-prev swiper-button-white"></div>
    <div class="swiper-button-next swiper-button-white"></div>
  </div>
</div>
