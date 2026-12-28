
<?php
$page_title = ' Bảo tàng số Óc Eo - Ba Thê';

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<main>

    <!-- 1. BANNER -->
    <section class="hero">
        <div class="hero-content">
            <p class="subtitle">DI SẢN VĂN HÓA KHẢO CỔ</p>

            <h1>
                Khám phá nền văn hóa
                <span>Óc Eo - Ba Thê</span>
            </h1>

            <p>
                Hành trình tìm hiểu một nền văn hóa cổ xưa
                qua những dấu tích khảo cổ, hiện vật lịch sử
                và trải nghiệm bảo tàng số.
            </p>

            <div class="hero-buttons">
                <a href="pages/artifacts.php" class="btn">
                    Khám phá hiện vật
                </a>

                <a href="pages/about.php" class="btn btn-outline">
                    Tìm hiểu thêm
                </a>
            </div>
        </div>
    </section>


    <!-- 2. GIỚI THIỆU VĂN HÓA ÓC EO -->
    <section class="intro-section">

        <div class="section-heading">
            <p class="section-subtitle">GIỚI THIỆU</p>
            <h2>Văn hóa Óc Eo - Ba Thê</h2>
        </div>

        <div class="intro-content">

            <div class="intro-image">
                <img
                    src="assets\images\1794838903340_2080474628777699003_8720849742673402466_41e6ec5f284589d2b99525c2345e0d2c.jpg "
                    alt="Di tích khảo cổ Óc Eo - Ba Thê"
                    onerror="this.style.display='none'"
                >
            </div>

            <div class="intro-text">

                <h3>Dấu ấn của một nền văn hóa cổ</h3>

                <p>
                    Văn hóa Óc Eo là một nền văn hóa khảo cổ
                    tiêu biểu ở khu vực Nam Bộ Việt Nam,
                    gắn liền với sự phát triển của các cộng đồng
                    cư dân cổ trong những thế kỷ đầu Công nguyên.
                </p>

                <p>
                    Khu vực Óc Eo - Ba Thê thuộc tỉnh An Giang
                    là một địa điểm khảo cổ quan trọng,
                    nơi phát hiện nhiều dấu tích cư trú,
                    kiến trúc và hiện vật có giá trị lịch sử.
                </p>

                <p>
                    Những di vật được tìm thấy góp phần phản ánh
                    đời sống vật chất, tinh thần, hoạt động sản xuất
                    và sự giao lưu văn hóa của cư dân xưa.
                </p>

                <a href="pages/about.php" class="text-link">
                    Tìm hiểu về văn hóa Óc Eo →
                </a>

            </div>

        </div>

    </section>


    <!-- 3. GIÁ TRỊ VĂN HÓA -->
    <section class="value-section">

        <div class="section-heading">
            <p class="section-subtitle">GIÁ TRỊ DI SẢN</p>
            <h2>Những giá trị nổi bật</h2>
            <p>
                Di sản Óc Eo mang đến nhiều thông tin
                về lịch sử và đời sống của cư dân cổ.
            </p>
        </div>

        <div class="value-grid">

            <div class="value-card">
                <div class="value-icon">🏛️</div>
                <h3>Giá trị lịch sử</h3>
                <p>
                    Góp phần tìm hiểu quá trình hình thành
                    và phát triển của các cộng đồng cư dân
                    cổ ở khu vực Nam Bộ.
                </p>
            </div>

            <div class="value-card">
                <div class="value-icon">🔎</div>
                <h3>Giá trị khảo cổ</h3>
                <p>
                    Các di tích và hiện vật khảo cổ cung cấp
                    tư liệu nghiên cứu về kiến trúc,
                    sinh hoạt và hoạt động của cư dân xưa.
                </p>
            </div>

            <div class="value-card">
                <div class="value-icon">🌏</div>
                <h3>Giao lưu văn hóa</h3>
                <p>
                    Các dấu tích khảo cổ góp phần phản ánh
                    sự giao lưu và tiếp xúc văn hóa
                    trong khu vực Đông Nam Á cổ đại.
                </p>
            </div>

        </div>

    </section>


    <!-- 4. KHÁM PHÁ HIỆN VẬT -->
    <section class="artifact-section">

        <div class="section-heading">
            <p class="section-subtitle">BỘ SƯU TẬP</p>
            <h2>Khám phá các nhóm hiện vật</h2>
            <p>
                Tìm hiểu những hiện vật tiêu biểu
                được phát hiện tại các di tích Óc Eo.
            </p>
        </div>

        <div class="artifact-category-grid">

            <div class="category-card">
                <div class="category-icon">🗿</div>
                <h3>Tượng và điêu khắc</h3>
                <p>
                    Các tác phẩm tượng và điêu khắc
                    mang dấu ấn nghệ thuật cổ.
                </p>
            </div>

            <div class="category-card">
                <div class="category-icon">📿</div>
                <h3>Đồ trang sức</h3>
                <p>
                    Các loại trang sức thể hiện
                    kỹ thuật chế tác và thẩm mỹ.
                </p>
            </div>

            <div class="category-card">
                <div class="category-icon">🏺</div>
                <h3>Đồ gốm</h3>
                <p>
                    Những vật dụng gốm phản ánh
                    đời sống sinh hoạt của cư dân cổ.
                </p>
            </div>

            <div class="category-card">
                <div class="category-icon">⚒️</div>
                <h3>Công cụ và vật dụng</h3>
                <p>
                    Các công cụ và vật dụng phục vụ
                    hoạt động sản xuất, sinh hoạt.
                </p>
            </div>

        </div>

        <div class="section-action">
            <a href="pages/artifacts.php" class="btn">
                Xem tất cả hiện vật
            </a>
        </div>

    </section>


    <!-- 5. BẢO TÀNG SỐ VÀ MÔ HÌNH 3D -->
   <?php
