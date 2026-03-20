<?php
$hero_bg = get_field('hero_background');
$bg_style = '';
if ( ! empty( $hero_bg ) ) {
    $url = esc_url( $hero_bg['url'] );
    $bg_style = "background-image:url('{$url}');background-size:cover;background-position:center;";
}
?>
<div class="bg-primary py-12 md:py-24 text-center" style="<?php echo esc_attr( $bg_style ); ?>">
    <div class="container">
        <div class="inline-flex text-center mb-12">
            <?php 
            $image = get_field('hero_logo');
            if( !empty( $image ) ): ?>
                <img class="transition-all duration-300 max-w-3/4 md:max-w-full mx-auto" src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
            <?php endif; ?>
        </div>
        <h1 class="text-3xl md:text-4xl text-white pb-12"> <?php the_field(selector: 'hero_title'); ?></h1>
        <div class="text-[#D9D9D9] [&_p]:text-xl  [&_p]:pb-6 md:max-w-3/4 mx-auto">
            <?php the_field(selector: 'hero_text'); ?>
        </div>
        <div class="inline-flex text-center pt-6 ">
          <button class="animate-bounce duration-900 cursor-pointer" id="scroll-down">
              <svg width="58" height="58" viewBox="0 0 58 58" fill="none" xmlns="http://www.w3.org/2000/svg">
<circle cx="29" cy="29" r="28.6548" fill="#D9D9D9" stroke="#B8922A" stroke-width="0.690476"/>
<path d="M40.8226 31.832L29.9282 43.8797C29.872 43.9419 29.8053 43.9913 29.7318 44.025C29.6583 44.0587 29.5795 44.076 29.5 44.076C29.4205 44.076 29.3417 44.0587 29.2682 44.025C29.1947 43.9913 29.128 43.9419 29.0718 43.8797L18.1774 31.832C18.0638 31.7064 18 31.5361 18 31.3584C18 31.1808 18.0638 31.0105 18.1774 30.8849C18.2909 30.7593 18.445 30.6887 18.6056 30.6887C18.7662 30.6887 18.9202 30.7593 19.0338 30.8849L28.8948 41.7898V13.9562C28.8948 13.7787 28.9585 13.6084 29.072 13.4829C29.1855 13.3574 29.3395 13.2869 29.5 13.2869C29.6605 13.2869 29.8145 13.3574 29.928 13.4829C30.0415 13.6084 30.1052 13.7787 30.1052 13.9562V41.7898L39.9662 30.8849C40.0798 30.7593 40.2338 30.6887 40.3944 30.6887C40.555 30.6887 40.7091 30.7593 40.8226 30.8849C40.9362 31.0105 41 31.1808 41 31.3584C41 31.5361 40.9362 31.7064 40.8226 31.832Z" fill="#3A3D4A"/>
</svg>
          </button>

        </div>
    </div>
    <!-- .container -->

</div>