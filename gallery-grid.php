<?php include 'inc/head.php'; ?>

<body class="gallery">
<div id="page" class="hfeed site">
	<header id="masthead" class="site-header" role="banner">
		<?php include 'inc/header.php'; ?>
		<div class="clear"></div>

		<?php include 'inc/menu.php'; ?>

		<div class="page-header">
			<div class="min-img-height">
				<img src="images/header-img.jpg" alt="">
			</div>

			<div class="container_12">
				<div class="header-bg  ">
					<div class="grid_10 ml header-title">
						<!-- Site Title -->
						<h1>Gallery</h1>

						<!-- Rootline / Breadcrumb -->
						<div id="rootline">
							<a href="#">Home</a> &gt; <span class="current">Gallery</span>
						</div>
					</div>
					<div class="grid_2 ml"></div>
				</div>
			</div>
		</div>

		<div class="clear"></div>
	</header><!-- #masthead .site-header -->

	<div id="main" class="site-main container_12">

		<div id="primary" class="content-area grid_9 ms">
			<div id="content" class="site-content js-masonry">
				<!-- Article -->
				<article class="item">
					<!-- Figure / Image -->
					<figure>
						<a title="Cause Title" href="#">
							<img width="260" height="145" src="images/260x145-3.jpg" class="attachment-small-thumb wp-post-image" alt="alt">
						</a>
					</figure>

					<div class="box-conten-margins">
						<!-- Title -->
						<h1 class="entry-header">
							<a title="Give clean Water" href="#">Full width Gallery</a>
						</h1>

					</div>
				</article>

				<!-- Article -->
				<article class="item">
					<!-- Figure / Image -->
					<figure>
						<a title="Cause Title" href="#">
							<img width="260" height="145" src="images/260x145.jpg" class="attachment-small-thumb wp-post-image" alt="alt">
						</a>
					</figure>

					<div class="box-conten-margins">
						<!-- Title -->
						<h1 class="entry-header">
							<a title="Give clean Water" href="#">Photos from the day centre in Mozambique</a>
						</h1>

					</div>
				</article>

				<!-- Article -->
				<article class="item">
					<!-- Figure / Image -->
					<figure>
						<a title="Cause Title" href="#">
							<img width="260" height="145" src="images/260x145-1.jpg" class="attachment-small-thumb wp-post-image" alt="alt">
						</a>
					</figure>

					<div class="box-conten-margins">
						<!-- Title -->
						<h1 class="entry-header">
							<a title="Give clean Water" href="#">Animal Protection</a>
						</h1>

					</div>
				</article>

				<!-- Article -->
				<article class="item">
					<!-- Figure / Image -->
					<figure>
						<a title="Cause Title" href="#">
							<img width="260" height="145" src="images/260x145-2.jpg" class="attachment-small-thumb wp-post-image" alt="alt">
						</a>
					</figure>

					<div class="box-conten-margins">
						<!-- Title -->
						<h1 class="entry-header">
							<a title="Give clean Water" href="#">Poor and Needy</a>
						</h1>

					</div>
				</article>

				<!-- Article -->
				<article class="item">
					<!-- Figure / Image -->
					<figure>
						<a title="Cause Title" href="#">
							<img width="260" height="145" src="images/260x145-1.jpg" class="attachment-small-thumb wp-post-image" alt="alt">
						</a>
					</figure>

					<div class="box-conten-margins">
						<!-- Title -->
						<h1 class="entry-header">
							<a title="Give clean Water" href="#">Our Church</a>
						</h1>

					</div>
				</article>

				<!-- Article -->
				<article class="item">
					<!-- Figure / Image -->
					<figure>
						<a title="Cause Title" href="#">
							<img width="260" height="145" src="images/260x145-2.jpg" class="attachment-small-thumb wp-post-image" alt="alt">
						</a>
					</figure>

					<div class="box-conten-margins">
						<!-- Title -->
						<h1 class="entry-header">
							<a title="Give clean Water" href="#">Donate to the Poor and Needy</a>
						</h1>

					</div>
				</article>

			</div><!-- #content .site-content -->
		</div><!-- #primary .content-area -->

		<div id="secondary" class="widget-area grid_3 alpha">
			<?php include 'inc/widget-gallery.php'; ?>
		</div><!-- #secondary .widget-area -->
	<div class="clear"></div>
	</div><!-- #main .site-main -->

<?php include 'inc/footer.php'; ?>
