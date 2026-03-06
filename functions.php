<?php
add_theme_support('post-thumbnails');

/**
 * =====================
 * Assets
 * =====================
 */
add_action('wp_enqueue_scripts', function () {

  // CSS
  wp_enqueue_style(
    'da-vendor',
    get_template_directory_uri() . '/assets/css/vendor.css',
    [],
    '1.0'
  );

  wp_enqueue_style(
    'da-main',
    get_template_directory_uri() . '/assets/css/main.css',
    ['da-vendor'],
    '1.0'
  );

  // JS
  wp_enqueue_script(
    'da-main-js',
    get_template_directory_uri() . '/assets/js/main.js',
    [],
    time(),
    true
  );

  wp_localize_script('da-main-js', 'DA_AJAX', [
    'url' => admin_url('admin-ajax.php'),
    'nonce' => wp_create_nonce('da_send_form'),
  ]);
});

add_action('wp_head', function () {
  $fonts = [
    'Cormorant-Regular.woff2',
    'Cormorant-SemiBold.woff2',
    'Cormorant-Bold.woff2',
    'Inter-Light.woff2',
    'Inter-Regular.woff2',
    'Inter-SemiBold.woff2',
    'Inter-Bold.woff2',
  ];

  foreach ($fonts as $font) {
    echo '<link rel="preload" href="' .
      get_template_directory_uri() .
      '/assets/fonts/' . $font .
      '" as="font" type="font/woff2" crossorigin>' . "\n";
  }
});

/**
 * =====================
 * AJAX form
 * =====================
 */
add_action('wp_ajax_da_send_form', 'da_send_form');
add_action('wp_ajax_nopriv_da_send_form', 'da_send_form');

function da_send_form()
{
  $name = sanitize_text_field($_POST['name'] ?? '');
  $phone = sanitize_text_field($_POST['phone'] ?? '');
  $email = sanitize_email($_POST['email'] ?? '');
  $message = sanitize_textarea_field($_POST['message'] ?? '');

  if (!$phone && !$email) {
    wp_send_json_error();
  }

  $to = get_option('admin_email');
  $subject = 'Заявка с сайта';

  $body = "
    <h3>Новая заявка</h3>
    <p><b>Имя:</b> $name</p>
    <p><b>Телефон:</b> $phone</p>
    <p><b>Email:</b> $email</p>
    <p><b>Сообщение:</b><br>$message</p>
  ";

  $headers = [
    'Content-Type: text/html; charset=UTF-8',
    'From: Сайт <no-reply@' . $_SERVER['HTTP_HOST'] . '>',
  ];

  if (wp_mail($to, $subject, $body, $headers)) {
    wp_send_json_success();
  } else {
    wp_send_json_error();
  }
}

/**
 * =====================
 * Helpers (PHONE + SOCIAL)
 * =====================
 */

if (!function_exists('da_get_phone_tel')) {
  function da_get_phone_tel(): string
  {
    $display = (string) get_theme_mod('da_phone_display', '+7 905 777-61-43');

    // оставляем только цифры и "+"
    $tel = preg_replace('/[^0-9\+]/', '', $display);

    // 8XXXXXXXXXX -> +7XXXXXXXXXX
    if (preg_match('/^8\d{10}$/', $tel)) {
      $tel = '+7' . substr($tel, 1);
    }

    // 7XXXXXXXXXX -> +7XXXXXXXXXX
    if (preg_match('/^7\d{10}$/', $tel)) {
      $tel = '+' . $tel;
    }

    return $tel ?: '+79057776143';
  }
}

if (!function_exists('da_get_phone_digits')) {
  function da_get_phone_digits(): string
  {
    $tel = da_get_phone_tel();              // +7905...
    return preg_replace('/\D+/', '', $tel); // 7905...
  }
}

if (!function_exists('da_get_whatsapp_url')) {
  function da_get_whatsapp_url(): string
  {
    $digits = da_get_phone_digits();
    return $digits ? ('https://wa.me/' . $digits) : '';
  }
}

if (!function_exists('da_get_telegram_url')) {
  function da_get_telegram_url(): string
  {
    $username = (string) get_theme_mod('da_telegram_username', '');
    $username = trim($username);
    $username = ltrim($username, '@');
    $username = preg_replace('/[^a-zA-Z0-9_]/', '', $username);

    return $username ? ('https://t.me/' . $username) : '';
  }
}

/**
 * =====================
 * Customizer
 * =====================
 */
