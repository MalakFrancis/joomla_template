<?php defined('_JEXEC') or die; 

$document = JFactory::getDocument();
$document->addStyleSheet("https://unpkg.com/aos@2.3.1/dist/aos.css");

?>


    <div class="pt-0 landing-testimonials-container ">
        
             
                <div class="swiper-container">
                    <div class="swiper-wrapper">
                        <?php foreach ($list as $key => $item): 
                            $link = $item->link;
                            $title = $item->title;
                            $atts = json_decode($item->attribs);
                            $images = json_decode($item->images);
                            $img = $images->image_intro;
                            $text = $item->introtext;
                            ?>
                        <div class="swiper-slide">
                            <img src="<?php echo $img ?>" alt="<?php echo $title ?>" />
                            <?php echo $text ?>
                        </div>    
                        <?php endforeach; ?>
                    </div>
                </div>
    <div class="landing-slider-controls landing-testimonials-slider-controls">
        <div class="swiper-button-prev"></div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
    </div>
        
    </div>