// Lấy tự động 1 mô hình 3D mới nhất từ database (nếu trang chủ đã kết nối $pdo)
$home_model_url = '';
$base_url = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/oc-eo-digital-museum';

if (isset($pdo)) {
    $model_stmt = $pdo->query("SELECT model_path FROM artifact_models ORDER BY id DESC LIMIT 1");
    $home_model = $model_stmt ? $model_stmt->fetch() : false;

    if (!empty($home_model['model_path'])) {
        $cleanPath = ltrim($home_model['model_path'], '/');
        $home_model_url = (strpos($cleanPath, 'assets/') === 0)
            ? $base_url . '/' . $cleanPath
            : $base_url . '/assets/models/artifact/' . $cleanPath;
    }
}

// Dự phòng nếu chưa có mô hình nào trong DB
if (empty($home_model_url)) {
    $home_model_url = $base_url . '/assets/models/artifacts/statue-01.glb';
}
?>

<section class="digital-section">

    <div class="digital-content">

        <div class="digital-text">

            <p class="section-subtitle">
                CÔNG NGHỆ VÀ DI SẢN
            </p>

            <h2>Trải nghiệm bảo tàng số</h2>

            <p>
                Bảo tàng số Óc Eo - Ba Thê được xây dựng
                nhằm ứng dụng công nghệ thông tin
                vào việc giới thiệu và lưu trữ thông tin
                về các hiện vật khảo cổ.
            </p>

            <p>
                Thông qua hình ảnh, thông tin chi tiết
                và mô hình 3D, người dùng có thể quan sát
                hiện vật trực quan ngay trên trình duyệt,
                góp phần nâng cao khả năng tiếp cận di sản.
            </p>

            <ul>
                <li>Tra cứu thông tin hiện vật trực tuyến.</li>
                <li>Quan sát hình ảnh hiện vật.</li>
                <li>Xoay và quan sát mô hình 3D.</li>
                <li>Tìm hiểu giá trị lịch sử của hiện vật.</li>
            </ul>

            <a href="pages/artifacts.php" class="btn">
                Bắt đầu khám phá
            </a>

        </div>

        <div class="digital-image">
            <div
                id="artifact-3d-viewer"
                class="model-viewer"
                style="width: 100%; height: 450px; background: #e9dfcc; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.08);"
                data-model="<?= htmlspecialchars($home_model_url) ?>"
                data-autorotate="true">
                <p style="padding: 20px; text-align: center; color: #665c4c;">Đang tải mô hình 3D...</p>
            </div>
        </div>

    </div>

