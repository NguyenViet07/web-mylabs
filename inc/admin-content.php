<?php
/**
 * WordPress admin content bridge powered by Extended CPTs and Carbon Fields.
 *
 * @package MyLabs
 */

declare(strict_types=1);

/**
 * Frontend slots that an administrator can override from WordPress.
 *
 * @return array<string, string>
 */
function mylabs_service_slot_options(): array
{
    return [
        'dich-vu-so'    => 'Dịch vụ số',
        'zalo-mini-app' => 'Zalo Mini App',
        'ai-du-lieu'    => 'Giải pháp AI & Dữ liệu',
        'server-hosting'=> 'Server Hosting',
    ];
}

/**
 * Boot Carbon Fields after the Composer package autoloader is available.
 */
function mylabs_boot_carbon_fields(): void
{
    if (class_exists(\Carbon_Fields\Carbon_Fields::class)) {
        \Carbon_Fields\Carbon_Fields::boot();
    }
}
add_action('after_setup_theme', 'mylabs_boot_carbon_fields', 5);

/**
 * Register the service content type with Extended CPTs.
 */
function mylabs_register_service_post_type(): void
{
    if (! function_exists('register_extended_post_type')) {
        return;
    }

    register_extended_post_type(
        'mylabs_service',
        [
            'public'             => true,
            'publicly_queryable' => false,
            'exclude_from_search'=> true,
            'show_in_rest'       => true,
            'rest_base'          => 'mylabs-services',
            'has_archive'        => false,
            'rewrite'            => false,
            'hierarchical'       => false,
            'menu_icon'          => 'dashicons-cloud',
            'menu_position'      => 22,
            'supports'           => ['title', 'thumbnail', 'page-attributes'],
        ],
        [
            'singular' => 'Dịch vụ',
            'plural'   => 'Dịch vụ',
        ]
    );
}
add_action('init', 'mylabs_register_service_post_type');

/**
 * Register editable service fields in WordPress Admin.
 */
function mylabs_register_service_fields(): void
{
    if (
        ! class_exists(\Carbon_Fields\Container::class)
        || ! class_exists(\Carbon_Fields\Field::class)
    ) {
        return;
    }

    \Carbon_Fields\Container::make('post_meta', __('Dữ liệu hiển thị ngoài website', 'mylabs'))
        ->where('post_type', '=', 'mylabs_service')
        ->set_context('normal')
        ->set_priority('high')
        ->add_tab(__('Liên kết & thẻ trang chủ', 'mylabs'), [
            \Carbon_Fields\Field::make('select', 'mylabs_service_key', __('Vị trí hiển thị', 'mylabs'))
                ->set_options(mylabs_service_slot_options())
                ->set_required(true)
                ->set_help_text(__('Mỗi vị trí chỉ nên có một bản ghi đã xuất bản.', 'mylabs')),
            \Carbon_Fields\Field::make('text', 'mylabs_service_card_title', __('Tiêu đề thẻ trang chủ', 'mylabs'))
                ->set_width(50),
            \Carbon_Fields\Field::make('text', 'mylabs_service_icon', __('Tên Lucide icon', 'mylabs'))
                ->set_width(50)
                ->set_help_text(__('Ví dụ: code-2, brain-circuit, cloud-cog.', 'mylabs')),
            \Carbon_Fields\Field::make('textarea', 'mylabs_service_card_description', __('Mô tả ngắn trên trang chủ', 'mylabs'))
                ->set_rows(3),
        ])
        ->add_tab(__('Nội dung trang dịch vụ', 'mylabs'), [
            \Carbon_Fields\Field::make('text', 'mylabs_service_eyebrow', __('Nhãn đầu trang', 'mylabs'))
                ->set_width(50),
            \Carbon_Fields\Field::make('text', 'mylabs_service_heading', __('Tiêu đề chính', 'mylabs'))
                ->set_width(50),
            \Carbon_Fields\Field::make('text', 'mylabs_service_accent', __('Phần tiêu đề nhấn màu', 'mylabs')),
            \Carbon_Fields\Field::make('textarea', 'mylabs_service_description', __('Mô tả trang dịch vụ', 'mylabs'))
                ->set_rows(4),
            \Carbon_Fields\Field::make('text', 'mylabs_service_overview_title', __('Tiêu đề phần tổng quan', 'mylabs'))
                ->set_width(50),
            \Carbon_Fields\Field::make('textarea', 'mylabs_service_overview_text', __('Nội dung tổng quan', 'mylabs'))
                ->set_width(50)
                ->set_rows(4),
            \Carbon_Fields\Field::make('text', 'mylabs_service_cta', __('Câu kêu gọi hành động', 'mylabs')),
        ])
        ->add_tab(__('Thông số & quyền lợi', 'mylabs'), [
            \Carbon_Fields\Field::make('complex', 'mylabs_service_metrics', __('Chỉ số nổi bật', 'mylabs'))
                ->set_max(3)
                ->add_fields([
                    \Carbon_Fields\Field::make('text', 'value', __('Giá trị', 'mylabs'))
                        ->set_width(50),
                    \Carbon_Fields\Field::make('text', 'label', __('Nhãn', 'mylabs'))
                        ->set_width(50),
                ]),
            \Carbon_Fields\Field::make('complex', 'mylabs_service_cards', __('Quyền lợi / hạng mục', 'mylabs'))
                ->set_max(6)
                ->add_fields([
                    \Carbon_Fields\Field::make('text', 'icon', __('Lucide icon', 'mylabs'))
                        ->set_width(25),
                    \Carbon_Fields\Field::make('text', 'title', __('Tiêu đề', 'mylabs'))
                        ->set_width(75),
                    \Carbon_Fields\Field::make('textarea', 'description', __('Mô tả', 'mylabs'))
                        ->set_rows(3),
                ]),
            \Carbon_Fields\Field::make('complex', 'mylabs_service_roadmap', __('Quy trình', 'mylabs'))
                ->set_max(4)
                ->add_fields([
                    \Carbon_Fields\Field::make('text', 'step', __('Tên bước', 'mylabs')),
                ]),
        ])
        ->add_tab(__('Giá dịch vụ', 'mylabs'), [
            \Carbon_Fields\Field::make('text', 'mylabs_service_price', __('Giá hiển thị', 'mylabs'))
                ->set_width(50)
                ->set_help_text(__('Ví dụ: 2.200.000đ', 'mylabs')),
            \Carbon_Fields\Field::make('text', 'mylabs_service_billing_period', __('Chu kỳ thanh toán', 'mylabs'))
                ->set_width(50)
                ->set_help_text(__('Ví dụ: năm hoặc 12 tháng.', 'mylabs')),
        ]);
}
add_action('carbon_fields_register_fields', 'mylabs_register_service_fields');

