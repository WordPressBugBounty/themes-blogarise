<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @package BlogArise
 */ ?>

<!--==================== Missed ====================-->
<div class="missed">
<?php do_action('blogarise_action_footer_missed_section'); ?>
</div> 
<!-- end missed -->
  <!--==================== FOOTER AREA ====================-->
  <footer class="footer back-img">
    <div class="overlay">     
        <?php do_action('blogarise_action_footer_widget_area'); 
        do_action('blogarise_action_footer_bottom_area'); ?>
      <div class="bs-footer-copyright">
        <?php do_action('blogarise_action_footer_copyright') ;?>                    
      </div> 
    </div>
    <!--/overlay-->
  </footer>
  <!--/footer-->
</div>
<!--/wrapper-->
<?php blogarise_scrolltoup();
do_action('blogarise_action_search_model');
wp_footer(); ?>
</body>
</html>