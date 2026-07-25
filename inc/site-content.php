<?php
/**
 * Editable website content powered by Carbon Fields.
 *
 * @package MyLabs
 */

declare(strict_types=1);

/**
 * Resolve an administrator-entered URL.
 */
function mylabs_content_url(string $value, string $fallback = ''): string
{
    $value = trim($value);

    if ('' === $value) {
        $value = $fallback;
    }

    if ('' === $value) {
        return mylabs_url();
    }

    if (str_starts_with($value, '#')) {
        return mylabs_url($value);
    }

    if (preg_match('#^(?:https?:|mailto:|tel:)#i', $value)) {
        return $value;
    }

    return mylabs_url($value);
}

/**
 * Read a Carbon Fields theme option and keep a safe PHP fallback.
 */
function mylabs_site_option(string $key, mixed $fallback = ''): mixed
{
    if (! function_exists('carbon_get_theme_option')) {
        return $fallback;
    }

    $value = carbon_get_theme_option($key);

    if (is_array($value)) {
        return $value ?: $fallback;
    }

    return null === $value || '' === trim((string) $value) ? $fallback : $value;
}

/**
 * Read an editable post field and keep a safe PHP fallback.
 */
function mylabs_content_meta(int $post_id, string $key, mixed $fallback = ''): mixed
{
    if ($post_id <= 0 || ! function_exists('carbon_get_post_meta')) {
        return $fallback;
    }

    $value = carbon_get_post_meta($post_id, $key);

    if (is_array($value)) {
        return $value ?: $fallback;
    }

    return null === $value || '' === trim((string) $value) ? $fallback : $value;
}

/**
 * Global website defaults.
 *
 * @return array<string, mixed>
 */
function mylabs_site_defaults(): array
{
    return [
        'brand_primary'   => 'My',
        'brand_accent'    => 'Labs',
        'header_cta'      => 'Bắt đầu dự án',
        'header_cta_url'  => 'lien-he',
        'contact_email'   => 'info@mylabs.vn',
        'contact_phone'   => '0900 000 000',
        'contact_address' => 'Hà Nội & TP.HCM',
        'footer_slogan'   => "Công nghệ có mục đích.\nGiá trị có chiều sâu.",
        'copyright'       => '© {year} MyLabs. All rights reserved.',
        'privacy_label'   => 'Chính sách bảo mật',
        'privacy_url'     => 'chinh-sach-bao-mat',
        'terms_label'     => 'Điều khoản sử dụng',
        'terms_url'       => 'dieu-khoan',
        'contact_form'    => [
            'facebook_name' => 'MyLabs Việt Nam',
            'privacy_text' => 'Thông tin bạn gửi chỉ được sử dụng để MyLabs tiếp nhận và trao đổi về nhu cầu dự án.',
            'eyebrow' => 'Thông tin dự án',
            'title' => 'Bắt đầu từ một lời nhắn.',
            'success' => 'Cảm ơn bạn. MyLabs đã nhận được thông tin và sẽ liên hệ qua email bạn cung cấp.',
            'invalid' => 'Vui lòng kiểm tra lại họ tên, email và nội dung dự án trước khi gửi.',
            'error' => 'Chưa thể gửi biểu mẫu. Bạn có thể liên hệ trực tiếp qua email của MyLabs.',
            'name_label' => 'Họ và tên',
            'name_placeholder' => 'Nguyễn Văn A',
            'email_label' => 'Email',
            'email_placeholder' => 'ban@congty.vn',
            'phone_label' => 'Số điện thoại',
            'phone_placeholder' => '0900 000 000',
            'service_label' => 'Dịch vụ quan tâm',
            'message_label' => 'Bạn đang muốn xây dựng điều gì?',
            'message_placeholder' => 'Mô tả ngắn về bài toán, người dùng và kết quả bạn mong muốn...',
            'submit_label' => 'Gửi thông tin dự án',
            'services' => [
                ['label' => 'Phát triển phần mềm'],
                ['label' => 'Zalo Mini App'],
                ['label' => 'Giải pháp AI & Dữ liệu'],
                ['label' => 'Server Hosting'],
                ['label' => 'Nhu cầu khác'],
            ],
        ],
        'navigation'      => [
            ['item_key' => 'home', 'parent_key' => '', 'label' => 'Trang chủ', 'url' => '', 'description' => '', 'icon' => 'home'],
            ['item_key' => 'about', 'parent_key' => '', 'label' => 'Giới thiệu', 'url' => 'gioi-thieu', 'description' => '', 'icon' => 'building-2'],
            ['item_key' => 'about-story', 'parent_key' => 'about', 'label' => 'Về MyLabs', 'url' => 'gioi-thieu', 'description' => 'Câu chuyện & Sứ mệnh', 'icon' => 'building-2'],
            ['item_key' => 'about-team', 'parent_key' => 'about', 'label' => 'Đội ngũ nhân sự', 'url' => 'doi-ngu', 'description' => 'Những người tạo nên MyLabs', 'icon' => 'users'],
            ['item_key' => 'about-culture', 'parent_key' => 'about', 'label' => 'Văn hóa & Giá trị cốt lõi', 'url' => 'van-hoa', 'description' => 'Cách chúng tôi cùng làm việc', 'icon' => 'heart-handshake'],
            ['item_key' => 'services', 'parent_key' => '', 'label' => 'Dịch vụ', 'url' => 'dich-vu/dich-vu-so', 'description' => '', 'icon' => 'code-2'],
            ['item_key' => 'services-digital', 'parent_key' => 'services', 'label' => 'Dịch vụ số', 'url' => 'dich-vu/dich-vu-so', 'description' => 'Web, Mobile App & Software', 'icon' => 'code-2'],
            ['item_key' => 'services-zalo', 'parent_key' => 'services', 'label' => 'Zalo Mini App', 'url' => 'dich-vu/zalo-mini-app', 'description' => 'Giải pháp Mini App trên Zalo', 'icon' => 'message-circle'],
            ['item_key' => 'services-ai', 'parent_key' => 'services', 'label' => 'Giải pháp AI & Dữ liệu', 'url' => 'dich-vu/ai-du-lieu', 'description' => 'Tự động hóa và khai thác dữ liệu', 'icon' => 'brain-circuit'],
            ['item_key' => 'services-hosting', 'parent_key' => 'services', 'label' => 'Server Hosting', 'url' => 'dich-vu/server-hosting', 'description' => '3GB SSD · Băng thông không giới hạn', 'icon' => 'cloud-cog'],
            ['item_key' => 'projects', 'parent_key' => '', 'label' => 'Dự án', 'url' => 'du-an', 'description' => '', 'icon' => 'folder-kanban'],
            ['item_key' => 'projects-all', 'parent_key' => 'projects', 'label' => 'Tất cả dự án', 'url' => 'du-an', 'description' => 'Danh mục sản phẩm tiêu biểu', 'icon' => 'folder-kanban'],
            ['item_key' => 'projects-data', 'parent_key' => 'projects', 'label' => 'Data & Analytics', 'url' => 'du-an/data-analytics', 'description' => 'Nền tảng dữ liệu trực quan', 'icon' => 'bar-chart-3'],
            ['item_key' => 'projects-industry', 'parent_key' => 'projects', 'label' => 'Spa / Giáo dục', 'url' => 'du-an/spa-giao-duc', 'description' => 'Ứng dụng vận hành theo ngành', 'icon' => 'calendar'],
            ['item_key' => 'process', 'parent_key' => '', 'label' => 'Quy trình', 'url' => '#quy-trinh', 'description' => '', 'icon' => 'route'],
            ['item_key' => 'utilities', 'parent_key' => '', 'label' => 'Tiện ích', 'url' => '#tien-ich', 'description' => '', 'icon' => 'wrench'],
            ['item_key' => 'blog', 'parent_key' => '', 'label' => 'Blog', 'url' => 'blog/tin-cong-nghe', 'description' => '', 'icon' => 'newspaper'],
            ['item_key' => 'blog-news', 'parent_key' => 'blog', 'label' => 'Tin tức công nghệ', 'url' => 'blog/tin-cong-nghe', 'description' => 'Xu hướng và cập nhật mới', 'icon' => 'newspaper'],
            ['item_key' => 'blog-knowledge', 'parent_key' => 'blog', 'label' => 'Kiến thức AI & Software', 'url' => 'blog/ai-software', 'description' => 'Chia sẻ từ đội ngũ kỹ thuật', 'icon' => 'book-open'],
            ['item_key' => 'blog-cases', 'parent_key' => 'blog', 'label' => 'Case Studies', 'url' => 'blog/case-studies', 'description' => 'Bài học từ dự án thực tế', 'icon' => 'briefcase-business'],
        ],
        'socials' => [
            ['label' => 'LinkedIn', 'url' => 'https://www.linkedin.com/', 'icon' => 'linkedin'],
            ['label' => 'Facebook', 'url' => 'https://web.facebook.com/mylabs.vn', 'icon' => 'facebook'],
            ['label' => 'Zalo', 'url' => 'https://zalo.me/', 'icon' => 'zalo'],
            ['label' => 'Discord', 'url' => 'https://discord.com/', 'icon' => 'message-circle'],
        ],
        'footer_titles' => [
            'navigation' => 'Điều hướng',
            'company'    => 'Công ty',
            'services'   => 'Dịch vụ',
            'projects'   => 'Dự án & Liên hệ',
        ],
        'footer_links' => [
            ['column' => 'navigation', 'label' => 'Trang chủ', 'url' => ''],
            ['column' => 'navigation', 'label' => 'Giới thiệu', 'url' => 'gioi-thieu'],
            ['column' => 'navigation', 'label' => 'Dịch vụ', 'url' => 'dich-vu/dich-vu-so'],
            ['column' => 'navigation', 'label' => 'Dự án', 'url' => 'du-an'],
            ['column' => 'navigation', 'label' => 'Tiện ích', 'url' => '#tien-ich'],
            ['column' => 'navigation', 'label' => 'Blog', 'url' => 'blog/tin-cong-nghe'],
            ['column' => 'company', 'label' => 'Về chúng tôi', 'url' => 'gioi-thieu'],
            ['column' => 'company', 'label' => 'Sứ mệnh', 'url' => 'gioi-thieu#su-menh'],
            ['column' => 'company', 'label' => 'Quy trình', 'url' => '#quy-trinh'],
            ['column' => 'company', 'label' => 'Đội ngũ', 'url' => 'doi-ngu'],
            ['column' => 'services', 'label' => 'Phát triển phần mềm', 'url' => 'dich-vu/dich-vu-so'],
            ['column' => 'services', 'label' => 'AI & Dữ liệu', 'url' => 'dich-vu/ai-du-lieu'],
            ['column' => 'services', 'label' => 'Zalo Mini App', 'url' => 'dich-vu/zalo-mini-app'],
            ['column' => 'services', 'label' => 'Server Hosting', 'url' => 'dich-vu/server-hosting'],
            ['column' => 'projects', 'label' => 'Dự án tiêu biểu', 'url' => 'du-an'],
            ['column' => 'projects', 'label' => 'Data & Analytics', 'url' => 'du-an/data-analytics'],
            ['column' => 'projects', 'label' => 'Spa / Giáo dục', 'url' => 'du-an/spa-giao-duc'],
            ['column' => 'projects', 'label' => 'Trao đổi dự án', 'url' => 'lien-he'],
        ],
    ];
}

