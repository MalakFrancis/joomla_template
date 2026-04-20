<?php defined('_JEXEC') or die; 
  $item = $this->item;
  $atts = json_decode($item->attribs);
  $title = $item->title;
?>

<main class="single-app scrollify">
  <section class="app-heading section__service scrollify__section">
        <div class="row m-0">
          <div class="col-12 col-md-5 py-5 text-center app-info">
            <div class="app-icon"><img src="<?php echo $atts->apps_icon ?>" alt="<?php echo $title ?>"></div>
            <h1 class="brochure__title"><?php echo $title ?></h1>
            <h2 class="subtitle"><?php echo $atts->apps_type ?></h2>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 145.064 31.002">
              <g transform="translate(145.064 31.002) rotate(180)">
                  <path class="frame-down-1" d="M206.648,18.673l5.782-6.08L206.648.5h-.132L200.7,12.593l5.815,6.08Z" transform="translate(-134.05)" stroke-dasharray="43.891536712646484" style="stroke-dashoffset: 0px;"></path>
                  <path class="frame-down-2" d="M13.849,11.806C12.23,8.634,7.8,8.7,7.8,8.7a7.286,7.286,0,1,0,.066,14.572H58.192a16.577,16.577,0,0,1,7.633,1.85A11.688,11.688,0,0,1,72.5,35.993h.066A11.6,11.6,0,0,1,79.24,25.122a16.478,16.478,0,0,1,7.633-1.85H137.2A7.286,7.286,0,1,0,137.262,8.7s-4.461-.066-6.047,3.139" transform="translate(0 -5.49)" stroke-dasharray="203.6651153564453" style="stroke-dashoffset: 0px;"></path>
              </g>
            </svg>
            <div class="apps_single_intro font-size-sm px-5 "><?php echo $atts->apps_intro ?></div>
            <div class="app_links">

              <?php if ($atts->apps_android): ?>
              <a href="<?php echo $atts->apps_android ?>" target="_blank" title="download <?php echo $title ?> for android" style="background-image:url(<?php echo JURI::base(); ?>templates/r9/images/icons/android.svg)"></a>
          	  <?php endif; ?>
          	  <?php if ($atts->apps_ios): ?>
              <a href="<?php echo $atts->apps_ios ?>" target="_blank" title="download <?php echo $title ?> for iphone"  style="background-image:url(<?php echo JURI::base(); ?>templates/r9/images/icons/apple.svg)"></a>
          	<?php endif; ?>
            </div>
          </div>
          <div class="col-12 col-md-7 text-center py-5 app-visuals">
            <div class="app-screenshot">
              <img src="<?php echo $atts->apps_img ?>" alt="<?php echo $title ?>" />
            </div>
            <div class="app-background">
              <img src="<?php echo $atts->apps_graphic ?>" alt="<?php echo $title ?>">
            </div>
          </div>
        </div>
  </section>

  <?php $k = 1; ?>
  <?php foreach ($atts->apps_features as $key => $feature): ?>
  <section class="section__service scrollify__section app-feature mt-5 mt-sm-0 pt-5 pt-sm-0">
        <div class="row w-100 m-0">
          <div class="col-12 col-sm-4 offset-0 offset-sm-1 my-auto px-5 px-sm-0 pt-5 pb-sm-5 pb-0">
            <div class="app-feature-heading">
              <div class="app-number" data-paroller-factor="-0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out"><?php echo $k ?></div>
              <h3><?php echo $feature->title ?></h3>
            </div>
            <div class="feature-text font-size-sm"><?php echo $feature->text ?></div>
          </div>
          <div class="app-visuals col-12 col-sm-7 text-center pt-0 pb-5 pt-sm-5">
            <div class="app-screenshot">
              <img src="<?php echo $feature->screenshot ?>" alt="<?php echo $title ?>" data-paroller-factor="0.2" data-paroller-factor-sm="0.002" data-paroller-factor-xs="0.002" data-paroller-type="foreground" data-paroller-transition="all 0.5s ease-out" />
            </div>


            <?php if ($feature->background): ?>
              <?php $useragent=$_SERVER['HTTP_USER_AGENT'];

              if(preg_match('/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino/i',$useragent)||preg_match('/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i',substr($useragent,0,4))): ?>
              <?php else: ?>
                <div class="app-background text-right">
                  <img src="<?php echo $feature->background ?>" alt="<?php echo $title ?>" data-paroller-factor="0.3" data-paroller-type="foreground" data-paroller-transition="all 0.5s ease-out" >
                </div>
              <?php endif;?>
            <?php endif; ?>


          </div>
        </div>
  </section>
  <?php
  $k++; 
  endforeach; ?>

  <section class="scrollify__section app-footer text-center">
        <div class="row">
          <div class="col-12 px-auto">
            <div class="app-closure">
              <h4><?php echo $atts->apps_about_title ?></h4>
              <div class="text font-size-sm"><?php echo $atts->apps_about_text ?></div>
            </div>
            <div class="app_links">
              <?php if ($atts->apps_android): ?>
              <a href="<?php echo $atts->apps_android ?>" target="_blank" title="download <?php echo $title ?> for android" style="background-image:url(<?php echo JURI::base(); ?>templates/r9/images/icons/android-big.png)"></a>
          	  <?php endif; ?>
              <?php if ($atts->apps_ios): ?>
              <a href="<?php echo $atts->apps_ios ?>" target="_blank" title="download <?php echo $title ?> for iphone"  style="background-image:url(<?php echo JURI::base(); ?>templates/r9/images/icons/apple-big.png)"></a>
          	  <?php endif; ?>
            </div>
          </div>
        </div>
  </section>
  <section class="scrollify__section item-navigation">
  	<?php echo $this->item->pagination; ?>
  </section>
</main>