</section>

<script type="importmap">
{
    "imports": {
        "three": "https://unpkg.com/three@0.160.0/build/three.module.js",
        "three/addons/": "https://unpkg.com/three@0.160.0/examples/jsm/"
    }
}
</script>

<script
    type="module"
    src="<?= htmlspecialchars($base_url) ?>/assets/js/artifact-viewer.js">
</script>

    <!-- 6. ĐỊA ĐIỂM -->
    <section class="location-section">

        <div class="section-heading">
            <p class="section-subtitle">KHÔNG GIAN DI SẢN</p>
            <h2>Óc Eo - Ba Thê, An Giang</h2>
        </div>

        <div class="location-content">

            <p>
                Khu di tích khảo cổ Óc Eo - Ba Thê nằm
                tại khu vực huyện Thoại Sơn trước đây,
                tỉnh An Giang. Đây là địa điểm gắn liền
                với nhiều phát hiện khảo cổ quan trọng
                về văn hóa Óc Eo.
            </p>

            <p>
                Việc giới thiệu các di tích và hiện vật
                trên nền tảng số góp phần quảng bá
                những giá trị văn hóa, lịch sử của địa phương
                đến học sinh, sinh viên, nhà nghiên cứu
                và công chúng.
            </p>

        </div>

    </section>


    <!-- 7. LỜI KẾT -->
    <section class="home-cta">

        <p class="section-subtitle">
            HÀNH TRÌNH KHÁM PHÁ DI SẢN
        </p>

        <h2>Cùng khám phá và gìn giữ giá trị văn hóa Óc Eo</h2>

        <p>
            Mỗi hiện vật là một câu chuyện về lịch sử.
            Hãy cùng chúng tôi tìm hiểu những dấu ấn
            của nền văn hóa Óc Eo qua bảo tàng số.
        </p>

        <a href="pages/artifacts.php" class="btn">
            Khám phá ngay
        </a>

    </section>

