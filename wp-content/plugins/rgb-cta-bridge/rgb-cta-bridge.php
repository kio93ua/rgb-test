<?php
/**
 * Plugin Name: RGB CTA Bridge
 * Description: CPT lead 
 * Version: 1
 * Author: rgb-test
 */
if (!defined('ABSPATH')) exit;

define('RGB_CTA_VER',  '1.3.1');
define('RGB_CTA_URL',  plugin_dir_url(__FILE__));
define('RGB_CTA_PATH', plugin_dir_path(__FILE__));


add_filter('wp_mail_from', function($from){
  $host = wp_parse_url(home_url(), PHP_URL_HOST);
  return 'wordpress@' . $host;
});
add_filter('wp_mail_from_name', function($name){
  return get_bloginfo('name');
});
add_action('wp_mail_failed', function($wp_error){
  error_log('RGB CTA: wp_mail_failed — ' . $wp_error->get_error_message());
});


function rgb_cta_parse_emails($raw) {
  $parts  = preg_split('/[\s,]+/', (string)$raw);
  $unique = [];
  foreach ($parts as $p) {
    $e = sanitize_email(trim($p));
    if ($e && is_email($e)) $unique[$e] = $e;
  }
  return array_values($unique);
}
function rgb_cta_sanitize_emails_array($arr) {
  if (!is_array($arr)) return [];
  $out = [];
  foreach ($arr as $p) {
    $e = sanitize_email($p);
    if ($e && is_email($e)) $out[$e] = $e;
  }
  return array_values($out);
}


add_action('init', function () {
  register_post_type('lead', [
    'label'         => 'Ліди',
    'labels'        => [
      'name' => 'Ліди', 'singular_name' => 'Лід',
      'add_new' => 'Додати лід', 'add_new_item' => 'Новий лід',
      'edit_item' => 'Перегляд ліда', 'menu_name' => 'Ліди'
    ],
    'public'        => false,
    'show_ui'       => true,
    'menu_position' => 25,
    'menu_icon'     => 'dashicons-forms',
    'supports'      => ['title'],
  ]);
});


add_filter('manage_lead_posts_columns', function ($cols) {
  return [
    'cb'           => $cols['cb'],
    'title'        => 'Ім’я / телефон',
    'email'        => 'Email',
    'submitted_at' => 'Дата',
    'utm'          => 'UTM',
  ];
});
add_action('manage_lead_posts_custom_column', function ($col, $post_id) {
  if ($col === 'email') {
    echo esc_html(get_post_meta($post_id, 'email', true));
  } elseif ($col === 'submitted_at') {
    echo esc_html(get_post_meta($post_id, 'submitted_at', true));
  } elseif ($col === 'utm') {
    $utm = (array)get_post_meta($post_id, 'utm', true);
    $short = array_filter([$utm['source'] ?? '', $utm['medium'] ?? '', $utm['campaign'] ?? '']);
    echo esc_html(implode(' / ', $short));
  }
}, 10, 2);


add_action('add_meta_boxes', function(){
  add_meta_box('rgb_lead_meta', 'Деталі ліда', function($post){
    $utm = (array)get_post_meta($post->ID,'utm',true); ?>
    <table class="widefat striped"><tbody>
      <tr><th>Ім’я / телефон</th><td><?php echo esc_html(get_the_title($post)); ?></td></tr>
      <tr><th>Email</th><td><?php echo esc_html(get_post_meta($post->ID,'email',true)); ?></td></tr>
      <tr><th>Повідомлення</th><td><pre style="white-space:pre-wrap;margin:0"><?php echo esc_html(get_post_meta($post->ID,'message',true)); ?></pre></td></tr>
      <tr><th>UTM</th><td>
        source: <?php echo esc_html($utm['source'] ?? ''); ?>,
        medium: <?php echo esc_html($utm['medium'] ?? ''); ?>,
        campaign: <?php echo esc_html($utm['campaign'] ?? ''); ?>,
        term: <?php echo esc_html($utm['term'] ?? ''); ?>,
        content: <?php echo esc_html($utm['content'] ?? ''); ?>
      </td></tr>
      <tr><th>Джерело</th><td><?php echo esc_html(get_post_meta($post->ID,'source_url',true)); ?></td></tr>
      <tr><th>IP</th><td><?php echo esc_html(get_post_meta($post->ID,'ip',true)); ?></td></tr>
      <tr><th>User-Agent</th><td><small><?php echo esc_html(get_post_meta($post->ID,'user_agent',true)); ?></small></td></tr>
      <tr><th>Час</th><td><?php echo esc_html(get_post_meta($post->ID,'submitted_at',true)); ?></td></tr>
    </tbody></table>
  <?php }, 'lead', 'normal', 'default');
});