/**
 * Homepage defaults.
 *
 * @return array<string, mixed>
 */
function mylabs_home_defaults(): array
{
    return [
        'hero' => [
            'badge'            => 'Product thinking · Solid engineering',
            'title'            => 'Thắp ý tưởng.',
            'accent'           => 'Xây tương lai.',
            'description'      => 'MyLabs biến những ý tưởng công nghệ thành sản phẩm số đáng tin cậy, có khả năng mở rộng và tạo ra giá trị thực.',
            'primary_label'    => 'Khám phá dịch vụ',
            'primary_url'      => '#dich-vu',
            'secondary_label'  => 'Bắt đầu dự án',
            'secondary_url'    => 'lien-he',
            'code_label'       => 'Code quality',
            'metric_label'     => 'Growth metrics',
            'metric_value'     => '+24%',
            'status_label'     => 'System status',
            'status_value'     => 'Secure & stable',
            'values'           => [
                ['icon' => 'box', 'title' => 'Tư duy sản phẩm', 'text' => 'Hiểu đúng vấn đề, thiết kế giải pháp tạo giá trị.'],
                ['icon' => 'shield-check', 'title' => 'Kỹ thuật vững chắc', 'text' => 'Tối ưu hiệu năng, bảo mật và khả năng mở rộng.'],
                ['icon' => 'users', 'title' => 'Đồng hành dài hạn', 'text' => 'Hỗ trợ liên tục, cùng bạn bứt phá và phát triển.'],
            ],
        ],
        'services' => [
            'eyebrow'     => 'Năng lực cốt lõi',
            'title'       => 'Giải pháp công nghệ được xây để',
            'accent'      => 'tạo giá trị.',
            'description' => 'Từ chiến lược đến triển khai, mỗi giải pháp đều được thiết kế để giải quyết một bài toán kinh doanh cụ thể.',
            'card_cta'    => 'Tìm hiểu thêm',
        ],
        'story' => [
            'eyebrow'       => 'Câu chuyện MyLabs',
            'title'         => 'Mỗi ý tưởng là một',
            'accent'        => 'tia lửa.',
            'body_primary'  => 'MyLabs tin rằng công nghệ chỉ thực sự có ý nghĩa khi giải quyết đúng vấn đề và mang lại giá trị thật.',
            'body_secondary'=> 'Chúng tôi kết hợp tư duy sản phẩm với kỹ thuật hiện đại để biến ý tưởng của bạn thành những sản phẩm số bền vững, dễ vận hành và khác biệt.',
            'link_label'    => 'Khám phá câu chuyện MyLabs',
            'link_url'      => 'gioi-thieu',
            'pipeline_label'=> 'Idea pipeline',
            'pipeline_status'=> 'Active',
            'nodes' => [
                ['icon' => 'lightbulb', 'title' => 'Ý tưởng', 'text' => 'Vấn đề cần giải quyết'],
                ['icon' => 'code-2', 'title' => 'Code', 'text' => 'Thiết kế & phát triển'],
                ['icon' => 'rocket', 'title' => 'Sản phẩm', 'text' => 'Vận hành & tăng trưởng'],
            ],
            'results' => [
                ['value' => 'Rõ ràng', 'label' => 'Mục tiêu'],
                ['value' => 'Vững chắc', 'label' => 'Kỹ thuật'],
                ['value' => 'Bền vững', 'label' => 'Giá trị'],
            ],
        ],
        'process' => [
            'eyebrow'     => 'Quy trình MyLabs',
            'title'       => 'Từ ý tưởng đến',
            'accent'      => 'sản phẩm.',
            'description' => 'Một lộ trình minh bạch, tinh gọn và đủ linh hoạt để mỗi quyết định đều hướng về giá trị cuối cùng.',
            'steps' => [
                ['number' => '01', 'icon' => 'search', 'title' => 'Khám phá', 'text' => 'Hiểu bài toán, người dùng và mục tiêu để tìm ra hướng đi đúng.'],
                ['number' => '02', 'icon' => 'pen-tool', 'title' => 'Thiết kế', 'text' => 'Thiết kế trải nghiệm và kiến trúc giải pháp tối ưu giá trị người dùng.'],
                ['number' => '03', 'icon' => 'code-2', 'title' => 'Phát triển', 'text' => 'Xây dựng sản phẩm vững chắc với quy trình chuẩn và chất lượng cao.'],
                ['number' => '04', 'icon' => 'users', 'title' => 'Đồng hành', 'text' => 'Hỗ trợ triển khai, tối ưu và phát triển cùng sản phẩm dài hạn.'],
            ],
        ],
        'portfolio' => [
            'eyebrow'     => 'Sản phẩm tiêu biểu',
            'title'       => 'Sản phẩm được tạo nên từ',
            'accent'      => 'sự thấu hiểu.',
            'description' => 'Mỗi giao diện dưới đây mô phỏng một nhóm sản phẩm MyLabs có thể thiết kế và phát triển cho doanh nghiệp.',
            'link_label'  => 'Xem tất cả dự án',
            'link_url'    => 'du-an',
            'cards' => [
                ['variant' => 'dashboard', 'eyebrow' => 'Web application', 'title' => 'Phần mềm quản lý Spa', 'description' => 'Quản lý lịch hẹn, khách hàng, nhân viên, kho và báo cáo doanh thu trên một nền tảng.', 'url' => 'du-an/spa-giao-duc', 'window_label' => 'MyLabs Spa'],
                ['variant' => 'mobile', 'eyebrow' => 'Zalo ecosystem', 'title' => 'Zalo Mini App cho Spa', 'description' => 'Đặt lịch, tích điểm và chăm sóc khách hàng ngay trong hệ sinh thái Zalo quen thuộc.', 'url' => 'dich-vu/zalo-mini-app', 'window_label' => 'MyLabs Spa'],
            ],
        ],
        'utilities' => [
            'eyebrow'     => 'Tiện ích tương tác',
            'title'       => 'Bộ tiện ích hỗ trợ',
            'accent'      => 'công việc.',
            'description' => 'Các công cụ xử lý dữ liệu và văn bản nhanh chóng ngay trên trình duyệt.',
            'stat_characters' => 'Ký tự',
            'stat_no_spaces'  => 'Không khoảng trắng',
            'stat_words'      => 'Từ',
            'stat_lines'      => 'Dòng',
            'tools' => [
                ['tool_key' => 'password', 'icon' => 'key-round', 'title' => 'Tạo mật khẩu mạnh', 'description' => 'Sinh mật khẩu an toàn bằng Crypto API ngay trên trình duyệt.', 'primary_label' => 'Thành phần mật khẩu', 'secondary_label' => 'Độ dài', 'primary_button' => 'Tạo mới', 'secondary_button' => '', 'placeholder' => ''],
                ['tool_key' => 'slug', 'icon' => 'link-2', 'title' => 'Tạo slug URL tiếng Việt', 'description' => 'Chuyển tiêu đề có dấu thành slug URL chuẩn SEO, sạch và dễ đọc.', 'primary_label' => 'Tiêu đề', 'secondary_label' => 'Slug URL', 'primary_button' => '', 'secondary_button' => '', 'placeholder' => 'Nhập tiêu đề tiếng Việt...'],
                ['tool_key' => 'json', 'icon' => 'braces', 'title' => 'Format & kiểm tra JSON', 'description' => 'Định dạng JSON đẹp, phát hiện lỗi cú pháp tức thì.', 'primary_label' => 'JSON đầu vào', 'secondary_label' => 'Kết quả', 'primary_button' => 'Định dạng', 'secondary_button' => 'Sao chép', 'placeholder' => '{"ten":"MyLabs","san_pham":["Web","AI"]}'],
                ['tool_key' => 'counter', 'icon' => 'text-cursor-input', 'title' => 'Đếm ký tự & từ', 'description' => 'Đếm nhanh ký tự, từ và dòng cho bài viết, meta description hoặc social post.', 'primary_label' => 'Văn bản cần phân tích', 'secondary_label' => '', 'primary_button' => '', 'secondary_button' => '', 'placeholder' => 'Dán văn bản vào đây...'],
            ],
        ],
        'cta' => [
            'eyebrow'     => 'Bắt đầu một sản phẩm đáng giá',
            'title'       => 'Cùng biến ý tưởng của bạn thành sản phẩm',
            'accent'      => 'đáng tự hào.',
            'description' => 'Chia sẻ bài toán của bạn. MyLabs sẽ cùng phân tích hướng đi phù hợp và đề xuất bước tiếp theo rõ ràng.',
            'button_label'=> 'Trao đổi cùng MyLabs',
            'button_url'  => 'lien-he',
        ],
    ];
}

