<?php include 'inc/head.php'; ?>

<body class="contact">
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

						<h3>
							Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec neque nisi, facilisis id nulla ut, laoreet hendrerit elit.
						</h3>

								<form action="processForm.php" id="contact-form" method="post">

									<p>
										<label for="contactName"></label>
										<input class="radius"  type="text" name="contactName" id="contactName" value="" placeholder="Name*" required/>
										<span class="clear"></span>
									</p>
									<p>
										<label for="email"></label>
										<input class="radius" type="email" name="email" id="email" value="" placeholder="Email Adress*" required/>
										<span class="clear"></span>
									</p>
									<p>
										<label for="commentsText"></label>
										<textarea class="contactme-text required requiredField radius" name="message" cols="10" rows="10" placeholder="Message" required="required"></textarea>
										<span class="clear"></span>
									</p>
									<p>
										<input  class="buttonsx round send" value="Send !" type="submit"></input >
										<input type="hidden" name="submitted" id="submitted" value="true" />
									</p>
								</form>


							<div class="clear"></div>

					</div>
					<div class="clear"></div>
				</article>

			</div><!-- #content .site-content -->
		</div><!-- #primary .content-area -->

		<div id="secondary" class="widget-area grid_3">
			<?php include 'inc/widget-contact.php'; ?>
		</div><!-- #secondary .widget-area -->

	<div class="clear"></div>
	</div><!-- #main .site-main -->

<?php include 'inc/footer.php'; ?>
