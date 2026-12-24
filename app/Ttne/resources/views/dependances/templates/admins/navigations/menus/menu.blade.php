<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>TnE - @yield('titre')</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
      <!-- 🔐 CSRF TOKEN -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- CONSOMMABLES DEBUT --}}
        {{-- SELECT2 --}}
        <link rel="stylesheet" href="{{asset('dependances/templates/consomables/selects/select2.css')}}">
        {{-- FONTAWS --}}
        <link rel="stylesheet" href="{{asset('dependances/templates/admins/css/font-awesome.min.css')}}">

        {{-- <link rel="stylesheet" href="{{asset('dependances/templates/consomables/autres/monstyle.css')}}"> --}}
        {{-- MONSTYLE --}}
        <link rel="stylesheet" href="{{asset('dependances/templates/consomables/autres/monstyle.css')}}">
        <link rel="stylesheet" href="{{asset('dependances/templates/consomables/autres/histopage.css')}}">
        {{-- MON DATA TABLE DEBUT --}}
            <link rel="stylesheet" href="{{asset('dependances/templates/consomables/tables/table.css')}}">
        {{-- MON DATA TABLE FIN --}}
    {{-- CONSOMMABLES FIN --}}
    <!-- favicon
		============================================ -->
    <link rel="shortcut icon" type="image/x-icon" href="img/favicon.ico">
    <!-- Google Fonts
		============================================ -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,700,900" rel="stylesheet">
    <!-- Bootstrap CSS
		============================================ -->
    <link rel="stylesheet" href="{{asset('dependances/templates/admins/css/bootstrap.min.css')}}">
    <!-- Bootstrap CSS
		============================================ -->
    <link rel="stylesheet" href="{{asset('dependances/templates/admins/css/font-awesome.min.css')}}">
    <!-- owl.carousel CSS
		============================================ -->
    <link rel="stylesheet" href="{{asset('dependances/templates/admins/css/owl.carousel.css')}}">
    <link rel="stylesheet" href="{{asset('dependances/templates/admins/css/owl.theme.css')}}">
    <link rel="stylesheet" href="{{asset('dependances/templates/admins/css/owl.transitions.css')}}">


    <link rel="stylesheet" href="{{asset('dependances/templates/admins/admins/css/data-table/bootstrap-table.css')}}">
    <link rel="stylesheet" href="{{asset('dependances/templates/admins/admins/css/data-table/bootstrap-editable.css')}}">

    <!-- animate CSS
		============================================ -->
    <link rel="stylesheet" href="{{asset('dependances/templates/admins/css/animate.css')}}">
    <!-- normalize CSS
		============================================ -->
    <link rel="stylesheet" href="{{asset('dependances/templates/admins/css/normalize.css')}}">
    <!-- meanmenu icon CSS
		============================================ -->
    <link rel="stylesheet" href="{{asset('dependances/templates/admins/css/meanmenu.min.css')}}">
    <!-- main CSS
		============================================ -->
    <link rel="stylesheet" href="{{asset('dependances/templates/admins/css/main.css')}}">
    <!-- educate icon CSS
		============================================ -->
    <link rel="stylesheet" href="{{asset('dependances/templates/admins/css/educate-custon-icon.css')}}">
    <!-- morrisjs CSS
		============================================ -->
    <link rel="stylesheet" href="{{asset('dependances/templates/admins/css/morrisjs/morris.css')}}">
    <!-- mCustomScrollbar CSS
		============================================ -->
    <link rel="stylesheet" href="{{asset('dependances/templates/admins/css/scrollbar/jquery.mCustomScrollbar.min.css')}}">
    <!-- metisMenu CSS
		============================================ -->
    <link rel="stylesheet" href="{{asset('dependances/templates/admins/css/metisMenu/metisMenu.min.css')}}">
    <link rel="stylesheet" href="{{asset('dependances/templates/admins/css/metisMenu/metisMenu-vertical.css')}}">
    <!-- calendar CSS
		============================================ -->
    <link rel="stylesheet" href="css/calendar/fullcalendar.min.css">
    <link rel="stylesheet" href="{{asset('dependances/templates/admins/css/calendar/fullcalendar.print.min.css')}}">
    <!-- style CSS
		============================================ -->
    <link rel="stylesheet" href="{{asset('dependances/templates/admins/style.css')}}">
    <!-- responsive CSS
		============================================ -->
    <link rel="stylesheet" href="{{asset('dependances/templates/admins/css/responsive.css')}}">
    <!-- modernizr JS
		============================================ -->
    <script src="{{asset('dependances/templates/admins/js/vendor/modernizr-2.8.3.min.js')}}"></script>
</head>

<body x-data>

    @yield('header')
    <!--[if lt IE 8]>
		<p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
	<![endif]-->
    <!-- Start Header menu area -->
    <div class="left-sidebar-pro">
        <nav id="sidebar" class="">
            <div class="sidebar-header">
                <a href="index.html"><img class="main-logo" src="img/logo/logo.png" alt="" /></a>
                <strong><a href="index.html"><img src="img/logo/logosn.png" alt="" /></a></strong>
            </div>
            <div class="left-custom-menu-adp-wrap comment-scrollbar">
                <nav class="sidebar-nav left-sidebar-menu-pro">
                    <ul class="metismenu" id="menu1">
                        <li class="active">
                            <a class="has-arrow" href="index.html">
								   <span class="educate-icon educate-home icon-wrap"></span>
								   <span class="mini-click-non">Paramétrages</span>
								</a>
                            <ul class="submenu-angle" aria-expanded="true">
                                <li><a title="Dashboard v.1" href="{{route('ADM-TP-type')}}"><span class="mini-sub-pro">Type de Paramétre</span></a></li>
                                <li><a title="Dashboard v.2" href="{{route('ADM-P-par')}}"><span class="mini-sub-pro">Parametre</span></a></li>
                                {{-- <li><a title="Dashboard v.3" href="index-2.html"><span class="mini-sub-pro">Dashboard v.3</span></a></li> --}}
                                {{-- <li><a title="Analytics" href="analytics.html"><span class="mini-sub-pro">Analytics</span></a></li> --}}
                                {{-- <li><a title="Widgets" href="widgets.html"><span class="mini-sub-pro">Widgets</span></a></li> --}}
                            </ul>
                        </li>
                        <li>
                            <a title="Landing Page" href="events.html" aria-expanded="false"><span class="educate-icon educate-event icon-wrap sub-icon-mg" aria-hidden="true"></span> <span class="mini-click-non">Event</span></a>
                        </li>
                        <li>
                            <a class="has-arrow" href="#" aria-expanded="false"><span class="educate-icon educate-professor icon-wrap"></span> <span class="mini-click-non">Access</span></a>
                            <ul class="submenu-angle" aria-expanded="false">
                                <li><a title="All Professors" href="{{route('ADM-PRO-pro')}}"><span class="mini-sub-pro">Profil</span></a></li>
                                <li><a title="Add Professor" href="{{route('ADM-HBL-hbl')}}"><span class="mini-sub-pro">Habilitation</span></a></li>
                                {{-- <li><a title="Edit Professor" href="edit-professor.html"><span class="mini-sub-pro">Edit Professor</span></a></li> --}}
                                {{-- <li><a title="Professor Profile" href="professor-profile.html"><span class="mini-sub-pro">Professor Profile</span></a></li> --}}
                            </ul>
                        </li>
                        <li>
                            <a class="has-arrow" href="all-students.html" aria-expanded="false"><span class="educate-icon educate-student icon-wrap"></span> <span class="mini-click-non">Users</span></a>
                            <ul class="submenu-angle" aria-expanded="false">
                                <li><a title="Edit Students" href="{{route('ADM-USER-pers')}}"><span class="mini-sub-pro">Personnel</span></a></li>
                                <li><a title="Add Students" href="{{route('ADM-USER-membre')}}"><span class="mini-sub-pro">Membres</span></a></li>
                                <li><a title="Students Profile" href="{{route('ADM-USER-demande')}}"><span class="mini-sub-pro">Demandes</span></a></li>
                                <li><a title="All Students" href="{{route('ADM-USER-rejeter')}}"><span class="mini-sub-pro">Rejets</span></a></li>
                            </ul>
                        </li>
                        <li>
                            <a class="has-arrow" href="all-courses.html" aria-expanded="false"><span class="educate-icon educate-course icon-wrap"></span> <span class="mini-click-non">Délicatesses</span></a>
                            <ul class="submenu-angle" aria-expanded="false">
                                <li><a title="All Courses" href="all-courses.html"><span class="mini-sub-pro">All Courses</span></a></li>
                                <li><a title="Add Courses" href="{{route('ADM-G-groupe')}}"><span class="mini-sub-pro">Groupe</span></a></li>
                                <li><a title="Edit Courses" href="{{route('ADM-P-perio')}}"><span class="mini-sub-pro">Periodicite</span></a></li>
                                <li><a title="Courses Profile" href="course-info.html"><span class="mini-sub-pro">Courses Info</span></a></li>
                                <li><a title="course Payment" href="course-payment.html"><span class="mini-sub-pro">Courses Payment</span></a></li>
                            </ul>
                        </li>
                        <li>
                            <a class="has-arrow" href="all-courses.html" aria-expanded="false"><span class="educate-icon educate-library icon-wrap"></span> <span class="mini-click-non">COMMUNAUTE</span></a>
                            <ul class="submenu-angle" aria-expanded="false">
                                <li><a title="All Library" href="{{route('AdminCommunaute')}}"><span class="mini-sub-pro">Groupes</span></a></li>
                                <li><a title="Add Library" href="add-library-assets.html"><span class="mini-sub-pro">Add Library Asset</span></a></li>
                                <li><a title="Edit Library" href="edit-library-assets.html"><span class="mini-sub-pro">Edit Library Asset</span></a></li>
                            </ul>
                        </li>
                        <li>
                            <a class="has-arrow" href="all-courses.html" aria-expanded="false"><span class="educate-icon educate-department icon-wrap"></span> <span class="mini-click-non">Departments</span></a>
                            <ul class="submenu-angle" aria-expanded="false">
                                <li><a title="Departments List" href="departments.html"><span class="mini-sub-pro">Departments List</span></a></li>
                                <li><a title="Add Departments" href="add-department.html"><span class="mini-sub-pro">Add Departments</span></a></li>
                                <li><a title="Edit Departments" href="edit-department.html"><span class="mini-sub-pro">Edit Departments</span></a></li>
                            </ul>
                        </li>
                        <li>
                            <a class="has-arrow" href="mailbox.html" aria-expanded="false"><span class="educate-icon educate-message icon-wrap"></span> <span class="mini-click-non">Mailbox</span></a>
                            <ul class="submenu-angle" aria-expanded="false">
                                <li><a title="Inbox" href="mailbox.html"><span class="mini-sub-pro">Inbox</span></a></li>
                                <li><a title="View Mail" href="mailbox-view.html"><span class="mini-sub-pro">View Mail</span></a></li>
                                <li><a title="Compose Mail" href="mailbox-compose.html"><span class="mini-sub-pro">Compose Mail</span></a></li>
                            </ul>
                        </li>
                        <li>
                            <a class="has-arrow" href="mailbox.html" aria-expanded="false"><span class="educate-icon educate-interface icon-wrap"></span> <span class="mini-click-non">Interface</span></a>
                            <ul class="submenu-angle interface-mini-nb-dp" aria-expanded="false">
                                <li><a title="Google Map" href="google-map.html"><span class="mini-sub-pro">Google Map</span></a></li>
                                <li><a title="Data Maps" href="data-maps.html"><span class="mini-sub-pro">Data Maps</span></a></li>
                                <li><a title="Pdf Viewer" href="pdf-viewer.html"><span class="mini-sub-pro">Pdf Viewer</span></a></li>
                                <li><a title="X-Editable" href="x-editable.html"><span class="mini-sub-pro">X-Editable</span></a></li>
                                <li><a title="Code Editor" href="code-editor.html"><span class="mini-sub-pro">Code Editor</span></a></li>
                                <li><a title="Tree View" href="tree-view.html"><span class="mini-sub-pro">Tree View</span></a></li>
                                <li><a title="Preloader" href="preloader.html"><span class="mini-sub-pro">Preloader</span></a></li>
                                <li><a title="Images Cropper" href="images-cropper.html"><span class="mini-sub-pro">Images Cropper</span></a></li>
                            </ul>
                        </li>
                        <li>
                            <a class="has-arrow" href="mailbox.html" aria-expanded="false"><span class="educate-icon educate-charts icon-wrap"></span> <span class="mini-click-non">Charts</span></a>
                            <ul class="submenu-angle chart-mini-nb-dp" aria-expanded="false">
                                <li><a title="Bar Charts" href="bar-charts.html"><span class="mini-sub-pro">Bar Charts</span></a></li>
                                <li><a title="Line Charts" href="line-charts.html"><span class="mini-sub-pro">Line Charts</span></a></li>
                                <li><a title="Area Charts" href="area-charts.html"><span class="mini-sub-pro">Area Charts</span></a></li>
                                <li><a title="Rounded Charts" href="rounded-chart.html"><span class="mini-sub-pro">Rounded Charts</span></a></li>
                                <li><a title="C3 Charts" href="c3.html"><span class="mini-sub-pro">C3 Charts</span></a></li>
                                <li><a title="Sparkline Charts" href="sparkline.html"><span class="mini-sub-pro">Sparkline Charts</span></a></li>
                                <li><a title="Peity Charts" href="peity.html"><span class="mini-sub-pro">Peity Charts</span></a></li>
                            </ul>
                        </li>
                        <li>
                            <a class="has-arrow" href="mailbox.html" aria-expanded="false"><span class="educate-icon educate-data-table icon-wrap"></span> <span class="mini-click-non">Data Tables</span></a>
                            <ul class="submenu-angle" aria-expanded="false">
                                <li><a title="Peity Charts" href="static-table.html"><span class="mini-sub-pro">Static Table</span></a></li>
                                <li><a title="Data Table" href="data-table.html"><span class="mini-sub-pro">Data Table</span></a></li>
                            </ul>
                        </li>
                        <li>
                            <a class="has-arrow" href="mailbox.html" aria-expanded="false"><span class="educate-icon educate-form icon-wrap"></span> <span class="mini-click-non">Forms Elements</span></a>
                            <ul class="submenu-angle form-mini-nb-dp" aria-expanded="false">
                                <li><a title="Basic Form Elements" href="basic-form-element.html"><span class="mini-sub-pro">Bc Form Elements</span></a></li>
                                <li><a title="Advance Form Elements" href="advance-form-element.html"><span class="mini-sub-pro">Ad Form Elements</span></a></li>
                                <li><a title="Password Meter" href="password-meter.html"><span class="mini-sub-pro">Password Meter</span></a></li>
                                <li><a title="Multi Upload" href="multi-upload.html"><span class="mini-sub-pro">Multi Upload</span></a></li>
                                <li><a title="Text Editor" href="tinymc.html"><span class="mini-sub-pro">Text Editor</span></a></li>
                                <li><a title="Dual List Box" href="dual-list-box.html"><span class="mini-sub-pro">Dual List Box</span></a></li>
                            </ul>
                        </li>
                        <li>
                            <a class="has-arrow" href="mailbox.html" aria-expanded="false"><span class="educate-icon educate-apps icon-wrap"></span> <span class="mini-click-non">App views</span></a>
                            <ul class="submenu-angle app-mini-nb-dp" aria-expanded="false">
                                <li><a title="Notifications" href="notifications.html"><span class="mini-sub-pro">Notifications</span></a></li>
                                <li><a title="Alerts" href="alerts.html"><span class="mini-sub-pro">Alerts</span></a></li>
                                <li><a title="Modals" href="modals.html"><span class="mini-sub-pro">Modals</span></a></li>
                                <li><a title="Buttons" href="buttons.html"><span class="mini-sub-pro">Buttons</span></a></li>
                                <li><a title="Tabs" href="tabs.html"><span class="mini-sub-pro">Tabs</span></a></li>
                                <li><a title="Accordion" href="accordion.html"><span class="mini-sub-pro">Accordion</span></a></li>
                            </ul>
                        </li>
                        <li id="removable">
                            <a class="has-arrow" href="#" aria-expanded="false"><span class="educate-icon educate-pages icon-wrap"></span> <span class="mini-click-non">Corbeilles</span></a>
                            <ul class="submenu-angle page-mini-nb-dp" aria-expanded="false">
                                <li><a title="Login" href="{{route('ADM-CRB-CBL')}}"><span class="mini-sub-pro">Corbeille</span></a></li>
                                {{-- <li><a title="Register" href="register.html"><span class="mini-sub-pro">Register</span></a></li>
                                <li><a title="Lock" href="lock.html"><span class="mini-sub-pro">Lock</span></a></li>
                                <li><a title="Password Recovery" href="password-recovery.html"><span class="mini-sub-pro">Password Recovery</span></a></li>
                                <li><a title="404 Page" href="404.html"><span class="mini-sub-pro">404 Page</span></a></li>
                                <li><a title="500 Page" href="500.html"><span class="mini-sub-pro">500 Page</span></a></li> --}}
                            </ul>
                        </li>
                    </ul>
                </nav>
            </div>
        </nav>
    </div>
    <!-- End Header menu area -->
    <!-- Start Welcome area -->
    <div class="all-content-wrapper contenu-body">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="logo-pro">
                        <a href="index.html"><img class="main-logo" src="{{asset('dependances/templates/admins/img/logo/logo.png')}}" alt="" /></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-advance-area">
            <div class="header-top-area">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 contenu-header">
                            <div class="header-top-wraper">
                                <div class="row">
                                    <div class="col-lg-1 col-md-0 col-sm-1 col-xs-12">
                                        <div class="menu-switcher-pro">
                                            <button type="button" id="sidebarCollapse" class="btn bar-button-pro header-drl-controller-btn btn-info navbar-btn">
													<i class="educate-icon educate-nav"></i>
												</button>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-7 col-sm-6 col-xs-12">
                                        <div class="header-top-menu tabl-d-n">
                                            <ul class="nav navbar-nav mai-top-nav">
                                                <li class="nav-item"><a href="#" class="nav-link">Home</a>
                                                </li>
                                                <li class="nav-item"><a href="#" class="nav-link">About</a>
                                                </li>
                                                <li class="nav-item"><a href="#" class="nav-link">Services</a>
                                                </li>
                                                <li class="nav-item dropdown res-dis-nn">
                                                    <a href="#" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle">Project <span class="angle-down-topmenu"><i class="fa fa-angle-down"></i></span></a>
                                                    <div role="menu" class="dropdown-menu animated zoomIn">
                                                        <a href="#" class="dropdown-item">Documentation</a>
                                                        <a href="#" class="dropdown-item">Expert Backend</a>
                                                        <a href="#" class="dropdown-item">Expert FrontEnd</a>
                                                        <a href="#" class="dropdown-item">Contact Support</a>
                                                    </div>
                                                </li>
                                                <li class="nav-item"><a href="#" class="nav-link">Support</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-5 col-md-5 col-sm-12 col-xs-12">
                                        <div class="header-right-info">
                                            <ul class="nav navbar-nav mai-top-nav header-right-menu">
                                                <li class="nav-item dropdown">
                                                    <a href="#" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle"><i class="educate-icon educate-message edu-chat-pro" aria-hidden="true"></i><span class="indicator-ms"></span></a>
                                                    <div role="menu" class="author-message-top dropdown-menu animated zoomIn">
                                                        <div class="message-single-top">
                                                            <h1>Message</h1>
                                                        </div>
                                                        <ul class="message-menu">
                                                            <li>
                                                                <a href="#">
                                                                    <div class="message-img">
                                                                        <img src="img/contact/1.jpg" alt="">
                                                                    </div>
                                                                    <div class="message-content">
                                                                        <span class="message-date">16 Sept</span>
                                                                        <h2>Advanda Cro</h2>
                                                                        <p>Please done this project as soon possible.</p>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="#">
                                                                    <div class="message-img">
                                                                        <img src="img/contact/4.jpg" alt="">
                                                                    </div>
                                                                    <div class="message-content">
                                                                        <span class="message-date">16 Sept</span>
                                                                        <h2>Sulaiman din</h2>
                                                                        <p>Please done this project as soon possible.</p>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="#">
                                                                    <div class="message-img">
                                                                        <img src="img/contact/3.jpg" alt="">
                                                                    </div>
                                                                    <div class="message-content">
                                                                        <span class="message-date">16 Sept</span>
                                                                        <h2>Victor Jara</h2>
                                                                        <p>Please done this project as soon possible.</p>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="#">
                                                                    <div class="message-img">
                                                                        <img src="img/contact/2.jpg" alt="">
                                                                    </div>
                                                                    <div class="message-content">
                                                                        <span class="message-date">16 Sept</span>
                                                                        <h2>Victor Jara</h2>
                                                                        <p>Please done this project as soon possible.</p>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                        <div class="message-view">
                                                            <a href="#">View All Messages</a>
                                                        </div>
                                                    </div>
                                                </li>
                                                {{-- NOTIFICATION DEBUT --}}

{{-- ==========================================================
    TTNE — CENTRE DE NOTIFICATIONS
    VERSION DYNAMIQUE — FUTURISTIC UI
    Bootstrap 4 / Font Awesome 4.7
========================================================== --}}


@php
    /*
    |--------------------------------------------------------------------------
    | CONFIGURATION DES NOTIFICATIONS
    |--------------------------------------------------------------------------
    */

    $estConnecteTTNE = auth()->check();

    $notificationsTTNE = collect();
    $notificationsNonLuesTTNE = 0;
    $notificationsTotalTTNE = 0;

    $notificationRefreshUrl = '';
    $notificationReadUrl = '';
    $notificationReadAllUrl = '';

    /*
    |--------------------------------------------------------------------------
    | NOTIFICATIONS RÉELLES
    |--------------------------------------------------------------------------
    */

    if ($estConnecteTTNE) {
        $userIdTTNE = (int) auth()->id();

        $notificationServiceTTNE = app(
            \App\Services\Core\NotificationUtilisateurService::class
        );

        $notificationsTTNE = $notificationServiceTTNE
            ->dernieresPourUtilisateur($userIdTTNE, 6);

        $notificationsNonLuesTTNE = $notificationServiceTTNE
            ->compterNonLues($userIdTTNE);

        $notificationsTotalTTNE = $notificationServiceTTNE
            ->compterToutes($userIdTTNE);

        $notificationRefreshUrl = route('NTF-UTIL-ACTUALISER');

        $notificationReadUrl = route('NTF-UTIL-LIRE', [
            'notification' => '__ID__'
        ]);

        $notificationReadAllUrl = route('NTF-UTIL-TOUT-LIRE');
    }

    /*
    |--------------------------------------------------------------------------
    | NOTIFICATIONS STATIQUES DE DÉMONSTRATION
    |--------------------------------------------------------------------------
    */

    if (!$estConnecteTTNE) {
        $notificationsTTNE = collect([
            (object) [
                'id' => 'demo-1',
                'code' => 'INVITATION_GROUPE',
                'titre' => 'Nouvelle invitation',
                'message' => 'Vous avez été invité à rejoindre un groupe communautaire.',
                'lien' => '#',
                'lu_le' => null,
                'created_at' => now()->subMinutes(5),
            ],
            (object) [
                'id' => 'demo-2',
                'code' => 'PAIEMENT_CONFIRME',
                'titre' => 'Paiement confirmé',
                'message' => 'Une opération de démonstration a été confirmée.',
                'lien' => '#',
                'lu_le' => null,
                'created_at' => now()->subMinutes(32),
            ],
            (object) [
                'id' => 'demo-3',
                'code' => 'RAPPEL_COTISATION',
                'titre' => 'Rappel de cotisation',
                'message' => 'Pensez à consulter vos prochaines échéances.',
                'lien' => '#',
                'lu_le' => now(),
                'created_at' => now()->subHours(2),
            ],
            (object) [
                'id' => 'demo-4',
                'code' => 'GROUPE_ACTIF',
                'titre' => 'Groupe activé',
                'message' => 'Votre espace communautaire est prêt.',
                'lien' => '#',
                'lu_le' => now(),
                'created_at' => now()->subHours(4),
            ],
        ]);

        $notificationsNonLuesTTNE = 2;
        $notificationsTotalTTNE = 4;
    }
