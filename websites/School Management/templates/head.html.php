<!doctype html>
<html>
	<head>
		<title>University of Northampton</title>
		<link rel="stylesheet" href="/uon.css" />
	</head>

	<body>
		<header>
			<img src="/logo.jpg" alt="logo" />
			<ul>
                <li><a href="/subjects/home">Home</a></li>
				<li>Subject Areas
					<ul>
                        <?php foreach ($subjects as $s) { ?>
							<li>
								<a href="/subjects/view?subjectId=<?=$s->subjectId?>">
									<?=$s->subjectName?>
								</a>

							</li>
							<?php } ?>
					</ul>
				</li>
                <li><a href="/enquiries/view">Make an enquiry</a></li>

				<?php if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) { ?>
					<li><a href="/login/showLogin">Login</a></li>
					<?php } else { 
						if ($_SESSION['userRole'] === 'admin') {?>
						<li><a href="/subjects/edit">Manage Subjects</a></li>
						<li><a href="/login/logout">Logout</a></li>

						<?php } else { ?>
							<li><a href="/login/logout">Logout</a></li>

							<?php }
						} ?>

			</ul>

			
		</header>
		
		<section></section>
		<main>