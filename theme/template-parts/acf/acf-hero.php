<?php
$hero_bg = get_field('hero_background');
$bg_style = '';
if ( ! empty( $hero_bg ) ) {
    $url = esc_url( $hero_bg['url'] );
    $bg_style = "background-image:url('{$url}');background-size:cover;background-position:center;";
}
?>
<div class="bg-primary py-32 text-center" style="<?php echo esc_attr( $bg_style ); ?>">
    <div class="container">
        <div class="inline-flex text-center mb-12">
            <?php 
            $image = get_field('hero_logo');
            if( !empty( $image ) ): ?>
                <img class="transition-all duration-300 max-w-3/4 md:max-w-full mx-auto" src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
            <?php endif; ?>
        </div>
        <h1 class="text-4xl text-white pb-12"> <?php the_field(selector: 'hero_title'); ?></h1>
        <div class="text-[#D9D9D9] [&_p]:text-xl  [&_p]:pb-6 max-w-3/4 mx-auto">
            <?php the_field(selector: 'hero_text'); ?>
        </div>
        <div class="pt-6">
            add scroll icon...
        </div>
    </div>
    <!-- .container -->

</div>