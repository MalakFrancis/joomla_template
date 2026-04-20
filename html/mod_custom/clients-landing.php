<?php defined('_JEXEC') or die; ?>
    <!-- clients section-->
    <section class="clients clients-landing">
        <div class="clients__item" data-paroller-factor="-0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out"><img src="<?php echo JURI::base(); ?>templates/r9//images/furnitures/lamp-2-long.png" alt="Lamp"></div>
        <div class="clients__content">
            <h3 class="clients__title">Who did we serve
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 186.268 10.205">
                    <g transform="translate(1023.828 -3564)">
                        <line class="sec-title-line-1" x2="161.632" transform="translate(-1011.809 3569.051)"></line>
                        <g class="sec-title-line-1" transform="translate(-1018.726 3564) rotate(45)">
                            <rect class="sec-title-line-2" width="7.216" height="7.216"></rect>
                            <rect class="sec-title-line-3" x="0.5" y="0.5" width="6.216" height="6.216"></rect>
                        </g>
                        <g class="sec-title-line-1" transform="translate(-842.663 3564) rotate(45)">
                            <rect class="sec-title-line-2" width="7.216" height="7.216"></rect>
                            <rect class="sec-title-line-3" x="0.5" y="0.5" width="6.216" height="6.216"></rect>
                        </g>
                    </g>
                </svg>
            </h3>
              <?php
              $images = "clients-landing";
              $logos_path = JPATH_BASE."/images/portfolios/".$images;
              $logos = JFolder::files($logos_path, $filter = '.', false, false);
              ?>
              <div class="logos-landing">
                <div class="swiper-container">
                    <div class="swiper-wrapper">
                        <?php foreach ($logos as $key => $logo_img):
                        if ($key < 15):
                                  $client = explode(".", $logo_img);
                                  $client = $client[0];
                                  if (strpos($client, '-') !== false) {
                                    $client = explode("-", $client);
                                    $client = $client[1];
                                  }
                                  $client = str_replace("_", " ", $client);
                                  ?>
                                  <div class="swiper-slide">
                                      <div class="clients__logo-container">
                                          <img src="<?php echo JURI::base(); ?>images/portfolios/clients-landing/<?php echo $logo_img ?>" alt="Road9 Media Digital Agency Egypt, clients" title="<?php echo $client ?>">
                                          <div class="client_name"><?php echo $client ?></div>
                                      </div>
                                  </div>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
              </div>
        </div>
    </section>
    <!-- clients section end //-->
