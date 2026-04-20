<?php defined('_JEXEC') or die;
if (!function_exists('optimize_img')) {
    require_once JPATH_ROOT . '/templates/r9/r9_image.php';
}
  $item = $this->item;
  //var_dump($item);
  $caturl = JRoute::_(ContentHelperRoute::getCategoryRoute($item->catid));
  $title = $item->title;
  $images = json_decode($item->images);
  if ($images->image_fulltext){
    $img = optimize_img($images->image_fulltext, 'webp', 1300);
  }else{
    $img = optimize_img($images->image_intro, 'webp', 1300);
  }
  $text = $item->introtext;
  $date = date("d M Y", strtotime($item->publish_up));

use Joomla\CMS\Uri\Uri;
$uri = Uri::getInstance();
$url = $uri->toString();

$document = JFactory::getDocument();

// === OG / Twitter meta ===
$ogDescription = $document->getDescription();
if (empty($ogDescription)) {
    $ogDescription = mb_substr(strip_tags($text), 0, 300);
}

$document->setMetaData('og:type',        'article',           'property');
$document->setMetaData('og:site_name',   'Road9 Media',       'property');
$document->setMetaData('og:title',       $document->getTitle(), 'property');
$document->setMetaData('og:description', $ogDescription,      'property');
$document->setMetaData('og:url',         $url,                'property');
$document->setMetaData('og:image',       $img,                'property');
$document->setMetaData('image',          $img,                'property');

$document->setMetaData('twitter:card',        'summary_large_image');
$document->setMetaData('twitter:site',        '@Road9Media');
$document->setMetaData('twitter:title',       $document->getTitle());
$document->setMetaData('twitter:description', $ogDescription);
$document->setMetaData('twitter:image',       $img);

// === JSON-LD Schema: BlogPosting ===
$datePublished = date('c', strtotime($item->publish_up));
$dateModified  = !empty($item->modified) ? date('c', strtotime($item->modified)) : $datePublished;

$schema = [
    '@context'         => 'https://schema.org',
    '@type'            => 'BlogPosting',
    '@id'              => $url,
    'mainEntityOfPage' => $url,
    'headline'         => $item->title,
    'name'             => $item->title,
    'description'      => mb_substr(strip_tags($text), 0, 300),
    'image'            => $img,
    'datePublished'    => $datePublished,
    'dateModified'     => $dateModified,
    'author'           => [
        '@type' => 'Organization',
        'name'  => 'Road9 Media',
        'url'   => 'https://www.road9.media',
    ],
    'publisher'        => [
        '@type' => 'Organization',
        'name'  => 'Road9 Media',
        'url'   => 'https://www.road9.media',
        'logo'  => [
            '@type' => 'ImageObject',
            'url'   => 'https://www.road9.media/images/road9-logo.png',
        ],
    ],
];
?>
<script type="application/ld+json">
<?php echo json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>
</script>
<main class="inner__main scrollify" role="main">
    <!--BLog main section-->
    <div class="blog-data-contain blog-details-contain">
        <div class="blog-data-wrap">

            <div class="blog-intro-bg" style="background-image: url('<?php echo $img ?>')" data-paroller-direction="vertical" data-paroller-factor="0.2" data-paroller-type="background" data-paroller-transition="all 0.7s ease-out">
            </div>

            <div class="blog-body-wrap container">
                <div class="article-data-wrap" data-paroller-direction="vertical" data-paroller-factor="0.2" data-paroller-type="foreground" data-paroller-transition="all 0.4s ease-out">
                    <div class="article-data">
                        <div class="inner__frame">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 145.064 31.002">
                                <g class="contact-link-frame-top-1">
                                    <path class="contact-link-frame-top-2"
                                        d="M206.648,18.673l5.782-6.08L206.648.5h-.132L200.7,12.593l5.815,6.08Z"
                                        transform="translate(-134.05)"></path>
                                    <path class="contact-link-frame-top-3"
                                        d="M13.849,11.806C12.23,8.634,7.8,8.7,7.8,8.7a7.286,7.286,0,1,0,.066,14.572H58.192a16.577,16.577,0,0,1,7.633,1.85A11.688,11.688,0,0,1,72.5,35.993h.066A11.6,11.6,0,0,1,79.24,25.122a16.478,16.478,0,0,1,7.633-1.85H137.2A7.286,7.286,0,1,0,137.262,8.7s-4.461-.066-6.047,3.139"
                                        transform="translate(0 -5.49)"></path>
                                </g>
                            </svg>
                        </div>
                        <a href="<?php echo $caturl ?>"><?php echo $item->category_title?></a>
                        <h1 class="brochure__title"><?php echo $title ?></h1>
                        <time><?php echo $date ?></time>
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
                    
                </div>
                <div class="article-details-body">
                    <div class="article-details-body-inner">
						<?php echo $text ?>
                    </div>

                    <div class="blog-details-social-media sharebtns">
                        <a class="fblink">
                            <img src="<?php echo JURI::base(); ?>templates/r9/images/icons/facebook-orange.svg" class="facebook-icon">
                        </a>
                        <a class="twlink">
                            <img src="<?php echo JURI::base(); ?>templates/r9/images/icons/twitter-orange.svg" class="twitter-icon">
                        </a>
                        <a class="lnlink">
                            <img src="<?php echo JURI::base(); ?>templates/r9/images/icons/linkedin-orange.svg" class="googlePlus-icon">
                        </a>
                    </div>
                    
                </div>

                <div class="related-item-contain">
                    <div class="related-item-wrap">
                        <div class="related-item-head">
                            <h4>Related Articles</h4>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 186.268 10.205">
                                <g transform="translate(1023.828 -3564)">
                                    <line class="sec-title-line-1" x2="161.632"
                                        transform="translate(-1011.809 3569.051)"></line>
                                    <g class="sec-title-line-1" transform="translate(-1018.726 3564) rotate(45)">
                                        <rect class="sec-title-line-2" width="7.216" height="7.216"></rect>
                                        <rect class="sec-title-line-3" x="0.5" y="0.5" width="6.216" height="6.216">
                                        </rect>
                                    </g>
                                    <g class="sec-title-line-1" transform="translate(-842.663 3564) rotate(45)">
                                        <rect class="sec-title-line-2" width="7.216" height="7.216"></rect>
                                        <rect class="sec-title-line-3" x="0.5" y="0.5" width="6.216" height="6.216">
                                        </rect>
                                    </g>
                                </g>
                            </svg>
                        </div>
                        <?php echo JHtml::_('content.prepare', "{loadposition related, none}");?>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- contact us section-->
</main>
