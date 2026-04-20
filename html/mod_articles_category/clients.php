<?php defined('_JEXEC') or die; ?>
    <!-- clients section-->
    <section class="clients">
        <div class="clients__item" data-paroller-factor="-0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out"><img src="<?php echo JURI::base(); ?>templates/r9//images/furnitures/lamp-2-long.png" alt="Clients lamp"></div>
        <div class="clients__content">
            <h3 class="clients__title">our clients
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
              $images = "clients";
              $logos_path = JPATH_BASE."/images/portfolios/".$images->gallery;
              $logos = JFolder::files($logos_path, $filter = '.', false, false);
              ?>
              <div class="clients__logos">
                <?php foreach ($logos as $key => $logo_img): 
                  $client = explode(".", $logo_img);
                  $client = $client[0];
                  if (strpos($client, '-') !== false) {
                    $client = explode("-", $client);
                    $client = $client[1];
                  }
                  $client = str_replace("_", " ", $client);
                  ?>
                  <div class="clients__logo-container">
                      <img src="<?php echo JURI::base(); ?>images/portfolios/clients/<?php echo $logo_img ?>" alt="Road9 Media Web design and Digital Marketing Agency Egypt, client" title="<?php echo $client ?>">
                  </div>
                <?php endforeach; ?>
              </div>
        </div>
    </section>
    <!-- clients section end //-->