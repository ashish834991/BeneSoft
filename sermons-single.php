<?php include 'inc/head.php'; ?>

<body class="sermons">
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
						<h1>Single Document</h1>

						<!-- Rootline / Breadcrumb -->
						<div id="rootline">
							<a href="#">Home</a> &gt; <span class="current">Single Document</span>
						</div>
					</div>
					<div class="grid_2 ml"></div>
				</div>
			</div>
		</div>

		<div class="clear"></div>
	</header><!-- #masthead .site-header -->

	<div id="main" class="site-main container_12">

		<div id="primary" class="content-area grid_9 ml">
			<div id="content" class="site-content">
				<!-- Article -->
				<article class="single">
					<div class="entry-content">
						<div class="tabs_table">
							<ul class="tabs round-tl-tr">
								<li><a title="Tab one" rel="tab-1" class="selected"><i class="icon-image"></i> <span>Photo</span></a></li>
								<li><a title="Tab two" rel="tab-2" class=""><i class="icon-youtube"></i> <span>Video</span></a></li>
								<li><a title="Tab two" rel="tab-3" class=""><i class="icon-music"></i> <span>Audio</span></a></li>
								<li><a title="Tab two" rel="tab-4" class=""><i class="icon-file-pdf"></i> <span>Document</span></a></li>
							</ul>

							<div class="panes">
								<div class="tab-content" id="tab-1">
									<img src="images/test1000.jpg" alt="Image alt">
								</div>

								<div class="tab-content fitvid" id="tab-2">
									<iframe src="//player.vimeo.com/video/22355205" width="500" height="281" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe> <p><a href="https://vimeo.com/22355205">The Last Cause - Kickstarter</a> from <a href="https://vimeo.com/thelastcause">Linh Mai</a> on <a href="https://vimeo.com">Vimeo</a>.</p>
								</div>
								<div class="tab-content fitvid" id="tab-3">
									Audio Player
								</div>
								<div class="tab-content fitvid" id="tab-4">
									<i class="icon-cloud-download"></i> <a href="#">Download</a>
								</div>
							</div>
						</div>

						<h3>
							South Africa produces enough food to feed it’s population yet 20% of South Africans are food insecure. FoodBank rescues food destined for landfill from food suppliers.
						</h3>

						<p>Pellentesque ut porta libero. Curabitur non auctor nisi. Maecenas turpis diam, egestas eget dictum id, condimentum nunc. Fusce tempor in purus sed mattis. Nulla cursus eleifend eros sit amet tempor. Donec nisl lacus, ornare sed velit id, accumsan feugiat est. Mauris bibendum libero ac luctus tincidunt.</p>

						<p>Suspendisse potenti. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec neque nisi, facilisis id nulla ut, laoreet hendrerit elit. Suspendisse ligula ipsum, rhoncus et facilisis lobortis, vulputate sit amet turpis. Pellentesque ut porta libero. Curabitur non auctor nisi. Maecenas turpis. Mlesuada condimentum nunc. Fusce tempor in purus sed mattis. Nulla cursus eleifend eros sit amet tempor. Donec nisl lacus, ornare sed velit id, accumsan feugiat est. Mauris bibendum libero ac luctus tincidunt.</p>
						<p>Pellentesque ut porta libero. Curabitur non auctor nisi. Maecenas turpis diam, egestas eget dictum id, condimentum nunc. Fusce tempor in purus sed mattis. Nulla cursus eleifend eros sit amet tempor. Donec nisl lacus, ornare sed velit id, accumsan feugiat est. Mauris bibendum libero ac luctus tincidunt.</p>

						<h1>H1 Pellentesque ut porta libero. Curabitur non auctor nisi.</h1>
						<h2>H2 Pellentesque ut porta libero. Curabitur non auctor nisi.</h2>
						<h3>H3 Pellentesque ut porta libero. Curabitur non auctor nisi.</h3>
						<h4>H4 Pellentesque ut porta libero. Curabitur non auctor nisi.</h4>
						<h5>H5 Pellentesque ut porta libero. Curabitur non auctor nisi.</h5>
						<h6>H6 Pellentesque ut porta libero. Curabitur non auctor nisi.</h6>

					</div>
					<div class="clear"></div>
				</article>

			</div><!-- #content .site-content -->
		</div><!-- #primary .content-area -->

		<div id="secondary" class="widget-area grid_3">
			<!-- Event detailes -->
			<aside class="widget">

				<div class="info-box">

					<div class="info-row">Date<span class="fright">March 10 2018</span></div>

					<div class="info-row">Share
						<span class="fright">
							<a href="#"><i class="icon-facebook"></i></a>
							<a href="#"><i class="icon-twitter"></i></a>
							<a href="#"><i class="icon-pinterest"></i></a>
						</span>
					</div>

				</div>

			</aside>

			<?php include 'inc/widget-sermons.php'; ?>
		</div><!-- #secondary .widget-area -->

	<div class="clear"></div>
	</div><!-- #main .site-main -->

<?php include 'inc/footer.php'; ?>