/**
 * Read a Carbon Fields value with a native post-meta fallback.
 */
function mylabs_service_meta(int $post_id, string $key): mixed
{
    if (function_exists('carbon_get_post_meta')) {
        return carbon_get_post_meta($post_id, $key);
    }

    return function_exists('get_post_meta')
        ? get_post_meta($post_id, $key, true)
        : null;
}

/**
 * Find the published admin record assigned to a frontend service slot.
 */
function mylabs_service_record_id(string $slug): int
{
    static $cache = [];

    if (array_key_exists($slug, $cache)) {
        return $cache[$slug];
    }

    if (! function_exists('get_posts')) {
        $cache[$slug] = 0;
        return 0;
    }

    $post_ids = get_posts([
        'post_type'      => 'mylabs_service',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'fields'         => 'ids',
        // Carbon Fields prefixes simple post-meta storage keys with "_".
        'meta_key'       => '_mylabs_service_key',
        'meta_value'     => $slug,
        'orderby'        => 'modified',
        'order'          => 'DESC',
        'no_found_rows'  => true,
    ]);

    $cache[$slug] = isset($post_ids[0]) ? (int) $post_ids[0] : 0;

    return $cache[$slug];
}

/**
 * Convert Carbon Fields metric rows to the registry's compact array format.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function mylabs_service_metrics(int $post_id): array
{
    $rows = mylabs_service_meta($post_id, 'mylabs_service_metrics');
    $result = [];

    foreach (is_array($rows) ? $rows : [] as $row) {
        $value = trim((string) ($row['value'] ?? ''));
        $label = trim((string) ($row['label'] ?? ''));

        if ('' !== $value || '' !== $label) {
            $result[] = [$value, $label];
        }
    }

    return $result;
}

/**
 * Convert Carbon Fields card rows to the registry's compact array format.
 *
 * @return array<int, array{0: string, 1: string, 2: string}>
 */
function mylabs_service_cards(int $post_id): array
{
    $rows = mylabs_service_meta($post_id, 'mylabs_service_cards');
    $result = [];

    foreach (is_array($rows) ? $rows : [] as $row) {
        $icon = trim((string) ($row['icon'] ?? ''));
        $title = trim((string) ($row['title'] ?? ''));
        $description = trim((string) ($row['description'] ?? ''));

        if ('' !== $title) {
            $result[] = ['' !== $icon ? $icon : 'cloud-cog', $title, $description];
        }
    }

    return $result;
}

/**
 * Convert Carbon Fields roadmap rows to a flat list.
 *
 * @return string[]
 */
function mylabs_service_roadmap(int $post_id): array
{
    $rows = mylabs_service_meta($post_id, 'mylabs_service_roadmap');
    $result = [];

    foreach (is_array($rows) ? $rows : [] as $row) {
        $step = trim((string) ($row['step'] ?? ''));

        if ('' !== $step) {
            $result[] = $step;
        }
    }

    return $result;
}

/**
 * Merge published admin data into the service page registry fallback.
 */