add_action('admin_menu', function () {
  add_options_page('CTA Form', 'CTA Form', 'manage_options', 'rgb-cta', 'rgb_cta_settings_page');
});
add_action('admin_init', function () {
  register_setting('rgb_cta', 'rgb_cta_email_pool', [
    'type'              => 'string',
    'sanitize_callback' => 'sanitize_textarea_field',
    'default'           => '',
  ]);
  register_setting('rgb_cta', 'rgb_cta_email_selected', [
    'type'              => 'array',
    'sanitize_callback' => 'rgb_cta_sanitize_emails_array',
    'default'           => [],
  ]);

  
  register_setting('rgb_cta', 'rgb_cta_tg_token');
  register_setting('rgb_cta', 'rgb_cta_tg_chat');
  register_setting('rgb_cta', 'rgb_cta_gs_url');

  add_settings_section('rgb_cta_main', 'Налаштування CTA', '__return_false', 'rgb_cta');

  
  add_settings_field('rgb_cta_email_pool', 'Пул email-адрес (через кому або з нового рядка)', function () {
    $pool = get_option('rgb_cta_email_pool', '');
    if ($pool === '') {
      $legacy = get_option('rgb_cta_emails', '');
      if ($legacy) $pool = $legacy;
    }
    echo "<textarea name='rgb_cta_email_pool' rows='4' style='width:100%'>".esc_textarea($pool)."</textarea>";
    echo '<p class="description">Вкажіть усі потенційні адреси. Нижче оберіть тих, хто отримує ліди зараз.</p>';
  }, 'rgb_cta', 'rgb_cta_main');

  
  add_settings_field('rgb_cta_email_selected', 'Одержувачі для розсилки (multi-select)', function () {
    $pool    = rgb_cta_parse_emails(get_option('rgb_cta_email_pool', get_option('rgb_cta_emails','')));
    $current = (array)get_option('rgb_cta_email_selected', []);
    echo "<select name='rgb_cta_email_selected[]' multiple size='6' style='width:100%;max-width:520px'>";
    if ($pool) {
      foreach ($pool as $e) {
        $sel = in_array($e, $current, true) ? "selected" : "";
        echo "<option value='".esc_attr($e)."' $sel>".esc_html($e)."</option>";
      }
    } else {
      echo "<option disabled>Додайте адреси у полі вище та збережіть</option>";
    }
    echo "</select>";
    echo '<p class="description">Утримуйте Ctrl/Cmd, щоб вибрати декілька.</p>';
  }, 'rgb_cta', 'rgb_cta_main');

  
  add_settings_field('rgb_cta_tg_token', 'Telegram Bot Token', function () {
    $v = esc_attr(get_option('rgb_cta_tg_token', ''));
    echo "<input name='rgb_cta_tg_token' type='text' value='$v' style='width:100%'>";
  }, 'rgb_cta', 'rgb_cta_main');

  add_settings_field('rgb_cta_tg_chat', 'Telegram Chat ID', function () {
    $v = esc_attr(get_option('rgb_cta_tg_chat', ''));
    echo "<input name='rgb_cta_tg_chat' type='text' value='$v' style='width:100%'>";
  }, 'rgb_cta', 'rgb_cta_main');

  add_settings_field('rgb_cta_gs_url', 'Google Sheets WebApp URL', function () {
    $v = esc_url(get_option('rgb_cta_gs_url', ''));
    echo "<input name='rgb_cta_gs_url' type='url' value='$v' style='width:100%'>";
  }, 'rgb_cta', 'rgb_cta_main');
});
function rgb_cta_settings_page() { ?>
  <div class="wrap">
    <h1>CTA Form</h1>
    <form method="post" action="options.php">
      <?php settings_fields('rgb_cta'); do_settings_sections('rgb_cta'); submit_button(); ?>
    </form>
    <p>Підказка: CF7 може залишатись з будь-яким отримувачем; наш плагін окремо шле на обрані адреси вище.</p>
  </div>
<?php }


