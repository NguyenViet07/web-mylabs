# MyLabs TailPress Theme

Landing page WordPress cho MyLabs, phát triển trên TailPress 5, Tailwind CSS 4 và Vite.

## Thành phần chính

- Header sticky, menu desktop dạng dropdown và menu mobile dạng accordion.
- Hero công nghệ, dịch vụ, câu chuyện thương hiệu, quy trình, sản phẩm và CTA.
- Bốn tiện ích chạy hoàn toàn trong trình duyệt: tạo mật khẩu, tạo slug tiếng Việt,
  format JSON và đếm ký tự/từ.
- Dark mode xanh đen, màu nhấn `#FF5722`, glassmorphism và circuit pattern.
- Responsive từ điện thoại đến màn hình desktop lớn.
- Lucide Icons được tree-shake để giảm kích thước bundle.

## Yêu cầu

- WordPress 6.2 trở lên
- PHP 8.0 trở lên
- Composer
- Node.js và pnpm

## Cài đặt theme

1. Đặt thư mục này tại `wp-content/themes/web`.
2. Chạy:

   ```bash
   composer install
   pnpm install
   pnpm build
   ```

3. Kích hoạt theme **MyLabs Technology** trong WordPress.
4. Vào **Settings > Reading**, chọn một trang tĩnh làm Homepage. Template
   `front-page.php` sẽ tự động hiển thị landing page.

Nếu đổi tên thư mục `web`, hãy cập nhật thuộc tính `base` trong
`vite.config.mjs` cho đúng đường dẫn theme mới.

## Biến môi trường

Sao chép `.env.example` thành `.env`, sau đó chỉnh các URL:

```dotenv
APP_ENV=local
MYLABS_SITE_URL=http://localhost:8080
MYLABS_CONTACT_URL=http://localhost:8080/lien-he
MYLABS_LOCAL_URL=http://localhost:8080
MYLABS_CONTACT_EMAIL=info@mylabs.vn

MYLABS_LINKEDIN_URL=https://www.linkedin.com/
MYLABS_FACEBOOK_URL=https://web.facebook.com/mylabs.vn
MYLABS_ZALO_URL=https://zalo.me/
MYLABS_DISCORD_URL=https://discord.com/

VITE_DEV_PORT=3000
VITE_DEV_ORIGIN=http://mylabs.test
VITE_THEME_BASE=/wp-content/themes/web/dist/
```

Các URL menu, dịch vụ, dự án và footer được tạo tự động từ
`MYLABS_SITE_URL`. Biến môi trường ở cấp hệ thống luôn được ưu tiên hơn giá trị
trong file `.env`. Khi triển khai website thật, sử dụng
`.env.production.example` làm mẫu để đổi URL về `https://mylabs.vn`.

## Trang phụ WordPress

Template `page.php` dùng nội dung trong `inc/page-content.php`. Trong WordPress
Admin, tạo các Page theo đúng slug dưới đây; các trang dịch vụ, dự án và blog có
thể đặt Page cha tương ứng để tạo URL phân cấp:

```text
gioi-thieu
doi-ngu
van-hoa
dich-vu/dich-vu-so
dich-vu/zalo-mini-app
dich-vu/ai-du-lieu
dich-vu/server-hosting
lien-he
du-an
du-an/data-analytics
du-an/spa-giao-duc
blog/tin-cong-nghe
blog/ai-software
blog/case-studies
```

Local preview router đã hỗ trợ trực tiếp toàn bộ các URL này mà không cần cơ sở
dữ liệu WordPress.

## Quản trị dữ liệu dịch vụ

Theme sử dụng `johnbillion/extended-cpts` để tạo mục **Dịch vụ** trong
WordPress Admin và `htmlburger/carbon-fields` để tạo các trường nhập liệu.

1. Vào **Dịch vụ > Thêm mới**.
2. Chọn **Vị trí hiển thị** tương ứng với dịch vụ trên frontend.
3. Nhập nội dung thẻ trang chủ, nội dung trang, thông số, quyền lợi, quy trình
   và giá; sau đó xuất bản.
4. Bản ghi mới nhất đã xuất bản của mỗi vị trí sẽ ghi đè dữ liệu mặc định trên
   giao diện. Nếu chưa có dữ liệu admin, theme tiếp tục dùng nội dung mặc định.

Endpoint REST dành cho frontend ngoài WordPress:

```text
/wp-json/wp/v2/mylabs-services
```

Các trường Carbon Fields đã được gom trong thuộc tính `mylabs_fields` của từng
bản ghi REST.

## Phát triển

```bash
pnpm dev
pnpm test
pnpm build
```

- `pnpm dev`: chạy Vite development server.
- `pnpm test`: kiểm thử logic JavaScript của các tiện ích.
- `pnpm build`: tạo tài nguyên production trong thư mục `dist`.

## Cấu trúc tùy biến

```text
front-page.php
header.php
footer.php
template-parts/landing/
  hero.php
  services.php
  brand-story.php
  process.php
  portfolio.php
  utilities.php
  cta.php
resources/
  css/
  js/
tests/
```

Các URL điều hướng hiện trỏ đến `mylabs.vn`. Liên kết mạng xã hội trong footer
là đường dẫn mẫu và nên được thay bằng tài khoản chính thức trước khi đưa lên
production.
