<?php include 'inc/head.php'; ?>

<body class="event">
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
						<h1>Single Event</h1>

						<!-- Rootline / Breadcrumb -->
						<div id="rootline">
							<a href="#">Home</a> &gt; <span class="current">Single Event</span>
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
								<li><a title="Tab one" rel="tab-1" class="selected"><i class="icon-image"></i> Photo</a></li>
								<li><a title="Tab two" rel="tab-2" class=""><i class="icon-youtube"></i> Video</a></li>
							</ul>

							<div class="panes">
								<div class="tab-content" id="tab-1">
									<img src="images/test1000.jpg" alt="Image alt">
								</div>

								<div class="tab-content fitvid" id="tab-2">
									<iframe src="//player.vimeo.com/video/22355205" width="500" height="281" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe> <p><a href="https://vimeo.com/22355205">The Last Cause - Kickstarter</a> from <a href="https://vimeo.com/thelastcause">Linh Mai</a> on <a href="https://vimeo.com">Vimeo</a>.</p>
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

					<div class="info-row">Price<span class="fright">45$</span></div>
					<div class="info-row">Start date<span class="fright">March 10 2018</span></div>
					<div class="info-row">End date<span class="fright">March 15 2018</span></div>

					<div class="info-row">Location</div>
					<div class="location">
						<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d89473.07584274697!2d-73.60668306372929!3d45.50940183437391!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4cc91a541c64b70d%3A0x654e3138211fefef!2sMontreal%2C+QC!5e0!3m2!1sen!2sca!4v1399577609063" width="400" height="300" frameborder="0" style="border:0"></iframe>
					</div>
					<div class="info-row">Facebook<span class="fright"><a href="#">Join the event</a></span></div>
					<div class="info-row">Eventbrite<span class="fright"><a href="#">Join the event</a></span></div>
					<div class="info-row">Share
						<span class="fright">
							<a href="#"><i class="icon-facebook"></i></a>
							<a href="#"><i class="icon-twitter"></i></a>
							<a href="#"><i class="icon-pinterest"></i></a>
						</span>
					</div>

				</div>

			</aside>

			<?php include 'inc/widget-events.php'; ?>
		</div><!-- #secondary .widget-area -->

	<div class="clear"></div>
	</div><!-- #main .site-main -->

<?php include 'inc/footer.php'; ?>