/**
 * Get the current static homepage ID.
 */
function mylabs_home_page_id(): int
{
    return function_exists('get_option') ? (int) get_option('page_on_front') : 0;
}

/**
 * Return homepage content with saved fields layered over the defaults.
 *
 * @return array<string, mixed>
 */
function mylabs_home_content(): array
{
    $content = mylabs_home_defaults();
    $post_id = mylabs_home_page_id();

    $field_map = [
        'mylabs_home_hero_badge' => ['hero', 'badge'],
        'mylabs_home_hero_title' => ['hero', 'title'],
        'mylabs_home_hero_accent' => ['hero', 'accent'],
        'mylabs_home_hero_description' => ['hero', 'description'],
        'mylabs_home_hero_primary_label' => ['hero', 'primary_label'],
        'mylabs_home_hero_primary_url' => ['hero', 'primary_url'],
        'mylabs_home_hero_secondary_label' => ['hero', 'secondary_label'],
        'mylabs_home_hero_secondary_url' => ['hero', 'secondary_url'],
        'mylabs_home_hero_code_label' => ['hero', 'code_label'],
        'mylabs_home_hero_metric_label' => ['hero', 'metric_label'],
        'mylabs_home_hero_metric_value' => ['hero', 'metric_value'],
        'mylabs_home_hero_status_label' => ['hero', 'status_label'],
        'mylabs_home_hero_status_value' => ['hero', 'status_value'],
        'mylabs_home_services_eyebrow' => ['services', 'eyebrow'],
        'mylabs_home_services_title' => ['services', 'title'],
        'mylabs_home_services_accent' => ['services', 'accent'],
        'mylabs_home_services_description' => ['services', 'description'],
        'mylabs_home_services_card_cta' => ['services', 'card_cta'],
        'mylabs_home_story_eyebrow' => ['story', 'eyebrow'],
        'mylabs_home_story_title' => ['story', 'title'],
        'mylabs_home_story_accent' => ['story', 'accent'],
        'mylabs_home_story_body_primary' => ['story', 'body_primary'],
        'mylabs_home_story_body_secondary' => ['story', 'body_secondary'],
        'mylabs_home_story_link_label' => ['story', 'link_label'],
        'mylabs_home_story_link_url' => ['story', 'link_url'],
        'mylabs_home_story_pipeline_label' => ['story', 'pipeline_label'],
        'mylabs_home_story_pipeline_status' => ['story', 'pipeline_status'],
        'mylabs_home_process_eyebrow' => ['process', 'eyebrow'],
        'mylabs_home_process_title' => ['process', 'title'],
        'mylabs_home_process_accent' => ['process', 'accent'],
        'mylabs_home_process_description' => ['process', 'description'],
        'mylabs_home_portfolio_eyebrow' => ['portfolio', 'eyebrow'],
        'mylabs_home_portfolio_title' => ['portfolio', 'title'],
        'mylabs_home_portfolio_accent' => ['portfolio', 'accent'],
        'mylabs_home_portfolio_description' => ['portfolio', 'description'],
        'mylabs_home_portfolio_link_label' => ['portfolio', 'link_label'],
        'mylabs_home_portfolio_link_url' => ['portfolio', 'link_url'],
        'mylabs_home_utilities_eyebrow' => ['utilities', 'eyebrow'],
        'mylabs_home_utilities_title' => ['utilities', 'title'],
        'mylabs_home_utilities_accent' => ['utilities', 'accent'],
        'mylabs_home_utilities_description' => ['utilities', 'description'],
        'mylabs_home_utilities_stat_characters' => ['utilities', 'stat_characters'],
        'mylabs_home_utilities_stat_no_spaces' => ['utilities', 'stat_no_spaces'],
        'mylabs_home_utilities_stat_words' => ['utilities', 'stat_words'],
        'mylabs_home_utilities_stat_lines' => ['utilities', 'stat_lines'],
        'mylabs_home_cta_eyebrow' => ['cta', 'eyebrow'],
        'mylabs_home_cta_title' => ['cta', 'title'],
        'mylabs_home_cta_accent' => ['cta', 'accent'],
        'mylabs_home_cta_description' => ['cta', 'description'],
        'mylabs_home_cta_button_label' => ['cta', 'button_label'],
        'mylabs_home_cta_button_url' => ['cta', 'button_url'],
    ];

    foreach ($field_map as $field => [$section, $key]) {
        $content[$section][$key] = mylabs_content_meta($post_id, $field, $content[$section][$key]);
    }

    $complex_map = [
        'mylabs_home_hero_values' => ['hero', 'values'],
        'mylabs_home_story_nodes' => ['story', 'nodes'],
        'mylabs_home_story_results' => ['story', 'results'],
        'mylabs_home_process_steps' => ['process', 'steps'],
        'mylabs_home_portfolio_cards' => ['portfolio', 'cards'],
        'mylabs_home_utility_tools' => ['utilities', 'tools'],
    ];

    foreach ($complex_map as $field => [$section, $key]) {
        $content[$section][$key] = mylabs_content_meta($post_id, $field, $content[$section][$key]);
    }

    return $content;
}