@endphp


<li class="nav-item dropdown ttne-notification-item"
    id="ttneNotificationRoot"

    data-authenticated="{{ $estConnecteTTNE ? 'true' : 'false' }}"
    data-refresh-url="{{ $notificationRefreshUrl }}"
    data-read-url-template="{{ $notificationReadUrl }}"
    data-read-all-url="{{ $notificationReadAllUrl }}"
    data-csrf="{{ csrf_token() }}">

    {{-- CLOCHE --}}

    <a href="#"
       class="nav-link dropdown-toggle ttne-notification-trigger"
       id="ttneNotificationTrigger"
       data-toggle="dropdown"
       role="button"
       aria-haspopup="true"
       aria-expanded="false"
       aria-label="Afficher les notifications">

        <i class="educate-icon educate-bell" aria-hidden="true"></i>

        <span class="ttne-notification-indicator"
              id="ttneNotificationIndicator"
              @if($notificationsNonLuesTTNE <= 0) hidden @endif>
        </span>

        <span class="ttne-notification-badge"
              id="ttneNotificationBadge"
              @if($notificationsNonLuesTTNE <= 0) hidden @endif>
            {{ $notificationsNonLuesTTNE > 99 ? '99+' : $notificationsNonLuesTTNE }}
        </span>

    </a>


    {{-- PANNEAU --}}

    <div class="dropdown-menu notification-author ttne-notification-panel"
         aria-labelledby="ttneNotificationTrigger">

        {{-- EN-TÊTE --}}

        <div class="ttne-notification-header">

            <div class="ttne-notification-heading">

                <span class="ttne-notification-eyebrow">
                    CENTRE D'ACTIVITÉ
                </span>

                <h2>Notifications</h2>

                <p>
                    Suivez les activités de votre compte.
                </p>

            </div>

            <span class="ttne-notification-count"
                  id="ttneNotificationCount">
                {{ $notificationsNonLuesTTNE }}
            </span>

        </div>


        {{-- BARRE D'INFORMATION --}}

        <div class="ttne-notification-toolbar">

            <span class="ttne-notification-status">
                <span class="ttne-status-light"></span>
                Activité récente
            </span>

            <span class="ttne-notification-total"
                  id="ttneNotificationTotal">
                {{ $notificationsTotalTTNE }} notifications
            </span>

        </div>


        {{-- LISTE --}}

        <ul class="notification-menu ttne-notification-list"
            id="ttneNotificationList">

            @forelse($notificationsTTNE as $notification)

                @php
                    $codeNotification = strtoupper($notification->code ?? '');

                    $iconeNotification = 'fa-bell';
                    $typeNotification = 'neutral';

                    if (
                        strpos($codeNotification, 'INVITATION') !== false ||
                        strpos($codeNotification, 'GROUPE') !== false
                    ) {
                        $iconeNotification = 'fa-users';
                        $typeNotification = 'info';

                    } elseif (strpos($codeNotification, 'VALID') !== false) {
                        $iconeNotification = 'fa-check';
                        $typeNotification = 'success';

                    } elseif (strpos($codeNotification, 'REFUS') !== false) {
                        $iconeNotification = 'fa-times';
                        $typeNotification = 'warning';

                    } elseif (strpos($codeNotification, 'RAPPEL') !== false) {
                        $iconeNotification = 'fa-clock-o';
                        $typeNotification = 'warning';

                    } elseif (strpos($codeNotification, 'PAIEMENT') !== false) {
                        $iconeNotification = 'fa-credit-card';
                        $typeNotification = 'success';
                    }

                    $estNonLue = empty($notification->lu_le);
                @endphp

                <li class="{{ $estNonLue ? 'ttne-notification-unread' : '' }}"
                    data-notification-id="{{ $notification->id }}">

                    <a href="{{ $notification->lien ?: '#' }}"
                       class="ttne-notification-link"
                       data-notification-link
                       data-notification-id="{{ $notification->id }}">

                        <span class="ttne-notification-icon icon-{{ $typeNotification }}">
                            <i class="fa {{ $iconeNotification }}"
                               aria-hidden="true"></i>
                        </span>

                        <span class="ttne-notification-content">

                            <span class="ttne-notification-meta">

                                <span class="ttne-notification-category">
                                    {{ $notification->code ?: 'ACTIVITÉ' }}
                                </span>

                                <span class="ttne-notification-date"
                                      title="{{ optional($notification->created_at)->format('d/m/Y à H:i') }}">
                                    {{ optional($notification->created_at)->diffForHumans() }}
                                </span>

                            </span>

                            <strong>{{ $notification->titre }}</strong>

                            <span class="ttne-notification-message">
                                {{ $notification->message }}
                            </span>

                        </span>

                        @if($estNonLue)
                            <span class="ttne-notification-dot"></span>
                        @endif

                    </a>

                </li>

            @empty

                <li class="ttne-notification-empty">

                    <span class="ttne-empty-icon">
                        <i class="fa fa-bell-slash-o"></i>
                    </span>

                    <strong>Aucune notification</strong>

                    <span>
                        Vous êtes à jour. Nous vous informerons des prochaines activités.
                    </span>

                </li>

            @endforelse

        </ul>


        {{-- PIED --}}

        <div class="ttne-notification-footer">

            <span class="ttne-notification-footer-info">
                <i class="fa fa-shield"></i>
                {{ $estConnecteTTNE ? 'Vos notifications personnelles' : 'Mode démonstration' }}
            </span>

            <button type="button"
                    class="ttne-notification-mark-all"
                    id="ttneNotificationMarkAll"
                    @if($notificationsNonLuesTTNE <= 0) disabled @endif>

                <i class="fa fa-check-double"></i>
                Tout marquer comme lu

            </button>

        </div>


        {{-- CHARGEMENT --}}

        <div class="ttne-notification-loading"
             id="ttneNotificationLoading"
             aria-hidden="true">

            <span></span>
            Actualisation...

        </div>

    </div>

</li>

<style>

/* ==========================================================
   TTNE — NOTIFICATIONS
   FUTURISTIC DARK INTERFACE
   EDUCATE / BOOTSTRAP 4
========================================================== */

#ttneNotificationRoot {
    position: relative;
    --nt-cyan: #42d9ed;
    --nt-pink: #ff526f;
    --nt-bg: #141a29;
    --nt-white: #ffffff;
}

/* ==========================================================
   01. CLOCHE — ALIGNEMENT NATIF
========================================================== */

#ttneNotificationRoot > .ttne-notification-trigger {
    position: relative;
    text-decoration: none !important;
}

#ttneNotificationRoot > .ttne-notification-trigger::after {
    display: none !important;
}

.ttne-notification-trigger .educate-bell {
    display: inline-block;
    transform-origin: 50% 10%;
    transition: color .25s ease, filter .25s ease;
}

.ttne-notification-trigger:hover .educate-bell {
    color: var(--nt-cyan);
    filter: drop-shadow(0 0 7px var(--nt-cyan));
    animation: ntBell .55s ease;
}

@keyframes ntBell {
    0%, 100% { transform: rotate(0); }
    20% { transform: rotate(13deg); }
    40% { transform: rotate(-11deg); }
    60% { transform: rotate(7deg); }
    80% { transform: rotate(-4deg); }
}

/* ==========================================================
   02. INDICATEUR ET BADGE
========================================================== */

.ttne-notification-indicator {
    position: absolute;
    top: 7px;
    right: 3px;
    width: 8px;
    height: 8px;
    border: 1.5px solid #fff;
    border-radius: 50%;
    background: var(--nt-pink);
    box-shadow: 0 0 10px rgba(255, 82, 111, .7);
    animation: ntPulse 2s infinite;
}

.ttne-notification-indicator[hidden],
.ttne-notification-badge[hidden] {
    display: none !important;
}

.ttne-notification-badge {
    position: absolute;
    top: 0;
    right: -7px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 17px;
    height: 17px;
    padding: 0 4px;
    color: #fff;
    background: #e84866;
    border: 2px solid #10131d;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 800;
    line-height: 1;
    box-shadow: 0 0 10px rgba(232, 72, 102, .35);
}

@keyframes ntPulse {
    0%, 100% {
        box-shadow: 0 0 0 2px rgba(255, 82, 111, .12),
                    0 0 7px rgba(255, 82, 111, .55);
    }
    50% {
        box-shadow: 0 0 0 6px rgba(255, 82, 111, .04),
                    0 0 14px rgba(255, 82, 111, .9);
    }
}

/* ==========================================================
   03. PANNEAU PRINCIPAL
========================================================== */

#ttneNotificationRoot > .ttne-notification-panel {
    position: absolute;
    top: calc(100% + 10px);
    right: 0;
    left: auto;

    width: 370px;
    max-width: calc(100vw - 20px);
    min-width: 0;

    margin: 0 !important;
    padding: 0 !important;
    overflow: hidden;

    color: #fff !important;

    background-color: var(--nt-bg) !important;
    background-image:
        radial-gradient(
            circle at 90% 0%,
            rgba(0, 213, 240, .11),
            transparent 36%
        ),
        linear-gradient(
            145deg,
            #20283a,
            #141a29 65%,
            #101522
        ) !important;

    border: 1px solid rgba(110, 208, 225, .18) !important;
    border-radius: 15px !important;

    box-shadow:
        0 22px 55px rgba(0, 0, 0, .48),
        0 0 25px rgba(0, 213, 240, .07),
        inset 0 1px 0 rgba(255, 255, 255, .04) !important;

    z-index: 1050;
    transform-origin: top right;
}

/* Trait lumineux */

#ttneNotificationRoot > .ttne-notification-panel::before {
    content: "";
    position: absolute;
    top: 0;
    left: 12%;
    right: 12%;
    height: 1px;
    background: linear-gradient(
        90deg,
        transparent,
        rgba(76, 222, 241, .9),
        transparent
    );
    pointer-events: none;
    z-index: 3;
}

/* ==========================================================
   04. ANIMATION D'OUVERTURE
========================================================== */

#ttneNotificationRoot.show > .ttne-notification-panel {
    animation: ntPanelOpen .32s cubic-bezier(.16, 1, .3, 1) both;
}

@keyframes ntPanelOpen {
    from {
        opacity: 0;
        transform: translateY(13px) scale(.96);
        filter: blur(3px);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
        filter: blur(0);
    }
}

/* Animation de fermeture */

#ttneNotificationRoot:not(.show) > .ttne-notification-panel {
    animation: none;
}

.ttne-notification-panel,
.ttne-notification-panel * {
    box-sizing: border-box;
}

/* ==========================================================
   05. NEUTRALISATION EDUCATE
========================================================== */

.ttne-notification-panel .notification-menu,
.ttne-notification-panel .notification-menu > li,
.ttne-notification-panel .notification-menu > li > a {
    background-color: transparent !important;
}

.ttne-notification-panel .notification-menu {
    list-style: none !important;
}

/* ==========================================================
   06. EN-TÊTE
========================================================== */

.ttne-notification-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 19px 19px 16px;
    background: rgba(255, 255, 255, .018);
    border-bottom: 1px solid rgba(255, 255, 255, .07);
}

.ttne-notification-eyebrow {
    display: block;
    margin-bottom: 5px;
    color: #51d9eb;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.7px;
}

.ttne-notification-heading h2 {
    margin: 0 !important;
    color: #fff !important;
    font-size: 18px !important;
    font-weight: 700;
    line-height: 1.4;
}

.ttne-notification-heading p {
    margin: 4px 0 0 !important;
    color: rgba(255, 255, 255, .53) !important;
    font-size: 11px;
    line-height: 1.5;
}

.ttne-notification-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 35px;
    height: 35px;
    padding: 0 8px;
    color: #65e2f0;
    background: rgba(0, 213, 240, .09);
    border: 1px solid rgba(0, 213, 240, .23);
    border-radius: 10px;
    font-size: 13px;
    font-weight: 800;
}

/* ==========================================================
   07. BARRE D'INFORMATION
========================================================== */

.ttne-notification-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 11px 19px;
    border-bottom: 1px solid rgba(255, 255, 255, .055);
}

.ttne-notification-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: rgba(255, 255, 255, .76);
    font-size: 10px;
    font-weight: 600;
}

.ttne-status-light {
    width: 6px;
    height: 6px;
    flex: 0 0 6px;
    border-radius: 50%;
    background: #49dca6;
    box-shadow: 0 0 8px rgba(73, 220, 166, .7);
}

.ttne-notification-total {
    color: rgba(255, 255, 255, .42);
    font-size: 10px;
}

/* ==========================================================
   08. LISTE
========================================================== */

.ttne-notification-list {
    display: block !important;
    max-height: 355px;
    margin: 0 !important;
    padding: 5px 0 !important;
    overflow-x: hidden;
    overflow-y: auto;
    scrollbar-width: thin;
    scrollbar-color: rgba(76, 193, 211, .4) transparent;
}

.ttne-notification-list::-webkit-scrollbar {
    width: 5px;
}

.ttne-notification-list::-webkit-scrollbar-thumb {
    background: rgba(76, 193, 211, .4);
    border-radius: 10px;
}

.ttne-notification-list > li {
    display: block !important;
    margin: 0 !important;
    padding: 0 !important;
    border: 0 !important;
}

/* Apparition successive des éléments */

#ttneNotificationRoot.show .ttne-notification-list > li {
    animation: ntItemAppear .35s ease both;
}

#ttneNotificationRoot.show .ttne-notification-list > li:nth-child(1) { animation-delay: .04s; }
#ttneNotificationRoot.show .ttne-notification-list > li:nth-child(2) { animation-delay: .08s; }
#ttneNotificationRoot.show .ttne-notification-list > li:nth-child(3) { animation-delay: .12s; }
#ttneNotificationRoot.show .ttne-notification-list > li:nth-child(4) { animation-delay: .16s; }
#ttneNotificationRoot.show .ttne-notification-list > li:nth-child(5) { animation-delay: .20s; }
#ttneNotificationRoot.show .ttne-notification-list > li:nth-child(6) { animation-delay: .24s; }

@keyframes ntItemAppear {
    from {
        opacity: 0;
        transform: translateY(7px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ==========================================================
   09. CARTE NOTIFICATION
========================================================== */

.ttne-notification-list .ttne-notification-link {
    position: relative;
    display: flex !important;
    align-items: flex-start;
    gap: 12px;
    width: 100%;
    min-width: 0;
    margin: 0 !important;
    padding: 13px 17px !important;
    color: #fff !important;
    background: transparent !important;
    border: 0 !important;
    border-left: 2px solid transparent !important;
    border-radius: 0 !important;
    text-decoration: none !important;
    white-space: normal !important;
    transition: background .2s ease, border-color .2s ease, padding-left .2s ease;
}

.ttne-notification-list .ttne-notification-link:hover {
    color: #fff !important;
    background: rgba(255, 255, 255, .055) !important;
    border-left-color: var(--nt-cyan) !important;
    padding-left: 20px !important;
}

.ttne-notification-unread .ttne-notification-link {
    background: rgba(0, 213, 240, .045) !important;
}

.ttne-notification-unread .ttne-notification-link:hover {
    background: rgba(0, 213, 240, .085) !important;
}

/* ==========================================================
   10. ICÔNES
========================================================== */

.ttne-notification-icon {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    flex: 0 0 38px;
    width: 38px;
    height: 38px;
    margin: 0 !important;
    border: 1px solid rgba(255, 255, 255, .08);
    border-radius: 11px;
    font-size: 15px;
    transition: transform .25s ease;
}

.ttne-notification-link:hover .ttne-notification-icon {
    transform: scale(1.08) rotate(-4deg);
}

.ttne-notification-icon.icon-success {
    color: #4be0a0;
    background: rgba(75, 224, 160, .10) !important;
}

.ttne-notification-icon.icon-info {
    color: #48d9ed;
    background: rgba(72, 217, 237, .10) !important;
}

.ttne-notification-icon.icon-warning {
    color: #ffc46b;
    background: rgba(255, 196, 107, .10) !important;
}

.ttne-notification-icon.icon-neutral {
    color: #b7a6ff;
    background: rgba(183, 166, 255, .10) !important;
}

/* ==========================================================
   11. CONTENU
========================================================== */

.ttne-notification-content {
    display: block;
    flex: 1 1 auto;
    min-width: 0;
}

.ttne-notification-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 5px;
}

.ttne-notification-category {
    color: #56dbea;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .6px;
    text-transform: uppercase;
}

.ttne-notification-date {
    flex-shrink: 0;
    color: rgba(255, 255, 255, .42);
    font-size: 10px;
}

.ttne-notification-content strong {
    display: block;
    margin: 0 0 4px !important;
    color: rgba(255, 255, 255, .95) !important;
    font-size: 12px;
    font-weight: 700;
    line-height: 1.4;
}

.ttne-notification-message {
    display: block;
    color: rgba(255, 255, 255, .57) !important;
    font-size: 11px;
    line-height: 1.55;
    overflow-wrap: anywhere;
}

/* ==========================================================
   12. NON LUE
========================================================== */

.ttne-notification-dot {
    flex: 0 0 6px;
    width: 6px;
    height: 6px;
    margin-top: 7px;
    border-radius: 50%;
    background: #49dced;
    box-shadow: 0 0 8px rgba(73, 220, 237, .75);
}

/* ==========================================================
   13. AUCUNE NOTIFICATION
========================================================== */

.ttne-notification-empty {
    display: flex !important;
    flex-direction: column;
    align-items: center;
    gap: 7px;
    padding: 30px 20px !important;
    text-align: center;
    color: rgba(255, 255, 255, .55);
}

.ttne-empty-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 46px;
    height: 46px;
    margin-bottom: 4px;
    color: #59dceb;
    background: rgba(0, 213, 240, .08);
    border-radius: 14px;
    font-size: 18px;
}

.ttne-notification-empty strong {
    color: #fff;
    font-size: 12px;
}

.ttne-notification-empty > span:last-child {
    max-width: 230px;
    font-size: 10px;
    line-height: 1.6;
}

/* ==========================================================
   14. PIED
========================================================== */

.ttne-notification-footer {
    display: flex;
    flex-direction: column;
    gap: 11px;
    padding: 13px 18px;
    background: rgba(255, 255, 255, .025);
    border-top: 1px solid rgba(255, 255, 255, .07);
}

.ttne-notification-footer-info {
    color: rgba(255, 255, 255, .38);
    font-size: 9px;
    text-align: center;
}

.ttne-notification-footer-info i {
    margin-right: 4px;
    color: #54dceb;
}

.ttne-notification-mark-all {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 9px 12px;
    color: #57dbea;
    background: rgba(0, 213, 240, .065);
    border: 1px solid rgba(0, 213, 240, .16);
    border-radius: 8px;
    font-size: 10px;
    font-weight: 700;
    cursor: pointer;
    transition: background .2s ease, color .2s ease, border-color .2s ease;
}

.ttne-notification-mark-all:hover:not(:disabled) {
    color: #fff;
    background: rgba(0, 213, 240, .15);
    border-color: rgba(0, 213, 240, .4);
}

.ttne-notification-mark-all:disabled {
    opacity: .35;
    cursor: not-allowed;
}

/* ==========================================================
   15. CHARGEMENT
========================================================== */

.ttne-notification-loading {
    display: none;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 9px;
    color: rgba(255, 255, 255, .5);
    background: rgba(0, 0, 0, .15);
    font-size: 9px;
}

.ttne-notification-loading.active {
    display: flex;
}

.ttne-notification-loading span {
    width: 8px;
    height: 8px;
    border: 1px solid rgba(75, 220, 240, .3);
    border-top-color: #4bd9e9;
    border-radius: 50%;
    animation: ntSpin .7s linear infinite;
}

@keyframes ntSpin {
    to { transform: rotate(360deg); }
}

/* ==========================================================
   16. RESPONSIVE
========================================================== */

@media (max-width: 767.98px) {
    #ttneNotificationRoot > .ttne-notification-panel {
        right: -8px;
    }
}

@media (max-width: 575.98px) {
    #ttneNotificationRoot > .ttne-notification-panel {
        top: calc(100% + 8px);
        right: -8px;
        width: min(350px, calc(100vw - 20px));
        max-width: calc(100vw - 20px);
        border-radius: 12px !important;
    }

    .ttne-notification-header {
        padding: 15px;
    }

    .ttne-notification-heading h2 {
        font-size: 16px !important;
    }

    .ttne-notification-toolbar {
        padding: 10px 15px;
    }

    .ttne-notification-list {
        max-height: 55vh;
    }

    .ttne-notification-list .ttne-notification-link {
        padding: 12px 13px !important;
        gap: 10px;
    }

    .ttne-notification-icon {
        flex-basis: 34px;
        width: 34px;
        height: 34px;
    }
}

@media (max-width: 350px) {
    #ttneNotificationRoot > .ttne-notification-panel {
        right: -5px;
        width: calc(100vw - 16px);
        max-width: calc(100vw - 16px);
    }
}

/* ==========================================================
   17. ACCESSIBILITÉ
========================================================== */

.ttne-notification-trigger:focus-visible,
.ttne-notification-link:focus-visible,
.ttne-notification-mark-all:focus-visible {
    outline: 2px solid #54dceb;
    outline-offset: 3px;
}

@media (prefers-reduced-motion: reduce) {
    #ttneNotificationRoot *,
    #ttneNotificationRoot *::before,
    #ttneNotificationRoot *::after {
        animation: none !important;
        transition: none !important;
    }
}

</style>

<script>

/* ==========================================================
   TTNE — NOTIFICATIONS
   AJAX / DYNAMIC UPDATE / BOOTSTRAP 4
========================================================== */

