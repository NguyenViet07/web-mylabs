<?php
/**
 * Content registry for MyLabs secondary pages.
 *
 * A single registry keeps the WordPress template and local preview routes
 * consistent without duplicating page markup.
 *
 * @package MyLabs
 */

declare(strict_types=1);

if (! function_exists('mylabs_page_registry')) {
    function mylabs_page_registry(): array
    {
        return [
            'gioi-thieu' => [
                'group'       => 'Giới thiệu',
                'eyebrow'     => 'Câu chuyện & Sứ mệnh',
                'title'       => 'Công nghệ có mục đích.',
                'accent'      => 'Giá trị có chiều sâu.',
                'description' => 'MyLabs được xây dựng với niềm tin rằng một sản phẩm số tốt phải giải quyết đúng vấn đề, vận hành bền vững và tạo ra giá trị có thể đo lường.',
                'icon'        => 'building-2',
                'metrics'     => [['2019', 'Khởi nguồn'], ['40+', 'Sản phẩm'], ['12', 'Lĩnh vực']],
                'overview'    => ['Từ một tia lửa đến sản phẩm có sức sống', 'Chúng tôi kết hợp tư duy sản phẩm, thiết kế trải nghiệm và kỹ thuật phần mềm để biến những bài toán phức tạp thành giải pháp rõ ràng. Sứ mệnh của MyLabs là giúp doanh nghiệp làm chủ công nghệ, tăng tốc đổi mới và xây dựng năng lực số dài hạn.'],
                'cards'       => [
                    ['lightbulb', 'Bắt đầu từ vấn đề thật', 'Mỗi dự án được khởi động bằng việc hiểu người dùng, mục tiêu và bối cảnh vận hành.'],
                    ['code-2', 'Kỹ thuật phục vụ sản phẩm', 'Kiến trúc, hiệu năng và bảo mật luôn gắn với giá trị kinh doanh cần đạt được.'],
                    ['users', 'Đồng hành sau bàn giao', 'MyLabs tiếp tục đo lường, tối ưu và phát triển sản phẩm cùng đội ngũ của khách hàng.'],
                ],
                'roadmap'     => ['Lắng nghe bài toán', 'Định hình cơ hội', 'Xây dựng giải pháp', 'Tạo giá trị bền vững'],
                'cta'         => 'Cùng MyLabs viết chương tiếp theo cho ý tưởng của bạn.',
            ],
            'doi-ngu' => [
                'group'       => 'Giới thiệu',
                'eyebrow'     => 'Đội ngũ nhân sự',
                'title'       => 'Những người làm sản phẩm.',
                'accent'      => 'Cùng một tiêu chuẩn.',
                'description' => 'Một đội ngũ đa chuyên môn gồm product, UX/UI, engineering và data cùng làm việc trong một quy trình minh bạch.',
                'icon'        => 'users',
                'metrics'     => [['4', 'Năng lực lõi'], ['100%', 'Ownership'], ['1', 'Đội ngũ chung']],
                'overview'    => ['Đa chuyên môn, chung một mục tiêu', 'MyLabs tổ chức đội ngũ theo từng product squad nhỏ gọn. Mỗi thành viên hiểu mục tiêu kinh doanh, chủ động trao đổi và chịu trách nhiệm đến cùng với chất lượng đầu ra.'],
                'cards'       => [
                    ['lightbulb', 'Product & Strategy', 'Phân tích nhu cầu, xác định ưu tiên và xây dựng roadmap có khả năng thực thi.'],
                    ['pen-tool', 'UX/UI Design', 'Thiết kế trải nghiệm trực quan, có hệ thống và phù hợp hành vi người dùng Việt Nam.'],
                    ['terminal', 'Engineering & Data', 'Phát triển frontend, backend, cloud, AI và dữ liệu theo tiêu chuẩn hiện đại.'],
                ],
                'roadmap'     => ['Tôn trọng chuyên môn', 'Giao tiếp trực tiếp', 'Phản biện bằng dữ liệu', 'Cam kết với kết quả'],
                'cta'         => 'Bạn cần một đội ngũ cùng chịu trách nhiệm với sản phẩm?',
            ],
            'van-hoa' => [
                'group'       => 'Giới thiệu',
                'eyebrow'     => 'Văn hóa & Giá trị cốt lõi',
                'title'       => 'Làm hết mình.',
                'accent'      => 'Phát triển có kỷ luật.',
                'description' => 'Văn hóa MyLabs cân bằng giữa tốc độ, tinh thần thử nghiệm và tiêu chuẩn kỹ thuật cần thiết để sản phẩm đi đường dài.',
                'icon'        => 'heart-handshake',
                'metrics'     => [['01', 'Thẳng thắn'], ['02', 'Chủ động'], ['03', 'Học hỏi']],
                'overview'    => ['Môi trường để ý tưởng tốt được cất tiếng', 'Chúng tôi tin rằng chất lượng đến từ những cuộc trao đổi cởi mở. Mọi thành viên đều có quyền đặt câu hỏi, đề xuất cách tốt hơn và học từ kết quả thực tế.'],
                'cards'       => [
                    ['heart-handshake', 'Tin cậy', 'Nói rõ điều có thể làm, chủ động báo sớm rủi ro và giữ cam kết đã thống nhất.'],
                    ['search', 'Tò mò', 'Không chấp nhận câu trả lời đầu tiên; luôn tìm nguyên nhân và cơ hội cải tiến.'],
                    ['rocket', 'Tiến bộ', 'Chia nhỏ mục tiêu, giao hàng đều đặn và tốt hơn sau mỗi vòng phản hồi.'],
                ],
                'roadmap'     => ['Hiểu trước khi làm', 'Đơn giản hóa vấn đề', 'Đo lường kết quả', 'Chia sẻ điều học được'],
                'cta'         => 'Cùng xây một mối quan hệ hợp tác thẳng thắn và hiệu quả.',
            ],
            'dich-vu-so' => [
                'group'       => 'Dịch vụ',
                'eyebrow'     => 'Web · Mobile · Software',
                'title'       => 'Phần mềm được thiết kế để',
                'accent'      => 'tăng trưởng.',
                'description' => 'Từ MVP đến hệ thống doanh nghiệp, MyLabs thiết kế và phát triển sản phẩm số nhanh, ổn định, bảo mật và dễ mở rộng.',
                'icon'        => 'code-2',
                'metrics'     => [['Web', 'Responsive'], ['App', 'Cross-platform'], ['API', 'Sẵn sàng tích hợp']],
                'overview'    => ['Một quy trình phát triển xuyên suốt', 'Đội ngũ MyLabs đồng hành từ discovery, UX/UI, kiến trúc hệ thống đến lập trình, kiểm thử, triển khai và tối ưu sau khi sản phẩm đi vào vận hành.'],
                'cards'       => [
                    ['layout-dashboard', 'Web Application', 'Dashboard, portal và nền tảng nghiệp vụ có tốc độ cao, dễ sử dụng.'],
                    ['message-circle', 'Mobile Application', 'Ứng dụng iOS, Android và cross-platform nhất quán với hệ sinh thái hiện có.'],
                    ['table-properties', 'Phần mềm theo yêu cầu', 'Công cụ nội bộ và nền tảng nghiệp vụ được thiết kế theo nhu cầu sử dụng thực tế.'],
                ],
                'roadmap'     => ['Discovery & Scope', 'UX/UI & Prototype', 'Development & QA', 'Launch & Optimize'],
                'cta'         => 'Biến yêu cầu nghiệp vụ thành một sản phẩm dễ dùng và dễ phát triển.',
            ],
            'zalo-mini-app' => [
                'group'       => 'Dịch vụ',
                'eyebrow'     => 'Zalo Mini App',
                'title'       => 'Chạm khách hàng ngay trong',
                'accent'      => 'hệ sinh thái Zalo.',
                'description' => 'Xây dựng Mini App nhẹ, nhanh và liền mạch cho bán hàng, đặt lịch, chăm sóc khách hàng và chương trình thành viên.',
                'icon'        => 'message-circle',
                'metrics'     => [['0', 'Lượt cài đặt'], ['1 chạm', 'Truy cập'], ['OA', 'Kết nối sẵn']],
                'overview'    => ['Rút ngắn hành trình từ quan tâm đến hành động', 'MyLabs kết nối Mini App với Zalo OA, thanh toán và hệ thống đặt lịch để doanh nghiệp phục vụ khách hàng trên một kênh quen thuộc.'],
                'cards'       => [
                    ['calendar', 'Đặt lịch & dịch vụ', 'Khách hàng chọn dịch vụ, nhân viên và khung giờ trong vài thao tác.'],
                    ['gift', 'Loyalty & ưu đãi', 'Quản lý điểm, hạng thành viên, voucher và chiến dịch cá nhân hóa.'],
                    ['table-properties', 'Kết nối vận hành', 'Đồng bộ dữ liệu khách hàng, đơn hàng và lịch sử tương tác về hệ thống trung tâm.'],
                ],
                'roadmap'     => ['Xác định use case', 'Thiết kế Mini App', 'Tích hợp Zalo API', 'Kiểm duyệt & vận hành'],
                'cta'         => 'Đưa dịch vụ của bạn đến gần hơn với hàng triệu người dùng Zalo.',
            ],
            'ai-du-lieu' => [
                'group'       => 'Dịch vụ',
                'eyebrow'     => 'AI & Dữ liệu',
                'title'       => 'Biến dữ liệu thành',
                'accent'      => 'quyết định tốt hơn.',
                'description' => 'Tổ chức dữ liệu, tự động hóa quy trình và ứng dụng AI vào những điểm tạo ra hiệu quả thực tế cho doanh nghiệp.',
                'icon'        => 'brain-circuit',
                'metrics'     => [['24/7', 'Tự động hóa'], ['1 nguồn', 'Dữ liệu chuẩn'], ['Realtime', 'Insight']],
                'overview'    => ['AI bắt đầu từ dữ liệu đúng', 'Chúng tôi đánh giá chất lượng dữ liệu, thiết kế pipeline, xây dashboard và triển khai các mô hình AI vừa đủ cho bài toán thay vì chạy theo công nghệ.'],
                'cards'       => [
                    ['bar-chart-3', 'Data Platform', 'Thu thập, chuẩn hóa và trực quan hóa dữ liệu từ nhiều hệ thống.'],
                    ['brain-circuit', 'AI Automation', 'Phân loại, trích xuất, gợi ý và tự động hóa những tác vụ có khối lượng lớn.'],
                    ['shield-check', 'Data Governance', 'Phân quyền, theo dõi nguồn dữ liệu và bảo vệ thông tin quan trọng.'],
                ],
                'roadmap'     => ['Audit dữ liệu', 'Ưu tiên use case', 'Pilot có đo lường', 'Mở rộng an toàn'],
                'cta'         => 'Bắt đầu với một bài toán AI đủ nhỏ để chứng minh giá trị.',
            ],
            'server-hosting' => [
                'group'       => 'Dịch vụ',
                'eyebrow'     => 'Server Hosting',
                'title'       => 'Không gian vận hành',
                'accent'      => 'ổn định cho website.',
                'description' => 'Gói hosting MyLabs dành cho nhu cầu triển khai website với dung lượng SSD rõ ràng, băng thông không giới hạn và chi phí theo năm.',
                'icon'        => 'cloud-cog',
                'price'       => '2.200.000đ',
                'billing_period' => 'năm',
                'metrics'     => [['3GB', 'SSD'], ['Không giới hạn', 'Băng thông'], ['12 tháng', 'Chu kỳ']],
                'overview'    => ['Một gói dịch vụ, thông số minh bạch', 'MyLabs hiện cung cấp một gói Server Hosting với mức phí 2.200.000đ mỗi năm. Gói bao gồm 3GB SSD và băng thông không giới hạn. Các yêu cầu kỹ thuật khác sẽ được xác nhận trực tiếp trước khi đăng ký.'],
                'cards'       => [
                    ['package-open', '3GB SSD', 'Dung lượng lưu trữ SSD dành cho dữ liệu và mã nguồn website.'],
                    ['refresh-cw', 'Băng thông không giới hạn', 'Không giới hạn lưu lượng truyền tải theo thông tin của gói dịch vụ.'],
                    ['calendar', 'Thanh toán theo năm', 'Chu kỳ dịch vụ 12 tháng với mức phí 2.200.000đ.'],
                ],
                'roadmap'     => ['Tiếp nhận nhu cầu', 'Xác nhận cấu hình', 'Khởi tạo hosting', 'Bàn giao sử dụng'],
                'cta'         => 'Đăng ký gói Server Hosting 2.200.000đ/năm cùng MyLabs.',
            ],
            'lien-he' => [
                'group'       => 'Liên hệ',
                'eyebrow'     => 'Bắt đầu dự án',
                'title'       => 'Hãy kể MyLabs nghe',
                'accent'      => 'về ý tưởng của bạn.',
                'description' => 'Chia sẻ mục tiêu, bài toán hoặc sản phẩm bạn đang muốn xây dựng. MyLabs sẽ tiếp nhận thông tin và cùng bạn xác định bước tiếp theo phù hợp.',
                'icon'        => 'mail',
                'metrics'     => [['01', 'Chia sẻ nhu cầu'], ['02', 'Trao đổi giải pháp'], ['03', 'Bắt đầu dự án']],
                'overview'    => ['Một cuộc trao đổi rõ ràng để bắt đầu', 'Bạn không cần chuẩn bị một tài liệu hoàn chỉnh. Hãy cho MyLabs biết bối cảnh, mục tiêu và điều đang khiến bạn băn khoăn; đội ngũ sẽ cùng làm rõ phạm vi cần thiết.'],
                'cards'       => [
                    ['message-circle', 'Chia sẻ bài toán', 'Mô tả nhu cầu, người dùng và kết quả bạn muốn đạt được.'],
                    ['lightbulb', 'Nhận định hướng', 'Cùng xác định hướng tiếp cận, phạm vi và ưu tiên phù hợp.'],
                    ['rocket', 'Khởi động dự án', 'Thống nhất bước đầu tiên và cách phối hợp minh bạch.'],
                ],
                'roadmap'     => ['Gửi thông tin', 'MyLabs tiếp nhận', 'Trao đổi chi tiết', 'Thống nhất bước tiếp theo'],
                'cta'         => 'Bắt đầu cuộc trao đổi về sản phẩm của bạn.',
            ],
            'du-an' => [
                'group'       => 'Dự án',
                'eyebrow'     => 'Tất cả dự án',
                'title'       => 'Sản phẩm thực tế.',
                'accent'      => 'Giá trị có thể nhìn thấy.',
                'description' => 'Tuyển chọn các nền tảng dữ liệu, ứng dụng theo ngành và hệ thống quản lý được MyLabs thiết kế từ bài toán vận hành thực tế.',
                'icon'        => 'folder-kanban',
                'metrics'     => [['40+', 'Sản phẩm'], ['12', 'Lĩnh vực'], ['2', 'Nhóm giải pháp']],
                'overview'    => ['Một danh mục, nhiều bài toán kinh doanh', 'Mỗi dự án là sự kết hợp giữa hiểu biết ngành, thiết kế sản phẩm và năng lực kỹ thuật. Chúng tôi ưu tiên kết quả vận hành thay vì số lượng tính năng.'],
                'cards'       => [
                    ['bar-chart-3', 'Data & Analytics', 'Nền tảng tổng hợp dữ liệu và dashboard điều hành theo thời gian thực.'],
                    ['calendar', 'Spa & Giáo dục', 'Ứng dụng đặt lịch, quản lý học viên, khách hàng và chăm sóc đa kênh.'],
                ],
                'roadmap'     => ['Bài toán rõ ràng', 'Trải nghiệm phù hợp', 'Kiến trúc mở rộng', 'Kết quả đo lường'],
                'cta'         => 'Khám phá cách MyLabs biến yêu cầu đặc thù thành lợi thế vận hành.',
            ],
            'data-analytics' => [
                'group'       => 'Dự án',
                'eyebrow'     => 'Nền tảng Data & Analytics',
                'title'       => 'Một bức tranh dữ liệu.',
                'accent'      => 'Một nguồn sự thật.',
                'description' => 'Hợp nhất dữ liệu kinh doanh từ nhiều nguồn thành dashboard trực quan, đáng tin cậy và có thể hành động.',
                'icon'        => 'bar-chart-3',
                'metrics'     => [['12+', 'Nguồn dữ liệu'], ['5 phút', 'Cập nhật'], ['30%', 'Giảm báo cáo tay']],
                'overview'    => ['Từ bảng tính rời rạc đến trung tâm điều hành', 'Giải pháp thu thập dữ liệu bán hàng, marketing và vận hành; chuẩn hóa chỉ số; sau đó cung cấp dashboard phù hợp từng vai trò.'],
                'cards'       => [
                    ['bar-chart-3', 'Executive Dashboard', 'Tổng quan KPI, xu hướng và cảnh báo dành cho ban lãnh đạo.'],
                    ['table-properties', 'Data Pipeline', 'Đồng bộ dữ liệu tự động từ hệ thống bán hàng, quảng cáo và tệp nội bộ.'],
                    ['shield-check', 'Phân quyền dữ liệu', 'Mỗi bộ phận nhìn thấy đúng phạm vi thông tin được phép sử dụng.'],
                ],
                'roadmap'     => ['Chuẩn hóa KPI', 'Kết nối nguồn dữ liệu', 'Thiết kế dashboard', 'Vận hành & cải tiến'],
                'cta'         => 'Đưa quyết định kinh doanh về cùng một nguồn dữ liệu đáng tin cậy.',
            ],
            'spa-giao-duc' => [
                'group'       => 'Dự án',
                'eyebrow'     => 'Ứng dụng Spa / Giáo dục',
                'title'       => 'Trải nghiệm ngành dọc.',
                'accent'      => 'Vận hành liền mạch.',
                'description' => 'Giải pháp được thiết kế theo hành trình thực tế của khách hàng, kỹ thuật viên, giáo viên và đội ngũ vận hành.',
                'icon'        => 'calendar',
                'metrics'     => [['24/7', 'Đặt lịch'], ['360°', 'Hồ sơ'], ['1 app', 'Đa chi nhánh']],
                'overview'    => ['Công nghệ vừa vặn với cách doanh nghiệp phục vụ', 'Nền tảng giúp quản lý lịch, lớp học, liệu trình, học viên, hội viên và doanh thu trong một trải nghiệm thống nhất.'],
                'cards'       => [
                    ['calendar', 'Lịch & nguồn lực', 'Sắp xếp phòng, lớp, nhân sự và nhắc lịch tự động để giảm bỏ hẹn.'],
                    ['users', 'Hồ sơ khách hàng', 'Theo dõi lịch sử dịch vụ, học tập, tương tác và nhu cầu cá nhân.'],
                    ['message-circle', 'Chăm sóc đa kênh', 'Kết nối Zalo Mini App, thông báo và chương trình thành viên.'],
                ],
                'roadmap'     => ['Chuẩn hóa dịch vụ', 'Thiết kế hành trình', 'Kết nối vận hành', 'Mở rộng chi nhánh'],
                'cta'         => 'Tạo một trải nghiệm số đúng với cách Spa hoặc trung tâm của bạn vận hành.',
            ],
            'tin-cong-nghe' => [
                'group'       => 'Blog',
                'eyebrow'     => 'Tin tức công nghệ',
                'title'       => 'Chuyển động mới.',
                'accent'      => 'Góc nhìn thực tiễn.',
                'description' => 'Những thay đổi đáng chú ý trong AI, cloud, nền tảng số và cách chúng tác động đến doanh nghiệp Việt Nam.',
                'icon'        => 'newspaper',
                'metrics'     => [['Hàng tuần', 'Cập nhật'], ['5 phút', 'Đọc nhanh'], ['Thực tế', 'Góc nhìn']],
                'overview'    => ['Theo dõi xu hướng mà không bị cuốn theo trào lưu', 'MyLabs chọn lọc tin tức dựa trên tác động thực tế, giải thích ngắn gọn bối cảnh và đề xuất điều doanh nghiệp nên chuẩn bị.'],
                'cards'       => [
                    ['brain-circuit', 'AI trong doanh nghiệp', 'Mô hình mới, use case mới và những yêu cầu về dữ liệu, bảo mật.'],
                    ['cloud-cog', 'Cloud & Platform', 'Cập nhật hạ tầng, chi phí và phương pháp vận hành hệ thống hiện đại.'],
                    ['shield-check', 'Security', 'Các rủi ro mới và biện pháp thiết thực để bảo vệ sản phẩm số.'],
                ],
                'roadmap'     => ['Tín hiệu mới', 'Bối cảnh ngành', 'Tác động kinh doanh', 'Hành động đề xuất'],
                'cta'         => 'Theo dõi công nghệ bằng một góc nhìn tỉnh táo và có chọn lọc.',
            ],
            'ai-software' => [
                'group'       => 'Blog',
                'eyebrow'     => 'Kiến thức AI & Software',
                'title'       => 'Kiến thức kỹ thuật.',
                'accent'      => 'Ngôn ngữ dễ hiểu.',
                'description' => 'Chia sẻ về kiến trúc phần mềm, dữ liệu, AI, UX và những lựa chọn kỹ thuật phía sau một sản phẩm bền vững.',
                'icon'        => 'book-open',
                'metrics'     => [['Deep dive', 'Chuyên sâu'], ['Code', 'Có ví dụ'], ['Team', 'Kinh nghiệm thật']],
                'overview'    => ['Từ kinh nghiệm dự án thành tri thức có thể áp dụng', 'Nội dung được viết bởi đội ngũ trực tiếp thiết kế và phát triển sản phẩm, tập trung vào quyết định, đánh đổi và bài học triển khai.'],
                'cards'       => [
                    ['code-2', 'Software Architecture', 'Thiết kế hệ thống dễ thay đổi, quan sát và mở rộng theo nhu cầu.'],
                    ['brain-circuit', 'Applied AI', 'Cách chọn mô hình, đánh giá chất lượng và đưa AI vào sản phẩm.'],
                    ['pen-tool', 'Product & UX', 'Chuyển insight người dùng thành luồng trải nghiệm rõ ràng.'],
                ],
                'roadmap'     => ['Vấn đề thực tế', 'Nguyên lý cốt lõi', 'Ví dụ triển khai', 'Checklist áp dụng'],
                'cta'         => 'Cùng học từ những quyết định kỹ thuật trong sản phẩm thực tế.',
            ],
            'case-studies' => [
                'group'       => 'Blog',
                'eyebrow'     => 'Case Studies',
                'title'       => 'Bài toán thật.',
                'accent'      => 'Kết quả thật.',
                'description' => 'Phân tích hành trình từ vấn đề, giả thuyết, thiết kế đến kết quả và bài học rút ra trong các dự án MyLabs.',
                'icon'        => 'briefcase-business',
                'metrics'     => [['Problem', 'Bối cảnh'], ['Solution', 'Cách làm'], ['Impact', 'Kết quả']],
                'overview'    => ['Không chỉ trưng bày màn hình đẹp', 'Mỗi case study giải thích vì sao một quyết định được đưa ra, điều gì đã thay đổi sau triển khai và những giới hạn cần tiếp tục cải thiện.'],
                'cards'       => [
                    ['search', 'Bối cảnh & thách thức', 'Mục tiêu, người dùng, quy trình cũ và ràng buộc của dự án.'],
                    ['code-2', 'Giải pháp & triển khai', 'Cách đội ngũ thiết kế, xây dựng và phối hợp để giảm rủi ro.'],
                    ['bar-chart-3', 'Kết quả & bài học', 'Chỉ số thay đổi, phản hồi người dùng và cơ hội phát triển tiếp theo.'],
                ],
                'roadmap'     => ['Khám phá', 'Giả thuyết', 'Thực thi', 'Đo lường'],
                'cta'         => 'Xem cách một ý tưởng được chuyển hóa thành kết quả có thể đo lường.',
            ],
        ];
    }
}

if (! function_exists('mylabs_page_data')) {
    function mylabs_page_data(string $slug): ?array
    {
        $registry = mylabs_page_registry();
        $page = $registry[$slug] ?? null;

        if (
            is_array($page)
            && 'Dịch vụ' === ($page['group'] ?? '')
            && function_exists('mylabs_overlay_service_data')
        ) {
            $page = mylabs_overlay_service_data($slug, $page);
        }

        if (is_array($page) && function_exists('mylabs_overlay_page_admin_data')) {
            $page = mylabs_overlay_page_admin_data($slug, $page);
        }

        return $page;
    }
}