/**
 * Find one configurable utility card.
 *
 * @return array<string, string>
 */
function mylabs_home_utility(string $tool_key): array
{
    $defaults = mylabs_home_defaults()['utilities']['tools'];
    $tools = mylabs_home_content()['utilities']['tools'];

    foreach ($tools as $tool) {
        if (($tool['tool_key'] ?? '') === $tool_key) {
            return $tool;
        }
    }

    foreach ($defaults as $tool) {
        if (($tool['tool_key'] ?? '') === $tool_key) {
            return $tool;
        }
    }

    return [];
}

/**
 * Build the editable header navigation tree.
 *
 * @return array<int, array<string, mixed>>
 */
function mylabs_site_navigation(): array
{
    $defaults = mylabs_site_defaults();
    $rows = mylabs_site_option('mylabs_header_navigation', $defaults['navigation']);
    $roots = [];
    $positions = [];

    foreach (is_array($rows) ? $rows : [] as $row) {
        if ('' !== trim((string) ($row['parent_key'] ?? ''))) {
            continue;
        }

        $key = sanitize_key((string) ($row['item_key'] ?? $row['label'] ?? ''));
        $positions[$key] = count($roots);
        $roots[] = [
            'label' => (string) ($row['label'] ?? ''),
            'url' => mylabs_content_url((string) ($row['url'] ?? '')),
            'icon' => (string) ($row['icon'] ?? 'circle'),
            'children' => [],
        ];
    }

    foreach (is_array($rows) ? $rows : [] as $row) {
        $parent = sanitize_key((string) ($row['parent_key'] ?? ''));

        if ('' === $parent || ! isset($positions[$parent])) {
            continue;
        }

        $roots[$positions[$parent]]['children'][] = [
            'label' => (string) ($row['label'] ?? ''),
            'description' => (string) ($row['description'] ?? ''),
            'url' => mylabs_content_url((string) ($row['url'] ?? '')),
            'icon' => (string) ($row['icon'] ?? 'circle'),
        ];
    }

    return $roots;
}

/**
 * Return social links saved in website settings.
 *
 * @return array<int, array<string, string>>
 */
function mylabs_social_links(): array
{
    $defaults = mylabs_site_defaults();
    return mylabs_site_option('mylabs_social_links', $defaults['socials']);
}

/**
 * Return editable labels used by the contact form.
 *
 * @return array<string, mixed>
 */
function mylabs_contact_form_content(): array
{
    $defaults = mylabs_site_defaults()['contact_form'];
    $content = $defaults;

    foreach (array_keys($defaults) as $key) {
        if ('services' === $key) {
            continue;
        }

        $content[$key] = mylabs_site_option('mylabs_contact_form_' . $key, $defaults[$key]);
    }

    $content['services'] = mylabs_site_option('mylabs_contact_form_services', $defaults['services']);
    return $content;
}

/**
 * Return the four editable footer columns.
 *
 * @return array<int, array{title: string, links: array<int, array<string, string>>}>
 */
function mylabs_footer_columns(): array
{
    $defaults = mylabs_site_defaults();
    $keys = ['navigation', 'company', 'services', 'projects'];
    $links = mylabs_site_option('mylabs_footer_links', $defaults['footer_links']);
    $columns = [];

    foreach ($keys as $key) {
        $title = mylabs_site_option('mylabs_footer_' . $key . '_title', $defaults['footer_titles'][$key]);
        $columns[] = [
            'title' => (string) $title,
            'links' => array_values(array_filter(
                is_array($links) ? $links : [],
                static fn(array $link): bool => ($link['column'] ?? '') === $key
            )),
        ];
    }

    return $columns;
}

/**
 * Translate a page registry slug into its WordPress hierarchical path.
 */
function mylabs_page_path(string $slug, string $group = ''): string
{
    return match ($group) {
        'Dịch vụ' => 'dich-vu' === $slug ? $slug : 'dich-vu/' . $slug,
        'Dự án' => 'du-an' === $slug ? $slug : 'du-an/' . $slug,
        'Blog' => 'blog' === $slug ? $slug : 'blog/' . $slug,
        default => $slug,
    };
}

/**
 * Find the WordPress page assigned to one registry entry.
 */
function mylabs_page_id(string $slug, array $page = []): int
{
    if (! function_exists('get_page_by_path')) {
        return 0;
    }

    $record = get_page_by_path(mylabs_page_path($slug, (string) ($page['group'] ?? '')), OBJECT, 'page');
    return $record instanceof WP_Post ? (int) $record->ID : 0;
}

/**
 * Defaults for layout-specific collections that do not fit the common cards.
 *
 * @return array<string, array<int, array<string, string>>>
 */
