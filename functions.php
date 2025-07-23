<?php

require plugin_dir_path(__FILE__) . 'vendor/autoload.php';

function classes_autoload($class_name) {
	$class_name = str_replace("Homeland\\", "", $class_name);
	$dir = plugin_dir_path(__FILE__) . 'models/';
	if (is_file($dir . $class_name . '.php')) {
		require_once $dir . $class_name . '.php';
	}
}
spl_autoload_register("classes_autoload");

use \Homeland\Registration;
use \Homeland\SB;


function hl_ajax_handler() {
	check_ajax_referer('h_nonce');

	try {
		$registration = new Registration();

		$registration->firstName    = htmlentities($_POST['firstName']);
		$registration->lastName    = htmlentities($_POST['lastName']);
		$registration->email   = htmlentities($_POST['email']);
		$registration->phone   = htmlentities($_POST['phone']);

		if(isset($_POST['address'])) {$registration->address = htmlentities($_POST['address']);}
		if(isset($_POST['country'])) {$registration->country = htmlentities($_POST['country']);}
		if(isset($_POST['size'])) {$registration->size   = htmlentities($_POST['size']);}
		if(isset($_POST['heard'])) {$registration->heard   = htmlentities($_POST['heard']);}
		if(isset($_POST['plots'])) {$registration->plots = intval($_POST['plots']);}
		if(isset($_POST['development'])) {$registration->development = htmlentities($_POST['development']);}
		if(isset($_POST['comments'])) {$registration->comments    = htmlentities($_POST['comments']);}
		//if(isset($_POST['inspect_date'])) {$registration->inspect_date    = htmlentities($_POST['inspect_date']);}


		$communicate = "";

		if(isset($_POST['communicate1'])) {$communicate .= htmlentities($_POST['communicate1'])." ,";}
		if(isset($_POST['communicate2'])) {$communicate .= htmlentities($_POST['communicate2'])." ,";}
		if(isset($_POST['communicate3'])) {$communicate .= htmlentities($_POST['communicate3'])." ,";}

		$registration->communicate = $communicate;

		$registration->save();

		echo "success";

	} catch (Exception $exception) {
		echo $exception->getMessage();
	}

	wp_die();
}
add_action('wp_ajax_nopriv_submit_registration', 'hl_ajax_handler');
add_action('wp_ajax_submit_registration', 'hl_ajax_handler');


function hl_menu_page() {
	add_menu_page(
		'Offers Registrations',
		'Offers Registrations',
		'publish_posts',
		'registrations',
		'hl_page_contents',
		'dashicons-menu-alt',
		3
	);
}
function hl_page_contents() {
	get_template_part("admin/registrations");
}
add_action( 'admin_menu', 'hl_menu_page' );


function hl_install() {
	global $wpdb;

	$reg_table = $wpdb->prefix. 'homeland_regs';

	//SB::instance()->dropIfExists($reg_table);


	SB::instance()->create($reg_table, function($table)
	{
		$table->increments('id');
		$table->string('firstName');
		$table->string('lastName');
		$table->string('email');
		$table->string('phone');
		$table->longText('address');
		$table->string('country');
		$table->string('size');
		$table->string('heard');
		$table->integer('plots');
		$table->string('development');
		$table->string('communicate');
		//$table->string('inspect_date');
		$table->longText('comments');
		$table->timestamps();
	});
}

add_action("after_switch_theme", "hl_install");

function hl_setup() {
	load_theme_textdomain( 'homeland', get_template_directory() . '/languages' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'title-tag' );

	register_nav_menus( array(
		'primary'   => __( 'Primary Menu', 'homeland' ),
		'secondary' => __('Secondary Menu', 'homeland' )
	) );

	add_theme_support( 'post-formats', array ( 'aside', 'gallery', 'quote', 'image', 'video' ) );
}

add_action( 'after_setup_theme', 'hl_setup' );

function add_theme_scripts() {
	wp_enqueue_style( 'style', get_stylesheet_uri() );
	//wp_enqueue_script( 'main', get_template_directory_uri() . '/main.js', array (), microtime(), true);

	wp_localize_script('main', 'h_ajax_obj', array(
		'ajax_url' => admin_url( 'admin-ajax.php' ),
		'nonce'    => wp_create_nonce('h_nonce'),
	));
}

add_action( 'wp_enqueue_scripts', 'add_theme_scripts' );