<?php defined('_JEXEC') or die;
function limit_words2($words, $limit, $append = ' &hellip;') {
       $limit = $limit+1;
       $words = explode(' ', $words, $limit);
       array_pop($words);
       $words = implode(' ', $words) . $append;
       return $words;
}
?>
<!-- ARTICLES SEC-->
<h2 class="brochure__title"><?php echo $module->title ?></h2>
<div class="brochure brochure brochure__bg--orange shadow__md--right-bottom">
<div class="testimonial__slider">
  <div class="swiper-container swiper newslider"               
							 data-slides-desktop="1"
               data-slides-tablet="1"
               data-slides-mobile="1"
               data-autoplay="1000"
               data-loop="1"
               data-speed="2000">
    <div class="swiper-wrapper">
      <?php foreach ($list as $key => $item): 
	$title = $item->title;
	$images = json_decode($item->images);
	$img = $images->image_fulltext;
	$text = $item->introtext;
	$text = limit_words2($item->introtext, 50);
	$text = strip_tags($text);
	$link = $item->link;
	?>
	      <div class="swiper-slide">
	        <figure class="testimonial__card">
	          <figcaption class="testimonal__info">
	            <img class="testimonial__logo" src="<?php echo $img; ?>" alt="<?php echo $title ?>" data-swiper-parallax="-100">
	            <h2 class="testimonial__name whitetitle" data-swiper-parallax="-150"><?php echo $title ?></h2>
	          </figcaption>
	          <blockquote class="testimonial__quote whitetitle" data-swiper-parallax="-250">
	            <p><?php echo $text ?>
	            <a class="more" href="<?php echo $link ?>"><?php echo JText::_("TPL_MORE");?></a></p>
	          </blockquote>
	        </figure>
	      </div>
      <?php endforeach; ?>
    </div>
    <div class="swiper-pagination swiper-pagination-black"></div>
    <div class="swiper-button-prev swiper-button-black"></div>
    <div class="swiper-button-next swiper-button-black"></div>
  </div>
</div>
</div>