function mylabs_page_item_defaults(): array
{
    return [
        'du-an' => [
            ['item_key' => 'data-analytics', 'eyebrow' => 'Data intelligence', 'title' => 'Nền tảng Data & Analytics', 'description' => 'Dashboard điều hành hợp nhất dữ liệu đa nguồn.', 'meta' => '', 'value' => '', 'icon' => 'bar-chart-3', 'url' => 'du-an/data-analytics', 'style' => 'featured'],
            ['item_key' => 'spa-giao-duc', 'eyebrow' => 'Industry apps', 'title' => 'Spa / Giáo dục', 'description' => 'Vận hành lịch, hội viên và chăm sóc đa kênh.', 'meta' => '', 'value' => '', 'icon' => 'calendar', 'url' => 'du-an/spa-giao-duc', 'style' => 'default'],
        ],
        'tin-cong-nghe' => [
            ['item_key' => 'featured', 'eyebrow' => 'FEATURED', 'title' => 'AI không chỉ trả lời. AI đang bắt đầu thực hiện công việc.', 'description' => 'Điều doanh nghiệp cần chuẩn bị khi AI agents kết nối trực tiếp với dữ liệu và quy trình.', 'meta' => 'TECH SIGNAL / 01', 'value' => 'Nhận bản tin MyLabs', 'icon' => 'brain-circuit', 'url' => 'lien-he', 'style' => 'featured'],
            ['item_key' => 'article-1', 'eyebrow' => 'AI', 'title' => 'AI agents bước vào vận hành doanh nghiệp', 'description' => '', 'meta' => '7 phút đọc', 'value' => 'MyLabs Editorial', 'icon' => 'brain-circuit', 'url' => '', 'style' => 'article'],
            ['item_key' => 'article-2', 'eyebrow' => 'Cloud', 'title' => 'Cloud cost: tối ưu trước khi mở rộng', 'description' => '', 'meta' => '5 phút đọc', 'value' => 'MyLabs Editorial', 'icon' => 'cloud-cog', 'url' => '', 'style' => 'article'],
            ['item_key' => 'article-3', 'eyebrow' => 'Security', 'title' => 'Bảo mật dữ liệu trong thời đại GenAI', 'description' => '', 'meta' => '8 phút đọc', 'value' => 'MyLabs Editorial', 'icon' => 'shield-check', 'url' => '', 'style' => 'article'],
            ['item_key' => 'article-4', 'eyebrow' => 'Platform', 'title' => 'Mini App và cuộc đua trải nghiệm không cài đặt', 'description' => '', 'meta' => '6 phút đọc', 'value' => 'MyLabs Editorial', 'icon' => 'message-circle', 'url' => '', 'style' => 'article'],
        ],
        'case-studies' => [
            ['item_key' => 'spa-network', 'eyebrow' => 'Spa network', 'title' => 'Giảm 32% lịch hẹn bị bỏ', 'description' => 'Một luồng đặt lịch và nhắc lịch thống nhất trên Zalo Mini App.', 'meta' => '', 'value' => '+32%', 'icon' => 'calendar', 'url' => '', 'style' => 'case'],
            ['item_key' => 'data-platform', 'eyebrow' => 'Data platform', 'title' => 'Rút báo cáo từ 2 ngày còn 5 phút', 'description' => 'Chuẩn hóa KPI và tự động hóa pipeline dữ liệu đa nguồn.', 'meta' => '', 'value' => '5m', 'icon' => 'bar-chart-3', 'url' => '', 'style' => 'case'],
            ['item_key' => 'content-workflow', 'eyebrow' => 'Content workflow', 'title' => 'Giảm 41% thời gian xử lý nội dung', 'description' => 'Bộ công cụ trình duyệt giúp đội ngũ chuẩn hóa dữ liệu và văn bản nhanh hơn.', 'meta' => '', 'value' => '-41%', 'icon' => 'table-properties', 'url' => '', 'style' => 'case'],
        ],
    ];
}

/**
 * Overlay page-level admin fields over the registry fallback.
 */
function mylabs_overlay_page_admin_data(string $slug, array $fallback): array
{
    $post_id = mylabs_page_id($slug, $fallback);

    if ($post_id <= 0) {
        return $fallback;
    }

    $field_map = [
        'mylabs_page_group' => 'group',
        'mylabs_page_eyebrow' => 'eyebrow',
        'mylabs_page_title' => 'title',
        'mylabs_page_accent' => 'accent',
        'mylabs_page_description' => 'description',
        'mylabs_page_icon' => 'icon',
        'mylabs_page_cta' => 'cta',
        'mylabs_page_price' => 'price',
        'mylabs_page_billing_period' => 'billing_period',
    ];

    foreach ($field_map as $field => $key) {
        $fallback[$key] = mylabs_content_meta($post_id, $field, $fallback[$key] ?? '');
    }

    $overview_title = mylabs_content_meta($post_id, 'mylabs_page_overview_title', $fallback['overview'][0] ?? '');
    $overview_text = mylabs_content_meta($post_id, 'mylabs_page_overview_text', $fallback['overview'][1] ?? '');
    $fallback['overview'] = [$overview_title, $overview_text];

    $metrics = mylabs_content_meta($post_id, 'mylabs_page_metrics', []);
    $cards = mylabs_content_meta($post_id, 'mylabs_page_cards', []);
    $roadmap = mylabs_content_meta($post_id, 'mylabs_page_roadmap', []);

    if ($metrics) {
        $fallback['metrics'] = array_map(
            static fn(array $row): array => [(string) ($row['value'] ?? ''), (string) ($row['label'] ?? '')],
            $metrics
        );
    }

    if ($cards) {
        $fallback['cards'] = array_map(
            static fn(array $row): array => [(string) ($row['icon'] ?? 'circle'), (string) ($row['title'] ?? ''), (string) ($row['description'] ?? '')],
            $cards
        );
    }

    if ($roadmap) {
        $fallback['roadmap'] = array_values(array_filter(array_map(
            static fn(array $row): string => trim((string) ($row['step'] ?? '')),
            $roadmap
        )));
    }

    $item_defaults = mylabs_page_item_defaults()[$slug] ?? [];
    $fallback['items'] = mylabs_content_meta($post_id, 'mylabs_page_items', $item_defaults);

    return $fallback;
}

/**
 * Common secondary-page fields.
 *
 * @return array<int, \Carbon_Fields\Field\Field>
 */
