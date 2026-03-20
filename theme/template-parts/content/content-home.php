<?php

/**
 * Template part for displaying home page content
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package _bless
 */

?>
<section class="pt-20 py-10" id="landing-page-content">
    <div class="container">
        <div id="welcome-<?php the_ID(); ?>" <?php post_class('dark:text-white'); ?>>
           
           <div class="text-center text-stone-800 pb-6">
             <h2 class="mb-0">Contact Us</h2>
             <p>You can send us a message with the form below or contact us directly.</p>
           </div>
          

            <div class="grid lg:grid-cols-12 items-center gap-2">
                <div class="lg:col-span-7 xl:col-span-6">
 <div <?php trinitygort_content_class('entry-content not-prose'); ?>>
                <header class="entry-header hidden dark:text-white">
                    <?php
                    if (!is_front_page()) {
                        the_title('<h1 class="entry-title">', '</h1>');
                    } else {
                        the_title('<h2 class="entry-title not-prose tracking-tight">', '</h2>');
                    }
                    ?>
                </header>

                <?php
                the_content();

                wp_link_pages(
                    array(
                        'before' => '<div>' . __('Pages:', '_bless'),
                        'after' => '</div>',
                    )
                );
                ?>
            </div>
            <!-- end block -->
                </div>
                 <div class="lg:col-span-5 xl:col-span-6 text-center [&_.wp-post-image]:mx-auto [&_figure]:mb-8">
                      <?php trinitygort_post_thumbnail(); ?>
                      <div class="text-center">
                      
<div class="flex flex-col xl:flex-row gap-6 justify-between xl:justify-center text-black">

<div class="text-center flex  items-center gap-4">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M20 8L12 13L4 8V6L12 11L20 6M20 4H4C2.89 4 2 4.89 2 6V18C2 18.5304 2.21071 19.0391 2.58579 19.4142C2.96086 19.7893 3.46957 20 4 20H20C20.5304 20 21.0391 19.7893 21.4142 19.4142C21.7893 19.0391 22 18.5304 22 18V6C22 5.46957 21.7893 4.96086 21.4142 4.58579C21.0391 4.21071 20.5304 4 20 4Z" fill="#1C3D2E"/>
</svg>

  <a class="hover:text-primary transition-all duration-300 hover:underline" href="mailto:<?php the_field('email'); ?>"><?php the_field('email'); ?></a>
</div>
<div class="text-center flex  items-center gap-4">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M6.62 10.79C8.06 13.62 10.38 15.94 13.21 17.38L15.41 15.18C15.69 14.9 16.08 14.82 16.43 14.93C17.55 15.3 18.75 15.5 20 15.5C20.2652 15.5 20.5196 15.6054 20.7071 15.7929C20.8946 15.9804 21 16.2348 21 16.5V20C21 20.2652 20.8946 20.5196 20.7071 20.7071C20.5196 20.8946 20.2652 21 20 21C15.4913 21 11.1673 19.2089 7.97918 16.0208C4.79107 12.8327 3 8.50868 3 4C3 3.73478 3.10536 3.48043 3.29289 3.29289C3.48043 3.10536 3.73478 3 4 3H7.5C7.76522 3 8.01957 3.10536 8.20711 3.29289C8.39464 3.48043 8.5 3.73478 8.5 4C8.5 5.25 8.7 6.45 9.07 7.57C9.18 7.92 9.1 8.31 8.82 8.59L6.62 10.79Z" fill="#1C3D2E"/>
</svg>

       <span>+
        <?php the_field('phone'); ?>
       </span>
</div>
</div>
                      
                       

                       


                             <?php 
                $link = get_field('social_link');
                if ($link && isset($link['url'])): ?>
                    <a href="<?php echo esc_url($link['url']); ?>"
                    target="<?php echo esc_attr($link['target'] ?? '_self'); ?>"
                    class="btn">
                        <?php echo esc_html($link['title']); ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="ml-16!"><path fill="currentColor" d="M4 12h12.25L11 6.75l.66-.75l6.5 6.5l-6.5 6.5l-.66-.75L16.25 13H4z"/></svg>
                    </a>
                <?php endif; ?>


              <div class="mt-6 text-left xl:text-center">
                  <a class="inline-flex group" href="<?php echo esc_attr( get_field('social_link') ); ?>">





<?php 
$image = get_field('social_link_image');
if( !empty( $image ) ): ?>
    <img class="group-hover:opacity-60 transition-all duration-300" src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
<?php endif; ?>
                </a>
              </div>



                      </div>
                </div>
            </div>

            <?php if (get_edit_post_link()): ?>

                <?php
                edit_post_link(
                    sprintf(
                        wp_kses(
                            /* translators: %s: Name of current post. Only visible to screen readers. */
                            __('Edit <span class="sr-only">%s</span>', '_bless'),
                            array(
                                'span' => array(
                                    'class' => array(),
                                ),
                            )
                        ),
                        get_the_title()
                    )
                );
                ?>

            <?php endif; ?>

        </div>
    </div>
</section>
<!-- #post-<?php the_ID(); ?> -->