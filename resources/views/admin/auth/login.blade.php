<!DOCTYPE html>
<html class="no-js" lang="zxx">
	<head>
		<!-- Meta Tags -->
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

		<!-- Site Title -->
		<title>Beyond Borders Travel Agency — Super Admin Login</title>

		<!-- Fav Icon -->
		<link rel="icon" href="{{ asset('uploads/brand/favicon.png') }}">

        <!--  Stylesheet -->
		<link rel="stylesheet" href="{{ asset('/backend/css/bootstrap.min.css') }}">
		<link rel="stylesheet" href="{{ asset('backend/css/slick.min.css') }}">
		<link rel="stylesheet" href="{{ asset('backend/css/font-awesome-all.min.css') }}">
		<link rel="stylesheet" href="{{ asset('backend/css/nice-select.min.css') }}">
		<link rel="stylesheet" href="{{ asset('backend/css/reset.css') }}">
		<link rel="stylesheet" href="{{ asset('backend/css/style.css') }}">
		<link rel="stylesheet" href="{{ asset('backend/css/dev.css') }}">
        <link rel="stylesheet" href="{{ asset('global/toastr/toastr.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/beyond-borders-dashboard.css') }}?v={{ filemtime(public_path('assets/css/beyond-borders-dashboard.css')) }}">
        <style>
            .bb-admin-login-banner {
                background: linear-gradient(145deg, #1B164F 0%, #2D2677 58%, #4CAEE3 100%) !important;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                padding: 48px 36px;
                color: #ffffff;
                text-align: center;
                position: relative;
                overflow: hidden;
            }
            .bb-admin-login-banner::after {
                content: '';
                position: absolute;
                bottom: 0;
                left: 0;
                right: 0;
                height: 6px;
                background: linear-gradient(90deg, #4CAEE3 0%, #D62884 55%, #F58220 100%);
            }
            .bb-admin-login-logo {
                max-height: 110px;
                width: auto;
                margin-bottom: 24px;
            }
            .crancy-wc__logo img {
                max-height: 76px !important;
                width: auto !important;
            }
        </style>


	</head>
	<body id="crancy-dark-light">

		<div class="body-bg">

			<section class="crancy-wc crancy-wc__full crancy-bg-cover">
				<div class="crancy-wc__form">
					<!-- Welcome Banner -->
					<div class="crancy-wc__form--middle">
                        <div class="crancy-wc__banner bb-admin-login-banner">
                            <img src="{{ asset('uploads/brand/logo-agency-white.png') }}" alt="Beyond Borders Travel Agency" class="bb-admin-login-logo">
                            <h3 style="color:#ffffff;font-weight:800;font-size:26px;margin-bottom:12px;">TRAVEL BEYOND BORDERS.</h3>
                            <p style="color:rgba(255,255,255,0.88);max-width:360px;font-size:14.5px;line-height:1.6;">
                                Administrative Control Portal for Beyond Borders Travel Agency PTY LTD (Reg: BW000660606). Authorized personnel only.
                            </p>
                        </div>
						<div class="crancy-wc__form-inner-flex">
						<div class="crancy-wc__form-inner">
							<div class="crancy-wc__logo">
								<a href="{{ route('home') }}"><img src="{{ asset('uploads/brand/logo-agency-color.png') }}" alt="Beyond Borders Travel Agency"></a>
							</div>

							<div class="crancy-wc__form-inside-df">
							<div class="crancy-wc__form-inside">
								<div class="crancy-wc__form-middle">
									<div class="crancy-wc__form-top">

										@if ($has_super_admin)
											<div class="crancy-wc__heading pd-btm-20">
												<h3 class="crancy-wc__form-title crancy-wc__form-title__one m-0" style="color:#1B164F;">{{ __('Super Admin Sign In') }}</h3>
												<p>{{ __('Beyond Borders Travel Agency Administration') }}</p>
											</div>
											<!-- Sign in Form -->
											<form class="crancy-wc__form-main" action="{{ route('admin.store-login') }}" method="post">
												@csrf
												<div class="row">
													<div class="col-12">
														<!-- Form Group -->
														<div class="form-group">
															<div class="form-group__input">
																<input class="crancy-wc__form-input" type="email" name="email" placeholder="{{ __('translate.Email') }}">
															</div>
														</div>
													</div>
													<div class="col-12">
														<!-- Form Group -->
														<div class="form-group">
															<div class="form-group__input">
																<input class="crancy-wc__form-input" placeholder="{{ __('translate.Password') }}" id="password-field" type="password" name="password">
																<span class="crancy-wc__toggle"><i class="fas fa-eye-slash" id="toggle-icon"></i></span>
															</div>
														</div>
													</div>
												</div>

												<!-- Form Group -->
												<div class="form-group mg-top-30">
													<div class="crancy-wc__button">
														<button class="ntfmax-wc__btn" type="submit">{{ __('translate.Login Now') }}</button>
													</div>
												</div>

											</form>
											<!-- End Sign in Form -->
										@else
											<div class="crancy-wc__heading pd-btm-20">
												<h3 class="crancy-wc__form-title crancy-wc__form-title__one m-0">{{ __('Admin Setup Required') }}</h3>
												<p>{{ __('Public admin registration is disabled for security. Run the CLI command to create the initial Super Admin:') }}</p>
												<code style="display:block;padding:10px;background:#f4f4f4;border-radius:6px;margin-top:8px;">php artisan beyondborders:create-admin</code>
											</div>
										@endif
										
									</div>

								</div>
							</div>
							</div>

						</div>
						</div>


					</div>
					<!-- End Welcome Banner -->
				</div>
			</section>

		</div>

		<!--  Scripts -->
		<script src="{{ asset('global/js/jquery-3.7.1.min.js') }}"></script>
		<script src="{{ asset('backend/js/jquery-migrate.js') }}"></script>
		<script src="{{ asset('backend/js/popper.min.js') }}"></script>
		<script src="{{ asset('backend/js/bootstrap.min.js') }}"></script>
		<script src="{{ asset('backend/js/nice-select.min.js') }}"></script>
		<script src="{{ asset('backend/js/main.js') }}"></script>
        <script src="{{ asset('global/toastr/toastr.min.js') }}"></script>

        <script>
            (function($) {
                "use strict"
                $(document).ready(function () {

					const session_notify_message = @json(Session::get('message'));
					
					if(session_notify_message != null){
						const session_notify_type = @json(Session::get('alert-type', 'info'));
						switch (session_notify_type) {
							case 'info':
								toastr.info(session_notify_message);
								break;
							case 'success':
								toastr.success(session_notify_message);
								break;
							case 'warning':
								toastr.warning(session_notify_message);
								break;
							case 'error':
								toastr.error(session_notify_message);
								break;
						}
					}

					const validation_errors = @json($errors->all());
					
					if (validation_errors.length > 0) {
						validation_errors.forEach(error => toastr.error(error));
					}

                });
            })(jQuery);

        </script>

	</body>
</html>