function mylabs_secondary_page_fields(): array
{
    $field = \Carbon_Fields\Field::class;

    return [
        $field::make('text', 'mylabs_page_group', __('Nhóm trang', 'mylabs'))->set_width(33),
        $field::make('text', 'mylabs_page_eyebrow', __('Nhãn đầu trang', 'mylabs'))->set_width(33),
        $field::make('text', 'mylabs_page_icon', __('Lucide icon', 'mylabs'))->set_width(33),
        $field::make('text', 'mylabs_page_title', __('Tiêu đề chính', 'mylabs'))->set_width(50),
        $field::make('text', 'mylabs_page_accent', __('Phần tiêu đề nhấn màu', 'mylabs'))->set_width(50),
        $field::make('textarea', 'mylabs_page_description', __('Mô tả đầu trang', 'mylabs'))->set_rows(4),
        $field::make('text', 'mylabs_page_overview_title', __('Tiêu đề phần tổng quan', 'mylabs'))->set_width(50),
        $field::make('textarea', 'mylabs_page_overview_text', __('Nội dung tổng quan', 'mylabs'))->set_width(50)->set_rows(4),
        $field::make('complex', 'mylabs_page_metrics', __('Chỉ số nổi bật', 'mylabs'))
            ->set_max(6)
            ->add_fields([
                $field::make('text', 'value', __('Giá trị', 'mylabs'))->set_width(40),
                $field::make('text', 'label', __('Nhãn', 'mylabs'))->set_width(60),
            ]),
        $field::make('complex', 'mylabs_page_cards', __('Các thẻ nội dung', 'mylabs'))
            ->set_max(12)
            ->add_fields([
                $field::make('text', 'icon', __('Lucide icon', 'mylabs'))->set_width(25),
                $field::make('text', 'title', __('Tiêu đề', 'mylabs'))->set_width(75),
                $field::make('textarea', 'description', __('Mô tả', 'mylabs'))->set_rows(3),
            ]),
        $field::make('complex', 'mylabs_page_roadmap', __('Quy trình / Danh sách bước', 'mylabs'))
            ->set_max(12)
            ->add_fields([
                $field::make('text', 'step', __('Nội dung bước', 'mylabs')),
            ]),
        $field::make('complex', 'mylabs_page_items', __('Nội dung mở rộng của bố cục', 'mylabs'))
            ->set_layout('tabbed-horizontal')
            ->set_help_text(__('Dùng cho danh sách bài viết, dự án hoặc case study riêng của trang.', 'mylabs'))
            ->add_fields([
                $field::make('text', 'item_key', __('Mã nội dung', 'mylabs'))->set_width(20),
                $field::make('text', 'eyebrow', __('Nhãn nhỏ', 'mylabs'))->set_width(20),
                $field::make('text', 'title', __('Tiêu đề', 'mylabs'))->set_width(35),
                $field::make('text', 'style', __('Kiểu hiển thị', 'mylabs'))->set_width(25),
                $field::make('textarea', 'description', __('Mô tả', 'mylabs'))->set_rows(2),
                $field::make('text', 'meta', __('Thông tin phụ', 'mylabs'))->set_width(25),
                $field::make('text', 'value', __('Giá trị / Tác giả / CTA', 'mylabs'))->set_width(25),
                $field::make('text', 'icon', __('Icon', 'mylabs'))->set_width(20),
                $field::make('text', 'url', __('Liên kết', 'mylabs'))->set_width(30),
            ]),
        $field::make('text', 'mylabs_page_cta', __('Câu kêu gọi hành động', 'mylabs')),
        $field::make('text', 'mylabs_page_price', __('Giá hiển thị', 'mylabs'))->set_width(50),
        $field::make('text', 'mylabs_page_billing_period', __('Chu kỳ thanh toán', 'mylabs'))->set_width(50),
    ];
}

/**
 * Register all site, homepage and secondary-page fields.
 */
