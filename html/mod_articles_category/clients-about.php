<?php defined('_JEXEC') or die; ?>
    <!-- clients section-->

    <section class="clients clients-about scrollify__section" data-scrollify-bg-type="color" data-scrollify-bg="#f7f4ef">
        <div class="clients__content p-0 m-0">
            <div class="clients__logos">
                <?php foreach ($list as $key => $item): 
                    $images = json_decode($item->images);
                    $img = $images->image_intro;
                    $title = $item->title;
                    ?>
                <div class="clients__logo-container">
                    <img src="<?php echo $img ?>" alt="<?php echo $title ?>">
                </div>
                <?php endforeach; ?>
                &amp; more..
            </div>
        </div>
    </section>
    <!-- clients section end //-->