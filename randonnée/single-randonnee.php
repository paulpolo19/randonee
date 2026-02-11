<?php get_header(); ?>

<main class="container">
<?php while (have_posts()) : the_post();

  $nom      = function_exists('get_field') ? get_field('nom') : '';
  $distance = function_exists('get_field') ? get_field('distance_km') : '';
  $duree    = function_exists('get_field') ? get_field('duree') : '';
  $image    = function_exists('get_field') ? get_field('image') : '';
  $access   = function_exists('get_field') ? get_field('access_difficile') : false;
?>

  <h1><?php echo esc_html($nom); ?></h1>

  <p><strong>Distance :</strong> <?php echo esc_html($distance); ?> </p>
  <p><strong>Durée :</strong> <?php echo esc_html($duree); ?></p>
  <p><strong>Accès difficile :</strong> <?php echo $access ? 'Oui' : 'Non'; ?></p>

  <?php if (!empty($image)) : ?>
    <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($nom); ?>">
  <?php endif; ?>

  <h2>Points d’intérêts</h2>

  <?php if (function_exists('have_rows') && have_rows('points_interets')) : ?>
    <ul>
      <?php while (have_rows('points_interets')) : the_row();
        $access = get_sub_field('access_difficile');
        $nom  = get_sub_field('nom');
      ?>
        <li>
          <strong><?php echo ($access) ? "Accès difficile" : "Acces simple" ?></strong><br>
          <?php echo esc_html($nom); ?>
        </li>
      <?php endwhile; ?>
    </ul>
  <?php else : ?>
    <p>Aucun point d’intérêt renseigné.</p>
  <?php endif; ?>

<?php endwhile; ?>
</main>

<?php get_footer(); ?>
