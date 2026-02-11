<?php get_header(); ?>

<main class="container">
  <section class="hero">
    <h1>Randonnées</h1>
    <p>Toutes nos randonnées, classées par difficulté et prêtes à partir.</p>
  </section>

  <?php if (have_posts()) : ?>
    <div class="grid">
      <?php while (have_posts()) : the_post(); ?>
        <?php get_template_part('templates/card-randonnee'); ?>
      <?php endwhile; ?>
    </div>
  <?php else : ?>
    <p>Aucune randonnée publiée.</p>
  <?php endif; ?>
</main>

<?php get_footer(); ?>
