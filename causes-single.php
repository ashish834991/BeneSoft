<?php include 'inc/head.php'; ?>

<body class="causes">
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
						<h1>Causes</h1>

						<!-- Rootline / Breadcrumb -->
						<div id="rootline">
							<a href="#">Home</a> &gt; <span class="current">Causes Single</span>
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
			<!-- Cuase detailes -->
			<aside class="widget">

				<form class="donatenow" action="#" method="post">
					<label class="donate-box">
						<input name="amount" type="number" min="" placeholder="Custom Amount in USD" title="Custom Amount">
					</label>
					<label class="donate-boxselect">
						<input name="cause" type="hidden" value="178|#| Family our first priority">
					</label>
					<label class="donate-box">
						<p>
							<input class="make-donation" value="Donate for this cause" type="submit">
							<input type="hidden" name="submitted" id="submitted" value="true">
						</p>
					</label>
				</form>
				<div class="clear"></div>

			<div class="info-box">

				<div class="info-row">
					<span class="fleft">25.00%</span>
					<span class="fright">1000 USD</span>
					<div class="clear"></div>
				</div>

				<div class="small-pb">
					<div class="proggress-bar">
						<div class="dot" style="left: 25.00%"></div>
						<div class="acumulated" style="width: 25.00%;"></div>
					</div>
				</div>

				<div class="info-row">Project Goal<span class="fright">4,000 USD</span></div>


				<div class="info-row">Funders<span class="fright">1</span></div>
					<div class="info-row">Share
						<span class="fright share-btns">
							<a title="Facebook" class="share-icon-fb" id="fbbutton" onclick="fbwindows('https://www.facebook.com/sharer.php?u=#'); return false;"><i class="icon-facebook"></i></a>
							<a title="Twitter" class="share-icon-tw" id="twbutton" onclick="twwindows('https://twitter.com/intent/tweet?text=Family our first priority&amp;url=#'); return false;"><i class="icon-twitter"></i></a>
							<a title="Pinterest" class="share-icon-pt" id="pinbutton" onclick="pinwindows('https://pinterest.com/pin/create/button/?url=#&amp;media=');"><i class="icon-pinterest"></i></a>
						</span>
					</div>
			</div>

		</aside>

			<?php include 'inc/widget-causes.php'; ?>
		</div><!-- #secondary .widget-area -->

	<div class="clear"></div>
	</div><!-- #main .site-main -->

<?php include 'inc/footer.php'; ?>
