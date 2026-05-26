<?php
/**
 * Title: BlogIt homepage demo
 * Slug: blogit/homepage-demo
 * Categories: blogit, featured
 * Description: A complete starter homepage for writers using bundled GPL-licensed illustrations and sample editorial copy.
 */
?>
<!-- wp:group {"tagName":"main","align":"full","style":{"spacing":{"margin":{"top":"0"}}},"layout":{"type":"default"}} -->
<main class="wp-block-group alignfull" style="margin-top:0"><!-- wp:columns {"align":"full","className":"blogit-hero-split","style":{"spacing":{"blockGap":{"left":"0"}}}} -->
<div class="wp-block-columns alignfull blogit-hero-split"><!-- wp:column {"verticalAlignment":"center","width":"48%","style":{"spacing":{"padding":{"top":"clamp(4rem,8vw,8rem)","right":"clamp(1.5rem,6vw,6rem)","bottom":"clamp(4rem,8vw,8rem)","left":"clamp(1.5rem,8vw,7rem)"}}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="padding-top:clamp(4rem,8vw,8rem);padding-right:clamp(1.5rem,6vw,6rem);padding-bottom:clamp(4rem,8vw,8rem);padding-left:clamp(1.5rem,8vw,7rem);flex-basis:48%"><!-- wp:paragraph {"className":"blogit-kicker","style":{"typography":{"letterSpacing":"0.16em","textTransform":"uppercase","fontSize":"0.82rem","fontStyle":"normal","fontWeight":"700"}}} -->
<p class="blogit-kicker" style="font-size:0.82rem;font-style:normal;font-weight:700;letter-spacing:0.16em;text-transform:uppercase">Write. Share. Inspire.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"clamp(2.8rem,6vw,5.4rem)","lineHeight":"1.02"}}} -->
<h1 class="wp-block-heading" style="font-size:clamp(2.8rem,6vw,5.4rem);line-height:1.02">A calm space for writers and thinkers.</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"medium"} -->
<p class="has-medium-font-size">BlogIt gives authors, bloggers, and publishers a clean starting point for long-form writing, thoughtful essays, and reader-friendly stories.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"2rem"}}}} -->
<div class="wp-block-buttons" style="margin-top:2rem"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#latest-articles">Start reading</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline-soft"} -->
<div class="wp-block-button is-style-outline-soft"><a class="wp-block-button__link wp-element-button" href="#about-blogit">About BlogIt</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"52%"} -->
<div class="wp-block-column" style="flex-basis:52%"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"blogit-hero-image"} -->
<figure class="wp-block-image size-full blogit-hero-image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/blogit-hero-writing.svg' ) ); ?>" alt="Illustration of a calm writing desk with a notebook, lamp, mug, and books."/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"clamp(3rem,6vw,6rem)","bottom":"clamp(3rem,6vw,6rem)"}}}} -->
<div class="wp-block-group" id="latest-articles" style="padding-top:clamp(3rem,6vw,6rem);padding-bottom:clamp(3rem,6vw,6rem)"><!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"70%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:70%"><!-- wp:heading -->
<h2 class="wp-block-heading">Latest Articles</h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"30%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:30%"><!-- wp:paragraph {"align":"right","className":"blogit-kicker"} -->
<p class="has-text-align-right blogit-kicker"><a href="#">View all articles →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"2rem"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/blogit-article-writing.svg' ) ); ?>" alt="Illustration of a notebook and pen on a writing desk."/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"blogit-kicker"} -->
<p class="blogit-kicker">Writing</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="#">The Art of Focused Writing</a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Simple habits that help you remove distractions and create deeper, more meaningful work.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/blogit-article-routine.svg' ) ); ?>" alt="Illustration of a cup, book, and sunlight for a morning writing routine."/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"blogit-kicker"} -->
<p class="blogit-kicker">Productivity</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="#">Morning Routines for Writers</a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>A gentle writing rhythm can prepare your mind before the demands of the day begin.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/blogit-article-space.svg' ) ); ?>" alt="Illustration of books, a plant, and a small lamp in a calm workspace."/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"blogit-kicker"} -->
<p class="blogit-kicker">Lifestyle</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="#">Design a Space That Inspires</a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Your writing environment can quietly shape your focus, confidence, and creative flow.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"About BlogIt"},"align":"full","style":{"spacing":{"padding":{"top":"clamp(3rem,6vw,6rem)","bottom":"clamp(3rem,6vw,6rem)","left":"1.5rem","right":"1.5rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" id="about-blogit" style="padding-top:clamp(3rem,6vw,6rem);padding-right:1.5rem;padding-bottom:clamp(3rem,6vw,6rem);padding-left:1.5rem"><!-- wp:quote {"className":"is-style-editorial"} -->
<blockquote class="wp-block-quote is-style-editorial"><!-- wp:paragraph -->
<p>BlogIt is designed to help a reader stay with the words. The layout stays quiet, the typography carries the message, and the page gives every story room to breathe.</p>
<!-- /wp:paragraph --></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:group --></main>
<!-- /wp:group -->
