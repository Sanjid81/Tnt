<?php
$lead_text = get_query_var('lead_text', '');
?>
<section class="legal-solution-section relative overflow-hidden py-20 px-container-px lg:px-container-lg bg-blue-200">
    <div class="content" data-aos="fade-up">
        <?php if ($lead_text): ?>
            <h4 class="text-[#d11111] text-8xl font-[500]"><?php echo wp_kses_post($lead_text); ?></h4>
        <?php endif; ?>
    </div>
</section>



