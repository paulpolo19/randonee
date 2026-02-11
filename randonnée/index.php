<?php get_header(); ?>

<main class="container">

  <section class="hero">
    <h1>Les meilleures randonnées en France</h1>
    <p>Filtrez par difficulté pour trouver votre prochaine aventure.</p>
  </section>
  <form method="get" style="margin-top:20px;">
    <select name="difficulte" onchange="this.form.submit()">
      <option value="">-- Choisir une difficulté --</option>

      <?php
      $terms = get_terms([
        'taxonomy' => 'difficulte',
        'hide_empty' => false,
      ]);

      $selected = isset($_GET['difficulte']) ? $_GET['difficulte'] : '';

      foreach ($terms as $term) :
      ?>
        <option value="<?php echo esc_attr($term->slug); ?>"
          <?php selected($selected, $term->slug); ?>>
          <?php echo esc_html($term->name); ?>
        </option>
      <?php endforeach; ?>
    </select>
  </form>

  <?php
  $args = [
    'post_type' => 'randonnee',
    'post_status' => 'publish',
    'posts_per_page' => 3,
  ];
  if (!empty($selected)) {
    $args['tax_query'] = [
      [
        'taxonomy' => 'difficulte',
        'field'    => 'slug',
        'terms'    => $selected,
      ]
    ];
  }

  $q = new WP_Query($args);
  ?>

  <?php if ($q->have_posts()) : ?>
    <div class="grid">
      <?php while ($q->have_posts()) : $q->the_post(); ?>
        <?php get_template_part('templates/card-randonnee'); ?>
      <?php endwhile; ?>
    </div>
  <?php else : ?>
    <p>Aucune randonnée trouvée.</p>
  <?php endif; ?>

  <?php wp_reset_postdata(); ?>

</main>

<?php get_footer(); ?>
