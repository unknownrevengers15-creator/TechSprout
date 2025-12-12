<?php

/**
 * The template for displaying the footer
 *
 * Contains footer content and the closing of the #main and #page div elements.
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */
?>

<!-- footer start  -->
<footer>
  <div class="footer-top">
    <div class="container">
      <div class="row">
        <div class="col-lg-3 col-sm-6">
          <div class="foot-logo-box">
            <div class="logo">
              <?php $footer_logo = get_field('footer_logo', 2); ?>
              <a href="<?php echo home_url(); ?>"><img src="<?php echo $footer_logo['url']; ?>" alt="<?php echo $footer_logo['alt']; ?>" width="<?php echo $footer_logo['width']; ?>" height="<?php echo $footer_logo['height']; ?>"></a>
            </div>
            <?php echo get_field('footer_content', 2); ?>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6">
          <div class="foot-links">
            <h4><?php echo get_field('footer_nav_heading_1', 2); ?></h4>
            <?php
            wp_nav_menu(array(
              'theme_location' => 'footer-menu',
            ));
            ?>

          </div>
        </div>
        <div class="col-xxl-4 col-xl-3 col-lg-3 col-sm-6">
          <div class="foot-links foot-link-sub">
            <h4><?php echo get_field('footer_nav_heading_2', 2); ?></h4>
            <?php
            wp_nav_menu(array(
              'theme_location' => 'footer-second-menu',
            ));
            ?>

          </div>
        </div>
        <div class="col-xxl-2 col-xl-3 col-lg-3 col-sm-6">
          <div class="foot-links">
            <h4><?php echo get_field('footer_nav_heading_3', 2); ?></h4>
            <ul>
              <li>
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                  <rect width="24" height="24" fill="url(#pattern0_131_1375)" />
                  <defs>
                    <pattern id="pattern0_131_1375" patternContentUnits="objectBoundingBox" width="1" height="1">
                      <use xlink:href="#image0_131_1375" transform="scale(0.0416667)" />
                    </pattern>
                    <image id="image0_131_1375" width="24" height="24" preserveAspectRatio="none" xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAAAXNSR0IArs4c6QAAAnBJREFUSEu1VdFx2kAQ3buT/p1/dEgVBHeAK4hdQewK7FRAqMBQAaYC4gogFYRUcCDxH/6RbqPH3GmEBIxx4psBhmP13u6+t4ugDz7ig/HpJIEx5oqIelLKnhDiMxHhO177I4T4ba1dWWuXSZIsTiXaIjDG9JVSX4UQtzXALRGtmBmfAAdRXP+dmX8URTFMkmRVJ6sIkLFSauKAt0KILTNf5XmeJEmyB24ePBOG4S/EufiYmV/qRBXBZrMx5Y/Iapjn+Ugp9Syl7Hc6neScTnjOWrsAaBAE90Q0IKJlFEXX+2rxlqbpvRBiwswPWusXdze5hEBr/eCeuy01m1lrv3W73ZEnmEFMn60xpucqiN9SAbTJ8/zO999XBVJPMIdwzDwmIgjcRzYQTmt9d65FWZaNiOjRxcNNU2Dgu9b6pqrAiYv7JRG9QgeIm2XZIzPDUa3DzK9ogzEmVkr1pZQDpyOSW1QE6/X6CV4vimLa9HSapqiuV5KAuDr+DiD1e29zIvoJPc9OMmwYBMEcPW4CgVhKGe92u5um94/OQSMLAKOvT7i31g7RinoMqpZSPrveH3j/JIHLuAImorHX4sSgofcDIQT8j763iKoWQcwy6LsDagG73iIGa2Lq5wXxTuSKyM9ANWhuQPZWzfMcPT1YDX4Qy5b5FRK7uIMlB6IwDOdYgl6zqgKI5r3bbIcX1A9dWe0fZ8PWjDRx3koww/BFUfQJ5G5SqyzrCb2LAP2HXUsxsbL3/wv1vfXPBE4jOAUrYFsUxfjUn8y7Kji3i47pVdfyQINjK+ES8L0t3Vppucjtoy+XAh6L90vwYA7+B/AxjL/nsbQo/llVRAAAAABJRU5ErkJggg==" />
                  </defs>
                </svg>
                <a href="tel:<?php echo get_field('telephone_number', 2); ?>"><?php echo get_field('telephone_number', 2); ?></a>
              </li>
              <li>
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                  <rect width="24" height="24" fill="url(#pattern0_131_1378)" />
                  <defs>
                    <pattern id="pattern0_131_1378" patternContentUnits="objectBoundingBox" width="1" height="1">
                      <use xlink:href="#image0_131_1378" transform="scale(0.0416667)" />
                    </pattern>
                    <image id="image0_131_1378" width="24" height="24" preserveAspectRatio="none" xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAAAXNSR0IArs4c6QAAAnZJREFUSEu1Vd1x2kAQvj3B8BpXEEsnmOEpuIJABbYrCFRguwKgAuMKMBXYqQBSQfATM6CTnArCq4S4zazmjjnOwgFnohe432+/b3e/A/afP/jI/VEUXQFAGxHnm81m1mw2Xw/dsweQJElfKXVub0bEH2EYPtpzq9WqzTm/IRDG2CdEfMyybFgGtAOIoqjLOe8j4sy+DACulFK9MAyfy6I052gtz/PrRqMx3ztvBlLKMUUjhLi2N0gpRwDwJQiCzntySikHAHCT53nHBtkx0ABMCNFz5fA8bwoAZ77vr2nN5CDLspEtiw7mEgAuzN6/AtCFcRz/BoCh7/sjGlMOPM/rM8baADDwfX9ogorj+CcifhdCDGjOBiCKl0EQXLhSaPpfXZmICed8jIgTIcStBf4EAD6xcJN8HwTBmQ2QJAlVyRPlpwxcs5lut9tOvV4vCoQYK6XuqPp2AIvF4rxWqyVpmvpGVxMhY+w1z/OeWyGWLFNEfDEspJQU0C8a7/WBq5+pDEP3UBVRIIi4Ngzs8R6AudDIpOUxSSs0PvVzO5n0Tox+VtKmSqluGIaTfwKgw2Wy6Lk+ANyZUtU5I62ZUurhkCe9MTtLlpnddBYI1fcDIpJ0ZAtr7UnkYTOl1MT2rlI3XS6XrUqlQt07sptIl2RhKXRxmqYdU3HaAL8BQNdmetCutYmN3U7VVtGlX9dltcQUwM5y3n0PrE59PmTHJV1/PAAd1smc6mQOy6J23Pc0AMvOCzvWSS2qpqyzXVc+6ckkNtVqtXjNGGMtAmOMzamL9X9GD5TtvCcB2FJosBYAENBns8Y5fzG9smfXp3bosfs/zOBYgD+L/o8oRXELtAAAAABJRU5ErkJggg==" />
                  </defs>
                </svg>
                <a href="tel:<?php echo get_field('phone_number', 2); ?>"><?php echo get_field('phone_number', 2); ?></a>
              </li>
              <li>
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                  <rect width="24" height="24" fill="url(#pattern0_131_1381)" />
                  <defs>
                    <pattern id="pattern0_131_1381" patternContentUnits="objectBoundingBox" width="1" height="1">
                      <use xlink:href="#image0_131_1381" transform="scale(0.0416667)" />
                    </pattern>
                    <image id="image0_131_1381" width="24" height="24" preserveAspectRatio="none" xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAAAXNSR0IArs4c6QAAAT1JREFUSEvtlc1xgzAQhZ/ABTgNSOhIF04noYLEFRgqSFJB3EnciZAuHMMFfMCgjGTkIfGAfwjjGU90Y7S7b9+nnYVg4kMmro87EhBKPXnAK4D5SGxpAySc0rWpc0AklRIAgpHFXXrOKH34LaDtrdbrsiyTMAzTS8RElgWkqj4IsDB5jFLbfNfBXmB/cmidMMbezhGRUr6AkFUXb69AA0QeYIINrrQsisc+N0KIBfH9Vdt12tR15Pn+56ADoyyEmHuzWQytn60DQt6b3S7mnOfmc+heKmVJ9DpwF7ZQlgVeVZmOrBszHQZfO22BBja6rhPO+cahvEjgkHTMuPeNrhLouIk1wLZFEfW9y9UC50yTifkXOEnqpoi+/mCTOocpo5T/2EXtunYr4iSKgYC8AZZH63pMxaHcO/plToXoGwmIyhlX4aEfAAAAAElFTkSuQmCC" />
                  </defs>
                </svg>
                <a href="mailto:<?php echo get_field('email_address', 2); ?>"><?php echo get_field('email_address', 2); ?></a>
              </li>
            </ul>
            <div class="foot-social">
              <?php
              if (get_field('footer_social_sec', 2)) {
                while (has_sub_field('footer_social_sec', 2)) {
              ?>
                  <a target="_blank" href="<?php echo get_sub_field('link'); ?>"><i class="<?php echo get_sub_field('font_awesome_class'); ?>"></i></a>
              <?php
                }
              }
              ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="container">
      <div class="footer-bottom-content">
        <p>Copyright <?php echo date('Y'); ?> <a href="<?php echo home_url(); ?>"><?php echo get_field('website_name', 2); ?></a>. <?php echo get_field('all_rights_text', 2); ?></p>
        <ul>
          <?php
          if (get_field('footer_bottom_sec', 2)) {
            while (has_sub_field('footer_bottom_sec', 2)) {
          ?>
              <li><a href="<?php echo get_sub_field('footer_bottom_nav_link'); ?>"><?php echo get_sub_field('footer_bottom_nav_name'); ?></a></li>
          <?php
            }
          }
          ?>
        </ul>
      </div>
    </div>
  </div>
</footer>
<!-- footer end  -->

<!-- back-to-top start  -->
<div class="back_to_top">
  <a id="back-to-top" style="display: inline;">
    <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="20" height="30" x="0" y="0" viewBox="0 0 32 32" style="enable-background:new 0 0 512 512" xml:space="preserve" class="">
      <g>
        <path d="M16.71 15.29a1 1 0 0 0-1.42 0l-10 10a1 1 0 0 0 1.42 1.42l9.29-9.3 9.29 9.3a1 1 0 0 0 1.42 0 1 1 0 0 0 0-1.42z" fill="#000000" opacity="1" data-original="#000000" class=""></path>
        <path d="M6.71 16.71 16 7.41l9.29 9.3a1 1 0 0 0 1.42 0 1 1 0 0 0 0-1.42l-10-10a1 1 0 0 0-1.42 0l-10 10a1 1 0 0 0 1.42 1.42z" fill="#000000" opacity="1" data-original="#000000" class=""></path>
      </g>
    </svg>
  </a>
</div>
<!-- back-to-top end  -->

<?php wp_footer(); ?>
</body>

</html>