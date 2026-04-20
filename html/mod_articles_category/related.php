<?php defined('_JEXEC') or die;
function limit_words($words, $limit, $append = ' &hellip;') {
       $limit = $limit+1;
       $words = explode(' ', $words, $limit);
       array_pop($words);
       $words = implode(' ', $words) . $append;
       return $words;
}
if (!function_exists('optimize_img')) {
    require_once JPATH_ROOT . '/templates/r9/r9_image.php';
}
?>
<div class="swiper-container swiper related-item-swiper newslider pb-5" id="articles-section" data-slides-desktop="2" data-slides-tablet="2" data-slides-mobile="1" data-autoplay="0" data-loop="0" data-speed="3000">
    <div class="swiper-wrapper">
    	<?php foreach ($list as $key => $item): 
    		$title = $item->title;
    		$images = json_decode($item->images);
				$img = optimize_img($images->image_intro, 'webp', 500);
    		$text = $item->introtext;
    		$text = limit_words($item->introtext, 50);
    		$text = strip_tags($text);
    		$link = $item->link;
    		?>
	        <div class="swiper-slide">
	            <div class="article-item-wrap">
	                <div class="article-item-img">
	                    <div class="article-item-img-contain"
	                        style="background-image: url('<?php echo $img ?>')">
	                    </div>
	                </div>
	                <div class="article-item-data">
	                    
	                    <div>
	                        <h3 class="brochure__title"><?php echo $title ?></h3>
	                        <p><?php echo $text ?></p>
	                        <a href="<?php echo $link ?>" class="brochure__view-more">Read More</a>
	                    </div>

	                </div>
	            </div>
	        </div>
    	<?php endforeach; ?>
    </div>
          <div class="slider-controls">
            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev swiper-button" ></div>
            <div class="swiper-button-next swiper-button" ></div>
          </div>
</div>