function mylabs_overlay_service_data(string $slug, array $fallback): array
{
    $post_id = mylabs_service_record_id($slug);

    if (0 === $post_id) {
        return $fallback;
    }

    $field_map = [
        'mylabs_service_eyebrow'       => 'eyebrow',
        'mylabs_service_heading'       => 'title',
        'mylabs_service_accent'        => 'accent',
        'mylabs_service_description'   => 'description',
        'mylabs_service_icon'          => 'icon',
        'mylabs_service_cta'           => 'cta',
        'mylabs_service_price'         => 'price',
        'mylabs_service_billing_period'=> 'billing_period',
    ];

    foreach ($field_map as $field => $key) {
        $value = trim((string) mylabs_service_meta($post_id, $field));

        if ('' !== $value) {
            $fallback[$key] = $value;
        }
    }

    $overview_title = trim((string) mylabs_service_meta($post_id, 'mylabs_service_overview_title'));
    $overview_text = trim((string) mylabs_service_meta($post_id, 'mylabs_service_overview_text'));

    if ('' !== $overview_title || '' !== $overview_text) {
        $fallback['overview'] = [
            '' !== $overview_title ? $overview_title : (string) ($fallback['overview'][0] ?? ''),
            '' !== $overview_text ? $overview_text : (string) ($fallback['overview'][1] ?? ''),
        ];
    }

    $metrics = mylabs_service_metrics($post_id);
    $cards = mylabs_service_cards($post_id);
    $roadmap = mylabs_service_roadmap($post_id);

    if ($metrics) {
        $fallback['metrics'] = $metrics;
    }

    if ($cards) {
        $fallback['cards'] = $cards;
    }

    if ($roadmap) {
        $fallback['roadmap'] = $roadmap;
    }

    return $fallback;
}

/**
 * Merge admin fields into a homepage service card.
 */
function mylabs_overlay_service_card(string $slug, array $fallback): array
{
    $post_id = mylabs_service_record_id($slug);

    if (0 === $post_id) {
        return $fallback;
    }

    $title = trim((string) mylabs_service_meta($post_id, 'mylabs_service_card_title'));
    $description = trim((string) mylabs_service_meta($post_id, 'mylabs_service_card_description'));
    $icon = trim((string) mylabs_service_meta($post_id, 'mylabs_service_icon'));

    if ('' !== $title) {
        $fallback['title'] = $title;
    }

    if ('' !== $description) {
        $fallback['text'] = $description;
    }

    if ('' !== $icon) {
        $fallback['icon'] = $icon;
    }

    return $fallback;
}

/**
 * Build the custom REST payload consumed by external frontend applications.
 *
 * @return array<string, mixed>
 */
function mylabs_service_rest_payload(int $post_id): array
{
    return [
        'slot'             => (string) mylabs_service_meta($post_id, 'mylabs_service_key'),
        'card_title'       => (string) mylabs_service_meta($post_id, 'mylabs_service_card_title'),
        'card_description' => (string) mylabs_service_meta($post_id, 'mylabs_service_card_description'),
        'icon'             => (string) mylabs_service_meta($post_id, 'mylabs_service_icon'),
        'eyebrow'          => (string) mylabs_service_meta($post_id, 'mylabs_service_eyebrow'),
        'heading'          => (string) mylabs_service_meta($post_id, 'mylabs_service_heading'),
        'accent'           => (string) mylabs_service_meta($post_id, 'mylabs_service_accent'),
        'description'      => (string) mylabs_service_meta($post_id, 'mylabs_service_description'),
        'overview'         => [
            'title' => (string) mylabs_service_meta($post_id, 'mylabs_service_overview_title'),
            'text'  => (string) mylabs_service_meta($post_id, 'mylabs_service_overview_text'),
        ],
        'metrics'          => mylabs_service_metrics($post_id),
        'cards'            => mylabs_service_cards($post_id),
        'roadmap'          => mylabs_service_roadmap($post_id),
        'price'            => (string) mylabs_service_meta($post_id, 'mylabs_service_price'),
        'billing_period'   => (string) mylabs_service_meta($post_id, 'mylabs_service_billing_period'),
        'cta'              => (string) mylabs_service_meta($post_id, 'mylabs_service_cta'),
    ];
}

/**
 * Add the Carbon Fields data to the WordPress REST API response.
 */
function mylabs_register_service_rest_fields(): void
{
    if (! function_exists('register_rest_field')) {
        return;
    }

    register_rest_field('mylabs_service', 'mylabs_fields', [
        'get_callback' => static function (array $object): array {
            return mylabs_service_rest_payload((int) ($object['id'] ?? 0));
        },
        'schema' => [
            'description' => __('Dữ liệu dịch vụ MyLabs dùng cho frontend.', 'mylabs'),
            'type'        => 'object',
            'context'     => ['view', 'edit'],
        ],
    ]);
}
add_action('rest_api_init', 'mylabs_register_service_rest_fields');
