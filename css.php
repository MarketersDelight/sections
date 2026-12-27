<style type="text/css">

/*------------------------------*\
	$SECTIONS
\*------------------------------*/

/* QUERY LOOP */

.md-query-loop + .md-query-loop { margin-block-start: var(--md-single-x); }
.md-query-loop > .pagination { margin-block-start: var(--md-single); }
.md-query-loop > .prev-next .next { margin-inline-start: auto; }

/* FEATURED BESIDE */

.loop.featured-beside {
	display: grid;
	gap: 0 var(--md-single-x);
	grid-auto-flow: row dense;
}

.md-query-loop .loop.featured-beside > .entry.featured:not(:last-child) { margin-block-end: var(--md-single); }
.md-query-loop .loop.featured-beside > .entry.standard:not(:last-child) { margin-block-end: 0; }

.featured-beside > .standard + .standard {
	border-block-start: var(--md-border-width) solid var(--md-border);
	margin-block-start: var(--md-half);
	padding-block-start: var(--md-half);
}

.loop.featured-beside > .standard .entry-title .title {
	font-family: var(--wp--preset--font-family--body);
	font-size: var(--md-font-size-small);
	font-weight: bold;
	letter-spacing: normal;
	line-height: var(--md-line-height-small);
}

.featured-beside > .standard .byline {
	font-size: var(--md-font-size-tiny);
	line-height: var(--md-line-height-tiny);
}

.featured-beside > .entry > .entry-title {
	align-items: flex-start;
	text-align: start;
}

.featured-beside > .entry > .entry-title .byline { justify-content: flex-start; }

.featured-beside > .standard .wrap {
	align-items: flex-start;
	flex-flow: row nowrap;
	gap: var(--md-half);
}

.featured-beside > .standard .featured-media { flex: 0 0 40%; }

.featured-beside > .featured { align-self: start; }

.md-query-loop .loop.featured-beside > .featured > .the-content > .wrap { max-width: none; }

@media (min-width: 900px) {
	.loop.featured-beside { grid-template-columns: 3fr 2fr; }

	.featured-beside > .featured {
		grid-column: 1;
		grid-row: span 12;
	}

	.md-query-loop .loop.featured-beside > .entry.featured:not(:last-child) { margin-block-end: 0; }

	.featured-beside > .standard { grid-column: 2; }
}

/* QUERY LOOP WIDGET */

.query-loop-row-media > img, .query-loop-thumb > img {
	display: block;
	width: var(--md-mid);
}

.query-loop-thumb {
	display: block;
	overflow: hidden;
}

.query-loop-list.is-mixed .query-loop-thumb {
	aspect-ratio: 16 / 9;
	width: calc(var(--md-double) * 2);
}

.query-loop-list.is-mixed .query-loop-thumb > img {
	height: 100%;
	object-fit: cover;
	width: 100%;
}

.query-loop-row .byline { row-gap: 0; }

.query-loop-empty, .query-loop-more { font-size: var(--md-font-size-small); }

.query-loop-more { display: inline-block; }

/* POST TYPE FILTER */

.archive-sections [id] { scroll-margin-block-start: var(--md-single); }

/* AREAS */

.archive-sections:not(:last-child) { margin-block-end: var(--md-single-x); }

:not(.archive-sections) + .archive-sections:last-child { margin-block-start: var(--md-single-x); }

.pagination + .archive-sections.stack { margin-block-start: var(--md-double-x); }

.archive-sections-group > .box > .post-footer { padding-block-start: var(--md-half); }

/* ROWS */

.section-row {
	margin-block-end: var(--md-double);
	padding-block-start: var(--md-double);
	padding-inline: max(var(--md-half), calc((100% - var(--md-width-site)) / 2));
}

.main > .cover:has(+ .section-row) { margin-block-end: 0; }

.section-title:has(+ .section-row), .content-wrap + .section-title { padding-block-start: var(--md-double); }

.section-row + :is(.section-row, .section-title) { padding-block-start: 0; }

.section-title + .section-row { padding-block-start: var(--md-single); }

.main > .section-title + .content-wrap, .content-wrap + .section-title.cover { margin-block-start: var(--md-single); }

.main > .section-row:has(+ .content-wrap) { margin-block-end: var(--md-single); }

.main:has(> .section-title.cover:last-child) { padding-block-end: 0; }

.main > .section-title.cover + :is(.section-row, .section-title) { padding-block-start: var(--md-double); }

.section-title.has-aside.image-above > .inner > .featured-media {
	margin-block-end: var(--md-half);
	text-align: start;
}

.section-title.has-aside.image-above :is(.title-main, .title-aside) { align-self: flex-start; }
