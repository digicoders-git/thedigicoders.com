<?php
if (!isset($placements)) {
	$CI_sb = &get_instance();
	$CI_sb->load->model('Placement_model');
	$placements = $CI_sb->Placement_model->get_placements(array('sort' => 'latest'), 12, 0);
}
if (!empty($placements)) {
	include(APPPATH . 'views/Home/include/placement_card_styles.php');
	$CI_sb_ref = &get_instance();
	$CI_sb_ref->load->model('Placement_model');
	$placement_model = $CI_sb_ref->Placement_model;
	?>
	<div class="sidebar-swiper-container pl-sidebar-swiper-wrap">
		<div class="swiper side-placement-swiper">
			<div class="swiper-wrapper">
				<?php foreach ($placements as $row): ?>
					<div class="swiper-slide">
						<?php include(APPPATH . 'views/Home/include/placement_card.php'); ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
	<?php
}
?>
