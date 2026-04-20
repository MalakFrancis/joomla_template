<?php defined('_JEXEC') or die;
function limit_words($words, $limit, $append = ' &hellip;') {
       $limit = $limit+1;
       $words = explode(' ', $words, $limit);
       array_pop($words);
       $words = implode(' ', $words) . $append;
       return $words;
}
?>
<div class="swiper-container related-item-swiper">
    <div class="swiper-wrapper">
    	<?php foreach ($list as $key => $item): 
    		$title = $item->title;
    		$images = json_decode($item->images);
    		$img = $images->image_intro;
    		$text = $item->introtext;
    		$text = limit_words($item->introtext, 50);
    		?>
	        <div class="swiper-slide">
	            <div class="article-item-wrap">
	                <div class="article-item-img">
	                    <div class="article-item-img-contain"
	                        style="background-image: url('images/blog/blog-4.jpg')">

	                    </div>
	                </div>
	                <div class="article-item-data">
	                    
	                    <div>
	                        <h3 class="brochure__title">How to choose a web design company in Egypt
	                            in 2018</h3>
	                        <p>Every business owner whether for large, medium or small companies
	                            searches for
	                            creating a
	                            perfect website with a unique design to achieve the company’s
	                            objectives by
	                            attracting
	                            the attention of each visitor to his website.</p>
	                        <a class="brochure__view-more">Read More</a>
	                    </div>

	                </div>
	            </div>
	        </div>
    	<?php endforeach; ?>
    </div>
    <div class="swiper-pagination"></div>
    <div class="swiper-button-prev swiper-button-black"></div>
    <div class="swiper-button-next swiper-button-black"></div>
</div>