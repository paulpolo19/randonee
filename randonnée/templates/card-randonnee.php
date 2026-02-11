<?php
$distance = function_exists('get_field') ? get_field('distance_km') : '';
$duree    = function_exists('get_field') ? get_field('duree') : '';
$image    = function_exists('get_field') ? get_field('image') : '';
$nom      = function_exists('get_field') ? get_field('nom') : get_the_title();
?>

<article class="card">
  <a class="card-link" href="<?php the_permalink(); ?>">
    <?php if (!empty($image)) : ?>
      <img class="card-img" src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($nom); ?>">
    <?php endif; ?>

    <div class="card-body">
      <h3 class="card-title"><?php echo esc_html($nom); ?></h3>
      <p class="card-meta">
        <strong>Distance :</strong> <?php echo esc_html($distance); ?> <br>
        <strong>Durée :</strong> <?php echo esc_html($duree); ?>
      </p>
    </div>
  </a>
</article>
