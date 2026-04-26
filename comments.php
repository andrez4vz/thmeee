<?php
/**
 * Comments template
 */
if (post_password_required()) return;
if (have_comments()) : ?>
    <div id="comments" class="comments-area liquid-glass-solid p-8 rounded-2xl mt-8">
        <h3 class="text-lg font-medium text-ink mb-6">
            <?php printf(esc_html(_n('1 Comentario', '%1$s Comentarios', get_comments_number(), 'visioniq')), number_format_i18n(get_comments_number())); ?>
        </h3>
        <ol class="space-y-4">
            <?php wp_list_comments(array('style' => 'ol', 'short_ping' => true, 'avatar_size' => 48)); ?>
        </ol>
    </div>
<?php endif;
comment_form(array(
    'class_form' => 'space-y-5',
    'class_submit' => 'px-8 py-4 rounded-full bg-ink text-white text-sm tracking-widest uppercase hover:bg-ink/80 transition-all shadow-lg',
));
