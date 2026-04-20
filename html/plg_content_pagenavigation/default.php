<?php
defined('_JEXEC') or die;

$db = JFactory::getDBO();
if ($location == 0){
	$nextid = $rows[$location+1]->id;
	$db->setQuery('SELECT #__content.attribs FROM #__content WHERE #__content.id ='.$db->quote($nextid).' or #__content.id ='.$db->quote($nextid));
	$attribs = $db->loadObjectList();
	$nextatts = json_decode($attribs[0]->attribs);
}elseif($location == count($rows)-1){
	$previd = $rows[$location-1]->id;
	$nextid = $rows[$location+1]->id;
	$db->setQuery('SELECT #__content.attribs FROM #__content WHERE #__content.id ='.$db->quote($previd).' or #__content.id ='.$db->quote($nextid));
	$attribs = $db->loadObjectList();
	$prevatts = json_decode($attribs[0]->attribs);
}else{
	$previd = $rows[$location-1]->id;
	$nextid = $rows[$location+1]->id;
	$db->setQuery('SELECT #__content.attribs FROM #__content WHERE #__content.id ='.$db->quote($previd).' or #__content.id ='.$db->quote($nextid).'ORDER BY #__content.ordering DESC');
	$attribs = $db->loadObjectList();
	$prevatts = json_decode($attribs[1]->attribs);
	$nextatts = json_decode($attribs[0]->attribs);
}
$caturl = JRoute::_(ContentHelperRoute::getCategoryRoute($rows[0]->catid));
?>
<div class="pager pagenav w-100 row p-0 m-0">
<?php if ($row->prev) :
	$item = $rows[$location-1];
	$title = $item->title;
	$link = $row->prev;
	if ($prevatts->apps_background_small){
		$pimg = $prevatts->apps_background_small;
	}elseif ($prevatts->web_thumb){
		$pimg = $prevatts->web_thumb;
	}elseif ($prevatts->branding_thumb){
		$pimg = $prevatts->branding_thumb;
	}elseif ($prevatts->digital_cover){
		$pimg = $prevatts->digital_cover;
	}
	?>
	<a href="<?php echo $link ?>" class="d-none d-sm-flex col-12 col-sm-6 moreitem h-100 p-0 m-0" style="background-image: url('<?php echo JURI::base(); ?><?php echo $pimg ?>')">
		<span>Prev</span>
		<h4><?php echo $title ?></h4>
	</a>
<?php endif; ?>



<!-- back to all items (category) -->
<?php if (!$row->prev): ?>
	<a href="<?php echo $caturl ?>" class="d-none d-sm-flex col-12 col-sm-6 back-to-parent moreitem h-100 p-0 m-0">
		<span>Back to all projects</span>
		<!-- <h4><?php echo $title ?></h4> -->
	</a>
<?php endif; ?>


<?php if ($row->next) :
	$item = $rows[$location+1];
	$title = $item->title;
	$link = $row->next;
	if ($nextatts->apps_background_small){
		$nimg = $nextatts->apps_background_small;
	}elseif ($nextatts->web_thumb){
		$nimg = $nextatts->web_thumb;
	}elseif ($nextatts->branding_thumb){
		$nimg = $nextatts->branding_thumb;
	}elseif ($nextatts->digital_cover){
		$nimg = $nextatts->digital_cover;
	}
	?>
	<a href="<?php echo $link ?>" class="col-12 col-sm-6 moreitem more-next h-100 p-0 m-0" style="background-image: url('<?php echo JURI::base(); ?><?php echo $nimg ?>')">
		<span>Next</span>
		<h4><?php echo $title ?></h4>
	</a>
<?php endif; ?>

<!-- back to all items (category) -->
<?php if (!$row->next): ?>
	<a href="<?php echo $caturl ?>" class="d-sm-flex col-12 col-sm-6 back-to-parent moreitem h-100 p-0 m-0">
		<span>Back to all projects</span>
		<!-- <h4><?php echo $title ?></h4> -->
	</a>
<?php endif; ?>

</div>
