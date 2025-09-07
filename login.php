<?php
session_start();
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Query matching username and password directly
    $stmt = $con->prepare("SELECT usertype FROM tbl_login WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($usertype);
        $stmt->fetch();

        // Set session and redirect accordingly
        $_SESSION['username'] = $username;
        $_SESSION['usertype'] = $usertype;

        if ($usertype === 'user') {
            header("Location: load-product.php");
            exit();
        } elseif ($usertype === 'admin') {
            header("Location: admin/index.html");
            exit();
        } else {
            echo "<script>alert('Unknown usertype!'); window.location.href='login.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Wrong username or password'); window.location.href='login.php';</script>";
        exit();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>Login Page</title>

	<!-- Bootstrap CSS -->
	<link
		rel="stylesheet"
		href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
	/>
	<!-- Font Awesome -->
	<link
		rel="stylesheet"
		href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
	/>

	<style>
		/* Import Google Fonts */
		@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

		body {
			margin: 0;
			height: 100vh;
			background: linear-gradient(135deg, #b71c1c, #7f0000);
			display: flex;
			justify-content: center;
			align-items: center;
			font-family: 'Poppins', sans-serif;
			overflow: hidden;
		}

		/* Subtle animated gradient overlay */
		body::before {
			content: '';
			position: fixed;
			top: 0; left: 0; right: 0; bottom: 0;
			background: linear-gradient(270deg, #b71c1c, #7f0000, #d32f2f, #c62828);
			background-size: 800% 800%;
			animation: gradientShift 15s ease infinite;
			opacity: 0.3;
			z-index: 0;
		}
		@keyframes gradientShift {
			0% {background-position: 0% 50%;}
			50% {background-position: 100% 50%;}
			100% {background-position: 0% 50%;}
		}

		.card {
			position: relative;
			z-index: 1;
			background: #fff;
			border-radius: 25px;
			box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
			width: 100%;
			max-width: 420px;
			padding: 40px 35px 50px 35px;
			animation: fadeInUp 0.6s ease forwards;
		}

		@keyframes fadeInUp {
			from {
				opacity: 0;
				transform: translateY(30px);
			}
			to {
				opacity: 1;
				transform: translateY(0);
			}
		}

		h2 {
			color: #b71c1c;
			font-weight: 700;
			text-align: center;
			margin-bottom: 35px;
			letter-spacing: 2px;
			text-transform: uppercase;
		}

		.icon-wrapper {
			text-align: center;
			margin-bottom: 25px;
		}

		.icon-wrapper i {
			font-size: 90px;
			color: #b71c1c;
			text-shadow: 0 0 10px rgba(183, 28, 28, 0.6);
		}

		/* Floating label effect */
		.form-group {
			position: relative;
			margin-bottom: 30px;
		}

		.form-control {
			width: 100%;
			border-radius: 15px;
			border: 1.5px solid #ccc;
			padding: 16px 45px 16px 20px;
			font-size: 16px;
			transition: border-color 0.3s ease;
			box-shadow: none;
			background: #fafafa;
			font-weight: 500;
		}

		.form-control:focus {
			border-color: #b71c1c;
			background: #fff;
			box-shadow: 0 0 8px rgba(183, 28, 28, 0.4);
			outline: none;
		}

		label.form-label {
			position: absolute;
			top: 50%;
			left: 20px;
			color: #999;
			font-weight: 500;
			font-size: 16px;
			pointer-events: none;
			transform: translateY(-50%);
			transition: all 0.3s ease;
			background: white;
			padding: 0 6px;
		}

		.form-control:focus + label,
		.form-control:not(:placeholder-shown) + label {
			top: -8px;
			left: 15px;
			color: #b71c1c;
			font-size: 12px;
			font-weight: 600;
			letter-spacing: 0.8px;
		}

		/* Icon inside label */
		label.form-label i {
			margin-right: 8px;
			color: #b71c1c;
		}

		/* Password toggle button */
		.password-toggle {
			position: absolute;
			top: 50%;
			right: 20px;
			transform: translateY(-50%);
			cursor: pointer;
			color: #b71c1c;
			font-size: 20px;
			transition: color 0.3s ease;
			user-select: none;
		}

		.password-toggle:hover {
			color: #7f0000;
		}

		.btn-custom {
			background-color: #b71c1c;
			color: white;
			font-weight: 700;
			border-radius: 25px;
			padding: 14px 0;
			font-size: 18px;
			box-shadow: 0 8px 20px rgba(183, 28, 28, 0.35);
			transition: all 0.3s ease;
			border: none;
			width: 100%;
		}

		.btn-custom:hover {
			background-color: #7f0000;
			box-shadow: 0 12px 28px rgba(127, 0, 0, 0.5);
		}

		.register-link {
			display: block;
			text-align: center;
			margin-top: 22px;
			color: #b71c1c;
			font-weight: 600;
			letter-spacing: 0.5px;
			text-decoration: none;
			transition: color 0.3s ease;
		}

		.register-link:hover {
			color: #7f0000;
			text-decoration: underline;
		}

		/* Responsive tweaks */
		@media (max-width: 480px) {
			.card {
				padding: 30px 25px 40px 25px;
			}

			h2 {
				font-size: 22px;
				margin-bottom: 28px;
			}

			.icon-wrapper i {
				font-size: 70px;
			}

			.form-control {
				font-size: 14px;
			}

			.btn-custom {
				font-size: 16px;
				padding: 12px 0;
			}
		}
	</style>
</head>
<body>
	<div class="card" role="main" aria-label="Login form">
		<form method="post" action="" novalidate>
			<h2>Login</h2>

			<div class="icon-wrapper" aria-hidden="true">
				<i class="fas fa-user-circle"></i>
			</div>

			<div class="form-group">
				<input
					type="text"
					id="username"
					name="username"
					class="form-control"
					placeholder=" "
					required
					aria-required="true"
					autocomplete="username"
				/>
				<label for="username" class="form-label"
					><i class="fas fa-user"></i> Username</label
				>
			</div>

			<div class="form-group position-relative">
				<input
					type="password"
					id="password"
					name="password"
					class="form-control"
					placeholder=" "
					required
					aria-required="true"
					autocomplete="current-password"
				/>
				<label for="password" class="form-label"
					><i class="fas fa-lock"></i> Password</label
				>

				<span id="togglePassword" class="password-toggle" role="button" tabindex="0" aria-label="Show or hide password" title="Show/Hide Password">
					<i class="fas fa-eye"></i>
				</span>
			</div>

			<button type="submit" class="btn btn-custom" aria-label="Submit login form">
				Login <i class="fas fa-sign-in-alt ml-2"></i>
			</button>

			<a href="register.php" class="register-link" tabindex="0"
				><i class="fas fa-user-plus"></i> Don’t have an account? Register here</a
			>
		</form>
	</div>

	<!-- Bootstrap JS -->
	<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

	<script>
		const togglePassword = document.querySelector('#togglePassword');
		const password = document.querySelector('#password');

		togglePassword.addEventListener('click', () => {
			const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
			password.setAttribute('type', type);
			togglePassword.innerHTML =
				type === 'password'
					? '<i class="fas fa-eye"></i>'
					: '<i class="fas fa-eye-slash"></i>';
		});

		// Allow keyboard toggle for accessibility
		togglePassword.addEventListener('keydown', (e) => {
			if (e.key === 'Enter' || e.key === ' ') {
				e.preventDefault();
				togglePassword.click();
			}
		});
	</script>
</body>
</html>