(function ($) {
    'use strict';

    $(function () {

        const root = document.getElementById('ttneNotificationRoot');

        if (!root) return;

        const list = document.getElementById('ttneNotificationList');
        const badge = document.getElementById('ttneNotificationBadge');
        const indicator = document.getElementById('ttneNotificationIndicator');
        const count = document.getElementById('ttneNotificationCount');
        const total = document.getElementById('ttneNotificationTotal');
        const markAll = document.getElementById('ttneNotificationMarkAll');
        const loading = document.getElementById('ttneNotificationLoading');

        const refreshUrl = root.dataset.refreshUrl;
        const readUrlTemplate = root.dataset.readUrlTemplate;
        const readAllUrl = root.dataset.readAllUrl;

        let refreshing = false;
        let markingAll = false;

        const csrf = document.querySelector('meta[name="csrf-token"]');

        function csrfToken() {
            return csrf ? csrf.getAttribute('content') : '';
        }

        /* ======================================================
           OUTILS
        ====================================================== */

        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        }

        function setLoading(active) {
            if (loading) {
                loading.classList.toggle('active', active);
            }
        }

        function setCount(value) {
            value = Math.max(0, parseInt(value, 10) || 0);

            if (count) count.textContent = value;

            if (badge) {
                badge.textContent = value > 99 ? '99+' : value;
                badge.hidden = value <= 0;
            }

            if (indicator) {
                indicator.hidden = value <= 0;
            }

            if (markAll) {
                markAll.disabled = value <= 0;
            }
        }

        function setTotal(value) {
            value = Math.max(0, parseInt(value, 10) || 0);

            if (total) {
                total.textContent = value + (
                    value > 1 ? ' notifications' : ' notification'
                );
            }
        }

        function getIcon(code) {
            code = String(code || '').toUpperCase();

            if (code.includes('INVITATION') || code.includes('GROUPE')) {
                return { icon: 'fa-users', type: 'info' };
            }

            if (code.includes('VALID')) {
                return { icon: 'fa-check', type: 'success' };
            }

            if (code.includes('REFUS')) {
                return { icon: 'fa-times', type: 'warning' };
            }

            if (code.includes('RAPPEL')) {
                return { icon: 'fa-clock-o', type: 'warning' };
            }

            if (code.includes('PAIEMENT')) {
                return { icon: 'fa-credit-card', type: 'success' };
            }

            return { icon: 'fa-bell', type: 'neutral' };
        }

        /* ======================================================
           RENDU D'UNE NOTIFICATION
        ====================================================== */

        function renderNotification(notification) {

            const unread = !notification.lu;
            const icon = getIcon(notification.code);

            const href = notification.lien
                ? escapeHTML(notification.lien)
                : '#';

            return `
                <li class="${unread ? 'ttne-notification-unread' : ''}"
                    data-notification-id="${escapeHTML(notification.id)}">

                    <a href="${href}"
                       class="ttne-notification-link"
                       data-notification-link
                       data-notification-id="${escapeHTML(notification.id)}">

                        <span class="ttne-notification-icon icon-${icon.type}">
                            <i class="fa ${icon.icon}" aria-hidden="true"></i>
                        </span>

                        <span class="ttne-notification-content">

                            <span class="ttne-notification-meta">

                                <span class="ttne-notification-category">
                                    ${escapeHTML(notification.code || 'ACTIVITÉ')}
                                </span>

                                <span class="ttne-notification-date"
                                      title="${escapeHTML(notification.date_complete || '')}">
                                    ${escapeHTML(notification.date || '')}
                                </span>

                            </span>

                            <strong>${escapeHTML(notification.titre || '')}</strong>

                            <span class="ttne-notification-message">
                                ${escapeHTML(notification.message || '')}
                            </span>

                        </span>

                        ${unread ? '<span class="ttne-notification-dot"></span>' : ''}

                    </a>

                </li>
            `;
        }

        /* ======================================================
           RENDU DE LA LISTE
        ====================================================== */

        function renderList(notifications) {

            if (!Array.isArray(notifications) || notifications.length === 0) {

                list.innerHTML = `
                    <li class="ttne-notification-empty">

                        <span class="ttne-empty-icon">
                            <i class="fa fa-bell-slash-o"></i>
                        </span>

                        <strong>Aucune notification</strong>

                        <span>
                            Vous êtes à jour. Nous vous informerons des prochaines activités.
                        </span>

                    </li>
                `;

                return;
            }

            list.innerHTML = notifications
                .map(renderNotification)
                .join('');
        }

        /* ======================================================
           ACTUALISATION AJAX
        ====================================================== */

        async function actualiserNotifications() {

            if (refreshing || !refreshUrl) return;

            refreshing = true;
            setLoading(true);

            try {

                const response = await fetch(refreshUrl, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                });

                if (response.status === 401) {
                    window.location.reload();
                    return;
                }

                if (!response.ok) {
                    throw new Error('Erreur de récupération des notifications.');
                }

                const data = await response.json();

                if (!data.success) {
                    throw new Error(data.message || 'Actualisation impossible.');
                }

                renderList(data.notifications);

                setCount(data.non_lues);
                setTotal(data.total);

            } catch (error) {

                console.error('[TTNE Notifications]', error);

            } finally {

                refreshing = false;
                setLoading(false);
            }
        }

        /* ======================================================
           MARQUER UNE NOTIFICATION COMME LUE
        ====================================================== */

        async function marquerCommeLue(id) {

            const url = readUrlTemplate.replace('__ID__', encodeURIComponent(id));

            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken()
                },
                credentials: 'same-origin'
            });

            if (response.status === 401) {
                window.location.reload();
                return null;
            }

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Impossible de lire cette notification.');
            }

            setCount(data.non_lues);

            return data;
        }

        /* ======================================================
           CLIC SUR UNE NOTIFICATION
        ====================================================== */

        list.addEventListener('click', async function (event) {

            const link = event.target.closest('[data-notification-link]');

            if (!link) return;

            const id = link.dataset.notificationId;
            const item = link.closest('[data-notification-id]');

            if (!id || !item || !item.classList.contains('ttne-notification-unread')) {
                return;
            }

            event.preventDefault();

            const destination = link.getAttribute('href');

            link.style.pointerEvents = 'none';

            try {

                await marquerCommeLue(id);

                item.classList.remove('ttne-notification-unread');

                const dot = item.querySelector('.ttne-notification-dot');

                if (dot) dot.remove();

                if (destination && destination !== '#') {
                    window.location.href = destination;
                }

            } catch (error) {

                console.error('[TTNE Notifications]', error);

                link.style.pointerEvents = '';

            }
        });

        /* ======================================================
           TOUT MARQUER COMME LU
        ====================================================== */

        if (markAll) {

            markAll.addEventListener('click', async function () {

                if (markingAll || markAll.disabled) return;

                markingAll = true;
                markAll.disabled = true;

                const originalHTML = markAll.innerHTML;

                markAll.innerHTML = `
                    <i class="fa fa-spinner fa-spin"></i>
                    Traitement...
                `;

                try {

                    const response = await fetch(readAllUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken()
                        },
                        credentials: 'same-origin'
                    });

                    if (response.status === 401) {
                        window.location.reload();
                        return;
                    }

                    const data = await response.json();

                    if (!response.ok || !data.success) {
                        throw new Error(data.message || 'Opération impossible.');
                    }

                    await actualiserNotifications();

                } catch (error) {

                    console.error('[TTNE Notifications]', error);

                } finally {

                    markingAll = false;
                    markAll.innerHTML = originalHTML;
                }
            });
        }

        /* ======================================================
           ACTUALISATION À L'OUVERTURE
        ====================================================== */

        $('#ttneNotificationRoot').on(
            'shown.bs.dropdown',
            function () {
                actualiserNotifications();
            }
        );

        /* ======================================================
           FERMETURE AVEC ESCAPE
        ====================================================== */

        document.addEventListener('keydown', function (event) {

            if (event.key === 'Escape' && root.classList.contains('show')) {
                $('#ttneNotificationTrigger').dropdown('hide');
            }

        });

    });

})(jQuery);

