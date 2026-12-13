<!doctype html>
<html lang="en" class="semi-dark">

<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script>
		(function () {
			var themes = ["light-theme", "dark-theme", "semi-dark", "minimal-theme"];
			var savedTheme = window.localStorage.getItem("browser-app.admin-theme");

			if (themes.indexOf(savedTheme) !== -1) {
				document.documentElement.classList.remove("light-theme", "dark-theme", "semi-dark", "minimal-theme");
				document.documentElement.classList.add(savedTheme);
			}
		})();
	</script>
	<!--favicon-->
	<link rel="icon" href='{{asset("assets/images/favicon-32x32.png")}}' type="image/png" />
	<!--plugins-->
	
	<link href='{{asset("assets/plugins/vectormap/jquery-jvectormap-2.0.2.css")}}'' rel="stylesheet"/>
	<link href='{{asset("assets/plugins/simplebar/css/simplebar.css")}}' rel="stylesheet" />
	<link href='{{asset("assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css")}}' rel="stylesheet" />
	<link href='{{asset("assets/plugins/metismenu/css/metisMenu.min.css")}}' rel="stylesheet" />
	<!-- loader-->
	
	<!-- Bootstrap CSS -->
	<link href='{{asset("assets/css/bootstrap.min.css")}}' rel="stylesheet">
	<link href='{{asset("assets/css/bootstrap-extended.css")}}' rel="stylesheet">

	<link href='{{asset("assets/css/app.css")}}' rel="stylesheet">
	<link href='{{asset("assets/css/icons.css")}}' rel="stylesheet">
	<!-- Theme Style CSS -->
	<link rel="stylesheet" href='{{asset("assets/css/dark-theme.css")}}' />
	<link rel="stylesheet" href='{{asset("assets/css/semi-dark.css")}}' />
	<link rel="stylesheet" href='{{asset("assets/css/header-colors.css")}}' />
	<script src="{{ asset('js/sweetalert2.js') }}"></script>
	<title>IT Stock</title>
</head>