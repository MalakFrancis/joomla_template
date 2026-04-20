<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_menu
 *
 * @copyright   Copyright (C) 2005 - 2019 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

$attributes = array();

$datatarget = $item->params->get('data-target');

if ($item->anchor_title)
{
	$attributes['title'] = $item->anchor_title;
}

if ($item->anchor_css)
{
	$attributes['class'] = $item->anchor_css;
}

if ($item->anchor_rel)
{
	$attributes['rel'] = $item->anchor_rel;
}

$linktype = $item->title;

if ($item->menu_image)
{
	if ($item->menu_image_css)
	{
		$image_attributes['class'] = $item->menu_image_css;
		$linktype = JHtml::_('image', $item->menu_image, $item->title, $image_attributes);
	}
	else
	{
		$linktype = JHtml::_('image', $item->menu_image, $item->title);
	}

	if ($item->params->get('menu_text', 1))
	{
		$linktype .= '<span class="image-title">' . $item->title . '</span>';
	}
}

if ($item->browserNav == 1)
{
	$attributes['target'] = '_blank';
	$attributes['rel'] = 'noopener noreferrer';

	if ($item->anchor_rel == 'nofollow')
	{
		$attributes['rel'] .= ' nofollow';
	}
}
elseif ($item->browserNav == 2)
{
	$options = 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,' . $params->get('window_open');

	$attributes['onclick'] = "window.open(this.href, 'targetWindow', '" . $options . "'); return false;";
}

//echo JHtml::_('link', JFilterOutput::ampReplace(htmlspecialchars($item->flink, ENT_COMPAT, 'UTF-8', false)), $linktype, $attributes);
?>

<a href="<?php echo $item->flink ?>" class="<?php echo $class ?> <?php echo $item->anchor_css ?>" title="<?php echo $item->anchor_title ?>" <?php if ($datatarget != ""): ?>data-target="<?php echo $datatarget ?>"<?php endif; ?>>
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 109.928 62.641">
	<g transform="translate(-905.5 -208.476)">
		<text class="overlay__list-svg--1" transform="translate(960 247)">
			<tspan x="0" y="0"><?php echo $item->title; ?></tspan>
		</text>
		<g class="overlay__list-svg--2" transform="translate(347.741 -22.72)">
			<path class="overlay__list-svg--3" d="M99.025,2.527C100.213-.06,103.514,0,103.514,0a5.67,5.67,0,0,1,5.414,5.9,5.67,5.67,0,0,1-5.414,5.9H63.348s-9.238-1-9.238-10.2c0,9.2-9.2,10.269-9.2,10.269H5.414A5.67,5.67,0,0,1,0,5.963,5.67,5.67,0,0,1,5.414.068S8.715.008,9.9,2.594" transform="translate(667.187 293.335) rotate(180)"></path>
			<g transform="translate(651.889 288.011) rotate(180)">
				<path class="overlay__list-svg--4" d="M0,0H25.59" transform="translate(0)"></path>
				<path class="overlay__list-svg--4" d="M0,0H25.59" transform="translate(52.746)"></path>
			</g>
		</g>
	</g>
</svg>
</a>