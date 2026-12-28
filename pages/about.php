<?php

$page_title = 'Giới thiệu & Lịch sử Văn hóa Óc Eo | Bảo tàng số Óc Eo - Ba Thê';

require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/navbar.php';

// Lấy thống kê thực tế từ CSDL để hiển thị sinh động trên trang giới thiệu
$totalArtifacts = 0;
$totalCategories = 0;
$totalModels = 0;

if (isset($pdo)) {
    $totalArtifacts  = (int) $pdo->query("SELECT COUNT(*) FROM artifacts")->fetchColumn();
    $totalCategories = (int) $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    $totalModels     = (int) $pdo->query("SELECT COUNT(*) FROM artifact_models")->fetchColumn();
}

?>
<link rel="stylesheet" href="../assets/css/about.css">

<main class="about-page">

    <!-- LỚP HÌNH ĐỘNG NGƯỜI DÂN LAO ĐỘNG ẨN CHÌM DƯỚI NỀN -->
    <div class="oc-eo-bg-scene" aria-hidden="true">

        <!-- Cảnh 1: Kênh đào cổ & Thuyền buôn giao thương (Khu vực đầu trang) -->
        <div class="scene-layer scene-boat" data-speed="0.06">
            <svg viewBox="0 0 420 180" class="oc-eo-svg">
                <defs>
                    <filter id="watercolor-wash" x="-10%" y="-10%" width="120%" height="120%">
                        <feTurbulence type="fractalNoise" baseFrequency="0.04" numOctaves="3" result="noise" />
                        <feDisplacementMap in="SourceGraphic" in2="noise" scale="3" />
                    </filter>
                </defs>
                <!-- Dòng kênh & Sóng nước -->
                <path d="M0,130 Q120,115 240,130 T420,125 L420,180 L0,180 Z" fill="#c7d5d8" opacity="0.55" filter="url(#watercolor-wash)"/>
                <path class="water-wave" d="M25,142 Q75,134 125,142 T225,142 T325,142" fill="none" stroke="#7d969c" stroke-width="2"/>
                <path class="water-wave wave-delay" d="M60,156 Q110,148 160,156 T260,156 T360,156" fill="none" stroke="#8fa6ab" stroke-width="1.5"/>

                <!-- Thuyền gỗ cổ Phù Nam -->
                <g class="boat-body">
                    <path d="M70,122 Q185,152 310,112 Q265,132 115,132 Z" fill="#8b5a2b"/>
                    <path d="M95,122 L285,115" stroke="#5c3a21" stroke-width="2.5"/>
                    <!-- Hàng hóa: Chum gốm, bao tải -->
                    <ellipse cx="155" cy="113" rx="13" ry="15" fill="#b87333"/>
                    <ellipse cx="182" cy="110" rx="14" ry="16" fill="#a05a2c"/>
                    <path d="M202,118 Q215,96 232,116 Z" fill="#c49a6c"/>

                    <!-- Người lái đò phía mũi thuyền -->
                    <g class="rower-front">
                        <circle cx="122" cy="84" r="8" fill="#7a4b2a"/>
                        <path d="M114,93 L130,93 L133,121 L111,121 Z" fill="#6b8e9b"/>
                        <line class="oar-front" x1="120" y1="102" x2="92" y2="152" stroke="#5c3a21" stroke-width="3.5" stroke-linecap="round"/>
                    </g>

                    <!-- Người chèo phía lái thuyền -->
                    <g class="rower-back">
                        <circle cx="255" cy="80" r="8" fill="#7a4b2a"/>
                        <path d="M247,89 L263,89 L266,115 L244,115 Z" fill="#9e6b43"/>
                        <line class="oar-back" x1="252" y1="98" x2="225" y2="148" stroke="#5c3a21" stroke-width="3.5" stroke-linecap="round"/>
                    </g>
                </g>
            </svg>
        </div>

        <!-- Cảnh 2: Nông dân đào kênh thủy lợi, cấy lúa & Nhà sàn gỗ (Khu vực Dòng chảy lịch sử) -->
        <div class="scene-layer scene-farming" data-speed="-0.05">
            <svg viewBox="0 0 500 240" class="oc-eo-svg">
                <!-- Nền đất giồng cao & ruộng nước -->
                <path d="M0,150 Q160,135 320,155 T500,145 L500,240 L0,240 Z" fill="#d9cbb8" opacity="0.6"/>
                <path d="M180,175 Q340,165 500,180 L500,240 L180,240 Z" fill="#c9d6c5" opacity="0.65"/>

                <!-- Cụm nhà sàn cổ trên giồng đất -->
                <g transform="translate(270, 35)">
                    <polygon points="10,55 65,20 120,55" fill="#8b6f4e"/>
                    <rect x="22" y="55" width="86" height="36" fill="#b09472"/>
                    <rect x="52" y="65" width="18" height="26" fill="#6e5438"/>
                    <!-- Cột nhà sàn -->
                    <line x1="28" y1="91" x2="28" y2="122" stroke="#5c4329" stroke-width="3.5"/>
                    <line x1="65" y1="91" x2="65" y2="122" stroke="#5c4329" stroke-width="3.5"/>
                    <line x1="102" y1="91" x2="102" y2="122" stroke="#5c4329" stroke-width="3.5"/>
                </g>

                <!-- Người dân đào kênh mương (vung cuốc nhịp nhàng) -->
                <g class="digger-person">
                    <circle cx="95" cy="112" r="8" fill="#7a4b2a"/>
                    <path d="M87,121 L103,121 L106,154 L84,154 Z" fill="#8c6239"/>
                    <g class="pickaxe-arm">
                        <line x1="96" y1="128" x2="126" y2="115" stroke="#7a4b2a" stroke-width="4" stroke-linecap="round"/>
                        <line x1="120" y1="98" x2="132" y2="145" stroke="#5c3a21" stroke-width="3"/>
                        <path d="M110,98 Q122,93 134,102" fill="none" stroke="#4a4a4a" stroke-width="3.5"/>
                    </g>
                </g>

                <!-- Nông dân cúi cấy lúa trên ruộng -->
                <g class="farmer-person">
                    <circle cx="245" cy="162" r="8" fill="#7a4b2a"/>
                    <path d="M238,168 Q220,175 216,195 L232,195 Q235,180 248,173 Z" fill="#6b8e9b"/>
                    <line class="planting-hand" x1="240" y1="174" x2="255" y2="205" stroke="#7a4b2a" stroke-width="4" stroke-linecap="round"/>
                </g>

                <!-- Các khóm lúa đung đưa theo gió -->
                <g class="rice-cluster" transform="translate(280, 205)">
                    <path d="M0,0 Q-6,-20 -12,-28 M0,0 Q2,-22 8,-30 M0,0 Q9,-18 16,-24" stroke="#6b8e23" stroke-width="2.2" fill="none"/>
                </g>
                <g class="rice-cluster delay-1" transform="translate(330, 212)">
                    <path d="M0,0 Q-6,-20 -12,-28 M0,0 Q2,-22 8,-30 M0,0 Q9,-18 16,-24" stroke="#6b8e23" stroke-width="2.2" fill="none"/>
                </g>
                <g class="rice-cluster delay-2" transform="translate(380, 202)">
                    <path d="M0,0 Q-6,-20 -12,-28 M0,0 Q2,-22 8,-30 M0,0 Q9,-18 16,-24" stroke="#6b8e23" stroke-width="2.2" fill="none"/>
                </g>
            </svg>
        </div>

        <!-- Cảnh 3: Nghệ nhân chuốt gốm Kendi & Chạm khắc đá (Khu vực Thành tựu văn hóa) -->
        <div class="scene-layer scene-artisan" data-speed="0.04">
            <svg viewBox="0 0 420 220" class="oc-eo-svg">
                <!-- Thợ gốm bên bàn xoay -->
                <g transform="translate(30, 40)">
                    <!-- Bàn xoay -->
                    <rect x="65" y="125" width="76" height="8" rx="3" fill="#7a583a"/>
                    <rect x="95" y="133" width="16" height="26" fill="#5c4028"/>
                    <!-- Bình Kendi đang xoay -->
                    <g class="kendi-pot">
                        <ellipse cx="103" cy="107" rx="17" ry="18" fill="#b87333"/>
                        <rect x="96" y="83" width="14" height="13" fill="#b87333"/>
                        <ellipse cx="103" cy="83" rx="10" ry="3" fill="#9e5d24"/>
                        <path d="M117,101 L131,91" stroke="#b87333" stroke-width="4.5" stroke-linecap="round"/>
                    </g>
                    <!-- Nghệ nhân nặn gốm -->
                    <g class="potter-body">
                        <circle cx="42" cy="70" r="9" fill="#7a4b2a"/>
                        <path d="M33,81 L53,81 L57,135 L29,135 Z" fill="#8c6239"/>
                        <path d="M48,92 L85,105" stroke="#7a4b2a" stroke-width="4.5" stroke-linecap="round"/>
                    </g>
                </g>

                <!-- Nghệ nhân điêu khắc tượng đá -->
                <g transform="translate(230, 30)">
                    <!-- Bệ tượng đá sa thạch -->
                    <rect x="85" y="65" width="42" height="80" rx="6" fill="#a89f91"/>
                    <circle cx="106" cy="52" r="14" fill="#a89f91"/>
                    <rect x="75" y="145" width="62" height="14" fill="#8c8275"/>
                    <!-- Thợ điêu khắc gõ đục -->
                    <circle cx="45" cy="78" r="9" fill="#7a4b2a"/>
                    <path d="M36,89 L56,89 L60,145 L32,145 Z" fill="#6b8e9b"/>
                    <g class="sculptor-hammer">
                        <line x1="52" y1="98" x2="78" y2="86" stroke="#7a4b2a" stroke-width="4" stroke-linecap="round"/>
                        <rect x="74" y="76" width="12" height="7" rx="1" fill="#4a4a4a" transform="rotate(-25 74 76)"/>
                    </g>
                </g>
            </svg>
        </div>

    </div>
    <!-- KẾT THÚC LỚP HÌNH ĐỘNG -->

    <!-- Banner mở đầu -->
    <section class="about-hero">
        <div class="about-container">
            <p class="subtitle">DI SẢN KHẢO CỔ NAM BỘ</p>
            <h1>Lịch sử Văn hóa Óc Eo &amp; Khu di tích Ba Thê</h1>
            <p class="hero-lead">
                Hành trình khám phá nền văn minh rực rỡ bậc nhất vùng châu thổ sông Cửu Long 
                từ thế kỷ I đến thế kỷ VII sau Công nguyên – trung tâm giao thương hàng hải 
                cổ đại kết nối Đông Nam Á với Ấn Độ, Trung Hoa và Địa Trung Hải.
            </p>
        </div>
    </section>

    <!-- Tổng quan & Thống kê -->
    <section class="about-section">
        <div class="about-container">

            <div class="about-grid-2">
                <div class="about-text">
                    <span class="section-tag">01. TỔNG QUAN DI SẢN</span>
                    <h2>Dấu ấn một nền văn minh cổ đại</h2>
                    <p>
                        <strong>Văn hóa Óc Eo</strong> là một nền văn hóa khảo cổ nổi tiếng ở vùng Nam Bộ Việt Nam, 
                        gắn liền với lịch sử hình thành, hưng thịnh và suy tàn của <strong>vương quốc Phù Nam</strong> 
                        (khoảng thế kỷ I – VII SCN). Tên gọi "Óc Eo" được đặt theo tên gò đất nằm trên cánh đồng 
                        phía Đông Nam núi Ba Thê (nay thuộc thị trấn Óc Eo, huyện Thoại Sơn, tỉnh An Giang) – nơi 
                        nhà khảo cổ học người Pháp <strong>Louis Malleret</strong> tiến hành cuộc khai quật đầu tiên 
                        vào tháng 2 năm 1944.
                    </p>
                    <p>
                        Qua hàng chục năm nghiên cứu và khai quật trên diện rộng từ vùng tứ giác Long Xuyên, 
                        đồng bằng sông Cửu Long đến vùng Đông Nam Bộ, các nhà khoa học đã chứng minh Óc Eo không 
                        chỉ là một cảng thị sầm uất bậc nhất Đông Nam Á thời bấy giờ, mà còn là trung tâm tôn giáo, 
                        nghệ thuật điêu khắc và thủ công mỹ nghệ đạt trình độ kỹ thuật đỉnh cao.
                    </p>
                </div>

                <div class="about-stats-card">
                    <h3>Dữ liệu tại Bảo tàng số</h3>
                    <p>Hệ thống lưu trữ và số hóa di sản trực tuyến:</p>

                    <div class="stats-grid">
                        <div class="stat-box">
                            <strong><?= $totalArtifacts > 0 ? $totalArtifacts : '50+' ?></strong>
                            <span>Hiện vật khảo cổ</span>
                        </div>
                        <div class="stat-box">
                            <strong><?= $totalCategories > 0 ? $totalCategories : '4' ?></strong>
                            <span>Nhóm sưu tập</span>
                        </div>
                        <div class="stat-box">
                            <strong><?= $totalModels > 0 ? $totalModels : '3D' ?></strong>
                            <span>Mô hình số hóa 3D</span>
                        </div>
                        <div class="stat-box">
                            <strong>I – VII</strong>
                            <span>Thế kỷ tồn tại (SCN)</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Dòng chảy lịch sử -->
    <section class="about-section about-timeline-section">
        <div class="about-container">

            <div class="section-header-center">
                <span class="section-tag">02. DÒNG CHẢY LỊCH SỬ</span>
                <h2>Các giai đoạn phát triển của Văn hóa Óc Eo</h2>
                <p>Từ những cộng đồng cư dân tiền sử vùng ngập nước đến một đế chế hàng hải hùng mạnh.</p>
            </div>

            <div class="timeline">

                <div class="timeline-item">
                    <div class="timeline-period">Thế kỷ I – III SCN</div>
                    <div class="timeline-body">
                        <h3>Giai đoạn hình thành và đặt nền móng</h3>
                        <p>
                            Trên cơ sở văn hóa bản địa thời đại Kim khí (tiền Óc Eo) ở lưu vực sông Đồng Nai và 
                            đồng bằng sông Cửu Long, cư dân cổ bắt đầu khai phá vùng đất trũng, đào hệ thống 
                            kênh rạch thoát nước và hình thành các điểm cư trú trên gò cao. Những mối giao lưu 
                            sơ khai với thương nhân Ấn Độ qua đường biển bắt đầu du nhập chữ viết (chữ Phạn - Sanskrit), 
                            tư tưởng tổ chức nhà nước và các yếu tố văn hóa mới.
                        </p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-period">Thế kỷ III – V SCN</div>
                    <div class="timeline-body">
                        <h3>Thời kỳ phát triển rực rỡ – Cảng thị quốc tế</h3>
                        <p>
                            Óc Eo – Ba Thê vươn lên trở thành trung tâm đô thị và hải cảng quốc tế trọng yếu của 
                            vương quốc Phù Nam. Hệ thống kênh đào cổ dài hàng chục kilomet (như kênh Lung Lớn nối 
                            Ba Thê ra vịnh Thái Lan) giúp tàu thuyền từ Ấn Độ, Ba Tư, La Mã và Trung Hoa cập bến 
                            giao thương tấp nập. Nghệ thuật kiến trúc đền tháp bằng gạch đá, điêu khắc tượng thần 
                            Hindu giáo (Vishnu, Shiva, Surya, Linga – Yoni) và Phật giáo phát triển đạt đến đỉnh cao 
                            tinh xảo.
                        </p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-period">Thế kỷ VI – VII SCN</div>
                    <div class="timeline-body">
                        <h3>Giai đoạn chuyển biến và hậu Óc Eo</h3>
                        <p>
                            Từ cuối thế kỷ VI, tuyến đường thương mại hàng hải quốc tế dịch chuyển dần qua eo biển 
                            Malacca, khiến vai trò cảng thị của Óc Eo suy giảm. Cùng với những biến động chính trị 
                            trong khu vực và sự trỗi dậy của Chân Lạp ở phía Bắc, trung tâm quyền lực dần chuyển dịch 
                            lên vùng trung lưu sông Mê Kông. Tuy nhiên, các truyền thống kỹ thuật thủ công, kiến trúc 
                            và tín ngưỡng Óc Eo vẫn tiếp tục được kế thừa, hòa quyện sâu sắc vào dòng chảy văn hóa 
                            cư dân Nam Bộ các thế kỷ sau đó.
                        </p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-period">Năm 1944 – Nay</div>
                    <div class="timeline-body">
                        <h3>Hành trình phát hiện, khai quật và bảo tồn</h3>
                        <p>
                            Sau cuộc khai quật lịch sử của Louis Malleret năm 1944, đặc biệt từ sau năm 1975 đến nay, 
                            nhiều đợt khai quật quy mô lớn của các nhà khảo cổ Việt Nam tại Gò Cây Thị, Linh Sơn Nam, 
                            Linh Sơn Bắc, Gò Sáu Thuận... đã phát lộ hàng loạt nền móng kiến trúc đền tháp, mộ táng 
                            và hàng vạn hiện vật quý giá. Năm 2012, Khu di tích khảo cổ và kiến trúc nghệ thuật 
                            Óc Eo – Ba Thê được xếp hạng <strong>Di tích Quốc gia Đặc biệt</strong> và đang được 
                            lập hồ sơ đề cử UNESCO công nhận là Di sản Văn hóa Thế giới.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- Đặc trưng văn hóa & hiện vật -->
    <section class="about-section">
        <div class="about-container">

            <div class="section-header-center">
                <span class="section-tag">03. GIÁ TRỊ NGHỆ THUẬT &amp; KỸ THUẬT</span>
                <h2>Những thành tựu tiêu biểu của cư dân Óc Eo</h2>
            </div>

            <div class="features-grid">

                <div class="feature-card">
                    <h3>Điêu khắc đá và tượng thờ</h3>
                    <p>
                        Nghệ nhân Óc Eo tạo tác tượng thần Hindu và tượng Phật bằng đá sa thạch và gỗ với đường 
                        nét mềm mại, tỷ lệ cân đối, mang phong cách bản địa hóa độc đáo, thoát ly khỏi khuôn mẫu 
                        cứng nhắc của nghệ thuật Ấn Độ đương thời.
                    </p>
                </div>

                <div class="feature-card">
                    <h3>Nghệ thuật kim hoàn tinh xảo</h3>
                    <p>
                        Kỹ thuật chế tác vàng, bạc, thiếc và đá quý (mã não, thạch anh, thủy tinh màu) đạt trình 
                        độ bậc thầy với các phương pháp đúc khuôn, dát mỏng, chạm nổi, tạo nên hàng ngàn lá vàng 
                        khắc hình thần linh, nhẫn, khuyên tai và chuỗi hạt tinh vi.
                    </p>
                </div>

                <div class="feature-card">
                    <h3>Đồ gốm và công cụ sinh hoạt</h3>
                    <p>
                        Gốm Óc Eo phong phú về loại hình như bình gốm có vòi (Kendi), nồi, vò, cà ràng (bếp đun), 
                        dọi xe chỉ... được làm bằng bàn xoay kết hợp kỹ thuật nung ở nhiệt độ cao, phản ánh đời 
                        sống sinh hoạt và sản xuất thủ công phát triển.
                    </p>
                </div>

                <div class="feature-card">
                    <h3>Quy hoạch đô thị &amp; thủy lợi</h3>
                    <p>
                        Cư dân cổ biết thích ứng tài tình với vùng đồng bằng ngập nước bằng cách xây dựng nhà sàn 
                        gỗ trên các giồng đất cao, đắp bờ bao và đào hệ thống kênh mương liên hoàn phục vụ cả 
                        nông nghiệp lúa nước lẫn giao thông thủy.
                    </p>
                </div>

            </div>

        </div>
    </section>

    <!-- Sứ mệnh bảo tàng số -->
    <section class="about-section about-mission-section">
        <div class="about-container">
            <div class="mission-box">
                <span class="section-tag">04. SỨ MỆNH BẢO TÀNG SỐ</span>
                <h2>Kết nối di sản ngàn năm với công nghệ hiện đại</h2>
                <p>
                    <strong>Bảo tàng số Óc Eo - Ba Thê</strong> được xây dựng nhằm số hóa tư liệu khảo cổ, 
                    tái hiện hình dáng nguyên bản của các hiện vật thông qua công nghệ đồ họa 3D tương tác 
                    trực tiếp trên nền tảng web. Người học, nhà nghiên cứu và công chúng ở bất kỳ đâu cũng có 
                    thể quan sát từng chi tiết chạm khắc, tìm hiểu niên đại, chất liệu và bối cảnh phát hiện 
                    mà không bị giới hạn bởi không gian địa lý.
                </p>
                <div class="mission-actions">
                    <a href="artifacts.php" class="btn">Khám phá kho hiện vật</a>
                </div>
            </div>
        </div>
    </section>

</main>

<!-- Hiệu ứng chiều sâu Parallax mượt mà khi cuộn trang -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const layers = document.querySelectorAll('.scene-layer');
    let ticking = false;

    window.addEventListener('scroll', () => {
        if (!ticking) {
            window.requestAnimationFrame(() => {
                const scrollY = window.scrollY;
                layers.forEach(layer => {
                    const speed = parseFloat(layer.dataset.speed) || 0;
                    layer.style.transform = `translate3d(0, ${scrollY * speed}px, 0)`;
                });
                ticking = false;
            });
            ticking = true;
        }
    }, { passive: true });
});
</script>

<?php require_once '../includes/footer.php'; ?>