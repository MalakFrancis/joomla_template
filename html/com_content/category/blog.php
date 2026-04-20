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
<main class="inner__main scrollify" role="main">
    <div class="blog-data-contain">
        <div class="blog-data-wrap">
            <div class="blog-intro inner__header">
                <h1 class="inner__title"><?php echo $this->escape($this->params->get('page_heading')); ?></h1>
                <div class="inner__frame">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 145.064 31.002">
                        <g transform="translate(145.064 31.002) rotate(180)">
                            <path class="frame-down-1"
                                d="M206.648,18.673l5.782-6.08L206.648.5h-.132L200.7,12.593l5.815,6.08Z"
                                transform="translate(-134.05)"></path>
                            <path class="frame-down-2"
                                d="M13.849,11.806C12.23,8.634,7.8,8.7,7.8,8.7a7.286,7.286,0,1,0,.066,14.572H58.192a16.577,16.577,0,0,1,7.633,1.85A11.688,11.688,0,0,1,72.5,35.993h.066A11.6,11.6,0,0,1,79.24,25.122a16.478,16.478,0,0,1,7.633-1.85H137.2A7.286,7.286,0,1,0,137.262,8.7s-4.461-.066-6.047,3.139"
                                transform="translate(0 -5.49)"></path>
                        </g>
                    </svg>
                </div>
            </div>
            <div class="blog-body-wrap container">

            	<?php foreach ($this->lead_items as $item) : 
            		$title = $item->title;
            		$images = json_decode($item->images);
            		$img = optimize_img($images->image_intro, 'webp', 550);
            		$text = limit_words($item->introtext, 50);
            		$text = strip_tags($text);
            		$link = JRoute::_(ContentHelperRoute::getArticleRoute($item->slug, $item->catid, $item->language));
            		?>
	                <div class="latest-article-contain" >
	                    <div class="latest-article-wrap">
	                        <div class="article-data-wrap">
	                            <div class="article-data">
	                                <div class="article-inner-data">
	                                    <h5>Latest Article</h5>
	                                    <h2 class="brochure__title"><?php echo $title ?></h2>
	                                    <p>
	                                    	<?php echo $text ?>
	                                    </p>
	                                    <a href="<?php echo $link ?>" id="article-img-before" class="brochure__view-more">Read More</a>
	                                </div>
	                            </div>

	                        </div>
	                        <div class="article-img-wrap">
	                            <div class="article-img" style="background-image: url('<?php echo $img ?>')" data-paroller-direction="vertical" data-paroller-factor="0.2" data-paroller-factor-md="-0.2" data-paroller-factor-sm="-0.2" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
	                            </div>
	                        </div>
	                    </div>
	                </div>
            	<?php endforeach; ?>

                <div class="other-article-contain">
                    <div class="other-article-wrap">
	            	<?php foreach ($this->intro_items as $item) : 
	            		$title = $item->title;
	            		$images = json_decode($item->images);
	            		$img = optimize_img($images->image_intro, 'webp', 500);
	            		$text = limit_words($item->introtext, 50);
	            		$text = strip_tags($text);
	            		$link = JRoute::_(ContentHelperRoute::getArticleRoute($item->slug, $item->catid, $item->language));
	            		?>
                        <div class="article-item-wrap">
                            <div class="article-item-img">
                                <div class="article-item-img-contain"
                                    style="background-image: url('<?php echo JURI::base(); ?><?php echo $img ?>')" >
                                </div>
                            </div>
                            <div class="article-item-data">
                                <div class="line-wrap">
                                    <div class="lineBox"></div>
                                    <div class="lineBetween-wrap"><div class="lineBetween"></div></div>
                                    <div class="lineBox"></div>
                                </div>
                                <div>
                                    <h3 class="brochure__title"><?php echo $title ?></h3>
                                    <p><?php echo $text ?></p>
                                    <a class="brochure__view-more" href="<?php echo $link ?>">Read More</a>
                                </div>

                            </div>
                        </div>
                    <?php endforeach; ?>
                    </div>
                    <div class="other-article-footer">
	<?php if (($this->params->def('show_pagination', 1) == 1 || ($this->params->get('show_pagination') == 2)) && ($this->pagination->get('pages.total') > 1)) : ?>
		<div class="pagination">

			<?php echo $this->pagination->getPagesLinks(); ?> </div>
	<?php endif; ?>
                        <a class="paginationLeft paginationBtn" href="#">

                        </a>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 291.471 60.314">
                            <g transform="translate(40 0.5)">

                                <path class="view-blog-1"
                                    d="M-175.5,8.339V51.976c4.758,0,8.615,3.51,8.615,7.839h273.1c0-4.329,3.857-7.839,8.615-7.839.049,0,.1.006.145.007V8.333c-.049,0-.1.007-.145.007-4.758,0-8.615-3.51-8.615-7.839h-273.1C-166.885,4.829-170.742,8.339-175.5,8.339Z"
                                    transform="translate(136 -0.501)"></path>
                                <path class="view-blog-2"
                                    d="M-179.5,9.644V45.409c4.336,0,7.851,3.2,7.851,7.144H92.315c0-3.945,3.515-5.144,7.851-5.144.045,0,.087.005.132.006V9.638c-.045,0-.087.006-.132.006-4.336,0-7.851-3.2-7.851-7.144H-171.649C-171.649,6.445-175.164,9.644-179.5,9.644Z"
                                    transform="translate(145 2.13)"></path>
                            </g>
                        </svg>
                        <a class="paginationRight paginationBtn" href="#">
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</main>