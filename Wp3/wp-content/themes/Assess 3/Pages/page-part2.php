<?php
/*
Template Name: Part 2 Quiz
*/
get_header();

// Get current site details
$details = get_blog_details();
$path    = rtrim($details->path, '/');   
$slug    = basename($path);              // "site1", "site2", "site3", "site4" or "Wp3" for main
?>

<main class="site-main">
  <?php
  if ($slug === 'Wp3') {
    echo "<p>This is the main site (Wp3)</p>";
  } elseif ($slug === 'site1') {
    echo "<p>This is site1 Part-2</p>";
    echo "<p>This is site1 Part-2</p>";
    echo "<p>This is site1 Part-2</p>";
    echo "<p>This is site1 Part-2</p>";
  } elseif ($slug === 'site2') {
    echo "<p>This is site2 Part-2</p>";
    echo "<p>This is site2 Part-2</p>";
    echo "<p>This is site2 Part-2</p>";
    echo "<p>This is site2 Part-2</p>";
  } elseif ($slug === 'site3') {
    echo "<p>This is site3</p>";
    echo "<p>This is site3 Part-2</p>";
    echo "<p>This is site3 Part-2</p>";
    echo "<p>This is site3 Part-2</p>";
    echo "<p>This is site3 Part-2</p>";

  } elseif ($slug === 'site4') {
    echo "<p>This is site4</p>";
  } else {
    echo "<p>Unknown site slug: $slug</p>";
  }
  ?>
</main>

<?php get_footer(); ?>
