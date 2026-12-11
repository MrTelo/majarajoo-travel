<?php
/**
 * Majarajoo theme: styles, scripts, Customizer fields and the contact form.
 */
if (!defined('ABSPATH')) {
    exit;
}

define('MJ_VERSION', '1.0.0');

function majarajoo_setup() {
    add_theme_support('title-tag');
}
add_action('after_setup_theme', 'majarajoo_setup');

function majarajoo_assets() {
    $uri = get_template_directory_uri();
    wp_enqueue_style('majarajoo-font', 'https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;600;700;800&display=swap', [], null);
    wp_enqueue_style('majarajoo-main', $uri . '/assets/css/main.css', [], MJ_VERSION);
    wp_enqueue_script('majarajoo-main', $uri . '/assets/js/main.js', [], MJ_VERSION, true);
}
add_action('wp_enqueue_scripts', 'majarajoo_assets');

function majarajoo_defaults() {
    return [
        'hero_title_fa' => 'دنیا را با سبک خودت ببین',
        'hero_title_en' => 'See the world your way',
        'hero_lead_fa'  => 'بهترین مقصدها، هتل‌های منتخب و برنامه‌ای دقیق برای سفری آرام و خاطره‌انگیز.',
        'hero_lead_en'  => 'Handpicked destinations, curated stays and a precise plan for a calm, unforgettable trip.',
        'dest1_name_fa' => 'جنگل‌های شمال',
        'dest1_name_en' => 'Northern Forests',
        'dest1_text_fa' => 'هوای تازه، باران ملایم و چای تازه دم در دل طبیعت سبز.',
        'dest1_text_en' => 'Fresh air, soft rain and fresh tea in green nature.',
        'dest1_days_fa' => '۳ تا ۵ روز',
        'dest1_days_en' => '3–5 days',
        'dest2_name_fa' => 'کویر و شب‌های ستاره‌ای',
        'dest2_name_en' => 'Desert & Starry Nights',
        'dest2_text_fa' => 'غروب‌های نارنجی، کاروان‌سرا و آسمانی پر از ستاره.',
        'dest2_text_en' => 'Amber sunsets, caravanserais and skies full of stars.',
        'dest2_days_fa' => '۲ تا ۴ روز',
        'dest2_days_en' => '2–4 days',
        'dest3_name_fa' => 'سواحل جنوب',
        'dest3_name_en' => 'Southern Coasts',
        'dest3_text_fa' => 'آب فیروزه‌ای، بازارهای محلی و غذاهای دریایی تازه.',
        'dest3_text_en' => 'Turquoise water, local bazaars and fresh seafood.',
        'dest3_days_fa' => '۴ تا ۶ روز',
        'dest3_days_en' => '4–6 days',
    ];
}

function mj_get($key) {
    $defaults = majarajoo_defaults();
    return get_theme_mod($key, $defaults[$key] ?? '');
}

function mj_out($key) {
    echo wp_kses_post(mj_get($key));
}

function majarajoo_customize($wp_customize) {
    $wp_customize->add_section('majarajoo_home', [
        'title'    => 'صفحه اصلی ماجراجو',
        'priority' => 30,
    ]);

    $fields = [
        'hero_title_fa' => ['عنوان بخش اول (فارسی)', 'textarea'],
        'hero_title_en' => ['عنوان بخش اول (انگلیسی)', 'textarea'],
        'hero_lead_fa'  => ['متن بخش اول (فارسی)', 'textarea'],
        'hero_lead_en'  => ['متن بخش اول (انگلیسی)', 'textarea'],
        'trip_image'    => ['عکس بخش درباره ما', 'image'],
    ];
    for ($i = 1; $i <= 3; $i++) {
        $fields["dest{$i}_image"]   = ["مقصد {$i}: عکس", 'image'];
        $fields["dest{$i}_name_fa"] = ["مقصد {$i}: نام (فارسی)", 'text'];
        $fields["dest{$i}_name_en"] = ["مقصد {$i}: نام (انگلیسی)", 'text'];
        $fields["dest{$i}_text_fa"] = ["مقصد {$i}: توضیح (فارسی)", 'textarea'];
        $fields["dest{$i}_text_en"] = ["مقصد {$i}: توضیح (انگلیسی)", 'textarea'];
        $fields["dest{$i}_days_fa"] = ["مقصد {$i}: مدت (فارسی)", 'text'];
        $fields["dest{$i}_days_en"] = ["مقصد {$i}: مدت (انگلیسی)", 'text'];
    }

    $defaults = majarajoo_defaults();
    foreach ($fields as $id => $field) {
        list($label, $type) = $field;
        $wp_customize->add_setting($id, [
            'default'           => $defaults[$id] ?? '',
            'sanitize_callback' => $type === 'image' ? 'esc_url_raw' : 'wp_kses_post',
        ]);

        if ($type === 'image') {
            $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, $id, [
                'label'   => $label,
                'section' => 'majarajoo_home',
            ]));
        } else {
            $wp_customize->add_control($id, [
                'label'   => $label,
                'section' => 'majarajoo_home',
                'type'    => $type,
            ]);
        }
    }
}
add_action('customize_register', 'majarajoo_customize');

function majarajoo_contact_submit() {
    check_admin_referer('majarajoo_contact', 'majarajoo_nonce');

    $name    = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
    $phone   = sanitize_text_field(wp_unslash($_POST['phone'] ?? ''));
    $message = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));
    $date    = sanitize_text_field(wp_unslash($_POST['date'] ?? ''));
    $guests  = absint($_POST['guests'] ?? 0);

    wp_mail(
        get_option('admin_email'),
        'درخواست سفر جدید از ماجراجو',
        "نام: $name\nتلفن: $phone\nتاریخ سفر: $date\nتعداد نفر: $guests\n\n$message"
    );

    wp_safe_redirect(home_url('/?sent=1#contact'));
    exit;
}
add_action('admin_post_nopriv_majarajoo_contact', 'majarajoo_contact_submit');
add_action('admin_post_majarajoo_contact', 'majarajoo_contact_submit');



/**
 * Runs once when the theme is activated: sets up the home page, site name and
 * permalinks, so the site works right after upload and activation.
 */
function majarajoo_activate() {
    $page = get_page_by_path('majarajoo-home');
    if ($page) {
        $page_id = $page->ID;
    } else {
        $page_id = wp_insert_post([
            'post_title'  => 'صفحه اصلی',
            'post_name'   => 'majarajoo-home',
            'post_status' => 'publish',
            'post_type'   => 'page',
        ]);
    }

    update_option('show_on_front', 'page');
    update_option('page_on_front', $page_id);
    update_option('blogname', 'ماجراجو');
    update_option('blogdescription', 'سفر به یاد ماندنی');
    update_option('permalink_structure', '/%postname%/');
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'majarajoo_activate');
