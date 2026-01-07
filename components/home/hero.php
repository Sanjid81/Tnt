<?php
$fields = get_query_var('fields', []);
$bg_url = !empty($fields['bg_image']) ? esc_url(wp_get_attachment_image_url($fields['bg_image'], 'full')) : '';
?>

<section class="relative h-screen w-full overflow-hidden">

    <!-- Background Image -->
    <div class="absolute inset-0 bg-cover bg-center"
         style="background-image: url('<?php echo $bg_url; ?>');">
        <div class="absolute inset-0 bg-black/60"></div>
    </div>

    <!-- Content -->
    <div class="relative z-10 h-full max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 flex flex-col justify-center">
        <div class="max-w-3xl">

            <!-- Heading -->
            <h1 class="text-white text-5xl sm:text-6xl lg:text-7xl font-bold leading-tight mb-8">
                <?php echo esc_html($fields['heading'] ?? ''); ?>
            </h1>

            <!-- Buttons -->
            <div class="flex flex-wrap gap-4 mb-12">

                <?php if (!empty($fields['btn_one_text'])) : ?>
                    <a href="<?php echo esc_url($fields['btn_one_link'] ?? '#'); ?>"
                       class="bg-red-600 hover:bg-red-700 text-white font-semibold px-8 py-4 rounded transition duration-300 flex items-center gap-2">
                        <?php echo esc_html($fields['btn_one_text']); ?>
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                  clip-rule="evenodd"/>
                        </svg>
                    </a>
                <?php endif; ?>

                <?php if (!empty($fields['btn_two_text'])) : ?>
                    <a href="<?php echo esc_url($fields['btn_two_link'] ?? '#'); ?>"
                       class="border-2 border-white text-white hover:bg-white hover:text-gray-900 font-semibold px-8 py-4 rounded transition duration-300 flex items-center gap-2">
                        <?php echo esc_html($fields['btn_two_text']); ?>
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                  clip-rule="evenodd"/>
                        </svg>
                    </a>
                <?php endif; ?>

            </div>

            <!-- Bottom Text -->
            <div class="max-w-md">
                <p class="text-white text-sm sm:text-base leading-relaxed">
                    <?php echo esc_html($fields['description'] ?? ''); ?>
                </p>
            </div>

        </div>
    </div>
</section>
<?php
        