</script>
                                                {{-- NOTIFICATION FIN --}}
                                                {{-- <li class="nav-item"><a href="#" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle"><i class="educate-icon educate-bell" aria-hidden="true"></i><span class="indicator-nt"></span></a>
                                                    <div role="menu" class="notification-author dropdown-menu animated zoomIn">
                                                        <div class="notification-single-top">
                                                            <h1>Notifications</h1>
                                                        </div>
                                                        <ul class="notification-menu">
                                                            <li>
                                                                <a href="#">
                                                                    <div class="notification-icon">
                                                                        <i class="educate-icon educate-checked edu-checked-pro admin-check-pro" aria-hidden="true"></i>
                                                                    </div>
                                                                    <div class="notification-content">
                                                                        <span class="notification-date">16 Sept</span>
                                                                        <h2>Advanda Cro</h2>
                                                                        <p>Please done this project as soon possible.</p>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="#">
                                                                    <div class="notification-icon">
                                                                        <i class="fa fa-cloud edu-cloud-computing-down" aria-hidden="true"></i>
                                                                    </div>
                                                                    <div class="notification-content">
                                                                        <span class="notification-date">16 Sept</span>
                                                                        <h2>Sulaiman din</h2>
                                                                        <p>Please done this project as soon possible.</p>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="#">
                                                                    <div class="notification-icon">
                                                                        <i class="fa fa-eraser edu-shield" aria-hidden="true"></i>
                                                                    </div>
                                                                    <div class="notification-content">
                                                                        <span class="notification-date">16 Sept</span>
                                                                        <h2>Victor Jara</h2>
                                                                        <p>Please done this project as soon possible.</p>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="#">
                                                                    <div class="notification-icon">
                                                                        <i class="fa fa-line-chart edu-analytics-arrow" aria-hidden="true"></i>
                                                                    </div>
                                                                    <div class="notification-content">
                                                                        <span class="notification-date">16 Sept</span>
                                                                        <h2>Victor Jara</h2>
                                                                        <p>Please done this project as soon possible.</p>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                        <div class="notification-view">
                                                            <a href="#">View All Notification</a>
                                                        </div>
                                                    </div>
                                                </li> --}}
                                                <li class="nav-item">
                                                    <a href="#" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle">
															<img src="img/product/pro4.jpg" alt="" />
															<span class="admin-name">Prof.Anderson</span>
															<i class="fa fa-angle-down edu-icon edu-down-arrow"></i>
														</a>
                                                    <ul role="menu" class="dropdown-header-top author-log dropdown-menu animated zoomIn">
                                                        <li><a href="#"><span class="edu-icon edu-home-admin author-log-ic"></span>My Account</a>
                                                        </li>
                                                        <li><a href="#"><span class="edu-icon edu-user-rounded author-log-ic"></span>My Profile</a>
                                                        </li>
                                                        <li><a href="#"><span class="edu-icon edu-money author-log-ic"></span>User Billing</a>
                                                        </li>
                                                        <li><a href="#"><span class="edu-icon edu-settings author-log-ic"></span>Settings</a>
                                                        </li>
                                                        <li><a href="#"><span class="edu-icon edu-locked author-log-ic"></span>Log Out</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li class="nav-item nav-setting-open"><a href="#" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle"><i class="educate-icon educate-menu"></i></a>

                                                    <div role="menu" class="admintab-wrap menu-setting-wrap menu-setting-wrap-bg dropdown-menu animated zoomIn">
                                                        <ul class="nav nav-tabs custon-set-tab">
                                                            <li class="active"><a data-toggle="tab" href="#Notes">Notes</a>
                                                            </li>
                                                            <li><a data-toggle="tab" href="#Projects">Projects</a>
                                                            </li>
                                                            <li><a data-toggle="tab" href="#Settings">Settings</a>
                                                            </li>
                                                        </ul>

                                                        <div class="tab-content custom-bdr-nt">
                                                            <div id="Notes" class="tab-pane fade in active">
                                                                <div class="notes-area-wrap">
                                                                    <div class="note-heading-indicate">
                                                                        <h2><i class="fa fa-comments-o"></i> Latest Notes</h2>
                                                                        <p>You have 10 new message.</p>
                                                                    </div>
                                                                    <div class="notes-list-area notes-menu-scrollbar">
                                                                        <ul class="notes-menu-list">
                                                                            <li>
                                                                                <a href="#">
                                                                                    <div class="notes-list-flow">
                                                                                        <div class="notes-img">
                                                                                            <img src="img/contact/4.jpg" alt="" />
                                                                                        </div>
                                                                                        <div class="notes-content">
                                                                                            <p> The point of using Lorem Ipsum is that it has a more-or-less normal.</p>
                                                                                            <span>Yesterday 2:45 pm</span>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a href="#">
                                                                                    <div class="notes-list-flow">
                                                                                        <div class="notes-img">
                                                                                            <img src="img/contact/1.jpg" alt="" />
                                                                                        </div>
                                                                                        <div class="notes-content">
                                                                                            <p> The point of using Lorem Ipsum is that it has a more-or-less normal.</p>
                                                                                            <span>Yesterday 2:45 pm</span>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a href="#">
                                                                                    <div class="notes-list-flow">
                                                                                        <div class="notes-img">
                                                                                            <img src="img/contact/2.jpg" alt="" />
                                                                                        </div>
                                                                                        <div class="notes-content">
                                                                                            <p> The point of using Lorem Ipsum is that it has a more-or-less normal.</p>
                                                                                            <span>Yesterday 2:45 pm</span>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a href="#">
                                                                                    <div class="notes-list-flow">
                                                                                        <div class="notes-img">
                                                                                            <img src="img/contact/3.jpg" alt="" />
                                                                                        </div>
                                                                                        <div class="notes-content">
                                                                                            <p> The point of using Lorem Ipsum is that it has a more-or-less normal.</p>
                                                                                            <span>Yesterday 2:45 pm</span>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a href="#">
                                                                                    <div class="notes-list-flow">
                                                                                        <div class="notes-img">
                                                                                            <img src="img/contact/4.jpg" alt="" />
                                                                                        </div>
                                                                                        <div class="notes-content">
                                                                                            <p> The point of using Lorem Ipsum is that it has a more-or-less normal.</p>
                                                                                            <span>Yesterday 2:45 pm</span>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a href="#">
                                                                                    <div class="notes-list-flow">
                                                                                        <div class="notes-img">
                                                                                            <img src="img/contact/1.jpg" alt="" />
                                                                                        </div>
                                                                                        <div class="notes-content">
                                                                                            <p> The point of using Lorem Ipsum is that it has a more-or-less normal.</p>
                                                                                            <span>Yesterday 2:45 pm</span>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a href="#">
                                                                                    <div class="notes-list-flow">
                                                                                        <div class="notes-img">
                                                                                            <img src="img/contact/2.jpg" alt="" />
                                                                                        </div>
                                                                                        <div class="notes-content">
                                                                                            <p> The point of using Lorem Ipsum is that it has a more-or-less normal.</p>
                                                                                            <span>Yesterday 2:45 pm</span>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a href="#">
                                                                                    <div class="notes-list-flow">
                                                                                        <div class="notes-img">
                                                                                            <img src="img/contact/1.jpg" alt="" />
                                                                                        </div>
                                                                                        <div class="notes-content">
                                                                                            <p> The point of using Lorem Ipsum is that it has a more-or-less normal.</p>
                                                                                            <span>Yesterday 2:45 pm</span>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a href="#">
                                                                                    <div class="notes-list-flow">
                                                                                        <div class="notes-img">
                                                                                            <img src="img/contact/2.jpg" alt="" />
                                                                                        </div>
                                                                                        <div class="notes-content">
                                                                                            <p> The point of using Lorem Ipsum is that it has a more-or-less normal.</p>
                                                                                            <span>Yesterday 2:45 pm</span>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a href="#">
                                                                                    <div class="notes-list-flow">
                                                                                        <div class="notes-img">
                                                                                            <img src="img/contact/3.jpg" alt="" />
                                                                                        </div>
                                                                                        <div class="notes-content">
                                                                                            <p> The point of using Lorem Ipsum is that it has a more-or-less normal.</p>
                                                                                            <span>Yesterday 2:45 pm</span>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div id="Projects" class="tab-pane fade">
                                                                <div class="projects-settings-wrap">
                                                                    <div class="note-heading-indicate">
                                                                        <h2><i class="fa fa-cube"></i> Latest projects</h2>
                                                                        <p> You have 20 projects. 5 not completed.</p>
                                                                    </div>
                                                                    <div class="project-st-list-area project-st-menu-scrollbar">
                                                                        <ul class="projects-st-menu-list">
                                                                            <li>
                                                                                <a href="#">
                                                                                    <div class="project-list-flow">
                                                                                        <div class="projects-st-heading">
                                                                                            <h2>Web Development</h2>
                                                                                            <p> The point of using Lorem Ipsum is that it has a more or less normal.</p>
                                                                                            <span class="project-st-time">1 hours ago</span>
                                                                                        </div>
                                                                                        <div class="projects-st-content">
                                                                                            <p>Completion with: 28%</p>
                                                                                            <div class="progress progress-mini">
                                                                                                <div style="width: 28%;" class="progress-bar progress-bar-danger hd-tp-1"></div>
                                                                                            </div>
                                                                                            <p>Project end: 4:00 pm - 12.06.2014</p>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a href="#">
                                                                                    <div class="project-list-flow">
                                                                                        <div class="projects-st-heading">
                                                                                            <h2>Software Development</h2>
                                                                                            <p> The point of using Lorem Ipsum is that it has a more or less normal.</p>
                                                                                            <span class="project-st-time">2 hours ago</span>
                                                                                        </div>
                                                                                        <div class="projects-st-content project-rating-cl">
                                                                                            <p>Completion with: 68%</p>
                                                                                            <div class="progress progress-mini">
                                                                                                <div style="width: 68%;" class="progress-bar hd-tp-2"></div>
                                                                                            </div>
                                                                                            <p>Project end: 4:00 pm - 12.06.2014</p>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a href="#">
                                                                                    <div class="project-list-flow">
                                                                                        <div class="projects-st-heading">
                                                                                            <h2>Graphic Design</h2>
                                                                                            <p> The point of using Lorem Ipsum is that it has a more or less normal.</p>
                                                                                            <span class="project-st-time">3 hours ago</span>
                                                                                        </div>
                                                                                        <div class="projects-st-content">
                                                                                            <p>Completion with: 78%</p>
                                                                                            <div class="progress progress-mini">
                                                                                                <div style="width: 78%;" class="progress-bar hd-tp-3"></div>
                                                                                            </div>
                                                                                            <p>Project end: 4:00 pm - 12.06.2014</p>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a href="#">
                                                                                    <div class="project-list-flow">
                                                                                        <div class="projects-st-heading">
                                                                                            <h2>Web Design</h2>
                                                                                            <p> The point of using Lorem Ipsum is that it has a more or less normal.</p>
                                                                                            <span class="project-st-time">4 hours ago</span>
                                                                                        </div>
                                                                                        <div class="projects-st-content project-rating-cl2">
                                                                                            <p>Completion with: 38%</p>
                                                                                            <div class="progress progress-mini">
                                                                                                <div style="width: 38%;" class="progress-bar progress-bar-danger hd-tp-4"></div>
                                                                                            </div>
                                                                                            <p>Project end: 4:00 pm - 12.06.2014</p>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a href="#">
                                                                                    <div class="project-list-flow">
                                                                                        <div class="projects-st-heading">
                                                                                            <h2>Business Card</h2>
                                                                                            <p> The point of using Lorem Ipsum is that it has a more or less normal.</p>
                                                                                            <span class="project-st-time">5 hours ago</span>
                                                                                        </div>
                                                                                        <div class="projects-st-content">
                                                                                            <p>Completion with: 28%</p>
                                                                                            <div class="progress progress-mini">
                                                                                                <div style="width: 28%;" class="progress-bar progress-bar-danger hd-tp-5"></div>
                                                                                            </div>
                                                                                            <p>Project end: 4:00 pm - 12.06.2014</p>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a href="#">
                                                                                    <div class="project-list-flow">
                                                                                        <div class="projects-st-heading">
                                                                                            <h2>Ecommerce Business</h2>
                                                                                            <p> The point of using Lorem Ipsum is that it has a more or less normal.</p>
                                                                                            <span class="project-st-time">6 hours ago</span>
                                                                                        </div>
                                                                                        <div class="projects-st-content project-rating-cl">
                                                                                            <p>Completion with: 68%</p>
                                                                                            <div class="progress progress-mini">
                                                                                                <div style="width: 68%;" class="progress-bar hd-tp-6"></div>
                                                                                            </div>
                                                                                            <p>Project end: 4:00 pm - 12.06.2014</p>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a href="#">
                                                                                    <div class="project-list-flow">
                                                                                        <div class="projects-st-heading">
                                                                                            <h2>Woocommerce Plugin</h2>
                                                                                            <p> The point of using Lorem Ipsum is that it has a more or less normal.</p>
                                                                                            <span class="project-st-time">7 hours ago</span>
                                                                                        </div>
                                                                                        <div class="projects-st-content">
                                                                                            <p>Completion with: 78%</p>
                                                                                            <div class="progress progress-mini">
                                                                                                <div style="width: 78%;" class="progress-bar"></div>
                                                                                            </div>
                                                                                            <p>Project end: 4:00 pm - 12.06.2014</p>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a href="#">
                                                                                    <div class="project-list-flow">
                                                                                        <div class="projects-st-heading">
                                                                                            <h2>Wordpress Theme</h2>
                                                                                            <p> The point of using Lorem Ipsum is that it has a more or less normal.</p>
                                                                                            <span class="project-st-time">9 hours ago</span>
                                                                                        </div>
                                                                                        <div class="projects-st-content project-rating-cl2">
                                                                                            <p>Completion with: 38%</p>
                                                                                            <div class="progress progress-mini">
                                                                                                <div style="width: 38%;" class="progress-bar progress-bar-danger"></div>
                                                                                            </div>
                                                                                            <p>Project end: 4:00 pm - 12.06.2014</p>
                                                                                        </div>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div id="Settings" class="tab-pane fade">
                                                                <div class="setting-panel-area">
                                                                    <div class="note-heading-indicate">
                                                                        <h2><i class="fa fa-gears"></i> Settings Panel</h2>
                                                                        <p> You have 20 Settings. 5 not completed.</p>
                                                                    </div>
                                                                    <ul class="setting-panel-list">
                                                                        <li>
                                                                            <div class="checkbox-setting-pro">
                                                                                <div class="checkbox-title-pro">
                                                                                    <h2>Show notifications</h2>
                                                                                    <div class="ts-custom-check">
                                                                                        <div class="onoffswitch">
                                                                                            <input type="checkbox" name="collapsemenu" class="onoffswitch-checkbox" id="example">
                                                                                            <label class="onoffswitch-label" for="example">
																									<span class="onoffswitch-inner"></span>
																									<span class="onoffswitch-switch"></span>
																								</label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="checkbox-setting-pro">
                                                                                <div class="checkbox-title-pro">
                                                                                    <h2>Disable Chat</h2>
                                                                                    <div class="ts-custom-check">
                                                                                        <div class="onoffswitch">
                                                                                            <input type="checkbox" name="collapsemenu" class="onoffswitch-checkbox" id="example3">
                                                                                            <label class="onoffswitch-label" for="example3">
																									<span class="onoffswitch-inner"></span>
																									<span class="onoffswitch-switch"></span>
																								</label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="checkbox-setting-pro">
                                                                                <div class="checkbox-title-pro">
                                                                                    <h2>Enable history</h2>
                                                                                    <div class="ts-custom-check">
                                                                                        <div class="onoffswitch">
                                                                                            <input type="checkbox" name="collapsemenu" class="onoffswitch-checkbox" id="example4">
                                                                                            <label class="onoffswitch-label" for="example4">
																									<span class="onoffswitch-inner"></span>
																									<span class="onoffswitch-switch"></span>
																								</label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="checkbox-setting-pro">
                                                                                <div class="checkbox-title-pro">
                                                                                    <h2>Show charts</h2>
                                                                                    <div class="ts-custom-check">
                                                                                        <div class="onoffswitch">
                                                                                            <input type="checkbox" name="collapsemenu" class="onoffswitch-checkbox" id="example7">
                                                                                            <label class="onoffswitch-label" for="example7">
																									<span class="onoffswitch-inner"></span>
																									<span class="onoffswitch-switch"></span>
																								</label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="checkbox-setting-pro">
                                                                                <div class="checkbox-title-pro">
                                                                                    <h2>Update everyday</h2>
                                                                                    <div class="ts-custom-check">
                                                                                        <div class="onoffswitch">
                                                                                            <input type="checkbox" name="collapsemenu" checked="" class="onoffswitch-checkbox" id="example2">
                                                                                            <label class="onoffswitch-label" for="example2">
																									<span class="onoffswitch-inner"></span>
																									<span class="onoffswitch-switch"></span>
																								</label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="checkbox-setting-pro">
                                                                                <div class="checkbox-title-pro">
                                                                                    <h2>Global search</h2>
                                                                                    <div class="ts-custom-check">
                                                                                        <div class="onoffswitch">
                                                                                            <input type="checkbox" name="collapsemenu" checked="" class="onoffswitch-checkbox" id="example6">
                                                                                            <label class="onoffswitch-label" for="example6">
																									<span class="onoffswitch-inner"></span>
																									<span class="onoffswitch-switch"></span>
																								</label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="checkbox-setting-pro">
                                                                                <div class="checkbox-title-pro">
                                                                                    <h2>Offline users</h2>
                                                                                    <div class="ts-custom-check">
                                                                                        <div class="onoffswitch">
                                                                                            <input type="checkbox" name="collapsemenu" checked="" class="onoffswitch-checkbox" id="example5">
                                                                                            <label class="onoffswitch-label" for="example5">
																									<span class="onoffswitch-inner"></span>
																									<span class="onoffswitch-switch"></span>
																								</label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </li>
                                                                    </ul>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Mobile Menu start -->
            <div class="mobile-menu-area">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="mobile-menu">
                                <nav id="dropdown">
                                    <ul class="mobile-menu-nav">
                                        <li><a data-toggle="collapse" data-target="#Charts" href="#">Home <span class="admin-project-icon edu-icon edu-down-arrow"></span></a>
                                            <ul class="collapse dropdown-header-top">
                                                <li><a href="index.html">Dashboard v.1</a></li>
                                                <li><a href="index-1.html">Dashboard v.2</a></li>
                                                <li><a href="index-3.html">Dashboard v.3</a></li>
                                                <li><a href="analytics.html">Analytics</a></li>
                                                <li><a href="widgets.html">Widgets</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="events.html">Event</a></li>
                                        <li><a data-toggle="collapse" data-target="#demoevent" href="#">Professors <span class="admin-project-icon edu-icon edu-down-arrow"></span></a>
                                            <ul id="demoevent" class="collapse dropdown-header-top">
                                                <li><a href="all-professors.html">All Professors</a>
                                                </li>
                                                <li><a href="add-professor.html">Add Professor</a>
                                                </li>
                                                <li><a href="edit-professor.html">Edit Professor</a>
                                                </li>
                                                <li><a href="professor-profile.html">Professor Profile</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#demopro" href="#">Students <span class="admin-project-icon edu-icon edu-down-arrow"></span></a>
                                            <ul id="demopro" class="collapse dropdown-header-top">
                                                <li><a href="all-students.html">All Students</a>
                                                </li>
                                                <li><a href="add-student.html">Add Student</a>
                                                </li>
                                                <li><a href="edit-student.html">Edit Student</a>
                                                </li>
                                                <li><a href="student-profile.html">Student Profile</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#democrou" href="#">Courses <span class="admin-project-icon edu-icon edu-down-arrow"></span></a>
                                            <ul id="democrou" class="collapse dropdown-header-top">
                                                <li><a href="all-courses.html">All Courses</a>
                                                </li>
                                                <li><a href="add-course.html">Add Course</a>
                                                </li>
                                                <li><a href="edit-course.html">Edit Course</a>
                                                </li>
                                                <li><a href="course-profile.html">Courses Info</a>
                                                </li>
                                                <li><a href="course-payment.html">Courses Payment</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#demolibra" href="#">Library <span class="admin-project-icon edu-icon edu-down-arrow"></span></a>
                                            <ul id="demolibra" class="collapse dropdown-header-top">
                                                <li><a href="library-assets.html">Library Assets</a>
                                                </li>
                                                <li><a href="add-library-assets.html">Add Library Asset</a>
                                                </li>
                                                <li><a href="edit-library-assets.html">Edit Library Asset</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#demodepart" href="#">Departments <span class="admin-project-icon edu-icon edu-down-arrow"></span></a>
                                            <ul id="demodepart" class="collapse dropdown-header-top">
                                                <li><a href="departments.html">Departments List</a>
                                                </li>
                                                <li><a href="add-department.html">Add Departments</a>
                                                </li>
                                                <li><a href="edit-department.html">Edit Departments</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#demo" href="#">Mailbox <span class="admin-project-icon edu-icon edu-down-arrow"></span></a>
                                            <ul id="demo" class="collapse dropdown-header-top">
                                                <li><a href="mailbox.html">Inbox</a>
                                                </li>
                                                <li><a href="mailbox-view.html">View Mail</a>
                                                </li>
                                                <li><a href="mailbox-compose.html">Compose Mail</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Miscellaneousmob" href="#">Interface <span class="admin-project-icon edu-icon edu-down-arrow"></span></a>
                                            <ul id="Miscellaneousmob" class="collapse dropdown-header-top">
                                                <li><a href="google-map.html">Google Map</a>
                                                </li>
                                                <li><a href="data-maps.html">Data Maps</a>
                                                </li>
                                                <li><a href="pdf-viewer.html">Pdf Viewer</a>
                                                </li>
                                                <li><a href="x-editable.html">X-Editable</a>
                                                </li>
                                                <li><a href="code-editor.html">Code Editor</a>
                                                </li>
                                                <li><a href="tree-view.html">Tree View</a>
                                                </li>
                                                <li><a href="preloader.html">Preloader</a>
                                                </li>
                                                <li><a href="images-cropper.html">Images Cropper</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Chartsmob" href="#">Charts <span class="admin-project-icon edu-icon edu-down-arrow"></span></a>
                                            <ul id="Chartsmob" class="collapse dropdown-header-top">
                                                <li><a href="bar-charts.html">Bar Charts</a>
                                                </li>
                                                <li><a href="line-charts.html">Line Charts</a>
                                                </li>
                                                <li><a href="area-charts.html">Area Charts</a>
                                                </li>
                                                <li><a href="rounded-chart.html">Rounded Charts</a>
                                                </li>
                                                <li><a href="c3.html">C3 Charts</a>
                                                </li>
                                                <li><a href="sparkline.html">Sparkline Charts</a>
                                                </li>
                                                <li><a href="peity.html">Peity Charts</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Tablesmob" href="#">Tables <span class="admin-project-icon edu-icon edu-down-arrow"></span></a>
                                            <ul id="Tablesmob" class="collapse dropdown-header-top">
                                                <li><a href="static-table.html">Static Table</a>
                                                </li>
                                                <li><a href="data-table.html">Data Table</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#formsmob" href="#">Forms <span class="admin-project-icon edu-icon edu-down-arrow"></span></a>
                                            <ul id="formsmob" class="collapse dropdown-header-top">
                                                <li><a href="basic-form-element.html">Basic Form Elements</a>
                                                </li>
                                                <li><a href="advance-form-element.html">Advanced Form Elements</a>
                                                </li>
                                                <li><a href="password-meter.html">Password Meter</a>
                                                </li>
                                                <li><a href="multi-upload.html">Multi Upload</a>
                                                </li>
                                                <li><a href="tinymc.html">Text Editor</a>
                                                </li>
                                                <li><a href="dual-list-box.html">Dual List Box</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Appviewsmob" href="#">App views <span class="admin-project-icon edu-icon edu-down-arrow"></span></a>
                                            <ul id="Appviewsmob" class="collapse dropdown-header-top">
                                                <li><a href="basic-form-element.html">Basic Form Elements</a>
                                                </li>
                                                <li><a href="advance-form-element.html">Advanced Form Elements</a>
                                                </li>
                                                <li><a href="password-meter.html">Password Meter</a>
                                                </li>
                                                <li><a href="multi-upload.html">Multi Upload</a>
                                                </li>
                                                <li><a href="tinymc.html">Text Editor</a>
                                                </li>
                                                <li><a href="dual-list-box.html">Dual List Box</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#Pagemob" href="#">Pages <span class="admin-project-icon edu-icon edu-down-arrow"></span></a>
                                            <ul id="Pagemob" class="collapse dropdown-header-top">
                                                <li><a href="login.html">Login</a>
                                                </li>
                                                <li><a href="register.html">Register</a>
                                                </li>
                                                <li><a href="lock.html">Lock</a>
                                                </li>
                                                <li><a href="password-recovery.html">Password Recovery</a>
                                                </li>
                                                <li><a href="404.html">404 Page</a></li>
                                                <li><a href="500.html">500 Page</a></li>
                                            </ul>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Mobile Menu end -->
            {{-- <div class="breadcome-area">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="breadcome-list">
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                        <div class="breadcome-heading">
                                            <form role="search" class="sr-input-func">
                                                <input type="text" placeholder="Search..." class="search-int form-control">
                                                <a href="#"><i class="fa fa-search"></i></a>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                        <ul class="breadcome-menu">
                                            <li><a href="#">Home</a> <span class="bread-slash">/</span>
                                            </li>
                                            <li><span class="bread-blod">Dashboard V.1ç</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}
            <div class="futureBreadWrapper">

                    <div class="futureBreadCard">

                        <div class="futureBreadContent">

                            {{-- LEFT --}}
                            <div class="futureBreadLeft">

                                {{-- BREADCRUMB --}}
                                <ul class="futureBreadList">

                                    <li>
                                        <a href="#">
                                            Home
                                        </a>
                                    </li>

                                    <li class="futureBreadSeparator">
                                        /
                                    </li>

                                    <li>
                                        <a href="#">
                                            Dashboard
                                        </a>
                                    </li>

                                    <li class="futureBreadSeparator">
                                        /
                                    </li>

                                    <li class="active">

                                        <span>
                                            Type de paramètre
                                        </span>

                                    </li>

                                </ul>

                            </div>



                            {{-- RIGHT --}}
                            <div class="futureBreadRight">

                                {{-- SEARCH --}}
                                <div class="futureBreadSearch">

                                    <i class="fa fa-search"></i>

                                    <input
                                        type="text"
                                        placeholder="Rechercher..."
                                    >

                                </div>

                            </div>

                        </div>

                    </div>

            </div>
<style>
    /* =========================================
FUTURE BREAD PREMIUM CSS
========================================= */



/* =========================================
WRAPPER
========================================= */

.futureBreadWrapper{

    width:100%;

    padding:20px;

    margin-bottom:25px;

}



/* =========================================
CARD
========================================= */

.futureBreadCard{

    position:relative;

    background:
        var(--future-bg);

    backdrop-filter:
        blur(18px);

    border:
        1px solid var(--future-border);

    border-radius:
        28px;

    overflow:hidden;

    box-shadow:
        var(--future-shadow);

}



/* =========================================
CONTENT
========================================= */

.futureBreadContent{

    display:flex;

    justify-content:space-between;

    align-items:center;

    gap:20px;

    padding:22px 25px;

}



/* =========================================
LEFT
========================================= */

.futureBreadLeft{

    display:flex;

    align-items:center;

    gap:15px;

}



/* =========================================
RIGHT
========================================= */

.futureBreadRight{

    display:flex;

    align-items:center;

    justify-content:flex-end;

    margin-left:auto;

}



/* =========================================
SEARCH
========================================= */

.futureBreadSearch{

    position:relative;

    width:320px;

    margin-left:auto;

}



/* ICON */

.futureBreadSearch i{

    position:absolute;

    top:50%;

    left:16px;

    transform:translateY(-50%);

    color:
        rgba(255,255,255,.65);

}



/* INPUT */

.futureBreadSearch input{

    width:100%;

    height:48px;

    border:none;

    outline:none;

    border-radius:14px;

    padding:
        0 18px 0 45px;

    background:
        rgba(255,255,255,.05);

    border:
        1px solid var(--future-border);

    color:#ffffff;

    transition:.25s;

}



/* PLACEHOLDER */

.futureBreadSearch input::placeholder{

    color:
        rgba(255,255,255,.55);

}



/* FOCUS */

.futureBreadSearch input:focus{

    border-color:
        var(--future-primary);

    box-shadow:
        0 0 20px rgba(0,229,255,.15);

}



/* =========================================
BREAD LIST
========================================= */

.futureBreadList{

    display:flex;

    align-items:center;

    gap:12px;

    margin:0;

    padding:0;

    list-style:none;

    flex-wrap:wrap;

}



/* =========================================
ITEMS
========================================= */

.futureBreadList li{

    display:flex;

    align-items:center;

    font-size:14px;

}



/* =========================================
LINKS
========================================= */

.futureBreadList li a{

    color:
        rgba(255,255,255,.75);

    text-decoration:none;

    transition:.25s;

    font-weight:500;

}



/* HOVER */

.futureBreadList li a:hover{

    color:
        var(--future-primary);

}



/* =========================================
ACTIVE
========================================= */

.futureBreadList li.active span{

    color:#ffffff;

    font-weight:700;

}



/* =========================================
SEPARATOR
========================================= */

.futureBreadSeparator{

    color:
        rgba(255,255,255,.35);

}



/* =========================================
OPTIONAL TAG / CHIP
========================================= */

.futureBreadTag{

    padding:
        6px 12px;

    border-radius:
        999px;

    background:
        rgba(255,255,255,.06);

    border:
        1px solid rgba(255,255,255,.08);

    color:#ffffff;

    font-size:12px;

    font-weight:600;

}



/* =========================================
OPTIONAL ACTIONS
========================================= */

.futureBreadActions{

    display:flex;

    align-items:center;

    gap:10px;

}



/* =========================================
OPTIONAL MINI BUTTON
========================================= */

.futureBreadMiniBtn{

    width:42px;

    height:42px;

    border:none;

    border-radius:14px;

    display:flex;

    align-items:center;

    justify-content:center;

    background:
        rgba(255,255,255,.05);

    border:
        1px solid rgba(255,255,255,.08);

    color:#ffffff;

    cursor:pointer;

    transition:.25s;

}



/* HOVER */

.futureBreadMiniBtn:hover{

    transform:
        translateY(-2px);

    background:
        rgba(255,255,255,.08);

}



/* =========================================
RESPONSIVE
========================================= */

@media(max-width:992px){

    .futureBreadContent{

        flex-direction:column;

        align-items:stretch;

    }



    .futureBreadLeft,
    .futureBreadRight{

        width:100%;

    }



    .futureBreadRight{

        justify-content:flex-start;

        margin-left:0;

    }



    .futureBreadSearch{

        width:100%;

    }

}



/* =========================================
MOBILE
========================================= */

@media(max-width:576px){

    .futureBreadWrapper{

        padding:10px;

    }



    .futureBreadCard{

        border-radius:20px;

    }



    .futureBreadContent{

        padding:18px;

    }



    .futureBreadList{

        gap:8px;

    }



    .futureBreadSearch input{

        height:45px;

    }

}
</style>
        </div>



        @yield('corps')

        <div class="footer-copyright-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="footer-copy-right">
                            <p>Copyright © 2018. All rights reserved. Template by <a href="https://colorlib.com/wp/templates/">Colorlib</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- jquery
		============================================ -->
    <script src="{{asset('dependances/templates/admins/js/vendor/jquery-1.12.4.min.js')}}"></script>
    <!-- bootstrap JS
		============================================ -->
    <script src="{{asset('dependances/templates/admins/js/bootstrap.min.js')}}"></script>
    <!-- wow JS
		============================================ -->
    <script src="{{asset('dependances/templates/admins/js/wow.min.js')}}"></script>
    <!-- price-slider JS
		============================================ -->
    <script src="{{asset('dependances/templates/admins/js/jquery-price-slider.js')}}"></script>
    <!-- meanmenu JS
		============================================ -->
    <script src="{{asset('dependances/templates/admins/js/jquery.meanmenu.js')}}"></script>
    <!-- owl.carousel JS
		============================================ -->
    <script src="{{asset('dependances/templates/admins/js/owl.carousel.min.js')}}"></script>
    <!-- sticky JS
		============================================ -->
    <script src="{{asset('dependances/templates/admins/js/jquery.sticky.js')}}"></script>
    <!-- scrollUp JS
		============================================ -->
    <script src="{{asset('dependances/templates/admins/js/jquery.scrollUp.min.js')}}"></script>
    <!-- counterup JS
		============================================ -->
    <script src="{{asset('dependances/templates/admins/js/counterup/jquery.counterup.min.js')}}"></script>
    <script src="{{asset('dependances/templates/admins/js/counterup/waypoints.min.js')}}"></script>
    <script src="{{asset('dependances/templates/admins/js/counterup/counterup-active.js')}}"></script>
    <!-- mCustomScrollbar JS
		============================================ -->
    <script src="{{asset('dependances/templates/admins/js/scrollbar/jquery.mCustomScrollbar.concat.min.js')}}"></script>
    <script src="{{asset('dependances/templates/admins/js/scrollbar/mCustomScrollbar-active.js')}}"></script>
    <!-- metisMenu JS
		============================================ -->
    <script src="{{asset('dependances/templates/admins/js/metisMenu/metisMenu.min.js')}}"></script>
    <script src="{{asset('dependances/templates/admins/js/metisMenu/metisMenu-active.js')}}"></script>
    <!-- morrisjs JS
		============================================ -->
    <script src="{{asset('dependances/templates/admins/js/morrisjs/raphael-min.js')}}"></script>
    <script src="{{asset('dependances/templates/admins/js/morrisjs/morris.js')}}"></script>
    <script src="{{asset('dependances/templates/admins/js/morrisjs/morris-active.js')}}"></script>
    <!-- morrisjs JS
		============================================ -->
    <script src="{{asset('dependances/templates/admins/js/sparkline/jquery.sparkline.min.js')}}"></script>
    <script src="{{asset('dependances/templates/admins/js/sparkline/jquery.charts-sparkline.js')}}"></script>
    <script src="{{asset('dependances/templates/admins/js/sparkline/sparkline-active.js')}}"></script>
    <!-- calendar JS
		============================================ -->
    <script src="{{asset('dependances/templates/admins/js/calendar/moment.min.js')}}"></script>
    <script src="{{asset('dependances/templates/admins/js/calendar/fullcalendar.min.js')}}"></script>
    <script src="{{asset('dependances/templates/admins/js/calendar/fullcalendar-active.js')}}"></script>
    <!-- plugins JS
		============================================ -->
    <script src="{{asset('dependances/templates/admins/js/plugins.js')}}"></script>
    <!-- main JS
		============================================ -->
    <script src="{{asset('dependances/templates/admins/js/main.js')}}"></script>
    <!-- tawk chat JS
		============================================ -->
    <script src="{{asset('dependances/templates/admins/js/tawk-chat.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/tsparticles@2/tsparticles.bundle.min.js"></script>






 {{-- DATA TABLE DEBUT --}}
        <script src="{{asset('dependances/templates/admins/js/data-table/bootstrap-table.js')}}"></script>
        <script src="{{asset('dependances/templates/admins/js/data-table/tableExport.js')}}"></script>
        <script src="{{asset('dependances/templates/admins/js/data-table/data-table-active.js')}}"></script>
        <script src="{{asset('dependances/templates/admins/js/data-table/bootstrap-table-editable.js')}}"></script>
        <script src="{{asset('dependances/templates/admins/js/data-table/bootstrap-editable.js')}}"></script>
        <script src="{{asset('dependances/templates/admins/js/data-table/bootstrap-table-resizable.js')}}"></script>
        <script src="{{asset('dependances/templates/admins/js/data-table/colResizable-1.5.source.js')}}"></script>
        <script src="{{asset('dependances/templates/admins/js/data-table/bootstrap-table-export.js')}}"></script>
    {{-- DATA TABLE FIN --}}
     <!-- select2 JS
		============================================ -->
        <script src="{{asset('dependances/templates/admins/js/select2/select2.full.min.js')}}"></script>
        <script src="{{asset('dependances/templates/admins/js/select2/select2-active.js')}}"></script>
         <!-- chosen JS
		============================================ -->
    <script src="{{asset('dependances/templates/admins/js/chosen/chosen.jquery.js')}}"></script>
    <script src="{{asset('dependances/templates/admins/js/chosen/chosen-active.js')}}"></script>

    <!-- summernote JS
		============================================ -->
        <script src="{{asset('dependances/templates/admins/js/summernote/summernote.min.js')}}"></script>
        <script src="{{asset('dependances/templates/admins/js/summernote/summernote-active.js')}}"></script>
        {{-- CONSOMMABLES DEBUT --}}

            {{-- ALPINE --}}
            <script src="{{asset('dependances/templates/consomables/alpines/alpine.js')}}"></script>
            {{-- SELECT --}}
            <script src="{{asset('dependances/templates/consomables/selects/select2.js')}}"></script>
            <script src="{{asset('dependances/templates/consomables/selects/script.js')}}"></script>
            {{-- POPPS --}}
            <script src="{{asset('dependances/templates/consomables/popps/pop.js')}}"></script>
            {{-- JQUERRY --}}
            <script src="{{asset('dependances/templates/consomables/jquerys/jq.js')}}"></script>
            {{-- GSAP --}}
            <script src="{{asset('dependances/templates/consomables/gsaps/gsap.js')}}"></script>
           {{-- MON DATA TABLE DEBUT --}}
           {{-- @include('dependances.templates.admins.gestions.communautes.groupes._groupes.modalcreations.cssstep5') --}}

@include('dependances.templates.admins.gestions.communautes.groupes._groupes.modalcreations.jsstep5')


{{-- XLSX --}}
<script src="{{asset('dependances/templates/consomables/tables/xlsx.js')}}"></script>

{{-- PDF --}}
<script src="{{asset('dependances/templates/consomables/tables/pdf.js')}}"></script>

{{-- AUTO --}}
<script src="{{asset('dependances/templates/consomables/tables/auto.js')}}"></script>

{{-- TABLE --}}
<script src="{{asset('dependances/templates/consomables/tables/table.js')}}"></script>

<script>

    /* =========================================
    FUTURE TABLE ENGINE V6
    RESPONSIVE + MOBILE SYNC + EXPORT FIX
    ========================================= */

    class FutureTable {

        constructor(config = {}) {

            /* =========================================
            CONFIG
            ========================================= */

            this.tableSelector =
                config.table || ".futureTable";

            this.searchSelector =
                config.search || "#futureSearch";

            this.paginationSelector =
                config.pagination || "#pagination";

            this.perPageSelector =
                config.perPage || "#rowsPerPage";

            this.selectAllSelector =
                config.selectAll || "#selectAll";



            /* =========================================
            ELEMENTS
            ========================================= */

            this.table =
                document.querySelector(
                    this.tableSelector
                );

            if(!this.table) return;



            this.tbody =
                this.table.querySelector("tbody");

            this.headers =
                Array.from(
                    this.table.querySelectorAll("thead th")
                );

            this.rows =
                Array.from(
                    this.table.querySelectorAll(
                        "tbody tr.futureRow"
                    )
                );



            this.mobileCards =
                Array.from(
                    document.querySelectorAll(
                        ".futureMobileCard"
                    )
                );



            this.searchInput =
                document.querySelector(
                    this.searchSelector
                );

            this.pagination =
                document.querySelector(
                    this.paginationSelector
                );

            this.rowsPerPage =
                document.querySelector(
                    this.perPageSelector
                );

            this.selectAll =
                document.querySelector(
                    this.selectAllSelector
                );



            /*
            EXPORT BUTTONS
            */

            this.exportExcelBtn =
                document.getElementById(
                    "exportExcel"
                );

            this.exportPDFBtn =
                document.getElementById(
                    "exportPDF"
                );

            this.exportXMLBtn =
                document.getElementById(
                    "exportXML"
                );

            this.exportCSVBtn =
                document.getElementById(
                    "exportCSV"
                );



            /*
            BULK EXPORT
            */

            this.bulkExportSelect =
                document.getElementById(
                    "bulkExportSelect"
                );



            /*
            FILTER
            */

            this.filterBtn =
                document.getElementById(
                    "futureFilterBtn"
                );



            /* =========================================
            STATE
            ========================================= */

            this.currentPage = 1;

            this.perPage = 10;

            this.sortColumn = null;

            this.sortDirection = "asc";

            this.activeFilter = "all";



            /* =========================================
            INIT
            ========================================= */

            this.init();

        }



        /* =========================================
        INIT
        ========================================= */

        init() {

            this.search();

            this.paginationSystem();

            this.selectSystem();

            this.mobileCheckboxSync();

            this.sortSystem();

            this.filterSystem();

            this.bulkExportSystem();

            this.exportExcel();

            this.exportPDF();

            this.exportXML();

            this.exportCSV();

            this.renderTable();

            this.gsapAnimations();

        }



        /* =========================================
        SEARCH
        ========================================= */

        search() {

            if(!this.searchInput) return;

            this.searchInput.addEventListener(
                "keyup",
                () => {

                    this.currentPage = 1;

                    this.renderTable();

                }
            );

        }



        /* =========================================
        PAGINATION
        ========================================= */

        paginationSystem() {

            if(!this.rowsPerPage) return;

            this.rowsPerPage.addEventListener(
                "change",
                () => {

                    this.perPage =
                        this.rowsPerPage.value === "all"
                        ? "all"
                        : parseInt(
                            this.rowsPerPage.value
                        );

                    this.currentPage = 1;

                    this.renderTable();

                }
            );

        }



        /* =========================================
        FILTER SYSTEM
        ========================================= */

        filterSystem() {

            if(!this.filterBtn) return;

            this.filterBtn.addEventListener(
                "click",
                () => {

                    this.activeFilter =
                        this.activeFilter === "all"
                        ? "withDescription"
                        : "all";

                    this.filterBtn.classList.toggle(
                        "active"
                    );

                    this.currentPage = 1;

                    this.renderTable();

                }
            );

        }



        /* =========================================
        GET FILTERED ROWS
        ========================================= */

        getFilteredRows() {

            let searchValue =
                this.searchInput
                ? this.searchInput.value
                    .toLowerCase()
                    .trim()
                : "";



            return this.rows.filter(row => {

                /*
                SEARCH
                */

                let text =
                    row.innerText.toLowerCase();

                let matchSearch =
                    text.includes(searchValue);



                /*
                FILTER
                */

                let matchFilter = true;

                if(
                    this.activeFilter ===
                    "withDescription"
                ){

                    let description =
                        row.children[4]
                        ?.innerText
                        .trim()
                        .toLowerCase();

                    matchFilter =
                        description &&
                        description !==
                        "aucune observation";

                }



                return (
                    matchSearch &&
                    matchFilter
                );

            });

        }



        /* =========================================
        RENDER TABLE
        ========================================= */

        renderTable() {

            let filteredRows =
                this.getFilteredRows();



            /*
            RESET TABLE ROWS
            */

            this.rows.forEach(row => {

                row.style.display = "none";

                row.style.opacity = "1";

                row.style.transform =
                    "translateY(0px)";

            });



            /*
            RESET MOBILE CARDS
            */

            this.mobileCards.forEach(card => {

                card.style.display = "none";

            });



            let visibleRows = [];



            /*
            PAGINATION
            */

            if(this.perPage === "all"){

                visibleRows = filteredRows;

            }

            else{

                let start =
                    (this.currentPage - 1)
                    * this.perPage;

                let end =
                    start + this.perPage;

                visibleRows =
                    filteredRows.slice(start, end);

            }



            /*
            SHOW ROWS
            */

            visibleRows.forEach(row => {

                row.style.display = "";



                /*
                MOBILE CARD SYNC
                */

                let rowId =
                    row.dataset.row;

                let mobileCard =
                    document.querySelector(
                        `.futureMobileCard[data-row="${rowId}"]`
                    );

                if(mobileCard){

                    mobileCard.style.display =
                        "block";

                }

            });



            /*
            GSAP
            */

            gsap.killTweensOf(
                visibleRows
            );

            gsap.fromTo(

                visibleRows,

                {
                    opacity:0,
                    y:15
                },

                {
                    opacity:1,
                    y:0,
                    stagger:.03,
                    duration:.35,
                    ease:"power2.out",
                    clearProps:"all"
                }

            );



            this.renderPagination(
                filteredRows.length
            );

        }



        /* =========================================
        PAGINATION BUTTONS
        ========================================= */

        renderPagination(totalRows) {

            if(!this.pagination) return;

            this.pagination.innerHTML = "";



            if(this.perPage === "all") return;



            let totalPages =
                Math.ceil(
                    totalRows / this.perPage
                );



            /*
            PREVIOUS
            */

            if(this.currentPage > 1){

                let prevBtn =
                    document.createElement(
                        "button"
                    );

                prevBtn.classList.add(
                    "futurePageBtn"
                );

                prevBtn.innerHTML =
                    '<i class="fa fa-angle-left"></i>';



                prevBtn.addEventListener(
                    "click",
                    () => {

                        this.currentPage--;

                        this.renderTable();

                    }
                );



                this.pagination.appendChild(
                    prevBtn
                );

            }



            /*
            PAGES
            */

            for(
                let i = 1;
                i <= totalPages;
                i++
            ){

                let btn =
                    document.createElement(
                        "button"
                    );

                btn.classList.add(
                    "futurePageBtn"
                );



                if(i === this.currentPage){

                    btn.classList.add(
                        "active"
                    );

                }



                btn.innerText = i;



                btn.addEventListener(
                    "click",
                    () => {

                        this.currentPage = i;

                        this.renderTable();

                    }
                );



                this.pagination.appendChild(
                    btn
                );

            }



            /*
            NEXT
            */

            if(
                this.currentPage <
                totalPages
            ){

                let nextBtn =
                    document.createElement(
                        "button"
                    );

                nextBtn.classList.add(
                    "futurePageBtn"
                );

                nextBtn.innerHTML =
                    '<i class="fa fa-angle-right"></i>';



                nextBtn.addEventListener(
                    "click",
                    () => {

                        this.currentPage++;

                        this.renderTable();

                    }
                );



                this.pagination.appendChild(
                    nextBtn
                );

            }

        }



        /* =========================================
        SELECT SYSTEM
        ========================================= */

        selectSystem() {

            if(!this.selectAll) return;



            this.selectAll.addEventListener(
                "change",
                () => {

                    let desktopCheckboxes =
                        this.table.querySelectorAll(
                            ".rowCheckbox"
                        );

                    let mobileCheckboxes =
                        document.querySelectorAll(
                            ".futureMobileCheckbox"
                        );



                    desktopCheckboxes.forEach(
                        checkbox => {

                            checkbox.checked =
                                this.selectAll.checked;

                        }
                    );



                    mobileCheckboxes.forEach(
                        checkbox => {

                            checkbox.checked =
                                this.selectAll.checked;

                        }
                    );

                }
            );

        }



        /* =========================================
        MOBILE CHECKBOX SYNC
        ========================================= */

        mobileCheckboxSync() {

            /*
            MOBILE -> DESKTOP
            */

            document
            .querySelectorAll(
                ".futureMobileCheckbox"
            )
            .forEach(mobileCheckbox => {

                mobileCheckbox
                .addEventListener(
                    "change",
                    () => {

                        let rowId =
                            mobileCheckbox
                            .dataset
                            .row;

                        let desktopCheckbox =
                            document.querySelector(
                                `.rowCheckbox[data-row="${rowId}"]`
                            );

                        if(desktopCheckbox){

                            desktopCheckbox.checked =
                                mobileCheckbox.checked;

                        }

                    }
                );

            });



            /*
            DESKTOP -> MOBILE
            */

            document
            .querySelectorAll(
                ".rowCheckbox"
            )
            .forEach(desktopCheckbox => {

                desktopCheckbox
                .addEventListener(
                    "change",
                    () => {

                        let rowId =
                            desktopCheckbox
                            .dataset
                            .row;

                        let mobileCheckbox =
                            document.querySelector(
                                `.futureMobileCheckbox[data-row="${rowId}"]`
                            );

                        if(mobileCheckbox){

                            mobileCheckbox.checked =
                                desktopCheckbox.checked;

                        }

                    }
                );

            });

        }



        /* =========================================
        SORT SYSTEM
        ========================================= */

        sortSystem() {

            this.headers.forEach(
                (header, index) => {

                    if(
                        header.dataset.sort
                        === "false"
                    ) return;



                    header.style.cursor =
                        "pointer";



                    if(
                        !header.querySelector(
                            ".futureSortIcon"
                        )
                    ){

                        header.innerHTML += `
                            <i class="fa fa-sort futureSortIcon ms-2"></i>
                        `;

                    }



                    header.addEventListener(
                        "click",
                        () => {

                            this.headers
                            .forEach(h => {

                                let icon =
                                    h.querySelector(
                                        ".futureSortIcon"
                                    );

                                if(icon){

                                    icon.className =
                                        "fa fa-sort futureSortIcon ms-2";

                                }

                            });



                            this.sortDirection =
                                this.sortColumn
                                === index
                                &&
                                this.sortDirection
                                === "asc"
                                ? "desc"
                                : "asc";



                            this.sortColumn =
                                index;



                            let currentIcon =
                                header.querySelector(
                                    ".futureSortIcon"
                                );



                            if(currentIcon){

                                currentIcon.className =
                                    this.sortDirection
                                    === "asc"
                                    ? "fa fa-sort-up futureSortIcon ms-2"
                                    : "fa fa-sort-down futureSortIcon ms-2";

                            }



                            this.rows.sort(
                                (a, b) => {

                                    let aText =
                                        a.children[index]
                                        ?.innerText
                                        .trim()
                                        .toLowerCase();

                                    let bText =
                                        b.children[index]
                                        ?.innerText
                                        .trim()
                                        .toLowerCase();



                                    let aNum =
                                        parseFloat(
                                            aText
                                        );

                                    let bNum =
                                        parseFloat(
                                            bText
                                        );



                                    if(
                                        !isNaN(aNum)
                                        &&
                                        !isNaN(bNum)
                                    ){

                                        return this
                                        .sortDirection
                                        === "asc"
                                            ? aNum - bNum
                                            : bNum - aNum;

                                    }



                                    return this
                                    .sortDirection
                                    === "asc"
                                        ? aText.localeCompare(
                                            bText
                                        )
                                        : bText.localeCompare(
                                            aText
                                        );

                                }
                            );



                            this.rows.forEach(
                                row => {

                                    this.tbody.appendChild(
                                        row
                                    );

                                }
                            );



                            this.renderTable();

                        }
                    );

                }
            );

        }



        /* =========================================
        GET SELECTED ROWS
        ========================================= */

        getSelectedRows() {

            return this.rows.filter(
                row => {

                    let checkbox =
                        row.querySelector(
                            ".rowCheckbox"
                        );

                    return checkbox?.checked;

                }
            );

        }



        /* =========================================
        BULK EXPORT
        ========================================= */

        bulkExportSystem() {

            if(!this.bulkExportSelect)
            return;



            this.bulkExportSelect
            .addEventListener(
                "change",
                e => {

                    let type =
                        e.target.value;

                    if(!type) return;



                    let selectedRows =
                        this.getSelectedRows();



                    if(
                        selectedRows.length <= 0
                    ){

                        alert(
                            "Veuillez sélectionner au moins une ligne."
                        );

                        e.target.value = "";

                        return;

                    }



                    switch(type){

                        case "excel":

                            this.exportSelectedExcel(
                                selectedRows
                            );

                        break;



                        case "csv":

                            this.exportSelectedCSV(
                                selectedRows
                            );

                        break;



                        case "xml":

                            this.exportSelectedXML(
                                selectedRows
                            );

                        break;



                        case "pdf":

                            this.exportSelectedPDF(
                                selectedRows
                            );

                        break;

                    }



                    e.target.value = "";

                }
            );

        }



        /* =========================================
        EXPORT SELECTED EXCEL
        ========================================= */

        exportSelectedExcel(rows) {

            let table =
                this.generateExportTable(
                    rows
                );

            let wb =
                XLSX.utils.table_to_book(
                    table
                );

            XLSX.writeFile(
                wb,
                "selection.xlsx"
            );

        }



        /* =========================================
        EXPORT SELECTED PDF
        ========================================= */

        exportSelectedPDF(rows) {

            const { jsPDF } =
                window.jspdf;

            let doc =
                new jsPDF();

            let table =
                this.generateExportTable(
                    rows
                );

            doc.autoTable({

                html:table,

                theme:"grid",

                styles:{
                    fontSize:9
                }

            });

            doc.save(
                "selection.pdf"
            );

        }



        /* =========================================
        EXPORT SELECTED XML
        ========================================= */

        exportSelectedXML(rows) {

            let xml =
            `<?xml version="1.0" encoding="UTF-8"?>
            <data>\n`;



            let exportableHeaders =
                this.headers.filter(
                    header =>
                    header.dataset.export
                    !== "false"
                );



            rows.forEach(row => {

                xml += `    <row>\n`;



                exportableHeaders.forEach(
                    header => {

                        let index =
                            this.headers.indexOf(
                                header
                            );

                        let cell =
                            row.children[index];

                        let tag =
                            header.innerText
                            .trim()
                            .toLowerCase()
                            .replace(
                                /\s+/g,
                                "_"
                            );



                        xml += `
<${tag}>
${cell.innerText.trim()}
</${tag}>\n`;

                    }
                );



                xml += `    </row>\n`;

            });



            xml += `</data>`;



            let blob =
                new Blob(
                    [xml],
                    {
                        type:
                        "application/xml"
                    }
                );



            let a =
                document.createElement(
                    "a"
                );

            a.href =
                URL.createObjectURL(
                    blob
                );

            a.download =
                "selection.xml";

            a.click();

        }



        /* =========================================
        EXPORT SELECTED CSV
        ========================================= */

        exportSelectedCSV(rows) {

            let csv = [];



            let exportableHeaders =
                this.headers.filter(
                    header =>
                    header.dataset.export
                    !== "false"
                );



            csv.push(

                exportableHeaders
                    .map(
                        header =>
                        `"${header.innerText.trim()}"`
                    )
                    .join(",")

            );



            rows.forEach(row => {

                let rowData = [];



                exportableHeaders.forEach(
                    header => {

                        let index =
                            this.headers.indexOf(
                                header
                            );

                        let cell =
                            row.children[index];

                        rowData.push(
                            `"${cell.innerText.trim()}"`
                        );

                    }
                );



                csv.push(
                    rowData.join(",")
                );

            });



            let blob =
                new Blob(
                    [csv.join("\n")],
                    {
                        type:"text/csv"
                    }
                );



            let a =
                document.createElement(
                    "a"
                );

            a.href =
                URL.createObjectURL(
                    blob
                );

            a.download =
                "selection.csv";

            a.click();

        }



        /* =========================================
        GENERATE EXPORT TABLE
        ========================================= */

        generateExportTable(rows) {

            let table =
                document.createElement(
                    "table"
                );

            let thead =
                document.createElement(
                    "thead"
                );

            let tbody =
                document.createElement(
                    "tbody"
                );

            let headerRow =
                document.createElement(
                    "tr"
                );



            let exportableHeaders =
                this.headers.filter(
                    header =>
                    header.dataset.export
                    !== "false"
                );



            exportableHeaders.forEach(
                header => {

                    let th =
                        document.createElement(
                            "th"
                        );

                    th.innerText =
                        header.innerText.trim();

                    headerRow.appendChild(
                        th
                    );

                }
            );



            thead.appendChild(
                headerRow
            );



            rows.forEach(row => {

                let tr =
                    document.createElement(
                        "tr"
                    );



                exportableHeaders.forEach(
                    header => {

                        let index =
                            this.headers.indexOf(
                                header
                            );

                        let td =
                            document.createElement(
                                "td"
                            );

                        td.innerText =
                            row.children[index]
                            ?.innerText
                            .trim();

                        tr.appendChild(td);

                    }
                );



                tbody.appendChild(tr);

            });



            table.appendChild(thead);

            table.appendChild(tbody);



            return table;

        }



        /* =========================================
        EXPORT ALL
        ========================================= */

        exportExcel() {

            if(!this.exportExcelBtn)
            return;



            this.exportExcelBtn
            .addEventListener(
                "click",
                () => {

                    let clone =
                        this.cleanExportTable();

                    let wb =
                        XLSX.utils
                        .table_to_book(
                            clone
                        );

                    XLSX.writeFile(
                        wb,
                        "future-table.xlsx"
                    );

                }
            );

        }



        exportPDF() {

            if(!this.exportPDFBtn)
            return;



            this.exportPDFBtn
            .addEventListener(
                "click",
                () => {

                    const { jsPDF } =
                        window.jspdf;

                    let doc =
                        new jsPDF();

                    doc.autoTable({

                        html:
                            this.cleanExportTable(),

                        theme:"grid",

                        styles:{
                            fontSize:9
                        }

                    });

                    doc.save(
                        "future-table.pdf"
                    );

                }
            );

        }



        exportXML() {

            if(!this.exportXMLBtn)
            return;



            this.exportXMLBtn
            .addEventListener(
                "click",
                () => {

                    this.exportSelectedXML(
                        this.getFilteredRows()
                    );

                }
            );

        }



        exportCSV() {

            if(!this.exportCSVBtn)
            return;



            this.exportCSVBtn
            .addEventListener(
                "click",
                () => {

                    this.exportSelectedCSV(
                        this.getFilteredRows()
                    );

                }
            );

        }



        /* =========================================
        CLEAN EXPORT TABLE
        ========================================= */

        cleanExportTable() {

            return this.generateExportTable(
                this.getFilteredRows()
            );

        }



        /* =========================================
        GSAP CLEAN
        ========================================= */

        gsapAnimations() {

            gsap.set(

                [

                    ".futureBtn",
                    ".futureMiniBtn",
                    ".futureTableCard",
                    ".futurePagination",
                    ".futureSelectedActions",
                    ".futureExportGroup"

                ],

                {
                    opacity:1,
                    y:0,
                    x:0,
                    scale:1,
                    clearProps:"all"
                }

            );



            gsap.from(

                ".futureTableCard",

                {
                    opacity:0,
                    y:25,
                    duration:.5,
                    ease:"power2.out",
                    clearProps:"all"
                }

            );



            gsap.from(

                ".futureBtn",

                {
                    opacity:0,
                    y:-15,
                    stagger:.04,
                    duration:.35,
                    ease:"power2.out",
                    clearProps:"all"
                }

            );



            gsap.from(

                ".futureMiniBtn",

                {
                    opacity:0,
                    scale:.8,
                    stagger:.02,
                    duration:.25,
                    delay:.15,
                    ease:"back.out(1.7)",
                    clearProps:"all"
                }

            );



            gsap.from(

                ".futureRow",

                {
                    opacity:0,
                    y:15,
                    stagger:.02,
                    duration:.3,
                    delay:.1,
                    ease:"power2.out",
                    clearProps:"all"
                }

            );



            gsap.from(

                ".futureTableFooter",

                {
                    opacity:0,
                    y:15,
                    duration:.4,
                    delay:.2,
                    ease:"power2.out",
                    clearProps:"all"
                }

            );

        }

    }



    /* =========================================
    INIT
    ========================================= */

    document.addEventListener(
        "DOMContentLoaded",
        () => {

            new FutureTable({

                table: ".futureTable",

                search: "#futureSearch",

                pagination: "#pagination",

                perPage: "#rowsPerPage",

                selectAll: "#selectAll"

            });

        }
    );

</script>



<script>

    /* =========================================
    GLOBAL DROPDOWN ACTIONS
    ========================================= */

    document.addEventListener(
        "DOMContentLoaded",
        () => {

            const globalBtn =
                document.getElementById(
                    "futureGlobalActionBtn"
                );

            const globalActions =
                document.querySelector(
                    ".futureGlobalActions"
                );

            const globalDropdown =
                document.querySelector(
                    ".futureGlobalDropdown"
                );



            /*
            SECURITY
            */

            if(
                !globalBtn
                ||
                !globalActions
                ||
                !globalDropdown
            ){
                return;
            }



            /* =========================================
            TOGGLE
            ========================================= */

            globalBtn.addEventListener(
                "click",
                (e) => {

                    e.preventDefault();

                    e.stopPropagation();



                    globalActions.classList.toggle(
                        "active"
                    );



                    if(
                        globalActions.classList.contains(
                            "active"
                        )
                    ){

                        gsap.fromTo(

                            globalDropdown,

                            {
                                opacity:0,
                                y:-12,
                                scale:.96
                            },

                            {
                                opacity:1,
                                y:0,
                                scale:1,
                                duration:.22,
                                ease:"power2.out"
                            }

                        );

                    }

                }
            );



            /* =========================================
            CLOSE OUTSIDE
            ========================================= */

            document.addEventListener(
                "click",
                (e) => {

                    if(
                        !globalActions.contains(
                            e.target
                        )
                    ){

                        globalActions.classList.remove(
                            "active"
                        );

                    }

                }
            );



            /* =========================================
            INSIDE CLICK
            ========================================= */

            globalDropdown.addEventListener(
                "click",
                (e) => {

                    e.stopPropagation();

                }
            );

        }
    );

</script>

{{-- MON DATA TABLE FIN --}}

    {{-- HISTORIQUE PAGE DEBUT --}}
        <script>
            document.addEventListener("DOMContentLoaded", () => {

                /*
                =========================================================
                ELEMENTS
                =========================================================
                */

                const btn =
                    document.getElementById(
                        "futureHistoryBtn"
                    );

                const dropdown =
                    document.getElementById(
                        "futureHistoryDropdown"
                    );

                const closeBtn =
                    document.getElementById(
                        "futureHistoryClose"
                    );

                const body =
                    document.getElementById(
                        "futureHistoryBody"
                    );

                const pagination =
                    document.getElementById(
                        "futureHistoryPagination"
                    );

                if(
                    !btn
                    ||
                    !dropdown
                    ||
                    !body
                    ||
                    !pagination
                ) return;



                /*
                =========================================================
                OPEN
                =========================================================
                */

                const openDropdown = () => {

                    dropdown.classList.add(
                        "active"
                    );

                };



                /*
                =========================================================
                CLOSE
                =========================================================
                */

                const closeDropdown = () => {

                    dropdown.classList.remove(
                        "active"
                    );

                };



                /*
                =========================================================
                RESET TO PAGE 1
                =========================================================
                */

                const resetHistoryPagination = () => {

                    const url =
                        new URL(
                            window.location.href
                        );

                    url.searchParams.delete(
                        "history_page"
                    );

                    window.history.replaceState(
                        {},
                        "",
                        url
                    );

                };



                /*
                =========================================================
                TOGGLE
                =========================================================
                */

                btn.addEventListener("click", (e) => {

                    e.stopPropagation();

                    /*
                    =========================================================
                    RESET PAGE
                    =========================================================
                    */

                    resetHistoryPagination();

                    dropdown.classList.contains("active")
                        ? closeDropdown()
                        : openDropdown();

                });



                /*
                =========================================================
                CLOSE BUTTON
                =========================================================
                */

                closeBtn?.addEventListener("click", () => {

                    closeDropdown();

                });



                /*
                =========================================================
                OUTSIDE CLICK
                =========================================================
                */

                document.addEventListener("click", (e) => {

                    if(

                        !dropdown.contains(e.target)
                        &&

                        !btn.contains(e.target)

                    ){

                        closeDropdown();

                    }

                });



                /*
                =========================================================
                ESCAPE
                =========================================================
                */

                document.addEventListener("keydown", (e) => {

                    if(e.key === "Escape"){

                        closeDropdown();

                    }

                });



                /*
                =========================================================
                AJAX PAGINATION
                =========================================================
                */

                document.addEventListener("click", async (e) => {

                    const paginationBtn =
                        e.target.closest(
                            ".futurePaginationBtn"
                        );

                    if(!paginationBtn) return;

                    e.preventDefault();



                    /*
                    =========================================================
                    PAGE
                    =========================================================
                    */

                    const page =
                        paginationBtn.dataset.page;

                    if(!page) return;



                    /*
                    =========================================================
                    LOADING
                    =========================================================
                    */

                    body.style.opacity = ".45";

                    pagination.style.pointerEvents =
                        "none";



                    try{

                        /*
                        =========================================================
                        URL
                        =========================================================
                        */

                        const url =
                            new URL(
                                window.location.href
                            );



                        /*
                        =========================================================
                        FORCE HISTORY PAGE
                        =========================================================
                        */

                        url.searchParams.set(
                            "history_page",
                            page
                        );



                        /*
                        =========================================================
                        FETCH
                        =========================================================
                        */

                        const response =
                            await fetch(

                                url.toString(),

                                {

                                    method:"GET",

                                    headers:{

                                        "X-Requested-With":
                                        "XMLHttpRequest",

                                        "Accept":
                                        "application/json"

                                    }

                                }

                            );



                        /*
                        =========================================================
                        JSON
                        =========================================================
                        */

                        const data =
                            await response.json();



                        /*
                        =========================================================
                        UPDATE BODY
                        =========================================================
                        */

                        body.innerHTML =
                            data.historiques;



                        /*
                        =========================================================
                        UPDATE PAGINATION
                        =========================================================
                        */

                        pagination.innerHTML = `

                            ${
                                data.current_page > 1

                                ?

                                `
                                    <button
                                        type="button"
                                        class="futurePageBtn futurePaginationBtn"
                                        data-page="${data.current_page - 1}"
                                    >

                                        <i class="fa fa-angle-left"></i>

                                    </button>
                                `

                                :

                                `
                                    <button
                                        type="button"
                                        class="futurePageBtn disabled"
                                    >

                                        <i class="fa fa-angle-left"></i>

                                    </button>
                                `
                            }

                            <div class="futurePageInfo">

                                Page
                                ${data.current_page}
                                sur
                                ${data.last_page}

                            </div>

                            ${
                                data.has_more_pages

                                ?

                                `
                                    <button
                                        type="button"
                                        class="futurePageBtn futurePaginationBtn"
                                        data-page="${data.current_page + 1}"
                                    >

                                        <i class="fa fa-angle-right"></i>

                                    </button>
                                `

                                :

                                `
                                    <button
                                        type="button"
                                        class="futurePageBtn disabled"
                                    >

                                        <i class="fa fa-angle-right"></i>

                                    </button>
                                `
                            }

                        `;



                        /*
                        =========================================================
                        KEEP OPEN
                        =========================================================
                        */

                        openDropdown();



                    }catch(error){

                        console.error(
                            "Erreur pagination historique :",
                            error
                        );

                    }finally{

                        /*
                        =========================================================
                        RESET
                        =========================================================
                        */

                        body.style.opacity = "1";

                        pagination.style.pointerEvents =
                            "auto";

                    }

                });

            });

        </script>
    {{-- HISTORIQUE PAGE FIN --}}

        {{-- CONSOMMABLES FIN --}}
<!-- GSAP -->
{{-- <script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js"></script> --}}


{{-- <script>
    $(document).ready(function () {

        /* =========================================
           MODAL OPEN ANIMATION
        ========================================= */

        $(document).on('show.bs.modal', '.futuristicModal', function () {

            const modal = $(this);

            gsap.set(modal.find(".modal-content"), {
                scale: 0.92,
                opacity: 0
            });

            gsap.set(modal.find(".futureField"), {
                opacity: 0,
                y: 20
            });

            gsap.set(modal.find(".headerIcon, .modal-icon"), {
                scale: 0,
                rotation: -90
            });

        });


        /* =========================================
           MODAL SHOWN
        ========================================= */

        $(document).on('shown.bs.modal', '.futuristicModal', function () {

            const modal = $(this);

            /* -----------------------------------------
               RESET DU STEPPER À L'OUVERTURE
            ----------------------------------------- */

            if (modal.attr('data-stepper') === 'true') {

                modal.attr('data-step', 1);

                updateStepper(modal, 1);
            }


            /* -----------------------------------------
               ANIMATION DU MODAL
            ----------------------------------------- */

            const tl = gsap.timeline();

            tl.to(modal.find(".modal-content"), {
                duration: 0.4,
                scale: 1,
                opacity: 1,
                ease: "power3.out"
            })

            .to(modal.find(".headerIcon, .modal-icon"), {
                duration: 0.4,
                scale: 1,
                rotation: 0,
                ease: "back.out(1.7)"
            }, "-=0.2")

            .to(modal.find(".futureField"), {
                duration: 0.4,
                opacity: 1,
                y: 0,
                stagger: 0.06,
                ease: "power2.out"
            }, "-=0.2");

        });


        /* =========================================
           MODAL CLOSE
        ========================================= */

        $(document).on('hide.bs.modal', '.futuristicModal', function () {

            const modal = $(this);

            gsap.to(modal.find(".modal-content"), {
                duration: 0.25,
                scale: 0.95,
                opacity: 0,
                ease: "power2.in"
            });

        });


        /* =========================================
           NEXT STEP
        ========================================= */

        $(document).on('click', '.nextStep', function () {

            const modal = $(this).closest('.futuristicModal');

            let currentStep =
                parseInt(modal.attr('data-step')) || 1;

            const totalSteps =
                parseInt(modal.attr('data-max-step'))
                || modal.find('.stepItem').length;


            if (currentStep < totalSteps) {

                currentStep++;

                updateStepper(modal, currentStep);
            }

        });


        /* =========================================
           PREVIOUS STEP
        ========================================= */

        $(document).on('click', '.prevStep', function () {

            const modal = $(this).closest('.futuristicModal');

            let currentStep =
                parseInt(modal.attr('data-step')) || 1;


            if (currentStep > 1) {

                currentStep--;

                updateStepper(modal, currentStep);
            }

        });


        /* =========================================
           UPDATE STEPPER
        ========================================= */

        function updateStepper(modal, currentStep) {

            const totalSteps =
                parseInt(modal.attr('data-max-step'))
                || modal.find('.stepItem').length;


            /* -----------------------------------------
               SÉCURITÉ
            ----------------------------------------- */

            if (currentStep < 1) {
                currentStep = 1;
            }

            if (currentStep > totalSteps) {
                currentStep = totalSteps;
            }


            /* -----------------------------------------
               RESET
            ----------------------------------------- */

            modal.find('.stepItem')
                .removeClass('active');

            modal.find('.stepContent')
                .removeClass('active');


            /* -----------------------------------------
               ACTIVE STEP
            ----------------------------------------- */

            const activeItem = modal.find(
                `.stepItem[data-step="${currentStep}"]`
            );

            const activeContent = modal.find(
                `.stepContent[data-content="${currentStep}"]`
            );


            activeItem.addClass('active');

            activeContent.addClass('active');


            /* -----------------------------------------
               CONTENT ANIMATION
            ----------------------------------------- */

            gsap.fromTo(
                activeContent,
                {
                    opacity: 0,
                    y: 20
                },
                {
                    opacity: 1,
                    y: 0,
                    duration: 0.4,
                    ease: "power2.out"
                }
            );


            /* -----------------------------------------
               PREVIOUS BUTTON
            ----------------------------------------- */

            if (currentStep <= 1) {

                modal.find('.prevStep').hide();

            } else {

                modal.find('.prevStep').show();
            }


            /* -----------------------------------------
               NEXT / SUBMIT BUTTONS
            ----------------------------------------- */

            if (currentStep >= totalSteps) {

                modal.find('.nextStep').hide();

                modal.find('.submitStep').show();

            } else {

                modal.find('.nextStep').show();

                modal.find('.submitStep').hide();
            }


            /* -----------------------------------------
               SAVE CURRENT STEP
            ----------------------------------------- */

            modal.attr('data-step', currentStep);

        }


        /* =========================================
           INITIALISATION DES STEPPERS
        ========================================= */

        $('.futuristicModal[data-stepper="true"]').each(function () {

            const modal = $(this);

            /* -----------------------------------------
               CALCUL DU NOMBRE D'ÉTAPES
            ----------------------------------------- */

            const totalSteps =
                modal.find('.stepItem').length;


            /* -----------------------------------------
               ENREGISTRE LE NOMBRE D'ÉTAPES
            ----------------------------------------- */

            modal.attr(
                'data-max-step',
                totalSteps
            );


            /* -----------------------------------------
               INITIALISATION À L'ÉTAPE 1
            ----------------------------------------- */

            modal.attr(
                'data-step',
                1
            );

            updateStepper(modal, 1);

        });

    });
</script> --}}


{{-- <script>
    $(document).ready(function () {


        /* =========================================================
           MODAL OPEN ANIMATION
        ========================================================= */

        $(document).on('show.bs.modal', '.futuristicModal', function () {

            const modal = $(this);

            gsap.set(modal.find(".modal-content"), {
                scale: 0.92,
                opacity: 0
            });

            gsap.set(modal.find(".futureField"), {
                opacity: 0,
                y: 20
            });

            gsap.set(modal.find(".headerIcon, .modal-icon"), {
                scale: 0,
                rotation: -90
            });

        });


        /* =========================================================
           MODAL SHOWN
        ========================================================= */

        $(document).on('shown.bs.modal', '.futuristicModal', function () {

            const modal = $(this);

            /* -----------------------------------------------------
               RESET DU STEPPER À L'OUVERTURE
            ----------------------------------------------------- */

            if (modal.attr('data-stepper') === 'true') {

                modal.attr('data-step', 1);

                updateStepper(modal, 1);

            }


            /* -----------------------------------------------------
               ANIMATION DU MODAL
            ----------------------------------------------------- */

            const tl = gsap.timeline();

            tl.to(modal.find(".modal-content"), {
                duration: 0.4,
                scale: 1,
                opacity: 1,
                ease: "power3.out"
            })

            .to(modal.find(".headerIcon, .modal-icon"), {
                duration: 0.4,
                scale: 1,
                rotation: 0,
                ease: "back.out(1.7)"
            }, "-=0.2")

            .to(modal.find(".futureField"), {
                duration: 0.4,
                opacity: 1,
                y: 0,
                stagger: 0.06,
                ease: "power2.out"
            }, "-=0.2");

        });


        /* =========================================================
           MODAL CLOSE
        ========================================================= */

        $(document).on('hide.bs.modal', '.futuristicModal', function () {

            const modal = $(this);

            gsap.to(modal.find(".modal-content"), {
                duration: 0.25,
                scale: 0.95,
                opacity: 0,
                ease: "power2.in"
            });

        });


        /* =========================================================
           AFFICHER / MASQUER LES MOTS DE PASSE

           Fonctionne pour tous les steppers.
           Le champ ciblé est recherché dans le même
           .futureInput que le bouton.
        ========================================================= */

        $(document).on('click', '.passwordToggle', function () {

            const button = $(this);

            const input =
                button
                    .closest('.futureInput')
                    .find('input')
                    .first();


            if (!input.length) {

                return;

            }


            /* -----------------------------------------------------
               CHANGEMENT DU TYPE
            ----------------------------------------------------- */

            const isPassword =
                input.attr('type') === 'password';


            input.attr(
                'type',
                isPassword
                    ? 'text'
                    : 'password'
            );


            /* -----------------------------------------------------
               CHANGEMENT DE L'ICÔNE
            ----------------------------------------------------- */

            const icon =
                button.find('i');


            if (isPassword) {

                icon
                    .removeClass('fa-eye')
                    .addClass('fa-eye-slash');

                button.attr(
                    'aria-label',
                    'Masquer le mot de passe'
                );

            } else {

                icon
                    .removeClass('fa-eye-slash')
                    .addClass('fa-eye');

                button.attr(
                    'aria-label',
                    'Afficher le mot de passe'
                );

            }

        });


        /* =========================================================
           NEXT STEP
        ========================================================= */

        $(document).on('click', '.nextStep', function () {

            const modal =
                $(this).closest('.futuristicModal');


            let currentStep =
                parseInt(
                    modal.attr('data-step')
                ) || 1;


            const totalSteps =
                modal.find('.stepItem').length;


            /* -----------------------------------------------------
               VALIDATION DE L'ÉTAPE COURANTE

               Si la validation échoue, on reste sur l'étape.
            ----------------------------------------------------- */

            if (!validateCurrentStep(
                modal,
                currentStep
            )) {

                return;

            }


            /* -----------------------------------------------------
               PASSAGE À L'ÉTAPE SUIVANTE
            ----------------------------------------------------- */

            if (currentStep < totalSteps) {

                currentStep++;


                updateStepper(
                    modal,
                    currentStep
                );

            }

        });


        /* =========================================================
           PREVIOUS STEP
        ========================================================= */

        $(document).on('click', '.prevStep', function () {

            const modal =
                $(this).closest('.futuristicModal');


            let currentStep =
                parseInt(
                    modal.attr('data-step')
                ) || 1;


            if (currentStep > 1) {

                currentStep--;


                updateStepper(
                    modal,
                    currentStep
                );

            }

        });


        /* =========================================================
           VALIDATION DE L'ÉTAPE COURANTE

           Fonction générique.

           Pour l'instant, elle gère notamment :

           - mot de passe
           - confirmation du mot de passe
        ========================================================= */

        function validateCurrentStep(
            modal,
            currentStep
        ) {


            /* -----------------------------------------------------
               RÉCUPÉRATION DU CONTENU DE L'ÉTAPE
            ----------------------------------------------------- */

            const currentContent =
                modal.find(
                    `.stepContent[data-content="${currentStep}"]`
                );


            if (!currentContent.length) {

                return true;

            }


            /* =====================================================
               VALIDATION MOT DE PASSE

               On détecte l'étape grâce aux champs name.

               Aucun ID n'est utilisé.
            ===================================================== */

            const password =
                currentContent.find(
                    '[name="password"]'
                );


            const passwordConfirmation =
                currentContent.find(
                    '[name="password_confirmation"]'
                );


            /*
             * Si cette étape ne contient pas ces champs,
             * aucune validation spécifique n'est nécessaire.
             */

            if (
                !password.length ||
                !passwordConfirmation.length
            ) {

                return true;

            }


            /* -----------------------------------------------------
               RÉCUPÉRATION DES VALEURS
            ----------------------------------------------------- */

            const passwordValue =
                password.val() || '';


            const confirmationValue =
                passwordConfirmation.val() || '';


            /* -----------------------------------------------------
               NETTOYAGE DES ÉTATS PRÉCÉDENTS
            ----------------------------------------------------- */

            clearPasswordValidation(
                currentContent
            );


            /* =====================================================
               MOT DE PASSE VIDE
            ===================================================== */

            if (!passwordValue.trim()) {

                showPasswordError(
                    password,
                    'Veuillez saisir un mot de passe.'
                );

                password.trigger('focus');

                return false;

            }


            /* =====================================================
               CONFIRMATION VIDE
            ===================================================== */

            if (!confirmationValue.trim()) {

                showPasswordError(
                    passwordConfirmation,
                    'Veuillez confirmer votre mot de passe.'
                );

                passwordConfirmation.trigger('focus');

                return false;

            }


            /* =====================================================
               COMPARAISON
            ===================================================== */

            if (
                passwordValue !==
                confirmationValue
            ) {

                showPasswordError(
                    passwordConfirmation,
                    'Les mots de passe ne correspondent pas.'
                );

                passwordConfirmation.trigger('focus');

                return false;

            }


            /* =====================================================
               MOTS DE PASSE VALIDES
            ===================================================== */

            markPasswordValid(
                password
            );

            markPasswordValid(
                passwordConfirmation
            );


            return true;

        }


        /* =========================================================
           AFFICHER UNE ERREUR DE MOT DE PASSE
        ========================================================= */

        function showPasswordError(
            field,
            message
        ) {

            const futureInput =
                field.closest('.futureInput');


            futureInput.addClass(
                'passwordMismatch'
            );


            futureInput
                .removeClass('passwordValid');


            /*
             * On cherche d'abord une erreur déjà présente.
             */

            let error =
                field
                    .closest('.futureField')
                    .find('.passwordError')
                    .first();


            /*
             * Si aucune erreur n'existe,
             * on la crée automatiquement.
             */

            if (!error.length) {

                error = $(
                    '<div class="passwordError"></div>'
                );


                field
                    .closest('.futureField')
                    .append(error);

            }


            error.html(
                '<i class="fa fa-circle-exclamation"></i> ' +
                message
            );


            error.show();

        }


        /* =========================================================
           NETTOYER LA VALIDATION
        ========================================================= */

        function clearPasswordValidation(
            container
        ) {

            container
                .find('.futureInput')
                .removeClass(
                    'passwordMismatch passwordValid'
                );


            container
                .find('.passwordError')
                .hide();

        }


        /* =========================================================
           MARQUER UN CHAMP COMME VALIDE
        ========================================================= */

        function markPasswordValid(
            field
        ) {

            const futureInput =
                field.closest('.futureInput');


            futureInput
                .removeClass('passwordMismatch')
                .addClass('passwordValid');


            const error =
                field
                    .closest('.futureField')
                    .find('.passwordError')
                    .first();


            if (error.length) {

                error.hide();

            }

        }


        /* =========================================================
           VALIDATION EN DIRECT DU MOT DE PASSE

           Dès que l'utilisateur écrit dans la confirmation,
           on vérifie automatiquement si les deux correspondent.
        ========================================================= */

        $(document).on(
            'input',
            '.futuristicModal [name="password"], .futuristicModal [name="password_confirmation"]',
            function () {

                const field =
                    $(this);


                const currentContent =
                    field.closest('.stepContent');


                const password =
                    currentContent.find(
                        '[name="password"]'
                    );


                const passwordConfirmation =
                    currentContent.find(
                        '[name="password_confirmation"]'
                    );


                if (
                    !password.length ||
                    !passwordConfirmation.length
                ) {

                    return;

                }


                const passwordValue =
                    password.val() || '';


                const confirmationValue =
                    passwordConfirmation.val() || '';


                /*
                 * On ne montre pas d'erreur tant que
                 * la confirmation n'a pas été commencée.
                 */

                if (!confirmationValue.length) {

                    clearPasswordValidation(
                        currentContent
                    );

                    return;

                }


                /*
                 * Les mots de passe correspondent.
                 */

                if (
                    passwordValue.length &&
                    passwordValue ===
                    confirmationValue
                ) {

                    markPasswordValid(
                        password
                    );

                    markPasswordValid(
                        passwordConfirmation
                    );

                    return;

                }


                /*
                 * Les mots de passe sont différents.
                 */

                showPasswordError(
                    passwordConfirmation,
                    'Les mots de passe ne correspondent pas.'
                );

            }
        );


        /* =========================================================
           UPDATE STEPPER
        ========================================================= */

        function updateStepper(
            modal,
            currentStep
        ) {

            /*
             * Le nombre d'étapes est toujours calculé
             * automatiquement à partir des .stepItem.
             */

            const totalSteps =
                modal.find('.stepItem').length;


            /* -----------------------------------------------------
               SÉCURITÉ
            ----------------------------------------------------- */

            if (currentStep < 1) {

                currentStep = 1;

            }


            if (currentStep > totalSteps) {

                currentStep = totalSteps;

            }


            /* -----------------------------------------------------
               RESET DES ÉTAPES
            ----------------------------------------------------- */

            modal.find('.stepItem')
                .removeClass('active');

            modal.find('.stepContent')
                .removeClass('active');


            /* -----------------------------------------------------
               ÉTAPE ACTIVE
            ----------------------------------------------------- */

            const activeItem =
                modal.find(
                    `.stepItem[data-step="${currentStep}"]`
                );


            const activeContent =
                modal.find(
                    `.stepContent[data-content="${currentStep}"]`
                );


            activeItem.addClass('active');

            activeContent.addClass('active');


            /* -----------------------------------------------------
               ANIMATION DU CONTENU
            ----------------------------------------------------- */

            gsap.fromTo(
                activeContent,
                {
                    opacity: 0,
                    y: 20
                },
                {
                    opacity: 1,
                    y: 0,
                    duration: 0.4,
                    ease: "power2.out"
                }
            );


            /* -----------------------------------------------------
               BOUTON RETOUR
            ----------------------------------------------------- */

            if (currentStep <= 1) {

                modal.find('.prevStep').hide();

            } else {

                modal.find('.prevStep').show();

            }


            /* -----------------------------------------------------
               BOUTONS CONTINUER / VALIDER
            ----------------------------------------------------- */

            if (currentStep >= totalSteps) {

                modal.find('.nextStep').hide();

                modal.find('.submitStep').show();

            } else {

                modal.find('.nextStep').show();

                modal.find('.submitStep').hide();

            }


            /* -----------------------------------------------------
               SAUVEGARDE DE L'ÉTAPE COURANTE
            ----------------------------------------------------- */

            modal.attr(
                'data-step',
                currentStep
            );


            /* -----------------------------------------------------
               MISE À JOUR DU RÉCAPITULATIF
            ----------------------------------------------------- */

            updateStepperReview(
                modal
            );

        }


        /* =========================================================
           STEPPER REVIEW

           MOTEUR GÉNÉRIQUE DE RÉCAPITULATIF
        ========================================================= */

        function updateStepperReview(
            modal
        ) {

            /*
             * On récupère le formulaire de CE modal.
             */

            const form =
                modal.find('form').first();


            if (!form.length) {

                return;

            }


            /*
             * Recherche tous les champs possédant :
             *
             * data-review="..."
             */

            form.find('[data-review]').each(
                function () {

                    const field =
                        $(this);


                    const reviewKey =
                        field.attr(
                            'data-review'
                        );


                    if (!reviewKey) {

                        return;

                    }


                    /*
                     * Recherche le bloc correspondant :
                     *
                     * data-review-value="..."
                     */

                    const reviewElement =
                        modal.find(
                            `[data-review-value="${reviewKey}"]`
                        );


                    if (!reviewElement.length) {

                        return;

                    }


                    /*
                     * Récupération de la valeur.
                     */

                    const value =
                        getStepperFieldValue(
                            field
                        );


                    /*
                     * Affichage.
                     */

                    reviewElement.text(
                        value !== null &&
                        value !== undefined &&
                        value !== ''
                            ? value
                            : '—'
                    );

                }
            );

        }


        /* =========================================================
           GET STEPPER FIELD VALUE

           Gestion automatique de :

           - text
           - email
           - number
           - date
           - password
           - textarea
           - select
           - checkbox
           - radio
           - file
        ========================================================= */

        function getStepperFieldValue(
            field
        ) {

            const tag =
                field
                    .prop('tagName')
                    .toLowerCase();


            const type =
                (
                    field.attr('type') ||
                    ''
                ).toLowerCase();


            /* =====================================================
               SELECT
            ===================================================== */

            if (tag === 'select') {

                const selected =
                    field.find(
                        'option:selected'
                    );


                if (!selected.length) {

                    return '';

                }


                /*
                 * On affiche le texte de l'option
                 * sélectionnée et non son ID.
                 */

                return selected
                    .text()
                    .trim();

            }


            /* =====================================================
               FILE
            ===================================================== */

            if (type === 'file') {

                const files =
                    field[0].files;


                if (
                    !files ||
                    !files.length
                ) {

                    return '';

                }


                /*
                 * Affichage du nom des fichiers.
                 */

                return Array
                    .from(files)
                    .map(
                        function (file) {

                            return file.name;

                        }
                    )
                    .join(', ');

            }


            /* =====================================================
               CHECKBOX
            ===================================================== */

            if (type === 'checkbox') {

                if (!field.is(':checked')) {

                    return '';

                }


                /*
                 * Permet de personnaliser le texte affiché.
                 */

                return field.attr(
                    'data-review-label'
                )
                || field.val()
                || 'Oui';

            }


            /* =====================================================
               RADIO
            ===================================================== */

            if (type === 'radio') {

                const name =
                    field.attr('name');


                if (!name) {

                    return field.is(':checked')
                        ? field.val()
                        : '';

                }


                return getStepperRadioValue(
                    field,
                    name
                );

            }


            /* =====================================================
               TEXTAREA
            ===================================================== */

            if (tag === 'textarea') {

                return field
                    .val()
                    .trim();

            }


            /* =====================================================
               INPUT CLASSIQUE
            ===================================================== */

            const value =
                field.val();


            return value !== undefined
                ? String(value).trim()
                : '';

        }


        /* =========================================================
           RADIO VALUE
        ========================================================= */

        function getStepperRadioValue(
            field,
            name
        ) {

            const form =
                field.closest('form');


            const checked =
                form.find(
                    `input[type="radio"][name="${name}"]:checked`
                );


            if (!checked.length) {

                return '';

            }


            /*
             * Possibilité d'utiliser un texte personnalisé.
             */

            return checked.attr(
                'data-review-label'
            )
            || checked.val()
            || '';

        }


        /* =========================================================
           LIVE REVIEW UPDATE

           Dès que l'utilisateur modifie un champ,
           le récapitulatif est actualisé.
        ========================================================= */

        $(document).on(
            'input change',
            '.futuristicModal [data-review]',
            function () {

                const modal =
                    $(this).closest(
                        '.futuristicModal'
                    );


                updateStepperReview(
                    modal
                );

            }
        );


        /* =========================================================
           INITIALISATION DES STEPPERS
        ========================================================= */

        $('.futuristicModal[data-stepper="true"]')
            .each(
                function () {

                    const modal =
                        $(this);


                    /* -------------------------------------------------
                       CALCUL AUTOMATIQUE DU NOMBRE D'ÉTAPES
                    ------------------------------------------------- */

                    const totalSteps =
                        modal
                            .find('.stepItem')
                            .length;


                    /* -------------------------------------------------
                       ENREGISTREMENT DU NOMBRE D'ÉTAPES
                    ------------------------------------------------- */

                    modal.attr(
                        'data-max-step',
                        totalSteps
                    );


                    /* -------------------------------------------------
                       INITIALISATION À L'ÉTAPE 1
                    ------------------------------------------------- */

                    modal.attr(
                        'data-step',
                        1
                    );


                    updateStepper(
                        modal,
                        1
                    );

                }
            );


    });
</script> --}}
{{-- <script>
    $(document).ready(function () {


        /* =========================================================
           MODAL OPEN ANIMATION
        ========================================================= */

        $(document).on('show.bs.modal', '.futuristicModal', function () {

            const modal = $(this);

            gsap.set(modal.find(".modal-content"), {
                scale: 0.92,
                opacity: 0
            });

            gsap.set(modal.find(".futureField"), {
                opacity: 0,
                y: 20
            });

            gsap.set(modal.find(".headerIcon, .modal-icon"), {
                scale: 0,
                rotation: -90
            });

        });


        /* =========================================================
           MODAL SHOWN
        ========================================================= */

        $(document).on('shown.bs.modal', '.futuristicModal', function () {

            const modal = $(this);

            /* -----------------------------------------------------
               RESET DU STEPPER À L'OUVERTURE

               Uniquement pour les modals possédant un stepper.
            ----------------------------------------------------- */

            if (modal.attr('data-stepper') === 'true') {

                modal.attr('data-step', 1);

                updateStepper(modal, 1);

            }


            /* -----------------------------------------------------
               ANIMATION DU MODAL
            ----------------------------------------------------- */

            const tl = gsap.timeline();

            tl.to(modal.find(".modal-content"), {
                duration: 0.4,
                scale: 1,
                opacity: 1,
                ease: "power3.out"
            })

            .to(modal.find(".headerIcon, .modal-icon"), {
                duration: 0.4,
                scale: 1,
                rotation: 0,
                ease: "back.out(1.7)"
            }, "-=0.2")

            .to(modal.find(".futureField"), {
                duration: 0.4,
                opacity: 1,
                y: 0,
                stagger: 0.06,
                ease: "power2.out"
            }, "-=0.2");

        });


        /* =========================================================
           MODAL CLOSE

           Animation de fermeture.
        ========================================================= */

        $(document).on('hide.bs.modal', '.futuristicModal', function () {

            const modal = $(this);

            gsap.to(modal.find(".modal-content"), {
                duration: 0.25,
                scale: 0.95,
                opacity: 0,
                ease: "power2.in"
            });

        });


        /* =========================================================
           MODAL HIDDEN

           RESET COMPLET DU MODAL

           Valable pour TOUS les .futuristicModal :

           - avec stepper
           - sans stepper
        ========================================================= */

        $(document).on('hidden.bs.modal', '.futuristicModal', function () {

            const modal = $(this);


            /* =====================================================
               RESET DU FORMULAIRE

               Valable pour tous les modals possédant
               un formulaire.
            ===================================================== */

            const form =
                modal.find('form').first();


            if (form.length) {

                form[0].reset();

            }


            /* =====================================================
               RESET DES ÉTATS VISUELS DES MOTS DE PASSE
            ===================================================== */

            modal
                .find('.futureInput')
                .removeClass(
                    'passwordMismatch passwordValid'
                );


            modal
                .find('.passwordError')
                .hide();


            /* =====================================================
               RESET DES CHAMPS PASSWORD

               Si un mot de passe était affiché,
               on le remet en mode masqué.
            ===================================================== */

            modal
                .find('.passwordToggle')
                .each(function () {

                    const button =
                        $(this);


                    const input =
                        button
                            .closest('.futureInput')
                            .find('input')
                            .first();


                    if (input.length) {

                        input.attr(
                            'type',
                            'password'
                        );

                    }


                    const icon =
                        button.find('i');


                    icon
                        .removeClass('fa-eye-slash')
                        .addClass('fa-eye');


                    button.attr(
                        'aria-label',
                        'Afficher le mot de passe'
                    );

                });


            /* =====================================================
               RESET DU STEPPER

               UNIQUEMENT pour les modals qui possèdent
               un stepper.
            ===================================================== */

            if (
                modal.attr('data-stepper') === 'true'
            ) {

                modal.attr(
                    'data-step',
                    1
                );


                updateStepper(
                    modal,
                    1
                );

            }

        });


        /* =========================================================
           AFFICHER / MASQUER LES MOTS DE PASSE

           Fonctionne pour tous les modals.

           Le champ ciblé est recherché dans le même
           .futureInput que le bouton.
        ========================================================= */

        $(document).on('click', '.passwordToggle', function () {

            const button = $(this);


            const input =
                button
                    .closest('.futureInput')
                    .find('input')
                    .first();


            if (!input.length) {

                return;

            }


            /* -----------------------------------------------------
               CHANGEMENT DU TYPE
            ----------------------------------------------------- */

            const isPassword =
                input.attr('type') === 'password';


            input.attr(
                'type',
                isPassword
                    ? 'text'
                    : 'password'
            );


            /* -----------------------------------------------------
               CHANGEMENT DE L'ICÔNE
            ----------------------------------------------------- */

            const icon =
                button.find('i');


            if (isPassword) {

                icon
                    .removeClass('fa-eye')
                    .addClass('fa-eye-slash');


                button.attr(
                    'aria-label',
                    'Masquer le mot de passe'
                );

            } else {

                icon
                    .removeClass('fa-eye-slash')
                    .addClass('fa-eye');


                button.attr(
                    'aria-label',
                    'Afficher le mot de passe'
                );

            }

        });


        /* =========================================================
           NEXT STEP
        ========================================================= */

        $(document).on('click', '.nextStep', function () {

            const modal =
                $(this).closest('.futuristicModal');


            let currentStep =
                parseInt(
                    modal.attr('data-step')
                ) || 1;


            const totalSteps =
                modal.find('.stepItem').length;


            /* -----------------------------------------------------
               VALIDATION DE L'ÉTAPE COURANTE

               Si la validation échoue, on reste sur l'étape.
            ----------------------------------------------------- */

            if (!validateCurrentStep(
                modal,
                currentStep
            )) {

                return;

            }


            /* -----------------------------------------------------
               PASSAGE À L'ÉTAPE SUIVANTE
            ----------------------------------------------------- */

            if (currentStep < totalSteps) {

                currentStep++;


                updateStepper(
                    modal,
                    currentStep
                );

            }

        });


        /* =========================================================
           PREVIOUS STEP
        ========================================================= */

        $(document).on('click', '.prevStep', function () {

            const modal =
                $(this).closest('.futuristicModal');


            let currentStep =
                parseInt(
                    modal.attr('data-step')
                ) || 1;


            if (currentStep > 1) {

                currentStep--;


                updateStepper(
                    modal,
                    currentStep
                );

            }

        });


        /* =========================================================
           VALIDATION DE L'ÉTAPE COURANTE

           Fonction générique.

           Pour l'instant, elle gère notamment :

           - mot de passe
           - confirmation du mot de passe
        ========================================================= */

        function validateCurrentStep(
            modal,
            currentStep
        ) {


            /* -----------------------------------------------------
               RÉCUPÉRATION DU CONTENU DE L'ÉTAPE
            ----------------------------------------------------- */

            const currentContent =
                modal.find(
                    `.stepContent[data-content="${currentStep}"]`
                );


            if (!currentContent.length) {

                return true;

            }


            /* =====================================================
               VALIDATION MOT DE PASSE

               On détecte l'étape grâce aux champs name.

               Aucun ID n'est utilisé.
            ===================================================== */

            const password =
                currentContent.find(
                    '[name="password"]'
                );


            const passwordConfirmation =
                currentContent.find(
                    '[name="password_confirmation"]'
                );


            /*
             * Si cette étape ne contient pas ces champs,
             * aucune validation spécifique n'est nécessaire.
             */

            if (
                !password.length ||
                !passwordConfirmation.length
            ) {

                return true;

            }


            /* -----------------------------------------------------
               RÉCUPÉRATION DES VALEURS
            ----------------------------------------------------- */

            const passwordValue =
                password.val() || '';


            const confirmationValue =
                passwordConfirmation.val() || '';


            /* -----------------------------------------------------
               NETTOYAGE DES ÉTATS PRÉCÉDENTS
            ----------------------------------------------------- */

            clearPasswordValidation(
                currentContent
            );


            /* =====================================================
               MOT DE PASSE VIDE
            ===================================================== */

            if (!passwordValue.trim()) {

                showPasswordError(
                    password,
                    'Veuillez saisir un mot de passe.'
                );


                password.trigger('focus');


                return false;

            }


            /* =====================================================
               CONFIRMATION VIDE
            ===================================================== */

            if (!confirmationValue.trim()) {

                showPasswordError(
                    passwordConfirmation,
                    'Veuillez confirmer votre mot de passe.'
                );


                passwordConfirmation.trigger('focus');


                return false;

            }


            /* =====================================================
               COMPARAISON
            ===================================================== */

            if (
                passwordValue !==
                confirmationValue
            ) {

                showPasswordError(
                    passwordConfirmation,
                    'Les mots de passe ne correspondent pas.'
                );


                passwordConfirmation.trigger('focus');


                return false;

            }


            /* =====================================================
               MOTS DE PASSE VALIDES
            ===================================================== */

            markPasswordValid(
                password
            );


            markPasswordValid(
                passwordConfirmation
            );


            return true;

        }


        /* =========================================================
           AFFICHER UNE ERREUR DE MOT DE PASSE
        ========================================================= */

        function showPasswordError(
            field,
            message
        ) {

            const futureInput =
                field.closest('.futureInput');


            futureInput.addClass(
                'passwordMismatch'
            );


            futureInput
                .removeClass('passwordValid');


            /*
             * On cherche d'abord une erreur déjà présente.
             */

            let error =
                field
                    .closest('.futureField')
                    .find('.passwordError')
                    .first();


            /*
             * Si aucune erreur n'existe,
             * on la crée automatiquement.
             */

            if (!error.length) {

                error = $(
                    '<div class="passwordError"></div>'
                );


                field
                    .closest('.futureField')
                    .append(error);

            }


            error.html(
                '<i class="fa fa-circle-exclamation"></i> ' +
                message
            );


            error.show();

        }


        /* =========================================================
           NETTOYER LA VALIDATION
        ========================================================= */

        function clearPasswordValidation(
            container
        ) {

            container
                .find('.futureInput')
                .removeClass(
                    'passwordMismatch passwordValid'
                );


            container
                .find('.passwordError')
                .hide();

        }


        /* =========================================================
           MARQUER UN CHAMP COMME VALIDE
        ========================================================= */

        function markPasswordValid(
            field
        ) {

            const futureInput =
                field.closest('.futureInput');


            futureInput
                .removeClass('passwordMismatch')
                .addClass('passwordValid');


            const error =
                field
                    .closest('.futureField')
                    .find('.passwordError')
                    .first();


            if (error.length) {

                error.hide();

            }

        }


        /* =========================================================
           VALIDATION EN DIRECT DU MOT DE PASSE

           Dès que l'utilisateur écrit dans le mot de passe
           ou sa confirmation, on vérifie automatiquement
           si les deux correspondent.
        ========================================================= */

        $(document).on(
            'input',
            '.futuristicModal [name="password"], .futuristicModal [name="password_confirmation"]',
            function () {

                const field =
                    $(this);


                const currentContent =
                    field.closest('.stepContent');


                const password =
                    currentContent.find(
                        '[name="password"]'
                    );


                const passwordConfirmation =
                    currentContent.find(
                        '[name="password_confirmation"]'
                    );


                if (
                    !password.length ||
                    !passwordConfirmation.length
                ) {

                    return;

                }


                const passwordValue =
                    password.val() || '';


                const confirmationValue =
                    passwordConfirmation.val() || '';


                /*
                 * On ne montre pas d'erreur tant que
                 * la confirmation n'a pas été commencée.
                 */

                if (!confirmationValue.length) {

                    clearPasswordValidation(
                        currentContent
                    );

                    return;

                }


                /*
                 * Les mots de passe correspondent.
                 */

                if (
                    passwordValue.length &&
                    passwordValue ===
                    confirmationValue
                ) {

                    markPasswordValid(
                        password
                    );


                    markPasswordValid(
                        passwordConfirmation
                    );


                    return;

                }


                /*
                 * Les mots de passe sont différents.
                 */

                showPasswordError(
                    passwordConfirmation,
                    'Les mots de passe ne correspondent pas.'
                );

            }
        );


        /* =========================================================
           UPDATE STEPPER
        ========================================================= */

        function updateStepper(
            modal,
            currentStep
        ) {

            /*
             * Le nombre d'étapes est toujours calculé
             * automatiquement à partir des .stepItem.
             */

            const totalSteps =
                modal.find('.stepItem').length;


            /* -----------------------------------------------------
               SÉCURITÉ
            ----------------------------------------------------- */

            if (currentStep < 1) {

                currentStep = 1;

            }


            if (currentStep > totalSteps) {

                currentStep = totalSteps;

            }


            /* -----------------------------------------------------
               RESET DES ÉTAPES
            ----------------------------------------------------- */

            modal.find('.stepItem')
                .removeClass('active');


            modal.find('.stepContent')
                .removeClass('active');


            /* -----------------------------------------------------
               ÉTAPE ACTIVE
            ----------------------------------------------------- */

            const activeItem =
                modal.find(
                    `.stepItem[data-step="${currentStep}"]`
                );


            const activeContent =
                modal.find(
                    `.stepContent[data-content="${currentStep}"]`
                );


            activeItem.addClass('active');


            activeContent.addClass('active');


            /* -----------------------------------------------------
               ANIMATION DU CONTENU
            ----------------------------------------------------- */

            gsap.fromTo(
                activeContent,
                {
                    opacity: 0,
                    y: 20
                },
                {
                    opacity: 1,
                    y: 0,
                    duration: 0.4,
                    ease: "power2.out"
                }
            );


            /* -----------------------------------------------------
               BOUTON RETOUR
            ----------------------------------------------------- */

            if (currentStep <= 1) {

                modal.find('.prevStep').hide();

            } else {

                modal.find('.prevStep').show();

            }


            /* -----------------------------------------------------
               BOUTONS CONTINUER / VALIDER
            ----------------------------------------------------- */

            if (currentStep >= totalSteps) {

                modal.find('.nextStep').hide();


                modal.find('.submitStep').show();

            } else {

                modal.find('.nextStep').show();


                modal.find('.submitStep').hide();

            }


            /* -----------------------------------------------------
               SAUVEGARDE DE L'ÉTAPE COURANTE
            ----------------------------------------------------- */

            modal.attr(
                'data-step',
                currentStep
            );


            /* -----------------------------------------------------
               MISE À JOUR DU RÉCAPITULATIF
            ----------------------------------------------------- */

            updateStepperReview(
                modal
            );

        }


        /* =========================================================
           STEPPER REVIEW

           MOTEUR GÉNÉRIQUE DE RÉCAPITULATIF
        ========================================================= */

        function updateStepperReview(
            modal
        ) {

            /*
             * On récupère le formulaire de CE modal.
             */

            const form =
                modal.find('form').first();


            if (!form.length) {

                return;

            }


            /*
             * Recherche tous les champs possédant :
             *
             * data-review="..."
             */

            form.find('[data-review]').each(
                function () {

                    const field =
                        $(this);


                    const reviewKey =
                        field.attr(
                            'data-review'
                        );


                    if (!reviewKey) {

                        return;

                    }


                    /*
                     * Recherche le bloc correspondant :
                     *
                     * data-review-value="..."
                     */

                    const reviewElement =
                        modal.find(
                            `[data-review-value="${reviewKey}"]`
                        );


                    if (!reviewElement.length) {

                        return;

                    }


                    /*
                     * Récupération de la valeur.
                     */

                    const value =
                        getStepperFieldValue(
                            field
                        );


                    /*
                     * Affichage.
                     */

                    reviewElement.text(
                        value !== null &&
                        value !== undefined &&
                        value !== ''
                            ? value
                            : '—'
                    );

                }
            );

        }


        /* =========================================================
           GET STEPPER FIELD VALUE

           Gestion automatique de :

           - text
           - email
           - number
           - date
           - password
           - textarea
           - select
           - checkbox
           - radio
           - file
        ========================================================= */

        function getStepperFieldValue(
            field
        ) {

            const tag =
                field
                    .prop('tagName')
                    .toLowerCase();


            const type =
                (
                    field.attr('type') ||
                    ''
                ).toLowerCase();


            /* =====================================================
               SELECT
            ===================================================== */

            if (tag === 'select') {

                const selected =
                    field.find(
                        'option:selected'
                    );


                if (!selected.length) {

                    return '';

                }


                /*
                 * On affiche le texte de l'option
                 * sélectionnée et non son ID.
                 */

                return selected
                    .text()
                    .trim();

            }


            /* =====================================================
               FILE
            ===================================================== */

            if (type === 'file') {

                const files =
                    field[0].files;


                if (
                    !files ||
                    !files.length
                ) {

                    return '';

                }


                /*
                 * Affichage du nom des fichiers.
                 */

                return Array
                    .from(files)
                    .map(
                        function (file) {

                            return file.name;

                        }
                    )
                    .join(', ');

            }


            /* =====================================================
               CHECKBOX
            ===================================================== */

            if (type === 'checkbox') {

                if (!field.is(':checked')) {

                    return '';

                }


                /*
                 * Permet de personnaliser le texte affiché.
                 */

                return field.attr(
                    'data-review-label'
                )
                || field.val()
                || 'Oui';

            }


            /* =====================================================
               RADIO
            ===================================================== */

            if (type === 'radio') {

                const name =
                    field.attr('name');


                if (!name) {

                    return field.is(':checked')
                        ? field.val()
                        : '';

                }


                return getStepperRadioValue(
                    field,
                    name
                );

            }


            /* =====================================================
               TEXTAREA
            ===================================================== */

            if (tag === 'textarea') {

                return field
                    .val()
                    .trim();

            }


            /* =====================================================
               INPUT CLASSIQUE
            ===================================================== */

            const value =
                field.val();


            return value !== undefined
                ? String(value).trim()
                : '';

        }


        /* =========================================================
           RADIO VALUE
        ========================================================= */

        function getStepperRadioValue(
            field,
            name
        ) {

            const form =
                field.closest('form');


            const checked =
                form.find(
                    `input[type="radio"][name="${name}"]:checked`
                );


            if (!checked.length) {

                return '';

            }


            /*
             * Possibilité d'utiliser un texte personnalisé.
             */

            return checked.attr(
                'data-review-label'
            )
            || checked.val()
            || '';

        }


        /* =========================================================
           LIVE REVIEW UPDATE

           Dès que l'utilisateur modifie un champ,
           le récapitulatif est actualisé.
        ========================================================= */

        $(document).on(
            'input change',
            '.futuristicModal [data-review]',
            function () {

                const modal =
                    $(this).closest(
                        '.futuristicModal'
                    );


                updateStepperReview(
                    modal
                );

            }
        );


        /* =========================================================
           INITIALISATION DES STEPPERS
        ========================================================= */

        $('.futuristicModal[data-stepper="true"]')
            .each(
                function () {

                    const modal =
                        $(this);


                    /* -------------------------------------------------
                       CALCUL AUTOMATIQUE DU NOMBRE D'ÉTAPES
                    ------------------------------------------------- */

                    const totalSteps =
                        modal
                            .find('.stepItem')
                            .length;


                    /* -------------------------------------------------
                       ENREGISTREMENT DU NOMBRE D'ÉTAPES
                    ------------------------------------------------- */

                    modal.attr(
                        'data-max-step',
                        totalSteps
                    );


                    /* -------------------------------------------------
                       INITIALISATION À L'ÉTAPE 1
                    ------------------------------------------------- */

                    modal.attr(
                        'data-step',
                        1
                    );


                    updateStepper(
                        modal,
                        1
                    );

                }
            );


    });
</script> --}}
<script>
    $(document).ready(function () {


        /* =========================================================
           RESET COMPLET D'UN MODAL

           Fonctionne pour TOUS les .futuristicModal :

           - modal avec stepper
           - modal sans stepper
           - modal de création
           - modal de modification
           - modal de consultation

           IMPORTANT :
           Aucun changement des variables Blade / value.
           Le reset utilise simplement le comportement natif
           du formulaire.
        ========================================================= */

        function resetModal(modal) {

            /* -----------------------------------------------------
               RÉCUPÉRATION DU FORMULAIRE
            ----------------------------------------------------- */

            const form =
                modal.find('form').first();


            /* -----------------------------------------------------
               RESET DU FORMULAIRE

               reset() remet les champs à leur valeur initiale
               HTML.

               Exemple :
               value="ancienne valeur"
               => revient à "ancienne valeur"

               Pour un formulaire de création vide :
               => revient à vide.
            ----------------------------------------------------- */

            if (form.length) {

                form[0].reset();

            }


            /* -----------------------------------------------------
               RESET DES VALIDATIONS PASSWORD
            ----------------------------------------------------- */

            modal
                .find('.futureInput')
                .removeClass(
                    'passwordMismatch passwordValid'
                );


            modal
                .find('.passwordError')
                .remove();


            /* -----------------------------------------------------
               RESET DES PASSWORD TOGGLE
            ----------------------------------------------------- */

            modal
                .find('.passwordToggle')
                .each(function () {

                    const button =
                        $(this);


                    const input =
                        button
                            .closest('.futureInput')
                            .find('input')
                            .first();


                    if (input.length) {

                        input.attr(
                            'type',
                            'password'
                        );

                    }


                    const icon =
                        button.find('i');


                    icon
                        .removeClass('fa-eye-slash')
                        .addClass('fa-eye');


                    button.attr(
                        'aria-label',
                        'Afficher le mot de passe'
                    );

                });


            /* -----------------------------------------------------
               RESET DU STEPPER
            ----------------------------------------------------- */

            if (
                modal.attr('data-stepper') === 'true'
            ) {

                const totalSteps =
                    modal.find('.stepItem').length;


                modal.attr(
                    'data-max-step',
                    totalSteps
                );


                modal.attr(
                    'data-step',
                    1
                );


                /* -------------------------------------------------
                   RESET VISUEL DES ÉTAPES
                ------------------------------------------------- */

                modal
                    .find('.stepItem')
                    .removeClass('active');


                modal
                    .find('.stepContent')
                    .removeClass('active');


                /* -------------------------------------------------
                   PREMIÈRE ÉTAPE
                ------------------------------------------------- */

                const firstStep =
                    modal.find(
                        '.stepItem[data-step="1"]'
                    );


                const firstContent =
                    modal.find(
                        '.stepContent[data-content="1"]'
                    );


                firstStep.addClass('active');


                firstContent
                    .addClass('active')
                    .css({
                        opacity: 1,
                        transform: 'none'
                    });


                /* -------------------------------------------------
                   RESET DES BOUTONS DU STEPPER
                ------------------------------------------------- */

                modal
                    .find('.prevStep')
                    .hide();


                if (totalSteps > 1) {

                    modal
                        .find('.nextStep')
                        .show();

                } else {

                    modal
                        .find('.nextStep')
                        .hide();

                }


                modal
                    .find('.submitStep')
                    .hide();

            }


            /* -----------------------------------------------------
               RESET DU REVIEW
            ----------------------------------------------------- */

            modal
                .find('[data-review-value]')
                .each(function () {

                    $(this).text('—');

                });


            /*
             * On recalcule le review après le reset.
             *
             * Cela permet notamment aux modals de modification
             * de retrouver leurs valeurs initiales.
             */

            if (form.length) {

                updateStepperReview(modal);

            }


            /* -----------------------------------------------------
               RESET DES ANIMATIONS GSAP
            ----------------------------------------------------- */

            gsap.killTweensOf(
                modal.find(
                    '.modal-content, .futureField, .headerIcon, .modal-icon, .stepContent'
                )
            );


            gsap.set(
                modal.find('.modal-content'),
                {
                    scale: 1,
                    opacity: 1
                }
            );


            gsap.set(
                modal.find('.futureField'),
                {
                    opacity: 1,
                    y: 0
                }
            );


            gsap.set(
                modal.find('.headerIcon, .modal-icon'),
                {
                    scale: 1,
                    rotation: 0
                }
            );

        }


        /* =========================================================
           MODAL OPEN ANIMATION
        ========================================================= */

        $(document).on(
            'show.bs.modal',
            '.futuristicModal',
            function () {

                const modal = $(this);


                gsap.set(
                    modal.find('.modal-content'),
                    {
                        scale: 0.92,
                        opacity: 0
                    }
                );


                gsap.set(
                    modal.find('.futureField'),
                    {
                        opacity: 0,
                        y: 20
                    }
                );


                gsap.set(
                    modal.find(
                        '.headerIcon, .modal-icon'
                    ),
                    {
                        scale: 0,
                        rotation: -90
                    }
                );

            }
        );


        /* =========================================================
           MODAL SHOWN
        ========================================================= */

        $(document).on(
            'shown.bs.modal',
            '.futuristicModal',
            function () {

                const modal = $(this);


                /* -------------------------------------------------
                   RESET DU STEPPER À L'OUVERTURE

                   Uniquement pour les modals avec stepper.
                ------------------------------------------------- */

                if (
                    modal.attr('data-stepper') === 'true'
                ) {

                    modal.attr(
                        'data-step',
                        1
                    );


                    updateStepper(
                        modal,
                        1
                    );

                }


                /* -------------------------------------------------
                   ANIMATION DU MODAL
                ------------------------------------------------- */

                const tl =
                    gsap.timeline();


                tl.to(
                    modal.find('.modal-content'),
                    {
                        duration: 0.4,
                        scale: 1,
                        opacity: 1,
                        ease: 'power3.out'
                    }
                )


                .to(
                    modal.find(
                        '.headerIcon, .modal-icon'
                    ),
                    {
                        duration: 0.4,
                        scale: 1,
                        rotation: 0,
                        ease: 'back.out(1.7)'
                    },
                    '-=0.2'
                )


                .to(
                    modal.find('.futureField'),
                    {
                        duration: 0.4,
                        opacity: 1,
                        y: 0,
                        stagger: 0.06,
                        ease: 'power2.out'
                    },
                    '-=0.2'
                );

            }
        );


        /* =========================================================
           FERMETURE DES MODALS

           On intercepte TOUS les boutons de fermeture :

           - data-dismiss="modal"       Bootstrap 4
           - data-bs-dismiss="modal"    Bootstrap 5
           - .futuristicClose

           Cela évite de dépendre uniquement du HTML du bouton.
        ========================================================= */

        $(document).on(
            'click',
            '.futuristicModal [data-dismiss="modal"], ' +
            '.futuristicModal [data-bs-dismiss="modal"], ' +
            '.futuristicModal .futuristicClose',
            function (event) {

                event.preventDefault();


                const modal =
                    $(this).closest(
                        '.futuristicModal'
                    );


                if (!modal.length) {

                    return;

                }


                /* -------------------------------------------------
                   RESET IMMÉDIAT DU FORMULAIRE

                   On le fait ici également pour garantir que
                   le reset se produit même si l'événement
                   Bootstrap hidden n'est pas déclenché.
                ------------------------------------------------- */

                resetModal(modal);


                /* -------------------------------------------------
                   BOOTSTRAP 4
                ------------------------------------------------- */

                if (
                    typeof modal.modal === 'function'
                ) {

                    modal.modal('hide');

                    return;

                }


                /* -------------------------------------------------
                   BOOTSTRAP 5
                ------------------------------------------------- */

                if (
                    typeof bootstrap !== 'undefined' &&
                    bootstrap.Modal
                ) {

                    const instance =
                        bootstrap.Modal.getOrCreateInstance(
                            modal[0]
                        );


                    instance.hide();

                    return;

                }

            }
        );


        /* =========================================================
           MODAL CLOSE ANIMATION
        ========================================================= */

        $(document).on(
            'hide.bs.modal',
            '.futuristicModal',
            function () {

                const modal = $(this);


                gsap.to(
                    modal.find('.modal-content'),
                    {
                        duration: 0.25,
                        scale: 0.95,
                        opacity: 0,
                        ease: 'power2.in'
                    }
                );

            }
        );


        /* =========================================================
           MODAL HIDDEN

           SÉCURITÉ SUPPLÉMENTAIRE

           Même si le bouton a déjà effectué le reset,
           on le refait ici.

           Cela couvre également :

           - fermeture avec ESC
           - fermeture via backdrop
           - fermeture programmée en JS
           - fermeture via Bootstrap
        ========================================================= */

        $(document).on(
            'hidden.bs.modal',
            '.futuristicModal',
            function () {

                const modal = $(this);


                resetModal(modal);

            }
        );


        /* =========================================================
           AFFICHER / MASQUER LES MOTS DE PASSE
        ========================================================= */

        $(document).on(
            'click',
            '.passwordToggle',
            function () {

                const button = $(this);


                const input =
                    button
                        .closest('.futureInput')
                        .find('input')
                        .first();


                if (!input.length) {

                    return;

                }


                const isPassword =
                    input.attr('type') === 'password';


                input.attr(
                    'type',
                    isPassword
                        ? 'text'
                        : 'password'
                );


                const icon =
                    button.find('i');


                if (isPassword) {

                    icon
                        .removeClass('fa-eye')
                        .addClass('fa-eye-slash');


                    button.attr(
                        'aria-label',
                        'Masquer le mot de passe'
                    );

                } else {

                    icon
                        .removeClass('fa-eye-slash')
                        .addClass('fa-eye');


                    button.attr(
                        'aria-label',
                        'Afficher le mot de passe'
                    );

                }

            }
        );


        /* =========================================================
           NEXT STEP
        ========================================================= */

        $(document).on(
            'click',
            '.nextStep',
            function () {

                const modal =
                    $(this).closest(
                        '.futuristicModal'
                    );


                let currentStep =
                    parseInt(
                        modal.attr('data-step')
                    ) || 1;


                const totalSteps =
                    modal.find('.stepItem').length;


                /* -------------------------------------------------
                   VALIDATION DE L'ÉTAPE
                ------------------------------------------------- */

                if (
                    !validateCurrentStep(
                        modal,
                        currentStep
                    )
                ) {

                    return;

                }


                /* -------------------------------------------------
                   ÉTAPE SUIVANTE
                ------------------------------------------------- */

                if (
                    currentStep < totalSteps
                ) {

                    currentStep++;


                    updateStepper(
                        modal,
                        currentStep
                    );

                }

            }
        );


        /* =========================================================
           PREVIOUS STEP
        ========================================================= */

        $(document).on(
            'click',
            '.prevStep',
            function () {

                const modal =
                    $(this).closest(
                        '.futuristicModal'
                    );


                let currentStep =
                    parseInt(
                        modal.attr('data-step')
                    ) || 1;


                if (currentStep > 1) {

                    currentStep--;


                    updateStepper(
                        modal,
                        currentStep
                    );

                }

            }
        );


        /* =========================================================
           VALIDATION DE L'ÉTAPE COURANTE
        ========================================================= */

        function validateCurrentStep(
            modal,
            currentStep
        ) {

            const currentContent =
                modal.find(
                    `.stepContent[data-content="${currentStep}"]`
                );


            if (!currentContent.length) {

                return true;

            }


            /* -----------------------------------------------------
               MOT DE PASSE
            ----------------------------------------------------- */

            const password =
                currentContent.find(
                    '[name="password"]'
                );


            const passwordConfirmation =
                currentContent.find(
                    '[name="password_confirmation"]'
                );


            /*
             * Si l'étape ne contient pas de mot de passe,
             * aucune validation spécifique.
             */

            if (
                !password.length ||
                !passwordConfirmation.length
            ) {

                return true;

            }


            const passwordValue =
                password.val() || '';


            const confirmationValue =
                passwordConfirmation.val() || '';


            clearPasswordValidation(
                currentContent
            );


            /* -----------------------------------------------------
               MOT DE PASSE VIDE
            ----------------------------------------------------- */

            if (!passwordValue.trim()) {

                showPasswordError(
                    password,
                    'Veuillez saisir un mot de passe.'
                );


                password.trigger('focus');


                return false;

            }


            /* -----------------------------------------------------
               CONFIRMATION VIDE
            ----------------------------------------------------- */

            if (!confirmationValue.trim()) {

                showPasswordError(
                    passwordConfirmation,
                    'Veuillez confirmer votre mot de passe.'
                );


                passwordConfirmation.trigger(
                    'focus'
                );


                return false;

            }


            /* -----------------------------------------------------
               MOTS DE PASSE DIFFÉRENTS
            ----------------------------------------------------- */

            if (
                passwordValue !==
                confirmationValue
            ) {

                showPasswordError(
                    passwordConfirmation,
                    'Les mots de passe ne correspondent pas.'
                );


                passwordConfirmation.trigger(
                    'focus'
                );


                return false;

            }


            /* -----------------------------------------------------
               MOTS DE PASSE VALIDES
            ----------------------------------------------------- */

            markPasswordValid(
                password
            );


            markPasswordValid(
                passwordConfirmation
            );


            return true;

        }


        /* =========================================================
           AFFICHER UNE ERREUR PASSWORD
        ========================================================= */

        function showPasswordError(
            field,
            message
        ) {

            const futureInput =
                field.closest('.futureInput');


            futureInput
                .addClass('passwordMismatch')
                .removeClass('passwordValid');


            let error =
                field
                    .closest('.futureField')
                    .find('.passwordError')
                    .first();


            if (!error.length) {

                error = $(
                    '<div class="passwordError"></div>'
                );


                field
                    .closest('.futureField')
                    .append(error);

            }


            error.html(
                '<i class="fa fa-circle-exclamation"></i> ' +
                message
            );


            error.show();

        }


        /* =========================================================
           NETTOYER LA VALIDATION PASSWORD
        ========================================================= */

        function clearPasswordValidation(
            container
        ) {

            container
                .find('.futureInput')
                .removeClass(
                    'passwordMismatch passwordValid'
                );


            container
                .find('.passwordError')
                .hide();

        }


        /* =========================================================
           MARQUER PASSWORD COMME VALIDE
        ========================================================= */

        function markPasswordValid(
            field
        ) {

            const futureInput =
                field.closest('.futureInput');


            futureInput
                .removeClass('passwordMismatch')
                .addClass('passwordValid');


            const error =
                field
                    .closest('.futureField')
                    .find('.passwordError')
                    .first();


            if (error.length) {

                error.hide();

            }

        }


        /* =========================================================
           VALIDATION PASSWORD EN DIRECT
        ========================================================= */

        $(document).on(
            'input',
            '.futuristicModal [name="password"], ' +
            '.futuristicModal [name="password_confirmation"]',
            function () {

                const field =
                    $(this);


                const currentContent =
                    field.closest('.stepContent');


                const password =
                    currentContent.find(
                        '[name="password"]'
                    );


                const passwordConfirmation =
                    currentContent.find(
                        '[name="password_confirmation"]'
                    );


                if (
                    !password.length ||
                    !passwordConfirmation.length
                ) {

                    return;

                }


                const passwordValue =
                    password.val() || '';


                const confirmationValue =
                    passwordConfirmation.val() || '';


                /* -------------------------------------------------
                   PAS ENCORE DE CONFIRMATION
                ------------------------------------------------- */

                if (
                    !confirmationValue.length
                ) {

                    clearPasswordValidation(
                        currentContent
                    );


                    return;

                }


                /* -------------------------------------------------
                   CORRESPONDANCE
                ------------------------------------------------- */

                if (
                    passwordValue.length &&
                    passwordValue ===
                    confirmationValue
                ) {

                    markPasswordValid(
                        password
                    );


                    markPasswordValid(
                        passwordConfirmation
                    );


                    return;

                }


                /* -------------------------------------------------
                   DIFFÉRENTS
                ------------------------------------------------- */

                showPasswordError(
                    passwordConfirmation,
                    'Les mots de passe ne correspondent pas.'
                );

            }
        );


        /* =========================================================
           UPDATE STEPPER
        ========================================================= */

        function updateStepper(
            modal,
            currentStep
        ) {

            const totalSteps =
                modal.find('.stepItem').length;


            /* -----------------------------------------------------
               SÉCURITÉ
            ----------------------------------------------------- */

            if (currentStep < 1) {

                currentStep = 1;

            }


            if (
                totalSteps > 0 &&
                currentStep > totalSteps
            ) {

                currentStep = totalSteps;

            }


            /* -----------------------------------------------------
               RESET DES ÉTAPES
            ----------------------------------------------------- */

            modal
                .find('.stepItem')
                .removeClass('active');


            modal
                .find('.stepContent')
                .removeClass('active');


            /* -----------------------------------------------------
               ÉTAPE ACTIVE
            ----------------------------------------------------- */

            const activeItem =
                modal.find(
                    `.stepItem[data-step="${currentStep}"]`
                );


            const activeContent =
                modal.find(
                    `.stepContent[data-content="${currentStep}"]`
                );


            activeItem.addClass('active');


            activeContent.addClass('active');


            /* -----------------------------------------------------
               ANIMATION DU CONTENU
            ----------------------------------------------------- */

            if (activeContent.length) {

                gsap.fromTo(
                    activeContent,
                    {
                        opacity: 0,
                        y: 20
                    },
                    {
                        opacity: 1,
                        y: 0,
                        duration: 0.4,
                        ease: 'power2.out'
                    }
                );

            }


            /* -----------------------------------------------------
               BOUTON RETOUR
            ----------------------------------------------------- */

            if (currentStep <= 1) {

                modal
                    .find('.prevStep')
                    .hide();

            } else {

                modal
                    .find('.prevStep')
                    .show();

            }


            /* -----------------------------------------------------
               CONTINUER / VALIDER
            ----------------------------------------------------- */

            if (
                totalSteps > 0 &&
                currentStep >= totalSteps
            ) {

                modal
                    .find('.nextStep')
                    .hide();


                modal
                    .find('.submitStep')
                    .show();

            } else {

                modal
                    .find('.nextStep')
                    .show();


                modal
                    .find('.submitStep')
                    .hide();

            }


            /* -----------------------------------------------------
               SAUVEGARDE DE L'ÉTAPE
            ----------------------------------------------------- */

            modal.attr(
                'data-step',
                currentStep
            );


            /* -----------------------------------------------------
               REVIEW
            ----------------------------------------------------- */

            updateStepperReview(
                modal
            );

        }


        /* =========================================================
           STEPPER REVIEW
        ========================================================= */

        function updateStepperReview(
            modal
        ) {

            const form =
                modal.find('form').first();


            if (!form.length) {

                return;

            }


            form
                .find('[data-review]')
                .each(function () {

                    const field =
                        $(this);


                    const reviewKey =
                        field.attr(
                            'data-review'
                        );


                    if (!reviewKey) {

                        return;

                    }


                    const reviewElement =
                        modal.find(
                            `[data-review-value="${reviewKey}"]`
                        );


                    if (!reviewElement.length) {

                        return;

                    }


                    const value =
                        getStepperFieldValue(
                            field
                        );


                    reviewElement.text(
                        value !== null &&
                        value !== undefined &&
                        value !== ''
                            ? value
                            : '—'
                    );

                });

        }


        /* =========================================================
           GET STEPPER FIELD VALUE
        ========================================================= */

        function getStepperFieldValue(
            field
        ) {

            const tag =
                field
                    .prop('tagName')
                    .toLowerCase();


            const type =
                (
                    field.attr('type') ||
                    ''
                ).toLowerCase();


            /* -----------------------------------------------------
               SELECT
            ----------------------------------------------------- */

            if (tag === 'select') {

                const selected =
                    field.find(
                        'option:selected'
                    );


                if (!selected.length) {

                    return '';

                }


                return selected
                    .text()
                    .trim();

            }


            /* -----------------------------------------------------
               FILE
            ----------------------------------------------------- */

            if (type === 'file') {

                const files =
                    field[0].files;


                if (
                    !files ||
                    !files.length
                ) {

                    return '';

                }


                return Array
                    .from(files)
                    .map(
                        function (file) {

                            return file.name;

                        }
                    )
                    .join(', ');

            }


            /* -----------------------------------------------------
               CHECKBOX
            ----------------------------------------------------- */

            if (type === 'checkbox') {

                if (!field.is(':checked')) {

                    return '';

                }


                return field.attr(
                    'data-review-label'
                )
                || field.val()
                || 'Oui';

            }


            /* -----------------------------------------------------
               RADIO
            ----------------------------------------------------- */

            if (type === 'radio') {

                const name =
                    field.attr('name');


                if (!name) {

                    return field.is(':checked')
                        ? field.val()
                        : '';

                }


                return getStepperRadioValue(
                    field,
                    name
                );

            }


            /* -----------------------------------------------------
               TEXTAREA
            ----------------------------------------------------- */

            if (tag === 'textarea') {

                return field
                    .val()
                    .trim();

            }


            /* -----------------------------------------------------
               INPUT CLASSIQUE
            ----------------------------------------------------- */

            const value =
                field.val();


            return value !== undefined
                ? String(value).trim()
                : '';

        }


        /* =========================================================
           RADIO VALUE
        ========================================================= */

        function getStepperRadioValue(
            field,
            name
        ) {

            const form =
                field.closest('form');


            const checked =
                form.find(
                    `input[type="radio"][name="${name}"]:checked`
                );


            if (!checked.length) {

                return '';

            }


            return checked.attr(
                'data-review-label'
            )
            || checked.val()
            || '';

        }


        /* =========================================================
           LIVE REVIEW UPDATE
        ========================================================= */

        $(document).on(
            'input change',
            '.futuristicModal [data-review]',
            function () {

                const modal =
                    $(this).closest(
                        '.futuristicModal'
                    );


                updateStepperReview(
                    modal
                );

            }
        );


        /* =========================================================
           INITIALISATION DES STEPPERS
        ========================================================= */

        $('.futuristicModal[data-stepper="true"]')
            .each(function () {

                const modal =
                    $(this);


                const totalSteps =
                    modal
                        .find('.stepItem')
                        .length;


                modal.attr(
                    'data-max-step',
                    totalSteps
                );


                modal.attr(
                    'data-step',
                    1
                );


                updateStepper(
                    modal,
                    1
                );

            });


    });
</script>







        <script>

            $(document).ready(function(){

                $('.futureSelect').select2({

                    placeholder: "Sélectionner",

                    allowClear: true,

                    width:'100%',

                    dropdownParent: $('.modal.show'),

                });

            });

        </script>
        <script>


            function stepperModal(){

                return{

                    step:1,

                    next(){

                        if(this.step < 4){

                            this.step++;

                        }

                    },

                    prev(){

                        if(this.step > 1){

                            this.step--;

                        }

                    }

                }

            }

        </script>

        <script>
            document.addEventListener("DOMContentLoaded", function () {

                // OPEN
                $(document).on('show.bs.modal', '.modal', function () {

                    let modal = $(this);

                    // 🔥 RESET AVANT AFFICHAGE
                    gsap.set(modal.find(".modal-content"), {
                        scale: 0.92,
                        opacity: 0
                    });

                    gsap.set(modal.find(".futureField"), {
                        opacity: 0,
                        y: 20
                    });

                    gsap.set(modal.find(".headerIcon, .modal-icon"), {
                        scale: 0,
                        rotation: -90
                    });
                });

                // AFTER VISIBLE
                $(document).on('shown.bs.modal', '.modal', function () {

                    let modal = $(this);

                    let tl = gsap.timeline();

                    tl.to(modal.find(".modal-content"), {
                        duration: 0.4,
                        scale: 1,
                        opacity: 1,
                        ease: "power3.out"
                    })

                    .to(modal.find(".headerIcon, .modal-icon"), {
                        duration: 0.4,
                        scale: 1,
                        rotation: 0,
                        ease: "back.out(1.7)"
                    }, "-=0.2")

                    .to(modal.find(".futureField"), {
                        duration: 0.4,
                        opacity: 1,
                        y: 0,
                        stagger: 0.06,
                        ease: "power2.out"
                    }, "-=0.2");
                });

            });
        </script>
        <script>
            $(document).on('hide.bs.modal', '.modal', function () {

                let modal = $(this);

                gsap.to(modal.find(".modal-content"), {
                    duration: 0.25,
                    scale: 0.95,
                    opacity: 0,
                    ease: "power2.in"
                });

            });
        </script>
    {{-- OUVERTURE ET FERMETURE DU MENU DEBUT  --}}
        <script>
            $(document).ready(function () {
                // Initialiser bsCustomFileInput si nécessaire
                if (typeof bsCustomFileInput !== 'undefined') {
                    bsCustomFileInput.init();
                }

                // Cacher les éléments avec la classe 'mprofil' au chargement de la page
                $('.mprofil').hide();

                // Gérer le clic sur l'élément avec l'ID 'profil'
                $('#profil').on('click', function () {
                    $(".mprofil").fadeToggle();
                });

                // Gérer le clic sur les éléments avec les ID 'A' et 'T'
                $('#A, #T').on('click', function () {
                    var $menu = $(".sumenu");

                    if ($menu.hasClass('show')) {
                        $menu.removeClass('show'); // Supprimer la classe 'show'
                    } else {
                        $menu.addClass('show'); // Ajouter la classe 'show'
                    }
                });

                // Initialiser AOS
                if (typeof AOS !== 'undefined') {
                    AOS.init();
                }
            });


        </script>
    {{-- OUVERTURE ET FERMETURE DU MENU DEBUT  --}}
    {{-- TOOLTIP DEBUT --}}
        <script>
            $(document).ready(function(){
                    $('[data-bs-toggle="tooltip"]').tooltip();
                });

        </script>
    {{-- TOOLTIP FIN --}}
     @include('sweetalert::alert')
    @yield('footer')
</body>

</html>