</main>
<!-- TRÌNH PHÁT NHẠC NGŨ ÂM KHMER TỰ ĐỘNG -->
<style>
.ngu-am-player {
    position: fixed;
    bottom: 24px;
    right: 24px;
    z-index: 9999;
}
.audio-control-btn {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 18px;
    background: linear-gradient(135deg, #4a2c11 0%, #2f1a08 100%);
    color: #faf7f2;
    border: 1.5px solid #d4a373;
    border-radius: 999px;
    cursor: pointer;
    box-shadow: 0 8px 24px rgba(47, 26, 8, 0.28);
    transition: all 0.25s ease;
    text-align: left;
    font-family: inherit;
}
.audio-control-btn:hover {
    transform: translateY(-2px);
    border-color: #f4d3a1;
}
.audio-icon { font-size: 1.35rem; line-height: 1; }
.audio-info { display: flex; flex-direction: column; }
.audio-title { font-size: 0.88rem; font-weight: 700; color: #f4d3a1; line-height: 1.2; }
.audio-status { font-size: 0.75rem; color: #e6d5c1; }
.equalizer { display: flex; align-items: flex-end; gap: 3px; height: 16px; margin-left: 4px; }
.equalizer span { display: block; width: 3px; height: 4px; background: #e6b87d; border-radius: 2px; transition: height 0.2s ease; }
.audio-control-btn.is-playing .equalizer span { animation: eqBounce 0.9s ease-in-out infinite alternate; }
.audio-control-btn.is-playing .equalizer span:nth-child(2) { animation-delay: 0.2s; }
.audio-control-btn.is-playing .equalizer span:nth-child(3) { animation-delay: 0.4s; }
.audio-control-btn.is-playing .equalizer span:nth-child(4) { animation-delay: 0.15s; }
@keyframes eqBounce { 0% { height: 4px; } 100% { height: 16px; } }
@media (max-width: 600px) {
    .ngu-am-player { bottom: 16px; right: 16px; }
    .audio-control-btn { padding: 8px 14px; }
}
</style>

<audio id="ngu-am-audio" autoplay loop preload="auto">
    <!-- Đã sửa đường dẫn chuẩn từ thư mục gốc -->
    <source src="<?= htmlspecialchars($base_url) ?>/assets/audio/nhacnguam.mp3" type="audio/mpeg">
</audio>

<div class="ngu-am-player" id="ngu-am-player">
    <button id="audio-toggle-btn" class="audio-control-btn" type="button" title="Bật/Tắt nhạc Ngũ âm Khmer">
        <span class="audio-icon" id="audio-icon">🔇</span>
        <div class="audio-info">
            <span class="audio-title">Nhạc Ngũ âm Khmer</span>
            <span class="audio-status" id="audio-status">Chạm màn hình để bật nhạc</span>
        </div>
        <div class="equalizer" id="equalizer">
            <span></span><span></span><span></span><span></span>
        </div>
    </button>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const audio = document.getElementById('ngu-am-audio');
    const toggleBtn = document.getElementById('audio-toggle-btn');
    const icon = document.getElementById('audio-icon');
    const statusText = document.getElementById('audio-status');

    const TARGET_VOLUME = 0.45;
    let isPlaying = false;
    let userPaused = false;
    let fadeTimer = null;

    // Báo lỗi rõ ràng ra Console nếu sai đường dẫn file nhạc
    audio.addEventListener('error', () => {
        statusText.textContent = 'Không tìm thấy file nhạc';
        console.error('Lỗi tải file âm thanh tại:', audio.currentSrc);
    });

    function updateUI(playing) {
        isPlaying = playing;
        if (playing) {
            toggleBtn.classList.add('is-playing');
            icon.textContent = '🪘';
            statusText.textContent = 'Đang hòa tấu Pinpeat...';
        } else {
            toggleBtn.classList.remove('is-playing');
            icon.textContent = '🔇';
            statusText.textContent = userPaused ? 'Đã tắt nhạc' : 'Chạm để mở nhạc';
        }
    }

    function fadeInPlay() {
        if (userPaused) return;
        clearInterval(fadeTimer);
        audio.muted = false;
        audio.volume = 0.05;

        const playPromise = audio.play();
        if (playPromise !== undefined) {
            playPromise.then(() => {
                updateUI(true);
                removeUnlockListeners();
                fadeTimer = setInterval(() => {
                    if (audio.volume < TARGET_VOLUME - 0.03) {
                        audio.volume = Math.min(TARGET_VOLUME, audio.volume + 0.03);
                    } else {
                        audio.volume = TARGET_VOLUME;
                        clearInterval(fadeTimer);
                    }
                }, 80);
            }).catch(() => {
                updateUI(false);
            });
        }
    }

    function fadeOutPause() {
        clearInterval(fadeTimer);
        fadeTimer = setInterval(() => {
            if (audio.volume > 0.04) {
                audio.volume = Math.max(0, audio.volume - 0.04);
            } else {
                audio.pause();
                audio.volume = 0;
                updateUI(false);
                clearInterval(fadeTimer);
            }
        }, 60);
    }

    const unlockEvents = ['click', 'touchstart', 'keydown', 'pointerdown'];
    function unlockAudio() {
        if (!isPlaying && !userPaused) {
            fadeInPlay();
        }
    }
    function removeUnlockListeners() {
        unlockEvents.forEach(evt => document.removeEventListener(evt, unlockAudio));
    }
    unlockEvents.forEach(evt => document.addEventListener(evt, unlockAudio, { passive: true }));

    fadeInPlay();

    toggleBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        if (isPlaying) {
            userPaused = true;
            fadeOutPause();
        } else {
            userPaused = false;
            fadeInPlay();
        }
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>