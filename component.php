<?php
$doc = JFactory::getDocument();
$doc->setGenerator('');
unset($doc->_scripts[JURI::root(true) . '/media/system/js/mootools-more.js']);
unset($doc->_scripts[JURI::root(true) . '/media/system/js/mootools-core.js']);
unset($doc->_scripts[JURI::root(true) . '/media/system/js/core.js']);
unset($doc->_scripts[JURI::root(true) . '/media/system/js/modal.js']);
unset($doc->_scripts[JURI::root(true) . '/media/jui/js/jquery.min.js']);
unset($doc->_scripts[JURI::root(true) . '/media/system/js/caption.js']);
unset($doc->_scripts[JURI::root(true) . '/media/jui/js/jquery-noconflict.js']);
unset($doc->_scripts[JURI::root(true) . '/media/jui/js/bootstrap.min.js']);
unset($doc->_scripts[JURI::root(true) . '/media/jui/js/jquery-migrate.min.js']);
$this->_script['text/javascript'] = preg_replace('%jQuery\(window\).on\(\'load\',\s*function\(\)\s*\{\s*new\s*JCaption\(\'img.caption\'\)\;\s*\}\)\;\s*%', '', "");

//scripts
$doc->addScript(JURI::base(). '/templates/' . $this->template . '/js/app.js', 'text/javascript');

//styles
$doc->addStyleSheet(JURI::base(). '/templates/' . $this->template . '/css/style.min.css', $type = 'text/css', $media = 'screen,projection');



$app = JFactory::getApplication();
$menus = $app->getMenu();
$activeMenu = $menus->getActive();
//echo JFactory::getApplication()->getMenu()->getActive()->menu_anchor_css;
$cls = $activeMenu->params->get('menu-anchor_css');
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<jdoc:include type="head" />
</head>
<jdoc:include type="component" />
</html>
