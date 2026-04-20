<?php defined('_JEXEC') or die; ?>
	<header class="inner__header" id="web-listing-header">
		<div class="inner__item" data-paroller-direction="vertical" data-paroller-factor="-0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
			<h1>
				<img alt="Web Design Service in Egypt, Portfolio" src="<?php echo JURI::base(); ?>templates/r9/images/furnitures/lamp.png">
			</h1>
		</div>
		<?php echo JHtml::_('content.prepare', "{loadposition heading, none}");?>
	</header>

	<main class="inner__main scrollify" id="web-listing-main" role="main">
		
		<?php foreach ($this->items as $i => $item) : 
			$title = $item->title;
			$atts = json_decode($item->attribs);
			$img = $atts->web_thumb;
			$link = JRoute::_(ContentHelperRoute::getArticleRoute($item->slug, $item->catid, $item->language));
			$services = $atts->web_services;
			if ($i % 2 == 0) {
				$side = "left";
				$factor = "-0.1";
			}else{
				$side = "right";
				$factor = "0.1";
			}
			$intro = $atts->web_intro;
			?>
			<div class="portfolio_item portfolio_web scrollify__section px-2 px-sm-3 px-md-4 px-lg-5 mx-0 m-sm-3 m-md-4 m-lg-5" data-paroller-direction="horizontal" data-paroller-factor="<?php echo $factor ?>" data-paroller-type="foreground" data-paroller-transition="all 0.8s ease-out">
			        <a class="newslider" href="<?php echo $link ?>"
			        data-slides-desktop="1" data-slides-tablet="1" data-slides-mobile="1" data-autoplay="0" data-loop="0">
			              <div class="slider-image-container">
			                <img src="<?php echo $img ?>" />
			              </div>
			              <div class="slider-info">
			                <h3 data-aos="fade-up"><?php echo $title ?></h3>
			                <p class="px-xl-5" data-aos-delay="200"><?php echo $intro ?></p>
							<div class="digital_services" data-aos="fade-up">
								<?php foreach ($services as $key => $service):?>
									<div class="digital_service_item">
										<?php echo $service ?>
									</div>
								<?php endforeach; ?>
						    </div>
			                <span class="project_link mt-4">Discover The Project</span>
			              </div>
			        </a>
			      
			</div>
		<?php endforeach; ?>
		
	</main>