add_action('customize_register', function ($wp_customize) {

  /*
  =====================
  HERO
  =====================
  */
  $wp_customize->add_section('hero_section', [
    'title' => 'Hero (главный экран)',
    'description' => 'Главный блок сайта: текст и фотография',
    'priority' => 10,
  ]);

  $wp_customize->add_setting('hero_text', [
    'default' => 'Научу общаться на английском, французском, испанском, немецком, итальянском языках',
    'sanitize_callback' => 'sanitize_textarea_field',
  ]);

  $wp_customize->add_control('hero_text', [
    'label' => 'Текст под заголовком',
    'section' => 'hero_section',
    'type' => 'textarea',
  ]);

  $wp_customize->add_setting('hero_photo', [
    'sanitize_callback' => 'esc_url_raw',
  ]);

  $wp_customize->add_control(
    new WP_Customize_Image_Control(
      $wp_customize,
      'hero_photo',
      [
        'label' => 'Фото преподавателя',
        'section' => 'hero_section',
      ]
    )
  );

  /*
  =====================
  ABOUT ME
  =====================
  */
  $wp_customize->add_section('about_section', [
    'title' => 'Обо мне',
    'description' => 'Текст и фотография секции «Обо мне»',
    'priority' => 20,
  ]);

  $wp_customize->add_setting('about_text', [
    'sanitize_callback' => 'wp_kses_post',
  ]);

  $wp_customize->add_control('about_text', [
    'label' => 'Текст секции «Обо мне»',
    'description' => 'Можно использовать абзацы',
    'section' => 'about_section',
    'type' => 'textarea',
  ]);

  $wp_customize->add_setting('about_photo', [
    'sanitize_callback' => 'esc_url_raw',
  ]);

  $wp_customize->add_control(
    new WP_Customize_Image_Control(
      $wp_customize,
      'about_photo',
      [
        'label' => 'Фото секции «Обо мне»',
        'section' => 'about_section',
      ]
    )
  );

  /*
  =====================
  PRICES
  =====================
  */
  $wp_customize->add_section('price_section', [
    'title' => 'Стоимость занятий',
    'priority' => 30,
    'description' => 'Изменение цен без риска сломать тексты',
  ]);

  $prices = [
    'price_school_2x45' => 'Школьники: 2×45 минут',
    'price_school_1x45' => 'Школьники: 1×45 минут',
    'price_adult_2x45' => 'Взрослые: 2×45 минут',
    'price_adult_1x90' => 'Взрослые: 1×90 минут',
    'price_adult_1x45' => 'Взрослые: 1×45 минут',
    'price_ind_45' => 'Индивидуально (оффлайн): 45 минут',
    'price_ind_60' => 'Индивидуально (онлайн): 60 минут',
  ];

  foreach ($prices as $key => $label) {
    $wp_customize->add_setting($key, [
      'default' => '',
      'sanitize_callback' => 'absint',
    ]);

    $wp_customize->add_control($key, [
      'label' => $label,
      'section' => 'price_section',
      'type' => 'number',
    ]);
  }

  /*
  =====================
  CONTACTS
  =====================
  */
  $wp_customize->add_section('da_contacts', [
    'title' => 'Контакты',
    'description' => 'Телефон и соцсети (шапка и блок контактов)',
    'priority' => 35,
  ]);

  $wp_customize->add_setting('da_phone_display', [
    'default' => '+7 905 777-61-43',
    'sanitize_callback' => 'sanitize_text_field',
  ]);

  $wp_customize->add_control('da_phone_display', [
    'label' => 'Телефон (как на сайте)',
    'section' => 'da_contacts',
    'type' => 'text',
  ]);

  // Telegram username (без @)
  $wp_customize->add_setting('da_telegram_username', [
    'default' => '',
    'sanitize_callback' => function ($value) {
      $value = trim((string) $value);
      $value = ltrim($value, '@');
      return preg_replace('/[^a-zA-Z0-9_]/', '', $value);
    },
  ]);

  $wp_customize->add_control('da_telegram_username', [
    'label' => 'Telegram username (без @)',
    'description' => 'Например: poliglot_dk',
    'section' => 'da_contacts',
    'type' => 'text',
  ]);

  // VK ссылка
  $wp_customize->add_setting('da_social_vk', [
    'default' => '',
    'sanitize_callback' => 'esc_url_raw',
  ]);

  $wp_customize->add_control('da_social_vk', [
    'label' => 'VK ссылка',
    'section' => 'da_contacts',
    'type' => 'url',
  ]);

  // OK ссылка
  $wp_customize->add_setting('da_social_ok', [
    'default' => '',
    'sanitize_callback' => 'esc_url_raw',
  ]);

  $wp_customize->add_control('da_social_ok', [
    'label' => 'OK ссылка',
    'section' => 'da_contacts',
    'type' => 'url',
  ]);

  // Email
  $wp_customize->add_setting('da_email', [
    'default' => 'dmtrp@yandex.ru',
    'sanitize_callback' => 'sanitize_email',
  ]);

  $wp_customize->add_control('da_email', [
    'label' => 'E-mail',
    'section' => 'da_contacts',
    'type' => 'email',
  ]);
});
