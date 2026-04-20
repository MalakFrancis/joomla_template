<?php
$attribs = json_decode($this->item->attribs, true);
$pageblocks = !empty($attribs['pageblocks']) ? $attribs['pageblocks'] : array();

foreach ($pageblocks as $block) {
    $type = !empty($block['type']) ? $block['type'] : '';

    if ($type === 'image') {
        echo $block['title'];
        echo $block['intro'];
        echo $block['image'];
    }

    if ($type === 'video') {
        echo $block['title'];
        echo $block['intro'];
        echo $block['video_file'];
        echo $block['video_url'];
    }

    if ($type === 'slider') {
        $itemsPerSlide = !empty($block['items_per_slide']) ? (int) $block['items_per_slide'] : 1;
        $sliderImages = !empty($block['slider_images']) ? $block['slider_images'] : array();
        $slides = array_chunk($sliderImages, max(1, $itemsPerSlide));

        foreach ($slides as $slide) {
            foreach ($slide as $img) {
                echo $img['image'];
            }
        }
    }
}
?>