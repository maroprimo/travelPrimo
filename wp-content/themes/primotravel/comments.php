<?php
if (post_password_required()) {
  return;
}
?>

<div class="pt-5 mt-5" id="comments">

  <h3 class="mb-5" style="font-size: 20px; font-weight: bold;">
    <?php
      printf(
        _n('%s Commentaire', '%s Commentaires', get_comments_number()),
        number_format_i18n(get_comments_number())
      );
    ?>
  </h3>

  <?php if (have_comments()) : ?>
    <ul class="comment-list">
      <?php
        wp_list_comments([
          'style'       => 'ul',
          'avatar_size' => 80,
          'callback'    => 'primotravel_comment'
        ]);
      ?>
    </ul>
  <?php endif; ?>

  <div class="comment-form-wrap pt-5">
    <h3 class="mb-5" style="font-size: 20px; font-weight: bold;">
      Laisser un commentaire
    </h3>

    <?php
      comment_form([
        'title_reply' => '',
        'class_form'  => 'comment-form',
        'comment_field' => '
          <div class="form-group">
            <textarea id="comment" name="comment" class="form-control" rows="6" placeholder="Votre commentaire*" required></textarea>
          </div>',
        'fields' => [
          'author' => '
          <div class="form-group">
            <input id="author" name="author" type="text" class="form-control" placeholder="Nom*" required>
          </div>',
          'email' => '
          <div class="form-group">
            <input id="email" name="email" type="email" class="form-control" placeholder="Email*" required>
          </div>',
        ],
        'class_submit' => 'btn btn-primary',
        'label_submit' => 'Envoyer le commentaire'
      ]);
    ?>
  </div>

</div>