add_filter('wpcf7_validate_text*', function($result, $tag) {
  if ($tag->name === 'your-name') {
    $val = isset($_POST['your-name']) ? trim(wp_unslash($_POST['your-name'])) : '';
    if (!preg_match('/^(?! )[A-Za-zА-Яа-яІіЇїЄєҐґ]+(?: [A-Za-zА-Яа-яІіЇїЄєҐґ]+)?$/u', $val)) {
      $result->invalidate($tag, 'Введіть коректне імʼя (лише букви, один пробіл).');
    }
  }
  return $result;
}, 10, 2);
add_filter('wpcf7_validate_tel*', function($result, $tag) {
  if ($tag->name === 'your-phone') {
    $val = isset($_POST['your-phone']) ? preg_replace('/\s+/', '', wp_unslash($_POST['your-phone'])) : '';
    if (!preg_match('/^\+?[1-9]\d{6,14}$/', $val)) {
      $result->invalidate($tag, 'Введіть коректний міжнародний номер.');
    }
  }
  return $result;
}, 10, 2);


function rgb_cta_mail_recipients() {
  $selected = rgb_cta_sanitize_emails_array((array)get_option('rgb_cta_email_selected', []));
  if ($selected) return $selected;

  $pool = rgb_cta_parse_emails(get_option('rgb_cta_email_pool', get_option('rgb_cta_emails','')));
  if ($pool) return $pool;

  $admin = get_option('admin_email');
  return is_email($admin) ? [$admin] : [];
}
function rgb_cta_send_admin_mail($data) {
  $name  = sanitize_text_field($data['your-name'] ?? '');
  $phone = sanitize_text_field($data['your-phone'] ?? '');
  $email = sanitize_email($data['your-email'] ?? '');
  $msg   = sanitize_textarea_field($data['your-message'] ?? '');

  $subject = sprintf('Новий лід із сайту %s', wp_parse_url(home_url(), PHP_URL_HOST));
  $lines = [
    "Ім'я: $name",
    "Телефон: $phone",
    $email ? "Email: $email" : null,
    $msg ? "----\nПовідомлення:\n$msg" : null,
  ];
  $body = implode("\n", array_filter($lines));

  $headers = ['Content-Type: text/plain; charset=UTF-8'];
  if ($email && is_email($email)) {
    $headers[] = "Reply-To: {$email}";
  }

  $to = rgb_cta_mail_recipients();              
  if (!$to) return;
  $sent = wp_mail($to, $subject, $body, $headers);
  if (!$sent) {
    error_log('RGB CTA: wp_mail() повернув false. Перевірте SMTP/хостинг/DMARC.');
  }
}


add_action('wpcf7_before_send_mail', function ($contact_form) {
  if (!class_exists('WPCF7_Submission')) return;
  $submission = WPCF7_Submission::get_instance();
  if (!$submission) return;

  $data  = (array)$submission->get_posted_data();

  $name  = trim((string)($data['your-name'] ?? ''));
  $phone = preg_replace('/\s+/', '', (string)($data['your-phone'] ?? ''));
  $email = sanitize_email($data['your-email'] ?? '');
  $msg   = sanitize_textarea_field($data['your-message'] ?? '');

  
  $utm = [
    'source'   => sanitize_text_field($data['utm_source']   ?? ($_COOKIE['utm_source']   ?? '')),
    'medium'   => sanitize_text_field($data['utm_medium']   ?? ($_COOKIE['utm_medium']   ?? '')),
    'campaign' => sanitize_text_field($data['utm_campaign'] ?? ($_COOKIE['utm_campaign'] ?? '')),
    'term'     => sanitize_text_field($data['utm_term']     ?? ($_COOKIE['utm_term']     ?? '')),
    'content'  => sanitize_text_field($data['utm_content']  ?? ($_COOKIE['utm_content']  ?? '')),
  ];

  $post_id = wp_insert_post([
    'post_type'   => 'lead',
    'post_status' => 'publish',
    'post_title'  => wp_strip_all_tags($name) . ' — ' . $phone,
    'meta_input'  => [
      'phone'        => $phone,
      'email'        => $email,
      'message'      => $msg,
      'utm'          => $utm,
      'submitted_at' => current_time('mysql'),
      'source_url'   => esc_url_raw($submission->get_meta('url')),
      'ip'           => $submission->get_meta('remote_ip'),
      'user_agent'   => $submission->get_meta('user_agent'),
      'status'       => 'new',
    ],
  ]);

  
  rgb_cta_send_admin_mail($data);

  
  rgb_cta_send_telegram($post_id);
  rgb_cta_send_sheet($post_id);
}, 10, 1);


