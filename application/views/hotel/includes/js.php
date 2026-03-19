	<script src="<?php echo base_url('assets/hotel/js/jquery.js');?>"></script>
    <script src="<?php echo base_url('assets/hotel/js/modernizr.js');?>"></script>
    <script src="<?php echo base_url('assets/hotel/js/easing.js');?>"></script>
    <script src="<?php echo base_url('assets/hotel/js/imagesloaded.js');?>"></script>
    <script src="<?php echo base_url('assets/hotel/js/fitvids.js');?>"></script>
    <script src="<?php echo base_url('assets/hotel/js/yt-player.js');?>"></script>
    <script src="<?php echo base_url('assets/hotel/js/appear.js');?>"></script>
    <script src="<?php echo base_url('assets/hotel/js/magnific-popup/magnific-popup.js');?>"></script>
    <script src="<?php echo base_url('assets/hotel/js/custom-scrollbar/custom-scrollbar.js');?>"></script>
    <script src="<?php echo base_url('assets/hotel/js/flexslider/flexslider.js');?>"></script>
    <script src="<?php echo base_url('assets/hotel/js/kenburns/kenburns.js');?>"></script>
    <script src="<?php echo base_url('assets/hotel/js/swiper/swiper.js');?>"></script>
    <script src="<?php echo base_url('assets/hotel/js/isotope.js');?>"></script>
    <script src="<?php echo base_url('assets/hotel/js/scripts.js');?>"></script>
	
<script>

 $(document).ready(function() {
  $('.readmore').click(function(event){
    var article_num = event.target.dataset.article;

    // window.testEvent = event;
    // Show the additional content
    $(`.${article_num} .show-this-on-click`).slideDown();

    // Toggle the controls
    $(`.${article_num} .readmore`).hide();
    $(`.${article_num} .readless`).show();

    event.preventDefault();
  });

  $('.readless').click(function(event){
    var article_num = event.target.dataset.article;
    
    // Hide the additional content
    $(`.${article_num} .show-this-on-click`).slideUp();

    // Toggle the controls
    $(`.${article_num} .readless`).hide();
    $(`.${article_num} .readmore`).show();

    event.preventDefault();
  });
  
  $('.background-control').click(function(){
    if ($('.post').hasClass('amarillo')) {
      $('.post').removeClass('amarillo');
      $('.background-status').text('article has class amarillo: false!');
    } else {
      $('.post').addClass('amarillo');
      $('.background-status').text('article has class amarillo: true!');
    }
    event.preventDefault();
  });
});

</script>