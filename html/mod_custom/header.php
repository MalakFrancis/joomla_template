<?php defined('_JEXEC') or die;?>
	<nav class="navbar smallnav" id="navbar">
		<div class="container">
			<div class="row menu-row">
				<div class="col-4 col-lg-2 col-xl-3"><a class="navbar-brand" href="<?php echo JURI::base(); ?>"><img src="<?php echo JURI::base(); ?>templates/r9//images/header-logo.webp" alt="Road9 Media"></a></div>
				<div class="col-6 col-lg-7 col-xl-6">
<!--service navigation rendering here -->
				<?php echo JHtml::_('content.prepare', "{loadposition nav, none}");?>
<!--service navigation rendering end -->
				</div>
				<div class="col-4 col-lg-2">
					<?php echo JHtml::_('content.prepare', "{loadposition phone, none}");?>
				</div>
				<div class="col-4 col-lg-1 burger-menu">
					<div class="menu-open"><span></span><span></span></div>
				</div>
			</div>
		</div>
	</nav>