function rgb_cta_send_telegram($post_id) {
  $token = trim((string)get_option('rgb_cta_tg_token'));
  $chat  = trim((string)get_option('rgb_cta_tg_chat'));
  if (!$token || !$chat) return;

  $name  = get_the_title($post_id);
  $phone = get_post_meta($post_id, 'phone', true);
  $email = get_post_meta($post_id, 'email', true);
  $time  = get_post_meta($post_id, 'submitted_at', true);
  $utm   = (array)get_post_meta($post_id, 'utm', true);

  $lines = array_filter([
    "🆕 Новий лід",
    "👤 $name",
    "📞 $phone",
    $email ? "✉️ $email" : null,
    "🕒 $time",
    $utm ? ("🔖 UTM: " . implode(' | ', array_filter([$utm['source'] ?? '', $utm['medium'] ?? '', $utm['campaign'] ?? '']))) : null,
  ]);
  $text = implode("\n", $lines);

  $res = wp_remote_post("https://api.telegram.org/bot{$token}/sendMessage", [
    'timeout' => 8,
    'body'    => ['chat_id' => $chat, 'text' => $text],
  ]);
  if (is_wp_error($res)) { /* no-op */ }
}


function rgb_cta_send_sheet($post_id) {
  $url = trim((string)get_option('rgb_cta_gs_url'));
  if (!$url || (function_exists('wp_http_validate_url') && !wp_http_validate_url($url))) return;

  $utm = (array)get_post_meta($post_id, 'utm', true);
  $payload = [
    'time'         => get_post_meta($post_id, 'submitted_at', true),
    'name'         => get_the_title($post_id),
    'phone'        => get_post_meta($post_id, 'phone', true),
    'email'        => get_post_meta($post_id, 'email', true),
    'msg'          => get_post_meta($post_id, 'message', true),
    'utm_source'   => $utm['source'] ?? '',
    'utm_medium'   => $utm['medium'] ?? '',
    'utm_campaign' => $utm['campaign'] ?? '',
    'utm_term'     => $utm['term'] ?? '',
    'utm_content'  => $utm['content'] ?? '',
  ];

  $res = wp_remote_post($url, [
    'timeout' => 8,
    'headers' => ['Content-Type' => 'application/json'],
    'body'    => wp_json_encode($payload),
  ]);
  if (is_wp_error($res)) { /* no-op */ }
}


add_action('wp_enqueue_scripts', function () {
  
  wp_enqueue_style ('rgb-cta', RGB_CTA_URL . 'assets/rgb-cta.css', [], RGB_CTA_VER);
  wp_enqueue_script('rgb-cta', RGB_CTA_URL . 'assets/rgb-cta.js', ['jquery'], RGB_CTA_VER, true);

  
  $img_base = trailingslashit( RGB_CTA_URL . 'assets/img' ); 
  wp_localize_script('rgb-cta', 'rgbCta', [
    'imgBase' => esc_url( $img_base ),
    'rocket'  => esc_url( $img_base . 'Frame-74.png' ),     
  ]);

  
  $inline = <<<JS
  document.addEventListener('DOMContentLoaded', function(){
    var n = document.getElementById('rgb_name');
    var p = document.getElementById('rgb_phone');
    if (n) { n.setAttribute('pattern','^(?! )[A-Za-zА-Яа-яІіЇїЄєҐґ]+(?: [A-Za-zА-Яа-яІіЇїЄєҐґ]+)?$'); n.setAttribute('title','Лише букви, допустимий один пробіл.'); }
    if (p) { p.setAttribute('pattern','^\\+?[1-9]\\d{6,14}$'); p.setAttribute('title','Міжнародний номер у форматі +XXXXXXXX.'); }
  });
JS;
  wp_add_inline_script('rgb-cta', $inline, 'after');
});