function mylabs_register_site_content_fields(): void
{
    if (
        ! class_exists(\Carbon_Fields\Container::class)
        || ! class_exists(\Carbon_Fields\Field::class)
    ) {
        return;
    }

    $container = \Carbon_Fields\Container::class;
    $field = \Carbon_Fields\Field::class;
    $defaults = mylabs_site_defaults();

    $container::make('theme_options', __('Nội dung website MyLabs', 'mylabs'))
        ->set_page_menu_title(__('Nội dung MyLabs', 'mylabs'))
        ->set_page_menu_position(3)
        ->add_tab(__('Thương hiệu & Liên hệ', 'mylabs'), [
            $field::make('text', 'mylabs_brand_primary', __('Tên thương hiệu – phần trắng', 'mylabs'))->set_width(50),
            $field::make('text', 'mylabs_brand_accent', __('Tên thương hiệu – phần màu cam', 'mylabs'))->set_width(50),
            $field::make('text', 'mylabs_header_cta_label', __('Nhãn nút Header', 'mylabs'))->set_width(50),
            $field::make('text', 'mylabs_header_cta_url', __('Liên kết nút Header', 'mylabs'))->set_width(50),
            $field::make('text', 'mylabs_contact_email', __('Email', 'mylabs'))->set_width(33),
            $field::make('text', 'mylabs_contact_phone', __('Điện thoại', 'mylabs'))->set_width(33),
            $field::make('text', 'mylabs_contact_address', __('Địa chỉ', 'mylabs'))->set_width(33),
        ])
        ->add_tab(__('Menu Header', 'mylabs'), [
            $field::make('html', 'mylabs_navigation_help')
                ->set_html('<p>Để tạo menu con, nhập <strong>Mã mục cha</strong> trùng với <strong>Mã mục</strong> của menu cấp trên. Có thể dùng URL đầy đủ, đường dẫn nội bộ hoặc anchor như <code>#tien-ich</code>.</p>'),
            $field::make('complex', 'mylabs_header_navigation', __('Các mục điều hướng', 'mylabs'))
                ->set_layout('tabbed-horizontal')
                ->add_fields([
                    $field::make('text', 'item_key', __('Mã mục', 'mylabs'))->set_width(25),
                    $field::make('text', 'parent_key', __('Mã mục cha', 'mylabs'))->set_width(25),
                    $field::make('text', 'label', __('Nhãn hiển thị', 'mylabs'))->set_width(25),
                    $field::make('text', 'url', __('Liên kết', 'mylabs'))->set_width(25),
                    $field::make('textarea', 'description', __('Mô tả menu con', 'mylabs'))->set_width(75)->set_rows(2),
                    $field::make('text', 'icon', __('Lucide icon', 'mylabs'))->set_width(25),
                ]),
        ])
        ->add_tab(__('Footer & Mạng xã hội', 'mylabs'), [
            $field::make('textarea', 'mylabs_footer_slogan', __('Slogan chân trang', 'mylabs'))->set_rows(3),
            $field::make('text', 'mylabs_footer_navigation_title', __('Tiêu đề cột Điều hướng', 'mylabs'))->set_width(25),
            $field::make('text', 'mylabs_footer_company_title', __('Tiêu đề cột Công ty', 'mylabs'))->set_width(25),
            $field::make('text', 'mylabs_footer_services_title', __('Tiêu đề cột Dịch vụ', 'mylabs'))->set_width(25),
            $field::make('text', 'mylabs_footer_projects_title', __('Tiêu đề cột Dự án', 'mylabs'))->set_width(25),
            $field::make('complex', 'mylabs_footer_links', __('Liên kết chân trang', 'mylabs'))
                ->set_layout('tabbed-horizontal')
                ->add_fields([
                    $field::make('select', 'column', __('Cột', 'mylabs'))
                        ->set_width(30)
                        ->set_options([
                            'navigation' => $defaults['footer_titles']['navigation'],
                            'company' => $defaults['footer_titles']['company'],
                            'services' => $defaults['footer_titles']['services'],
                            'projects' => $defaults['footer_titles']['projects'],
                        ]),
                    $field::make('text', 'label', __('Nhãn', 'mylabs'))->set_width(35),
                    $field::make('text', 'url', __('Liên kết', 'mylabs'))->set_width(35),
                ]),
            $field::make('complex', 'mylabs_social_links', __('Mạng xã hội', 'mylabs'))
                ->set_layout('tabbed-horizontal')
                ->add_fields([
                    $field::make('text', 'label', __('Tên', 'mylabs'))->set_width(30),
                    $field::make('text', 'url', __('Liên kết', 'mylabs'))->set_width(45),
                    $field::make('text', 'icon', __('Icon', 'mylabs'))->set_width(25),
                ]),
            $field::make('text', 'mylabs_footer_copyright', __('Bản quyền – dùng {year} cho năm hiện tại', 'mylabs')),
            $field::make('text', 'mylabs_footer_privacy_label', __('Nhãn chính sách', 'mylabs'))->set_width(25),
            $field::make('text', 'mylabs_footer_privacy_url', __('Liên kết chính sách', 'mylabs'))->set_width(25),
            $field::make('text', 'mylabs_footer_terms_label', __('Nhãn điều khoản', 'mylabs'))->set_width(25),
            $field::make('text', 'mylabs_footer_terms_url', __('Liên kết điều khoản', 'mylabs'))->set_width(25),
        ])
        ->add_tab(__('Form liên hệ', 'mylabs'), [
            $field::make('text', 'mylabs_contact_form_facebook_name', __('Tên Facebook hiển thị', 'mylabs')),
            $field::make('textarea', 'mylabs_contact_form_privacy_text', __('Thông báo bảo mật', 'mylabs'))->set_rows(3),
            $field::make('text', 'mylabs_contact_form_eyebrow', __('Nhãn form', 'mylabs'))->set_width(50),
            $field::make('text', 'mylabs_contact_form_title', __('Tiêu đề form', 'mylabs'))->set_width(50),
            $field::make('textarea', 'mylabs_contact_form_success', __('Thông báo gửi thành công', 'mylabs'))->set_rows(2),
            $field::make('textarea', 'mylabs_contact_form_invalid', __('Thông báo dữ liệu chưa hợp lệ', 'mylabs'))->set_rows(2),
            $field::make('textarea', 'mylabs_contact_form_error', __('Thông báo lỗi gửi form', 'mylabs'))->set_rows(2),
            $field::make('text', 'mylabs_contact_form_name_label', __('Nhãn Họ tên', 'mylabs'))->set_width(25),
            $field::make('text', 'mylabs_contact_form_name_placeholder', __('Gợi ý Họ tên', 'mylabs'))->set_width(25),
            $field::make('text', 'mylabs_contact_form_email_label', __('Nhãn Email', 'mylabs'))->set_width(25),
            $field::make('text', 'mylabs_contact_form_email_placeholder', __('Gợi ý Email', 'mylabs'))->set_width(25),
            $field::make('text', 'mylabs_contact_form_phone_label', __('Nhãn Điện thoại', 'mylabs'))->set_width(25),
            $field::make('text', 'mylabs_contact_form_phone_placeholder', __('Gợi ý Điện thoại', 'mylabs'))->set_width(25),
            $field::make('text', 'mylabs_contact_form_service_label', __('Nhãn Dịch vụ', 'mylabs'))->set_width(25),
            $field::make('text', 'mylabs_contact_form_message_label', __('Nhãn Nội dung', 'mylabs'))->set_width(25),
            $field::make('textarea', 'mylabs_contact_form_message_placeholder', __('Gợi ý Nội dung', 'mylabs'))->set_rows(2),
            $field::make('text', 'mylabs_contact_form_submit_label', __('Nhãn nút gửi', 'mylabs')),
            $field::make('complex', 'mylabs_contact_form_services', __('Danh sách dịch vụ lựa chọn', 'mylabs'))
                ->set_max(12)
                ->add_fields([
                    $field::make('text', 'label', __('Tên dịch vụ', 'mylabs')),
                ]),
        ]);

    $front_id = mylabs_home_page_id();
    $home_container = $container::make('post_meta', __('Nội dung Landing Page MyLabs', 'mylabs'))
        ->set_context('normal')
        ->set_priority('high');

    if ($front_id > 0) {
        $home_container->where('post_id', '=', $front_id);
    } else {
        $home_container->where('post_type', '=', 'page');
    }

    $home_container
        ->add_tab(__('Hero', 'mylabs'), [
            $field::make('text', 'mylabs_home_hero_badge', __('Nhãn nhỏ', 'mylabs')),
            $field::make('text', 'mylabs_home_hero_title', __('Tiêu đề', 'mylabs'))->set_width(50),
            $field::make('text', 'mylabs_home_hero_accent', __('Tiêu đề nhấn màu', 'mylabs'))->set_width(50),
            $field::make('textarea', 'mylabs_home_hero_description', __('Mô tả', 'mylabs'))->set_rows(3),
            $field::make('text', 'mylabs_home_hero_primary_label', __('Nút chính', 'mylabs'))->set_width(25),
            $field::make('text', 'mylabs_home_hero_primary_url', __('Liên kết nút chính', 'mylabs'))->set_width(25),
            $field::make('text', 'mylabs_home_hero_secondary_label', __('Nút phụ', 'mylabs'))->set_width(25),
            $field::make('text', 'mylabs_home_hero_secondary_url', __('Liên kết nút phụ', 'mylabs'))->set_width(25),
            $field::make('text', 'mylabs_home_hero_code_label', __('Nhãn Code', 'mylabs'))->set_width(20),
            $field::make('text', 'mylabs_home_hero_metric_label', __('Nhãn chỉ số', 'mylabs'))->set_width(20),
            $field::make('text', 'mylabs_home_hero_metric_value', __('Giá trị chỉ số', 'mylabs'))->set_width(20),
            $field::make('text', 'mylabs_home_hero_status_label', __('Nhãn trạng thái', 'mylabs'))->set_width(20),
            $field::make('text', 'mylabs_home_hero_status_value', __('Giá trị trạng thái', 'mylabs'))->set_width(20),
            $field::make('complex', 'mylabs_home_hero_values', __('Giá trị cốt lõi dưới Hero', 'mylabs'))
                ->set_max(6)
                ->add_fields([
                    $field::make('text', 'icon', __('Icon', 'mylabs'))->set_width(20),
                    $field::make('text', 'title', __('Tiêu đề', 'mylabs'))->set_width(30),
                    $field::make('textarea', 'text', __('Mô tả', 'mylabs'))->set_width(50)->set_rows(2),
                ]),
        ])
        ->add_tab(__('Dịch vụ', 'mylabs'), [
            $field::make('text', 'mylabs_home_services_eyebrow', __('Nhãn nhỏ', 'mylabs')),
            $field::make('text', 'mylabs_home_services_title', __('Tiêu đề', 'mylabs'))->set_width(50),
            $field::make('text', 'mylabs_home_services_accent', __('Tiêu đề nhấn màu', 'mylabs'))->set_width(50),
            $field::make('textarea', 'mylabs_home_services_description', __('Mô tả', 'mylabs'))->set_rows(3),
            $field::make('text', 'mylabs_home_services_card_cta', __('Nhãn liên kết trên thẻ', 'mylabs')),
        ])
        ->add_tab(__('Câu chuyện', 'mylabs'), [
            $field::make('text', 'mylabs_home_story_eyebrow', __('Nhãn nhỏ', 'mylabs')),
            $field::make('text', 'mylabs_home_story_title', __('Tiêu đề', 'mylabs'))->set_width(50),
            $field::make('text', 'mylabs_home_story_accent', __('Tiêu đề nhấn màu', 'mylabs'))->set_width(50),
            $field::make('textarea', 'mylabs_home_story_body_primary', __('Đoạn mô tả 1', 'mylabs'))->set_rows(3),
            $field::make('textarea', 'mylabs_home_story_body_secondary', __('Đoạn mô tả 2', 'mylabs'))->set_rows(3),
            $field::make('text', 'mylabs_home_story_link_label', __('Nhãn liên kết', 'mylabs'))->set_width(50),
            $field::make('text', 'mylabs_home_story_link_url', __('Đường dẫn', 'mylabs'))->set_width(50),
            $field::make('text', 'mylabs_home_story_pipeline_label', __('Nhãn sơ đồ', 'mylabs'))->set_width(50),
            $field::make('text', 'mylabs_home_story_pipeline_status', __('Trạng thái sơ đồ', 'mylabs'))->set_width(50),
            $field::make('complex', 'mylabs_home_story_nodes', __('Các bước sơ đồ', 'mylabs'))
                ->set_max(3)
                ->add_fields([
                    $field::make('text', 'icon', __('Icon', 'mylabs'))->set_width(20),
                    $field::make('text', 'title', __('Tiêu đề', 'mylabs'))->set_width(30),
                    $field::make('text', 'text', __('Mô tả', 'mylabs'))->set_width(50),
                ]),
            $field::make('complex', 'mylabs_home_story_results', __('Kết quả', 'mylabs'))
                ->set_max(3)
                ->add_fields([
                    $field::make('text', 'value', __('Giá trị', 'mylabs'))->set_width(50),
                    $field::make('text', 'label', __('Nhãn', 'mylabs'))->set_width(50),
                ]),
        ])
        ->add_tab(__('Quy trình', 'mylabs'), [
            $field::make('text', 'mylabs_home_process_eyebrow', __('Nhãn nhỏ', 'mylabs')),
            $field::make('text', 'mylabs_home_process_title', __('Tiêu đề', 'mylabs'))->set_width(50),
            $field::make('text', 'mylabs_home_process_accent', __('Tiêu đề nhấn màu', 'mylabs'))->set_width(50),
            $field::make('textarea', 'mylabs_home_process_description', __('Mô tả', 'mylabs'))->set_rows(3),
            $field::make('complex', 'mylabs_home_process_steps', __('Các bước', 'mylabs'))
                ->set_max(8)
                ->add_fields([
                    $field::make('text', 'number', __('Số', 'mylabs'))->set_width(15),
                    $field::make('text', 'icon', __('Icon', 'mylabs'))->set_width(20),
                    $field::make('text', 'title', __('Tiêu đề', 'mylabs'))->set_width(25),
                    $field::make('textarea', 'text', __('Mô tả', 'mylabs'))->set_width(40)->set_rows(2),
                ]),
        ])
        ->add_tab(__('Sản phẩm', 'mylabs'), [
            $field::make('text', 'mylabs_home_portfolio_eyebrow', __('Nhãn nhỏ', 'mylabs')),
            $field::make('text', 'mylabs_home_portfolio_title', __('Tiêu đề', 'mylabs'))->set_width(50),
            $field::make('text', 'mylabs_home_portfolio_accent', __('Tiêu đề nhấn màu', 'mylabs'))->set_width(50),
            $field::make('textarea', 'mylabs_home_portfolio_description', __('Mô tả', 'mylabs'))->set_rows(3),
            $field::make('text', 'mylabs_home_portfolio_link_label', __('Nhãn xem tất cả', 'mylabs'))->set_width(50),
            $field::make('text', 'mylabs_home_portfolio_link_url', __('Liên kết xem tất cả', 'mylabs'))->set_width(50),
            $field::make('complex', 'mylabs_home_portfolio_cards', __('Thẻ sản phẩm', 'mylabs'))
                ->set_max(6)
                ->add_fields([
                    $field::make('select', 'variant', __('Kiểu mockup', 'mylabs'))->set_width(20)->set_options(['dashboard' => 'Dashboard', 'mobile' => 'Mobile']),
                    $field::make('text', 'eyebrow', __('Nhãn', 'mylabs'))->set_width(25),
                    $field::make('text', 'title', __('Tiêu đề', 'mylabs'))->set_width(30),
                    $field::make('text', 'window_label', __('Nhãn trong mockup', 'mylabs'))->set_width(25),
                    $field::make('textarea', 'description', __('Mô tả', 'mylabs'))->set_width(70)->set_rows(2),
                    $field::make('text', 'url', __('Liên kết', 'mylabs'))->set_width(30),
                ]),
        ])
        ->add_tab(__('Tiện ích', 'mylabs'), [
            $field::make('text', 'mylabs_home_utilities_eyebrow', __('Nhãn nhỏ', 'mylabs')),
            $field::make('text', 'mylabs_home_utilities_title', __('Tiêu đề', 'mylabs'))->set_width(50),
            $field::make('text', 'mylabs_home_utilities_accent', __('Tiêu đề nhấn màu', 'mylabs'))->set_width(50),
            $field::make('textarea', 'mylabs_home_utilities_description', __('Mô tả', 'mylabs'))->set_rows(3),
            $field::make('complex', 'mylabs_home_utility_tools', __('Bốn công cụ', 'mylabs'))
                ->set_max(4)
                ->add_fields([
                    $field::make('select', 'tool_key', __('Công cụ', 'mylabs'))->set_width(20)->set_options([
                        'password' => 'Mật khẩu',
                        'slug' => 'Slug',
                        'json' => 'JSON',
                        'counter' => 'Đếm văn bản',
                    ]),
                    $field::make('text', 'icon', __('Icon', 'mylabs'))->set_width(20),
                    $field::make('text', 'title', __('Tiêu đề', 'mylabs'))->set_width(30),
                    $field::make('textarea', 'description', __('Mô tả', 'mylabs'))->set_width(30)->set_rows(2),
                    $field::make('text', 'primary_label', __('Nhãn nhập liệu 1', 'mylabs'))->set_width(25),
                    $field::make('text', 'secondary_label', __('Nhãn nhập liệu 2', 'mylabs'))->set_width(25),
                    $field::make('text', 'primary_button', __('Nút chính', 'mylabs'))->set_width(25),
                    $field::make('text', 'secondary_button', __('Nút phụ', 'mylabs'))->set_width(25),
                    $field::make('text', 'placeholder', __('Placeholder', 'mylabs')),
                ]),
            $field::make('text', 'mylabs_home_utilities_stat_characters', __('Nhãn Ký tự', 'mylabs'))->set_width(25),
            $field::make('text', 'mylabs_home_utilities_stat_no_spaces', __('Nhãn Không khoảng trắng', 'mylabs'))->set_width(25),
            $field::make('text', 'mylabs_home_utilities_stat_words', __('Nhãn Từ', 'mylabs'))->set_width(25),
            $field::make('text', 'mylabs_home_utilities_stat_lines', __('Nhãn Dòng', 'mylabs'))->set_width(25),
        ])
        ->add_tab(__('CTA cuối trang', 'mylabs'), [
            $field::make('text', 'mylabs_home_cta_eyebrow', __('Nhãn nhỏ', 'mylabs')),
            $field::make('text', 'mylabs_home_cta_title', __('Tiêu đề', 'mylabs'))->set_width(50),
            $field::make('text', 'mylabs_home_cta_accent', __('Tiêu đề nhấn màu', 'mylabs'))->set_width(50),
            $field::make('textarea', 'mylabs_home_cta_description', __('Mô tả', 'mylabs'))->set_rows(3),
            $field::make('text', 'mylabs_home_cta_button_label', __('Nhãn nút', 'mylabs'))->set_width(50),
            $field::make('text', 'mylabs_home_cta_button_url', __('Liên kết nút', 'mylabs'))->set_width(50),
        ]);

    $excluded_ids = array_filter([
        $front_id,
        mylabs_page_id('dich-vu-so', ['group' => 'Dịch vụ']),
        mylabs_page_id('zalo-mini-app', ['group' => 'Dịch vụ']),
        mylabs_page_id('ai-du-lieu', ['group' => 'Dịch vụ']),
        mylabs_page_id('server-hosting', ['group' => 'Dịch vụ']),
    ]);

    $page_container = $container::make('post_meta', __('Nội dung trang MyLabs', 'mylabs'))
        ->where('post_type', '=', 'page')
        ->set_context('normal')
        ->set_priority('high');

    if ($excluded_ids) {
        $page_container->where('post_id', 'NOT IN', array_values($excluded_ids));
    }

    $page_container->add_fields(mylabs_secondary_page_fields());
}
add_action('carbon_fields_register_fields', 'mylabs_register_site_content_fields');
