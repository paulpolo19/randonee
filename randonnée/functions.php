<?php

add_action('wp_enqueue_scripts', function () {
  wp_enqueue_style(
    'tp-outdoor-style',
    get_template_directory_uri() . '/assets/css/main.css',
    [],
    '1.0'
  );
});


add_action('init', function () {


  register_post_type('randonnee', [
    'labels' => [
      'name' => 'Randonnées',
      'singular_name' => 'Randonnée',
      'add_new_item' => 'Ajouter une randonnée',
      'edit_item' => 'Modifier la randonnée',
    ],
    'public' => true,
    'has_archive' => true,       
    'rewrite' => ['slug' => 'randonnee'], 
    'supports' => ['title'],            
    'show_in_rest' => true,
    'menu_icon' => 'dashicons-location-alt',
  ]);

  register_taxonomy('difficulte', ['randonnee'], [
    'labels' => [
      'name' => 'Difficulté',
      'singular_name' => 'Difficulté',
    ],
    'public' => true,
    'hierarchical' => true,
    'show_admin_column' => true,
    'rewrite' => ['slug' => 'difficulte'],
  ]);

});

