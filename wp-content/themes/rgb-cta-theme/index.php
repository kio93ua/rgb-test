<?php
/* Template Name: Landing (RGB) */
get_header();

$theme = get_stylesheet_directory_uri(); 
?>


<style>
  .rgb-bubbles::before {
    content: "";
    position: absolute;
    inset: 0;
    background-image: url('<?php echo esc_url( $theme . '/assets/img/s.png' ); ?>');
    background-repeat: no-repeat;
    background-size: contain;
    background-position: top;
  }
</style>

<section class="rgb-hero">
  <div class="rgb-container rgb-grid">
    <div class="rgb-hero__left">
      <h1 class="rgb-hero__title">
        Ми завжди готові запропонувати інноваційні та альтернативні шляхи лікування зубів
      </h1>

      
      <div class="rgb-bubbles" aria-hidden="true">
        <img class="face face--lg" src="<?php echo esc_url( $theme . '/assets/img/face-1.png' ); ?>" alt="">
        <img class="face face--sm" src="<?php echo esc_url( $theme . '/assets/img/face-2.png' ); ?>" alt="">
      </div>
    </div>

    <div class="rgb-hero__right">
      <div class="rgb-form-card">
        <h3 class="rgb-form-card__title">Заповніть форму та отримайте професійну консультацію</h3>
        <?php echo do_shortcode('[contact-form-7 id="87dd321" title="Без назви"]'); ?>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
