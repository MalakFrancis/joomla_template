<?php defined('_JEXEC') or die;
function limit_words($words, $limit, $append = ' &hellip;') {
       $limit = $limit+1;
       $words = explode(' ', $words, $limit);
       array_pop($words);
       $words = implode(' ', $words) . $append;
       return $words;
}
?>
<!-- ARTICLES SEC-->
<section class="py-5" id="articles-section">
	<div class="related-item-contain pt-5">
	    <div class="related-item-wrap">
	        <div class="related-item-head">
	            <h2><?php echo $module->title ?></h2>
	        </div>
		<div class="swiper-container swiper related-item-swiper newslider" id="articles-section" data-slides-desktop="2" data-slides-tablet="2" data-slides-mobile="1" data-autoplay="0" data-loop="0" data-speed="3000">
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
		</div>
	</div>
</section>