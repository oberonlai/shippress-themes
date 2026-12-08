<?php
/**
 * Title: Template: journal list
 * Slug: tenji-studio/tpl-home
 * Categories: tenji-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Posts page: heading and the list of posts.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tj-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-pagehead"><!-- wp:group {"className":"tj-in","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in"><!-- wp:html -->
<span class="tj-dim tj-dim--full" aria-hidden="true"><i>1240</i></span>
<!-- /wp:html --><!-- wp:paragraph {"className":"tj-micro"} -->
<p class="tj-micro">Journal</p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"tj-bar-h tj-bar-h--page"} -->
<h1 class="wp-block-heading tj-bar-h tj-bar-h--page">Journal</h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tj-lead tj-lead--page"} -->
<p class="tj-lead tj-lead--page">The journal is where Tenji Studio files notes from the floor. Pieces sit in three categories: Process, Materials and Notes.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"tj-sec tj-sec--alt tj-jintro","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--alt tj-jintro"><!-- wp:group {"className":"tj-in","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in"><!-- wp:group {"className":"tj-cols","layout":{"type":"default"}} -->
<div class="wp-block-group tj-cols"><!-- wp:group {"className":"tj-col","layout":{"type":"default"}} -->
<div class="wp-block-group tj-col"><!-- wp:html -->
<span class="tj-dim" aria-hidden="true"><i>7460</i></span>
<!-- /wp:html --><!-- wp:heading {"level":2,"className":"tj-h3 sp-reveal sp-reveal--up"} -->
<h2 class="wp-block-heading tj-h3 sp-reveal sp-reveal--up">Process, Materials, Notes</h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tj-body sp-reveal sp-reveal--up"} -->
<p class="tj-body sp-reveal sp-reveal--up">Process follows the five stages as they are booked. Site walk and brief occupy week 1. Floor plan and tape-out occupy weeks 2 to 4. Vitrines, mounts and materials occupy weeks 5 to 10. Light and labels occupy weeks 11 to 13. Install and handover occupy weeks 14 to 16. Materials covers mounts, swatches, crates, vitrine glass and the sample board, written without brand names. Notes holds shorter lines from the studio, including the rule Ines Varga uses in the room: we light the room before we write a single label. When a note needs a project, it uses the four published exhibitions, with their years and floor areas, and stops there.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-col","layout":{"type":"default"}} -->
<div class="wp-block-group tj-col"><!-- wp:html -->
<span class="tj-dim" aria-hidden="true"><i>4360</i></span>
<!-- /wp:html --><!-- wp:heading {"level":2,"className":"tj-h3 sp-reveal sp-reveal--up"} -->
<h2 class="wp-block-heading tj-h3 sp-reveal sp-reveal--up">How to read the journal</h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tj-body sp-reveal sp-reveal--up"} -->
<p class="tj-body sp-reveal sp-reveal--up">Choose a category when you know what you came for. Process is the sequence of a job. Materials is the mount, the cloth, the crate and the proof. Notes is the shorter record from the bench and from the hall the night before opening. The Studio letter, sent monthly via letter@tenji.example, points back to these pieces. Prices are not posted here. The six fees remain on the Fees page. A site walk is not booked from a journal note. Walks stay on Tuesday and Thursday, 90 minutes, through walk@tenji.example. The studio has opened 46 exhibitions since 2014. The journal keeps working notes from that practice. It does not try to retell every room.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"tj-sec tj-sec--night tj-listing","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull tj-sec tj-sec--night tj-listing"><!-- wp:group {"className":"tj-in","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in"><!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"tj-rows"} -->
<div class="wp-block-query tj-rows"><!-- wp:post-template -->
<!-- wp:group {"className":"tj-row","layout":{"type":"default"}} -->
<div class="wp-block-group tj-row"><!-- wp:post-date {"format":"j F Y","className":"tj-row__date"} /-->
<!-- wp:post-terms {"term":"category","className":"tj-row__cat"} /-->
<!-- wp:post-title {"isLink":true,"level":2,"className":"tj-row__title"} /-->
<!-- wp:post-excerpt {"excerptLength":26,"className":"tj-row__ex"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --><!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body">Nothing here yet.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
