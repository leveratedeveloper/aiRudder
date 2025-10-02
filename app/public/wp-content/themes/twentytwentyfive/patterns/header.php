<?php
/**
 * Title: Header
 * Slug: twentytwentyfive/header
 * Categories: header
 * Block Types: core/template-part/header
 * Description: Site header with site title and navigation.
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_Five
 * @since Twenty Twenty-Five 1.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"20px","bottom":"20px","right":"40px","left":"40px"}}},"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group alignfull" style="padding:20px 40px; display:flex; align-items:center; justify-content:space-between;">

    <!-- Logo -->
    <!-- wp:site-logo {"width":120,"shouldSyncIcon":true} /-->

    <!-- Navigation -->
    <!-- wp:navigation {"overlayBackgroundColor":"base","overlayTextColor":"contrast","layout":{"type":"flex","justifyContent":"center","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"30px"}}} /-->

    <!-- CTA Button -->
    <!-- wp:buttons -->
    <div class="wp-block-buttons">
        <!-- wp:button {"backgroundColor":"primary","textColor":"background","style":{"border":{"radius":"30px"},"typography":{"fontWeight":"600"}},"className":"is-style-fill"} -->
        <div class="wp-block-button is-style-fill">
            <a class="wp-block-button__link has-background-color has-primary-background-color wp-element-button" style="border-radius:30px;font-weight:600;">Get a Demo</a>
        </div>
        <!-- /wp:button -->
    </div>
    <!-- /wp:buttons -->

</div>
<!-- /wp:group -->

